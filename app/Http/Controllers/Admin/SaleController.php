<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\Sale;
use App\Models\SaleItem;
use App\Models\StockMovement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class SaleController extends Controller
{
    public function index(Request $request)
    {
        $query = Sale::with(['customer', 'user', 'items.variant.product', 'creator']);

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('invoice_no', 'like', "%{$search}%")
                  ->orWhereHas('customer', function ($cq) use ($search) {
                      $cq->where('customer_name', 'like', "%{$search}%")
                         ->orWhere('phone', 'like', "%{$search}%");
                  });
            });
        }

        if ($request->filled('sale_type')) {
            $query->where('sale_type', $request->sale_type);
        }

        if ($request->filled('order_status')) {
            $query->where('order_status', $request->order_status);
        }

        if ($request->filled('payment_status')) {
            $query->where('payment_status', $request->payment_status);
        }

        if ($request->filled('from_date')) {
            $query->whereDate('sale_date', '>=', $request->from_date);
        }

        if ($request->filled('to_date')) {
            $query->whereDate('sale_date', '<=', $request->to_date);
        }

        $sales = $query->latest()->paginate(15)->withQueryString();
        return view('admin.sales.index', compact('sales'));
    }

    public function pos()
    {
        $products = Product::with(['variants' => function ($q) {
            $q->where('quantity', '>', 0);
        }, 'category'])->where('status', 1)->get();

        $customers = Customer::orderBy('customer_name')->get();
        $autoInvoiceNo = 'INV-' . date('Ym') . '-' . str_pad((Sale::count() + 1), 4, '0', STR_PAD_LEFT);

        return view('admin.sales.pos', compact('products', 'customers', 'autoInvoiceNo'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'invoice_no' => 'required|string|max:50|unique:sales,invoice_no',
            'customer_id' => 'nullable|exists:customers,id',
            'sale_date' => 'required|date',
            'payment_method' => 'required|in:cash,card,upi,online,cod',
            'payment_status' => 'required|in:paid,pending,failed',
            'discount' => 'nullable|numeric|min:0',
            'notes' => 'nullable|string',
            'items' => 'required|array|min:1',
            'items.*.variant_id' => 'required|exists:product_variants,id',
            'items.*.quantity' => 'required|integer|min:1',
            'items.*.unit_price' => 'required|numeric|min:0',
        ]);

        DB::beginTransaction();
        try {
            $totalAmount = 0;
            foreach ($validated['items'] as $item) {
                // Check stock availability
                $variant = ProductVariant::findOrFail($item['variant_id']);
                if ($variant->quantity < $item['quantity']) {
                    throw new \Exception("Insufficient stock for {$variant->product->product_name} (Size: {$variant->size}, Color: {$variant->color}). Available: {$variant->quantity}");
                }
                $totalAmount += ($item['quantity'] * $item['unit_price']);
            }

            $discount = floatval($validated['discount'] ?? 0);
            $finalAmount = max(0, $totalAmount - $discount);

            $sale = Sale::create([
                'invoice_no' => strtoupper($validated['invoice_no']),
                'customer_id' => $validated['customer_id'] ?? null,
                'user_id' => null,
                'sale_type' => 'pos',
                'sale_date' => $validated['sale_date'],
                'total_amount' => $totalAmount,
                'discount' => $discount,
                'final_amount' => $finalAmount,
                'payment_method' => $validated['payment_method'],
                'payment_status' => $validated['payment_status'],
                'order_status' => 'completed',
                'notes' => $validated['notes'] ?? 'In-store POS counter sale',
                'created_by' => Auth::id(),
            ]);

            foreach ($validated['items'] as $item) {
                $subtotal = $item['quantity'] * $item['unit_price'];
                SaleItem::create([
                    'sale_id' => $sale->id,
                    'variant_id' => $item['variant_id'],
                    'quantity' => $item['quantity'],
                    'unit_price' => $item['unit_price'],
                    'subtotal' => $subtotal,
                ]);

                // Decrement stock
                $variant = ProductVariant::findOrFail($item['variant_id']);
                $variant->decrement('quantity', $item['quantity']);

                // Record stock movement
                StockMovement::create([
                    'variant_id' => $variant->id,
                    'movement_type' => 'sale',
                    'reference_id' => $sale->id,
                    'quantity' => -$item['quantity'],
                    'balance_after' => $variant->quantity,
                    'remarks' => 'POS Sale Invoice #' . $sale->invoice_no,
                ]);
            }

            DB::commit();
            return redirect()->route('admin.sales.show', $sale->id)->with('success', 'Sale created and invoice generated successfully!');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withInput()->with('error', $e->getMessage());
        }
    }

    public function show(Sale $sale)
    {
        $sale->load(['customer', 'user', 'items.variant.product', 'creator']);
        return view('admin.sales.show', compact('sale'));
    }

    public function updateStatus(Request $request, Sale $sale)
    {
        $validated = $request->validate([
            'order_status' => 'nullable|in:completed,pending,processing,shipped,delivered,cancelled',
            'payment_status' => 'nullable|in:paid,pending,failed',
        ]);

        $sale->update(array_filter($validated));
        return back()->with('success', 'Sale status updated successfully!');
    }
}
