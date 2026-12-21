<?php

namespace App\Http\Controllers;

use App\Models\Shipment;
use App\Models\ShipmentItem;
use App\Models\Item;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ShipmentController extends Controller
{
    public function index()
    {
        $shipments = Shipment::with(['creator', 'invoices'])->latest()->get();

        return view('shipments.index', compact('shipments'));
    }

    public function create()
    {
        $shipment = DB::transaction(function () {
            $lastId = (Shipment::lockForUpdate()->max('id') ?? 0) + 1;

            return Shipment::create([
                'shipment_no' => 'SHP-' . str_pad($lastId, 6, '0', STR_PAD_LEFT),
                'status' => 'draft',
                'created_by' => auth()->id(),
            ]);
        });

        return redirect()->route('shipments.edit', $shipment->id);
    }

    public function edit($id)
    {
        $shipment = Shipment::with('items')->findOrFail($id);

        $items = Item::where('active', 1)
            ->orderBy('item_code')
            ->get();

        return view('shipments.edit', compact('shipment', 'items'));
    }

    public function renamePackingList(Request $request, $id)
    {
        $shipment = Shipment::findOrFail($id);

        $validated = $request->validate([
            'packing_list_name' => 'required|string|max:150',
        ]);

        $shipment->update(['packing_list_name' => $validated['packing_list_name']]);

        return back()->with('success', 'Packing List name updated successfully.');
    }

    public function createCustomerCopy($id)
    {
        $original = Shipment::with(['items' => function ($query) {
            $query->orderBy('line_order');
        }])->findOrFail($id);

        if ($original->parent_shipment_id) {
            return back()->with('error', 'A customer copy can only be created from the original Packing List.');
        }

        $existingCopy = Shipment::where('parent_shipment_id', $original->id)->first();
        if ($existingCopy) {
            return redirect()->route('shipments.edit', $existingCopy->id)
                ->with('success', 'Customer Packing List already exists. You can edit it here.');
        }

        $copy = DB::transaction(function () use ($original) {
            $nextId = (Shipment::lockForUpdate()->max('id') ?? 0) + 1;

            $copy = $original->replicate();
            $copy->shipment_no = 'SHP-' . str_pad($nextId, 6, '0', STR_PAD_LEFT);
            $copy->packing_list_name = 'Customer Packing List';
            $copy->parent_shipment_id = $original->id;
            $copy->status = 'draft';
            $copy->created_by = auth()->id();
            $copy->save();

            foreach ($original->items as $line) {
                $newLine = $line->replicate();
                $newLine->shipment_id = $copy->id;
                $newLine->save();
            }

            return $copy;
        });

        return redirect()->route('shipments.edit', $copy->id)
            ->with('success', 'Separate Customer Packing List created. Changes will not affect the original.');
    }

    public function savePackingList(Request $request, $id)
    {
        $shipment = Shipment::findOrFail($id);

        if ($shipment->status !== 'draft') {
            return back()->with('error', 'This shipment can no longer be edited.');
        }

        $validated = $request->validate([
            'invoice_no' => 'nullable|string|max:100',
            'invoice_date' => 'nullable|date',
            'awb_no' => 'nullable|string|max:100',
            'awb_date' => 'nullable|date',
            'destination' => 'nullable|string|max:255',
            'item_id' => 'required|array|min:1',
            'item_id.*' => 'required|exists:items,id',
            'lot_no' => 'nullable|string|max:100',
            'description' => 'nullable|array',
            'description.*' => 'nullable|string|max:1000',
            'quantity' => 'required|array',
            'quantity.*' => 'required|integer|min:1',
            'carton_no' => 'nullable|array',
            'carton_no.*' => 'nullable|string|max:100',
            'total_cartons' => 'nullable|array',
            'total_cartons.*' => 'nullable|numeric|min:0',
        ]);

        DB::transaction(function () use ($request, $shipment) {
            $shipment->update([
                'invoice_no' => $request->invoice_no,
                'invoice_date' => $request->invoice_date,
                'awb_no' => $request->awb_no,
                'awb_date' => $request->awb_date,
                'destination' => $request->destination,
            ]);

            // Replace Packing List rows with the newly submitted rows.
            $shipment->items()->delete();

            foreach ($request->item_id as $index => $itemId) {
                $product = Item::findOrFail($itemId);

                ShipmentItem::create([
                    'shipment_id' => $shipment->id,
                    'item_id' => $product->id,
                    'lot_no' => $request->lot_no,
                    'quantity' => $request->quantity[$index],
                    'category' => $product->category,
                    // Description is entered on the Packing List, not copied from Product Master.
                    'description' => $request->description[$index] ?? null,
                    'carton_no' => $request->carton_no[$index] ?? null,
                    'total_cartons' => $request->total_cartons[$index] ?? null,
                    'line_order' => $index + 1,
                ]);
            }

            // If invoices have already been generated, keep their prices but
            // synchronize category codes, lot numbers and quantities.
            $this->synchronizeExistingInvoices($shipment);
        });

        return redirect()
            ->route('shipments.edit', $shipment->id)
            ->with('success', 'Packing List saved successfully. Existing invoices have been updated.');
    }

    /**
     * Synchronize already-created invoice category rows without changing prices.
     * Does not create invoices if the user has not clicked Make Invoice yet.
     */
    private function synchronizeExistingInvoices(Shipment $shipment): void
    {
        $invoices = $shipment->invoices()->with('items')->get();

        if ($invoices->isEmpty()) {
            return;
        }

        $packingLines = $shipment->items()->with('item')->orderBy('line_order')->get();

        $groups = $packingLines->groupBy(function ($line) {
            return mb_strtolower(trim($line->category ?: 'Uncategorized'));
        });

        foreach ($invoices as $invoice) {
            $existingRows = $invoice->items->groupBy(function ($row) {
                return mb_strtolower(trim($row->category ?: 'Uncategorized'));
            });

            $keptCategoryKeys = [];

            foreach ($groups as $categoryKey => $categoryLines) {
                $first = $categoryLines->first();

                $codes = $categoryLines
                    ->map(fn ($line) => $line->item->item_code ?? null)
                    ->filter()
                    ->unique()
                    ->values();

                $lots = $categoryLines->pluck('lot_no')->filter()->unique()->values();

                $descriptions = $categoryLines
                    ->pluck('description')
                    ->filter()
                    ->unique()
                    ->values();

                $existingCategoryRows = $existingRows->get($categoryKey, collect());

                if ($existingCategoryRows->isNotEmpty()) {
                    // Keep the existing category row and its independently entered price.
                    $invoiceRow = $existingCategoryRows->first();
                    $unitPrice = (float) $invoiceRow->unit_price;

                    $invoiceRow->update([
                        'item_id' => null,
                        'product_code' => $codes->implode("\n"),
                        'category' => $first->category ?: 'Uncategorized',
                        'description' => $descriptions->implode("\n"),
                        'lot_no' => $lots->implode(', '),
                        'quantity' => $categoryLines->sum('quantity'),
                        'line_total' => (float) $categoryLines->sum('quantity') * $unitPrice,
                        'line_order' => $categoryLines->min('line_order'),
                    ]);

                    // Remove duplicate legacy rows for this category after retaining the first row.
                    foreach ($existingCategoryRows->skip(1) as $duplicateRow) {
                        $duplicateRow->delete();
                    }
                } else {
                    $invoice->items()->create([
                        'item_id' => null,
                        'product_code' => $codes->implode("\n"),
                        'category' => $first->category ?: 'Uncategorized',
                        'description' => $descriptions->implode("\n"),
                        'lot_no' => $lots->implode(', '),
                        'quantity' => $categoryLines->sum('quantity'),
                        'unit_price' => 0,
                        'line_total' => 0,
                        'line_order' => $categoryLines->min('line_order'),
                    ]);
                }

                $keptCategoryKeys[] = $categoryKey;
            }

            // Remove invoice categories no longer present on the Packing List.
            foreach ($existingRows as $categoryKey => $rows) {
                if (!in_array($categoryKey, $keptCategoryKeys, true)) {
                    foreach ($rows as $row) {
                        $row->delete();
                    }
                }
            }
        }
    }

    public function markComplete($id)
    {
        $shipment = Shipment::findOrFail($id);

        if ($shipment->status !== 'draft') {
            return back()->with('error', 'Only draft shipments can be marked complete.');
        }

        if (!$shipment->items()->exists()) {
            return back()->with('error', 'Save at least one Packing List product before marking this shipment complete.');
        }

        $shipment->update(['status' => 'completed']);

        return back()->with('success', 'Shipment marked as complete successfully.');
    }

    public function destroy($id)
    {
        $shipment = Shipment::findOrFail($id);

        DB::transaction(function () use ($shipment) {
            // Remove any linked customer copy with the selected shipment.
            $shipmentsToDelete = Shipment::where('parent_shipment_id', $shipment->id)->get();
            $shipmentsToDelete->push($shipment);

            foreach ($shipmentsToDelete as $shipmentToDelete) {
                foreach ($shipmentToDelete->invoices as $invoice) {
                    $invoice->items()->delete();
                    $invoice->delete();
                }

                $shipmentToDelete->items()->delete();
                $shipmentToDelete->delete();
            }
        });

        return redirect()->route('shipments.index')
            ->with('success', 'Shipment and its linked customer copy (if any) were deleted.');
    }

    public function printPackingList($id)
    {
        $shipment = Shipment::with([
            'items.item',
            'items' => function ($query) {
                $query->orderBy('line_order');
            }
        ])->findOrFail($id);

        $pages = $shipment->items->chunk(20);

        return view('shipments.print', compact('shipment', 'pages'));
    }
}
