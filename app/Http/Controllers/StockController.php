<?php

namespace App\Http\Controllers;

use App\Models\Stock;
use App\Models\Product;
use App\Models\Supplier;
use Illuminate\Http\Request;

class StockController extends Controller
{
    public function index()
    {
        $stocks = Stock::with(['product', 'supplier'])
            ->latest()
            ->paginate(10);

        return view('Stock', compact('stocks'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'product_id'  => 'required|exists:products,id',
            'supplier_id' => 'nullable|exists:suppliers,id',
            'quantity'    => 'required|integer|min:1',
            'unit'        => 'nullable|string|max:50',
            'notes'       => 'nullable|string',
            'stocked_at'  => 'nullable|date',
        ]);

        Stock::create($validated);

        return redirect()->route('stocks.index')
            ->with('success', 'Stock entry added successfully.');
    }

    public function update(Request $request, Stock $stock)
    {
        $validated = $request->validate([
            'product_id'  => 'required|exists:products,id',
            'supplier_id' => 'nullable|exists:suppliers,id',
            'quantity'    => 'required|integer|min:1',
            'unit'        => 'nullable|string|max:50',
            'notes'       => 'nullable|string',
            'stocked_at'  => 'nullable|date',
        ]);

        $stock->update($validated);

        return redirect()->route('stocks.index')
            ->with('success', 'Stock entry updated successfully.');
    }

    public function destroy(Stock $stock)
    {
        $stock->delete();

        return redirect()->route('stocks.index')
            ->with('success', 'Stock entry deleted successfully.');
    }
}