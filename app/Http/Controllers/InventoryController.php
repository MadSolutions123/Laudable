<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\InventoryMovement;
use Illuminate\Http\Request;

class InventoryController extends Controller
{
    public function index(Request $request)
    {
        $search = trim((string) $request->input('search', ''));

        $items = Item::query()
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('item_code', 'like', "%{$search}%")
                      ->orWhere('description', 'like', "%{$search}%")
                      ->orWhere('category', 'like', "%{$search}%");
                });
            })
            ->withSum([
                'inventoryMovements as total_in' => function ($query) {
                    $query->whereIn('movement_type', [
                        'IN',
                        'RETURN_IN'
                    ]);
                }
            ], 'quantity')
            ->withSum([
                'inventoryMovements as total_out' => function ($query) {
                    $query->where('movement_type', 'OUT');
                }
            ], 'quantity')
            ->orderBy('category')
            ->orderBy('item_code')
            ->paginate(25)
            ->withQueryString();

        return view('inventory.index', compact('items', 'search'));
    }

    public function history(Item $item)
    {
        $movements = InventoryMovement::where('item_id', $item->id)
            ->orderByDesc('movement_date')
            ->orderByDesc('id')
            ->paginate(30);

        return view('inventory.history', compact('item', 'movements'));
    }
}
