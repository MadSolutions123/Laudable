<?php

namespace App\Http\Controllers;

use App\Models\Item;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ItemController extends Controller
{
    public function index(Request $request)
    {
        $query = Item::query();

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('item_code', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%")
                  ->orWhere('category', 'like', "%{$search}%");
            });
        }

        $items = $query
            ->orderBy('category')
            ->orderBy('item_code')
            ->paginate(25)
            ->withQueryString();

        return view('items.index', compact('items'));
    }

    public function create()
    {
        return view('items.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'category' => 'required|string|max:255',
            'item_code' => 'required|string|max:100|unique:items,item_code',
            'description' => 'required|string|max:255',
            'unit' => 'required|string|max:50',
        ]);

        $validated['active'] = true;

        Item::create($validated);

        return redirect()
            ->route('items.index')
            ->with('success', 'Item created successfully.');
    }

    public function edit(Item $item)
    {
        return view('items.edit', compact('item'));
    }

    public function update(Request $request, Item $item)
    {
        $validated = $request->validate([
            'category' => 'required|string|max:255',

            'item_code' => [
                'required',
                'string',
                'max:100',
                Rule::unique('items', 'item_code')->ignore($item->id),
            ],

            'description' => 'required|string|max:255',
            'unit' => 'required|string|max:50',
        ]);

        $validated['active'] = $request->boolean('active');

        $item->update($validated);

        return redirect()
            ->route('items.index')
            ->with('success', 'Item updated successfully.');
    }

    public function destroy(Item $item)
    {
        $item->delete();

        return redirect()
            ->route('items.index')
            ->with('success', 'Item deleted successfully.');
    }
}
