<?php

namespace App\Http\Controllers;

use App\Models\GoodsReceipt;
use App\Models\PurchaseOrder;
use App\Models\InventoryMovement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class GoodsReceiptController extends Controller
{
   public function index()
{
    $receipts = GoodsReceipt::with([
        'purchaseOrder.vendor',
        'items'
    ])->latest()->paginate(20);

    return view('goods-receipts.index', compact('receipts'));
}

    public function create(Request $request)
    { 
if (!$request->filled('purchase_order_id') && old('purchase_order_id')) {
    return redirect()->route('goods-receipts.create', [
        'purchase_order_id' => old('purchase_order_id')
    ])->withInput();
}
        $orders = PurchaseOrder::with('vendor')
            ->whereIn('status', ['Open', 'Partial'])
            ->orderByDesc('id')
            ->get();

        $selectedOrder = null;

        if ($request->filled('purchase_order_id')) {
            $selectedOrder = PurchaseOrder::with([
                'vendor',
                'items.item',
                'items.goodsReceiptItems',
            ])
            ->whereIn('status', ['Open', 'Partial'])
            ->findOrFail($request->purchase_order_id);
        }

        return view('goods-receipts.create', compact(
            'orders',
            'selectedOrder'
        ));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'purchase_order_id' => [
                'required',
                'exists:purchase_orders,id'
            ],
            'receipt_date' => 'required|date',
            'delivery_challan_no' => 'nullable|string|max:100',
            'received_by' => 'nullable|string|max:150',
            'remarks' => 'nullable|string',

            'items' => 'required|array|min:1',

            'items.*.purchase_order_item_id' => [
                'required',
                'integer',
                'distinct',
                'exists:purchase_order_items,id'
            ],

            'items.*.received_qty' => [
                'required',
                'integer',
                'min:0'
            ],

            'items.*.accepted_qty' => [
                'required',
                'integer',
                'min:0'
            ],

            'items.*.faulty_qty' => [
                'required',
                'integer',
                'min:0'
            ],

            'items.*.remarks' => 'nullable|string|max:2000',
        ]);

        DB::transaction(function () use ($validated) {

            // Lock the PO to serialize receiving transactions.
            $order = PurchaseOrder::whereKey(
                $validated['purchase_order_id']
            )->lockForUpdate()->firstOrFail();

            if (!in_array($order->status, ['Open', 'Partial'])) {
                throw ValidationException::withMessages([
                    'purchase_order_id' =>
                        'This Purchase Order cannot receive more goods.'
                ]);
            }

            $poItems = $order->items()
                ->with('goodsReceiptItems')
                ->get()
                ->keyBy('id');

            $receiptRows = [];

            foreach ($validated['items'] as $row) {

                $poItemId = (int) $row['purchase_order_item_id'];

                if (!$poItems->has($poItemId)) {
                    throw ValidationException::withMessages([
                        'items' =>
                            'One or more items do not belong to the selected PO.'
                    ]);
                }

                $poItem = $poItems->get($poItemId);

                $previouslyReceived = $poItem
                    ->goodsReceiptItems
                    ->sum('received_qty');

                $outstanding = $poItem->quantity
                    - $previouslyReceived;

                $received = (int) $row['received_qty'];
                $accepted = (int) $row['accepted_qty'];
                $faulty = (int) $row['faulty_qty'];

                if ($received > $outstanding) {
                    throw ValidationException::withMessages([
                        'items' =>
                            'Received quantity exceeds outstanding quantity.'
                    ]);
                }

                if ($received !== ($accepted + $faulty)) {
                    throw ValidationException::withMessages([
                        'items' =>
                            'Received quantity must equal Accepted + Faulty.'
                    ]);
                }

                if ($received > 0) {
                    $receiptRows[] = [
                        'purchase_order_item_id' => $poItemId,
                        'received_qty' => $received,
                        'accepted_qty' => $accepted,
                        'faulty_qty' => $faulty,
                        'remarks' => $row['remarks'] ?? null,
                    ];
                }
            }

            if (empty($receiptRows)) {
                throw ValidationException::withMessages([
                    'items' =>
                        'Enter a received quantity for at least one item.'
                ]);
            }

            // Create GRN using temporary unique number.
            $receipt = GoodsReceipt::create([
                'grn_no' => 'TEMP-' . (string) \Illuminate\Support\Str::uuid(),
                'purchase_order_id' => $order->id,
                'receipt_date' => $validated['receipt_date'],
                'delivery_challan_no' =>
                    $validated['delivery_challan_no'] ?? null,
                'received_by' =>
                    $validated['received_by'] ?? null,
                'remarks' => $validated['remarks'] ?? null,
            ]);

            $receipt->update([
                'grn_no' => 'GRN-' . str_pad(
                    (string) $receipt->id,
                    6,
                    '0',
                    STR_PAD_LEFT
                )
            ]);

       
foreach ($receiptRows as $row) {

    $receiptItem = $receipt->items()->create($row);

    if ($receiptItem->accepted_qty > 0) {

        $poItem = $poItems->get(
            $receiptItem->purchase_order_item_id
        );

        InventoryMovement::create([
            'item_id' => $poItem->item_id,
            'movement_type' => 'IN',
            'quantity' => $receiptItem->accepted_qty,
            'reference_type' => 'GRN',
            'reference_id' => $receiptItem->id,
            'movement_date' => $receipt->receipt_date,
            'remarks' => 'Accepted goods from ' . $receipt->grn_no,
        ]);
    }
}


            // Recalculate PO status using all receipts.
            $totalOrdered = $order->items()->sum('quantity');

            $totalReceived = DB::table('goods_receipt_items')
                ->join(
                    'purchase_order_items',
                    'goods_receipt_items.purchase_order_item_id',
                    '=',
                    'purchase_order_items.id'
                )
                ->where(
                    'purchase_order_items.purchase_order_id',
                    $order->id
                )
                ->sum('goods_receipt_items.received_qty');

            if ($totalReceived >= $totalOrdered) {
                $order->update(['status' => 'Completed']);
            } elseif ($totalReceived > 0) {
                $order->update(['status' => 'Partial']);
            } else {
                $order->update(['status' => 'Open']);
            }

        }, 3);

        return redirect()
            ->route('goods-receipts.index')
            ->with('success', 'Goods Receipt saved successfully.');
    }

    public function show(GoodsReceipt $goodsReceipt)
    {
        $goodsReceipt->load([
            'purchaseOrder.vendor',
            'items.purchaseOrderItem.item',
        ]);

        return view(
            'goods-receipts.show',
            compact('goodsReceipt')
        );
    }
}
