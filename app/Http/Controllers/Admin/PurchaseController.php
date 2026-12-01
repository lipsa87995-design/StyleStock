<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ProductVariant;
use App\Models\Purchase;
use App\Models\PurchaseItem;
use App\Models\StockMovement;
use App\Models\Supplier;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PurchaseController extends Controller
{
    public function index()
    {
        $purchases = Purchase::with(['supplier', 'items.variant.product', 'user'])->latest()->paginate(15);
        return view('admin.purchases.index', compact('purchases'));
    }

    public function create()
    {
        $suppliers = Supplier::where('status', 1)->get();
        $variants = ProductVariant::with('product')->get();
        $autoPurchaseNo = 'PUR-' . date('Ym') . '-' . str_pad((Purchase::count() + 1), 4, '0', STR_PAD_LEFT);
        return view('admin.purchases.create', compact('suppliers', 'variants', 'autoPurchaseNo'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'purchase_no' => 'required|string|max:50|unique:purchases,purchase_no',
            'supplier_id' => 'required|exists:suppliers,id',
            'purchase_date' => 'required|date',
            'payment_status' => 'required|in:pending,paid,partial',
            'notes' => 'nullable|string',
            'items' => 'required|array|min:1',
            'items.*.variant_id' => 'required|exists:product_variants,id',
            'items.*.quantity' => 'required|integer|min:1',
            'items.*.unit_cost' => 'required|numeric|min:0',
        ]);

        DB::beginTransaction();
        try {
            $totalAmount = 0;
            foreach ($validated['items'] as $item) {
                $totalAmount += ($item['quantity'] * $item['unit_cost']);
            }

            $purchase = Purchase::create([
                'purchase_no' => strtoupper($validated['purchase_no']),
                'supplier_id' => $validated['supplier_id'],
                'purchase_date' => $validated['purchase_date'],
                'total_amount' => $totalAmount,
                'payment_status' => $validated['payment_status'],
                'notes' => $validated['notes'] ?? null,
                'created_by' => Auth::id(),
            ]);

            foreach ($validated['items'] as $item) {
                $subtotal = $item['quantity'] * $item['unit_cost'];
                PurchaseItem::create([
                    'purchase_id' => $purchase->id,
                    'variant_id' => $item['variant_id'],
                    'quantity' => $item['quantity'],
                    'unit_cost' => $item['unit_cost'],
                    'subtotal' => $subtotal,
                ]);

                // Automatic stock increment
                $variant = ProductVariant::findOrFail($item['variant_id']);
                $variant->increment('quantity', $item['quantity']);

                // Record stock movement
                StockMovement::create([
                    'variant_id' => $variant->id,
                    'movement_type' => 'purchase',
                    'reference_id' => $purchase->id,
                    'quantity' => $item['quantity'],
                    'balance_after' => $variant->quantity,
                    'remarks' => 'Purchase stock-in #' . $purchase->purchase_no,
                ]);
            }

            DB::commit();
            return redirect()->route('admin.purchases.show', $purchase->id)->with('success', 'Purchase order created and stock updated automatically!');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withInput()->with('error', 'Error creating purchase order: ' . $e->getMessage());
        }
    }

    public function show(Purchase $purchase)
    {
        $purchase->load(['supplier', 'items.variant.product', 'user']);
        return view('admin.purchases.show', compact('purchase'));
    }
}
