<?php

namespace App\Http\Controllers;

use App\Models\Inventory;
use Illuminate\Http\Request;

class InventoryController extends Controller
{
    public function index()
    {
        $inventory = Inventory::orderBy('item_name')->paginate(15);
        $lowStockItems = Inventory::whereRaw('stock_quantity <= reorder_level')->get();
        return view('inventory.index', compact('inventory', 'lowStockItems'));
    }

    public function create()
    {
        return view('inventory.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'item_name' => 'required|string|max:255|unique:inventories,item_name',
            'stock_quantity' => 'required|integer|min:0',
            'unit' => 'required|string|max:50',
            'reorder_level' => 'required|integer|min:0',
        ]);

        Inventory::create($validated);

        return redirect()->route('inventory.index')
            ->with('success', 'Inventory item added successfully.');
    }

    public function show(Inventory $inventory)
    {
        $inventory->load(['appointments' => function($query) {
            $query->with('patient')->orderBy('created_at', 'desc')->limit(10);
        }]);
        return view('inventory.show', compact('inventory'));
    }

    public function edit(Inventory $inventory)
    {
        return view('inventory.edit', compact('inventory'));
    }

    public function update(Request $request, Inventory $inventory)
    {
        $validated = $request->validate([
            'item_name' => 'required|string|max:255|unique:inventories,item_name,' . $inventory->id,
            'stock_quantity' => 'required|integer|min:0',
            'unit' => 'required|string|max:50',
            'reorder_level' => 'required|integer|min:0',
        ]);

        $inventory->update($validated);

        return redirect()->route('inventory.index')
            ->with('success', 'Inventory item updated successfully.');
    }

    public function destroy(Inventory $inventory)
    {
        if ($inventory->appointments()->count() > 0) {
            return redirect()->route('inventory.index')
                ->with('error', 'Cannot delete inventory item used in appointments.');
        }
        
        $inventory->delete();
        return redirect()->route('inventory.index')
            ->with('success', 'Inventory item deleted successfully.');
    }

    public function restock(Request $request, Inventory $inventory)
    {
        $validated = $request->validate([
            'quantity' => 'required|integer|min:1',
        ]);

        $inventory->increment('stock_quantity', $validated['quantity']);

        return redirect()->route('inventory.index')
            ->with('success', "Added {$validated['quantity']} {$inventory->unit}(s) to {$inventory->item_name}.");
    }
}