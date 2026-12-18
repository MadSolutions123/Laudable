<?php

namespace App\Http\Controllers;

use App\Models\Vendor;
use App\Models\Item;
use App\Models\PurchaseOrder;
use App\Models\GoodsReceipt;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        // Master data
        $vendorCount = Vendor::count();
        $itemCount = Item::count();

        // Purchase Orders
        $poCount = PurchaseOrder::count();
        $openPOs = PurchaseOrder::where('status', 'Open')->count();
        $partialPOs = PurchaseOrder::where('status', 'Partial')->count();
        $completedPOs = PurchaseOrder::where('status', 'Completed')->count();
        $cancelledPOs = PurchaseOrder::where('status', 'Cancelled')->count();

        // Goods Receiving
        $grnCount = GoodsReceipt::count();

        $receivingTotals = DB::table('goods_receipt_items')
            ->selectRaw('
                COALESCE(SUM(received_qty), 0) as received,
                COALESCE(SUM(accepted_qty), 0) as accepted,
                COALESCE(SUM(faulty_qty), 0) as faulty
            ')
            ->first();

        // Inventory balances calculated from ledger
        $stockBalances = DB::table('inventory_movements')
            ->select('item_id')
            ->selectRaw("
                SUM(
                    CASE
                        WHEN movement_type IN ('IN', 'RETURN_IN')
                            THEN quantity
                        WHEN movement_type = 'OUT'
                            THEN -quantity
                        ELSE 0
                    END
                ) AS balance
            ")
            ->groupBy('item_id');

        $inventory = DB::table('items')
            ->leftJoinSub($stockBalances, 'stock', function ($join) {
                $join->on('items.id', '=', 'stock.item_id');
            })
            ->select(
                'items.id',
                'items.category',
                'items.item_code',
                'items.description'
            )
            ->selectRaw('COALESCE(stock.balance, 0) AS stock_available')
            ->get();

        $totalStock = $inventory->sum('stock_available');

        $lowStockItems = $inventory
            ->filter(function ($item) {
                return $item->stock_available >= 0
                    && $item->stock_available <= 10;
            })
            ->sortBy('stock_available')
            ->take(6);

        // Recent activity
        $recentPOs = PurchaseOrder::with('vendor')
            ->latest()
            ->take(6)
            ->get();

        $recentGRNs = GoodsReceipt::with([
                'purchaseOrder.vendor',
                'items'
            ])
            ->latest()
            ->take(6)
            ->get();

        return view('dashboard', compact(
            'vendorCount',
            'itemCount',
            'poCount',
            'openPOs',
            'partialPOs',
            'completedPOs',
            'cancelledPOs',
            'grnCount',
            'receivingTotals',
            'totalStock',
            'lowStockItems',
            'recentPOs',
            'recentGRNs'
        ));
    }
}
