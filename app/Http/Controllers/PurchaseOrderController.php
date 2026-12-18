<?php

namespace App\Http\Controllers;

use App\Models\PurchaseOrder;
use App\Models\Item;
use App\Models\Vendor;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class PurchaseOrderController extends Controller
{
    public function index()
    {
        $orders = PurchaseOrder::with('vendor')->latest()->paginate(20);

        return view('purchase-orders.index', compact('orders'));
    }

    public function create()
    {
        $vendors = Vendor::orderBy('name')->get();
        $items = Item::where('active', true)
            ->orderBy('category')
            ->orderBy('item_code')
            ->get();

        return view('purchase-orders.create', compact('vendors', 'items'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'po_no' => 'required|string|max:100|unique:purchase_orders,po_no',
            'vendor_id' => 'required|exists:vendors,id',
            'order_date' => 'required|date',
            'expected_delivery_date' => 'nullable|date|after_or_equal:order_date',
            'notes' => 'nullable|string',
            'items' => 'required|array|min:1',
            // Deliberately no "distinct": repeated item codes are allowed.
            'items.*.item_id' => 'required|exists:items,id',
            'items.*.description' => 'required|string|max:2000',
            'items.*.quantity' => 'required|integer|min:1',
            'items.*.rate' => 'required|numeric|min:0',
            'items.*.image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
        ]);

        $storedImages = [];

        try {
            DB::transaction(function () use ($request, $validated, &$storedImages) {
                $order = PurchaseOrder::create([
                    'order_no' => 'TEMP-' . (string) \Illuminate\Support\Str::uuid(),
                    'po_no' => $validated['po_no'],
                    'vendor_id' => $validated['vendor_id'],
                    'order_date' => $validated['order_date'],
                    'expected_delivery_date' => $validated['expected_delivery_date'] ?? null,
                    'status' => 'Open',
                    'notes' => $validated['notes'] ?? null,
                ]);

                $order->update([
                    'order_no' => 'ORD-' . str_pad((string) $order->id, 6, '0', STR_PAD_LEFT),
                ]);

                foreach ($validated['items'] as $index => $row) {
                    $quantity = (int) $row['quantity'];
                    $rate = round((float) $row['rate'], 2);
                    $imagePath = null;

                    if ($request->hasFile("items.$index.image")) {
                        $imagePath = $request->file("items.$index.image")
                            ->store('purchase-order-items', 'public');
                        $storedImages[] = $imagePath;
                    }

                    $order->items()->create([
                        'item_id' => $row['item_id'],
                        'description' => $row['description'],
                        'quantity' => $quantity,
                        'rate' => $rate,
                        'amount' => round($quantity * $rate, 2),
                        'image_path' => $imagePath,
                    ]);
                }
            });
        } catch (\Throwable $exception) {
            foreach ($storedImages as $path) {
                Storage::disk('public')->delete($path);
            }
            throw $exception;
        }

        return redirect()
            ->route('purchase-orders.index')
            ->with('success', 'Purchase Order created successfully.');
    }

    public function show(PurchaseOrder $purchaseOrder)
    {
        $purchaseOrder->load('vendor', 'items.item');

        return view('purchase-orders.show', compact('purchaseOrder'));
    }

    public function downloadPdf(PurchaseOrder $purchaseOrder)
    {
        $purchaseOrder->load('vendor', 'items.item');

        $pdf = Pdf::loadView(
            'purchase-orders.pdf',
            compact('purchaseOrder')
        )->setPaper('a4', 'portrait');

        return $pdf->download('Purchase-Order-' . $purchaseOrder->po_no . '.pdf');
    }

    public function edit(PurchaseOrder $purchaseOrder)
    {
        abort(403, 'PO editing will be added with receiving safeguards.');
    }

    public function update(Request $request, PurchaseOrder $purchaseOrder)
    {
        abort(403, 'PO editing is not available yet.');
    }

    public function destroy(PurchaseOrder $purchaseOrder)
    {
        abort(403, 'PO deletion is not available yet.');
    }
}
