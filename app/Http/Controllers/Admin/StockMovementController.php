<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ProductVariant;
use App\Models\StockMovement;
use Illuminate\Http\Request;

class StockMovementController extends Controller
{
    public function index(Request $request)
    {
        $query = StockMovement::with('variant.product');

        if ($request->filled('movement_type')) {
            $query->where('movement_type', $request->movement_type);
        }

        if ($request->filled('variant_id')) {
            $query->where('variant_id', $request->variant_id);
        }

        $movements = $query->latest()->paginate(20)->withQueryString();
        $variants = ProductVariant::with('product')->get();

        return view('admin.stock_movements.index', compact('movements', 'variants'));
    }

    public function adjust(Request $request)
    {
        $validated = $request->validate([
            'variant_id' => 'required|exists:product_variants,id',
            'quantity' => 'required|integer',
            'remarks' => 'required|string|max:255',
        ]);

        $variant = ProductVariant::findOrFail($validated['variant_id']);
        $newQty = $variant->quantity + $validated['quantity'];

        if ($newQty < 0) {
            return back()->with('error', 'Adjustment would result in negative stock balance.');
        }

        $variant->quantity = $newQty;
        $variant->save();

        StockMovement::create([
            'variant_id' => $variant->id,
            'movement_type' => 'adjustment',
            'quantity' => $validated['quantity'],
            'balance_after' => $newQty,
            'remarks' => $validated['remarks'],
        ]);

        return back()->with('success', 'Stock adjusted successfully!');
    }
}
