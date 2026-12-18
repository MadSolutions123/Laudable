<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;

class RepairController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Repair Register
    |--------------------------------------------------------------------------
    */

    public function index()
    {
        $repairs = DB::table('repairs')
            ->join('vendors', 'repairs.vendor_id', '=', 'vendors.id')
            ->select(
                'repairs.*',
                'vendors.name as vendor_name'
            )
            ->orderByDesc('repairs.id')
            ->get();

        return view('repairs.index', compact('repairs'));
    }


    /*
    |--------------------------------------------------------------------------
    | Create Repair Dispatch
    |--------------------------------------------------------------------------
    */

    public function create()
    {
        // Get faulty GRN items with their original supplier and item details.
        $faultyItems = DB::table('goods_receipt_items as gri')
            ->join(
                'goods_receipts as gr',
                'gri.goods_receipt_id',
                '=',
                'gr.id'
            )
            ->join(
                'purchase_orders as po',
                'gr.purchase_order_id',
                '=',
                'po.id'
            )
            ->join(
                'purchase_order_items as poi',
                'gri.purchase_order_item_id',
                '=',
                'poi.id'
            )
            ->join('items as i', 'poi.item_id', '=', 'i.id')
            ->join('vendors as v', 'po.vendor_id', '=', 'v.id')
            ->leftJoin('repair_items as ri', 'gri.id', '=', 'ri.goods_receipt_item_id')
            ->select(
                'gri.id as goods_receipt_item_id',
                'gri.faulty_qty',
                'gr.grn_no',
                'gr.receipt_date',
                'po.vendor_id',
                'v.name as vendor_name',
                'i.id as item_id',
                'i.item_code',
                'i.description as item_description',
                'i.unit'
            )
            ->selectRaw(
                'gri.faulty_qty - COALESCE(SUM(ri.sent_qty), 0) as available_qty'
            )
            ->where('gri.faulty_qty', '>', 0)
            ->groupBy(
                'gri.id',
                'gri.faulty_qty',
                'gr.grn_no',
                'gr.receipt_date',
                'po.vendor_id',
                'v.name',
                'i.id',
                'i.item_code',
                'i.description',
                'i.unit'
            )
            ->havingRaw('available_qty > 0')
            ->orderBy('gr.id')
            ->get();

        return view('repairs.create', compact('faultyItems'));
    }


    /*
    |--------------------------------------------------------------------------
    | Store Repair Dispatch
    |--------------------------------------------------------------------------
    */

    public function store(Request $request)
    {
        $validated = $request->validate([
            'vendor_id' => ['required', 'exists:vendors,id'],
            'dispatch_date' => ['required', 'date'],
            'remarks' => ['nullable', 'string'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.goods_receipt_item_id' => [
                'required',
                'distinct',
                'exists:goods_receipt_items,id'
            ],
            'items.*.sent_qty' => [
                'required',
                'integer',
                'min:1'
            ],
        ]);

        $repair = DB::transaction(function () use ($validated) {

            $repairId = DB::table('repairs')->insertGetId([
                'repair_no' => 'TEMP-' . uniqid(),
                'vendor_id' => $validated['vendor_id'],
                'dispatch_date' => $validated['dispatch_date'],
                'status' => 'Pending',
                'remarks' => $validated['remarks'] ?? null,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            $repairNo = 'REP-' . str_pad($repairId, 6, '0', STR_PAD_LEFT);

            DB::table('repairs')
                ->where('id', $repairId)
                ->update([
                    'repair_no' => $repairNo,
                    'updated_at' => now(),
                ]);

            foreach ($validated['items'] as $line) {

                $grnItem = DB::table('goods_receipt_items as gri')
                    ->join(
                        'goods_receipts as gr',
                        'gri.goods_receipt_id',
                        '=',
                        'gr.id'
                    )
                    ->join(
                        'purchase_orders as po',
                        'gr.purchase_order_id',
                        '=',
                        'po.id'
                    )
                    ->where('gri.id', $line['goods_receipt_item_id'])
                    ->select(
                        'gri.id',
                        'gri.faulty_qty',
                        'po.vendor_id'
                    )
                    ->lockForUpdate()
                    ->first();

                if (!$grnItem) {
                    throw ValidationException::withMessages([
                        'items' => 'The selected faulty GRN item could not be found.'
                    ]);
                }

                if ((int) $grnItem->vendor_id !== (int) $validated['vendor_id']) {
                    throw ValidationException::withMessages([
                        'items' => 'You can only send faulty items to their original supplier.'
                    ]);
                }

                $alreadySent = DB::table('repair_items')
                    ->where('goods_receipt_item_id', $grnItem->id)
                    ->sum('sent_qty');

                $available = (int) $grnItem->faulty_qty - (int) $alreadySent;

                if ((int) $line['sent_qty'] > $available) {
                    throw ValidationException::withMessages([
                        'items' => "Only {$available} faulty units remain available for dispatch."
                    ]);
                }

                DB::table('repair_items')->insert([
                    'repair_id' => $repairId,
                    'goods_receipt_item_id' => $grnItem->id,
                    'sent_qty' => $line['sent_qty'],
                    'remarks' => null,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }

            return $repairId;
        });

        return redirect()
            ->route('repairs.show', $repair)
            ->with('success', 'Repair dispatch created successfully.');
    }


    /*
    |--------------------------------------------------------------------------
    | Show Repair Details
    |--------------------------------------------------------------------------
    */

    public function show($id)
    {
        $repair = DB::table('repairs')
            ->join('vendors', 'repairs.vendor_id', '=', 'vendors.id')
            ->where('repairs.id', $id)
            ->select(
                'repairs.*',
                'vendors.name as vendor_name',
                'vendors.phone as vendor_phone',
                'vendors.factory_name'
            )
            ->first();

        abort_if(!$repair, 404);

        $items = DB::table('repair_items as ri')
            ->join(
                'goods_receipt_items as gri',
                'ri.goods_receipt_item_id',
                '=',
                'gri.id'
            )
            ->join(
                'goods_receipts as gr',
                'gri.goods_receipt_id',
                '=',
                'gr.id'
            )
            ->join(
                'purchase_order_items as poi',
                'gri.purchase_order_item_id',
                '=',
                'poi.id'
            )
            ->join('items as i', 'poi.item_id', '=', 'i.id')
            ->where('ri.repair_id', $id)
            ->select(
                'ri.id as repair_item_id',
                'ri.sent_qty',
                'gr.grn_no',
                'i.item_code',
                'i.description as item_description',
                'i.unit'
            )
            ->selectSub(function ($query) {
                $query->from('repair_returns')
                    ->selectRaw('COALESCE(SUM(repaired_qty + replaced_qty + rejected_qty), 0)')
                    ->whereColumn('repair_returns.repair_item_id', 'ri.id');
            }, 'total_returned')
            ->selectSub(function ($query) {
                $query->from('repair_returns')
                    ->selectRaw('COALESCE(SUM(repaired_qty), 0)')
                    ->whereColumn('repair_returns.repair_item_id', 'ri.id');
            }, 'repaired_qty')
            ->selectSub(function ($query) {
                $query->from('repair_returns')
                    ->selectRaw('COALESCE(SUM(replaced_qty), 0)')
                    ->whereColumn('repair_returns.repair_item_id', 'ri.id');
            }, 'replaced_qty')
            ->selectSub(function ($query) {
                $query->from('repair_returns')
                    ->selectRaw('COALESCE(SUM(rejected_qty), 0)')
                    ->whereColumn('repair_returns.repair_item_id', 'ri.id');
            }, 'rejected_qty')
            ->get();

        $returns = DB::table('repair_returns as rr')
            ->join('repair_items as ri', 'rr.repair_item_id', '=', 'ri.id')
            ->where('ri.repair_id', $id)
            ->orderByDesc('rr.return_date')
            ->select('rr.*', 'ri.sent_qty')
            ->get();

        return view('repairs.show', compact('repair', 'items', 'returns'));
    }


    /*
    |--------------------------------------------------------------------------
    | Receive Repaired / Replacement Items
    |--------------------------------------------------------------------------
    */

    public function receive($id)
    {
        $repairItem = DB::table('repair_items as ri')
            ->join('repairs as r', 'ri.repair_id', '=', 'r.id')
            ->join(
                'goods_receipt_items as gri',
                'ri.goods_receipt_item_id',
                '=',
                'gri.id'
            )
            ->join(
                'purchase_order_items as poi',
                'gri.purchase_order_item_id',
                '=',
                'poi.id'
            )
            ->join('items as i', 'poi.item_id', '=', 'i.id')
            ->where('ri.id', $id)
            ->select(
                'ri.*',
                'r.repair_no',
                'r.vendor_id',
                'i.item_code',
                'i.description as item_description',
                'i.unit'
            )
            ->first();

        abort_if(!$repairItem, 404);

        $returned = DB::table('repair_returns')
            ->where('repair_item_id', $id)
            ->sum(DB::raw('repaired_qty + replaced_qty + rejected_qty'));

        $remainingQty = (int) $repairItem->sent_qty - (int) $returned;

        abort_if($remainingQty <= 0, 403, 'This repair item has already been fully processed.');

        return view('repairs.receive', compact('repairItem', 'remainingQty'));
    }


    /*
    |--------------------------------------------------------------------------
    | Store Repair Return
    |--------------------------------------------------------------------------
    */

    public function storeReturn(Request $request, $id)
    {
        $validated = $request->validate([
            'return_date' => ['required', 'date'],
            'repaired_qty' => ['required', 'integer', 'min:0'],
            'replaced_qty' => ['required', 'integer', 'min:0'],
            'rejected_qty' => ['required', 'integer', 'min:0'],
            'remarks' => ['nullable', 'string'],
        ]);

        $totalReturned =
            (int) $validated['repaired_qty'] +
            (int) $validated['replaced_qty'] +
            (int) $validated['rejected_qty'];

        if ($totalReturned < 1) {
            throw ValidationException::withMessages([
                'repaired_qty' => 'Enter at least one returned, replaced or rejected unit.'
            ]);
        }

        DB::transaction(function () use ($validated, $id, $totalReturned) {

            $repairItem = DB::table('repair_items')
                ->where('id', $id)
                ->lockForUpdate()
                ->first();

            abort_if(!$repairItem, 404);

            $alreadyReturned = DB::table('repair_returns')
                ->where('repair_item_id', $id)
                ->sum(DB::raw('repaired_qty + replaced_qty + rejected_qty'));

            $remaining = (int) $repairItem->sent_qty - (int) $alreadyReturned;

            if ($totalReturned > $remaining) {
                throw ValidationException::withMessages([
                    'repaired_qty' => "Only {$remaining} units remain outstanding."
                ]);
            }

            $returnId = DB::table('repair_returns')->insertGetId([
                'repair_item_id' => $id,
                'return_date' => $validated['return_date'],
                'repaired_qty' => $validated['repaired_qty'],
                'replaced_qty' => $validated['replaced_qty'],
                'rejected_qty' => $validated['rejected_qty'],
                'remarks' => $validated['remarks'] ?? null,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            // Only repaired and replacement goods enter available inventory.
            $acceptedQty =
                (int) $validated['repaired_qty'] +
                (int) $validated['replaced_qty'];

            if ($acceptedQty > 0) {

                $grnItem = DB::table('goods_receipt_items')
                    ->where('id', $repairItem->goods_receipt_item_id)
                    ->first();

                $purchaseOrderItem = DB::table('purchase_order_items')
                    ->where('id', $grnItem->purchase_order_item_id)
                    ->first();

                DB::table('inventory_movements')->insert([
                    'item_id' => $purchaseOrderItem->item_id,
                    'movement_type' => 'IN',
                    'quantity' => $acceptedQty,
                    'reference_type' => 'repair_return',
                    'reference_id' => $returnId,
                    'movement_date' => $validated['return_date'],
                    'remarks' => 'Accepted repaired/replacement items from repair ' .
                        $repairItem->repair_id,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }

            // Recalculate the overall repair status.
            $repairItems = DB::table('repair_items')
                ->where('repair_id', $repairItem->repair_id)
                ->get();

            $allCompleted = true;
            $anyReturned = false;

            foreach ($repairItems as $item) {

                $itemReturned = DB::table('repair_returns')
                    ->where('repair_item_id', $item->id)
                    ->sum(DB::raw('repaired_qty + replaced_qty + rejected_qty'));

                if ($itemReturned > 0) {
                    $anyReturned = true;
                }

                if ((int) $itemReturned < (int) $item->sent_qty) {
                    $allCompleted = false;
                }
            }

            $status = $allCompleted
                ? 'Completed'
                : ($anyReturned ? 'Partial' : 'Pending');

            DB::table('repairs')
                ->where('id', $repairItem->repair_id)
                ->update([
                    'status' => $status,
                    'updated_at' => now(),
                ]);
        });

        return redirect()
            ->route('repairs.show', DB::table('repair_items')->where('id', $id)->value('repair_id'))
            ->with('success', 'Repair return recorded and inventory updated successfully.');
    }
}
