<?php

namespace App\Http\Controllers;

use App\Models\Shipment;
use App\Models\ShipmentInvoice;
use App\Models\ShipmentInvoiceItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ShipmentInvoiceController extends Controller
{
    public function generate($shipmentId)
    {
        $shipment = Shipment::with(['items.item', 'invoices.items'])->findOrFail($shipmentId);

        if ($shipment->items->isEmpty()) {
            return back()->with('error', 'Please save the Packing List before generating invoices.');
        }

        DB::transaction(function () use ($shipment) {
            $invoiceTypes = ['performa', 'bank', 'customer'];

            $groupedItems = $shipment->items->groupBy(function ($line) {
                return mb_strtolower(trim($line->category ?? 'Uncategorized'));
            });

            foreach ($invoiceTypes as $type) {
                $invoice = ShipmentInvoice::firstOrCreate(
                    ['shipment_id' => $shipment->id, 'invoice_type' => $type],
                    [
                        'invoice_no' => $shipment->invoice_no,
                        'invoice_date' => $shipment->invoice_date,
                        'destination' => $shipment->destination,
                        'awb_no' => $shipment->awb_no,
                        'awb_date' => $shipment->awb_date,
                        'status' => 'draft',
                    ]
                );

                if ($invoice->items()->exists()) {
                    continue;
                }

                $lineOrder = 1;
                foreach ($groupedItems as $categoryLines) {
                    $first = $categoryLines->first();

                    $productCodes = $categoryLines->map(fn ($line) => $line->item->item_code ?? null)
                        ->filter()->unique()->values();

                    $lotNumbers = $categoryLines->pluck('lot_no')->filter()->unique()->values();

                    $invoice->items()->save(new ShipmentInvoiceItem([
                        'item_id' => null,
                        'product_code' => $productCodes->implode("\n"),
                        'category' => $first->category ?: 'Uncategorized',
                        'description' => $categoryLines->pluck('description')->filter()->unique()->implode("\n"),
                        'lot_no' => $lotNumbers->implode(', '),
                        'quantity' => $categoryLines->sum('quantity'),
                        'unit_price' => 0,
                        'line_total' => 0,
                        'line_order' => $lineOrder++,
                    ]));
                }
            }
        });

        return redirect()->route('shipments.invoices.index', $shipment->id)
            ->with('success', 'Performa, Bank and Customer invoices generated successfully.');
    }

    public function index($shipmentId)
    {
        $shipment = Shipment::with('invoices.items')->findOrFail($shipmentId);
        return view('shipments.invoices.index', compact('shipment'));
    }

    public function edit($shipmentId, $invoiceId)
    {
        $shipment = Shipment::findOrFail($shipmentId);
        $invoice = ShipmentInvoice::with('items')
            ->where('shipment_id', $shipment->id)->findOrFail($invoiceId);

        return view('shipments.invoices.edit', compact('shipment', 'invoice'));
    }

    public function print($shipmentId, $invoiceId)
    {
        $shipment = Shipment::findOrFail($shipmentId);
        $invoice = ShipmentInvoice::with(['items' => function ($query) {
            $query->orderBy('line_order');
        }])->where('shipment_id', $shipment->id)->findOrFail($invoiceId);

        return view('shipments.invoices.print', compact('shipment', 'invoice'));
    }

    public function update(Request $request, $shipmentId, $invoiceId)
    {
        $shipment = Shipment::findOrFail($shipmentId);
        $invoice = ShipmentInvoice::where('shipment_id', $shipment->id)->findOrFail($invoiceId);

        $validated = $request->validate([
            'invoice_no' => 'nullable|string|max:255',
            'invoice_date' => 'nullable|date',
            'fi_no' => 'nullable|string|max:255',
            'customer_name' => 'nullable|string|max:255',
            'customer_address' => 'nullable|string|max:5000',
            'currency' => 'nullable|string|max:10',
            'destination' => 'nullable|string|max:255',
            'awb_no' => 'nullable|string|max:255',
            'awb_date' => 'nullable|date',
            'payment_terms' => 'nullable|string|max:5000',
            'remarks' => 'nullable|string|max:5000',
            'additional_info' => 'nullable|string|max:10000',
            'unit_price' => 'required|array',
            'unit_price.*' => 'required|numeric|min:0',
        ]);

        DB::transaction(function () use ($validated, $invoice) {
            $invoice->update([
                'invoice_no' => $validated['invoice_no'] ?? null,
                'invoice_date' => $validated['invoice_date'] ?? null,
                'fi_no' => $validated['fi_no'] ?? null,
                'customer_name' => $validated['customer_name'] ?? null,
                'customer_address' => $validated['customer_address'] ?? null,
                'currency' => $validated['currency'] ?? null,
                'destination' => $validated['destination'] ?? null,
                'awb_no' => $validated['awb_no'] ?? null,
                'awb_date' => $validated['awb_date'] ?? null,
                'payment_terms' => $validated['payment_terms'] ?? null,
                'remarks' => $validated['remarks'] ?? null,
                'additional_info' => $validated['additional_info'] ?? null,
            ]);

            foreach ($invoice->items as $item) {
                $price = (string) ($validated['unit_price'][(string) $item->id] ?? '0');
                $item->update([
                    'unit_price' => $price,
                    'line_total' => round((float) $item->quantity * (float) $price, 2),
                ]);
            }
        });

        return redirect()->route('shipments.invoices.edit', [$shipment->id, $invoice->id])
            ->with('success', 'Invoice saved successfully.');
    }
}
