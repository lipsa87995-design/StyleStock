<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use App\Models\ProductVariant;
use App\Models\Sale;
use App\Models\SaleItem;
use App\Models\StockMovement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class CheckoutController extends Controller
{
    public function index()
    {
        $cart = session()->get('cart', []);
        if (empty($cart)) {
            return redirect()->route('client.shop.index')->with('info', 'Your shopping bag is empty. Please select products to purchase.');
        }

        $subtotal = 0;
        foreach ($cart as $item) {
            $subtotal += ($item['price'] * $item['quantity']);
        }

        $shipping = ($subtotal > 999) ? 0 : 99;
        $grandTotal = $subtotal + $shipping;

        $user = Auth::user();

        return view('client.checkout.index', compact('cart', 'subtotal', 'shipping', 'grandTotal', 'user'));
    }

    public function process(Request $request)
    {
        $cart = session()->get('cart', []);
        if (empty($cart)) {
            return redirect()->route('client.shop.index')->with('error', 'Your shopping bag is empty.');
        }

        $validated = $request->validate([
            'customer_name' => 'required|string|max:150',
            'phone' => 'required|string|max:20',
            'email' => 'required|email|max:100',
            'address' => 'required|string|max:255',
            'city' => 'required|string|max:50',
            'state' => 'required|string|max:50',
            'payment_method' => 'required|in:cod,upi,online,card',
            'notes' => 'nullable|string|max:500',
        ]);

        DB::beginTransaction();
        try {
            $subtotal = 0;
            foreach ($cart as $item) {
                $variant = ProductVariant::findOrFail($item['variant_id']);
                if ($variant->quantity < $item['quantity']) {
                    throw new \Exception("Item '{$variant->product->product_name}' ({$variant->size} / {$variant->color}) is out of stock or requested quantity exceeds available stock ({$variant->quantity}).");
                }
                $subtotal += ($item['price'] * $item['quantity']);
            }

            $shipping = ($subtotal > 999) ? 0 : 99;
            $grandTotal = $subtotal + $shipping;

            // Find or create customer
            $user = Auth::user();
            $customer = null;
            if ($user) {
                $customer = Customer::firstOrCreate(
                    ['user_id' => $user->id],
                    [
                        'customer_name' => $validated['customer_name'],
                        'phone' => $validated['phone'],
                        'email' => $validated['email'],
                        'address' => $validated['address'],
                        'city' => $validated['city'],
                        'state' => $validated['state'],
                    ]
                );
            } else {
                $customer = Customer::create([
                    'customer_name' => $validated['customer_name'],
                    'phone' => $validated['phone'],
                    'email' => $validated['email'],
                    'address' => $validated['address'],
                    'city' => $validated['city'],
                    'state' => $validated['state'],
                ]);
            }

            $invoiceNo = 'INV-ONL-' . date('Ym') . '-' . str_pad((Sale::count() + 1), 4, '0', STR_PAD_LEFT);
            $paymentStatus = in_array($validated['payment_method'], ['upi', 'online', 'card']) ? 'paid' : 'pending';

            $sale = Sale::create([
                'invoice_no' => $invoiceNo,
                'customer_id' => $customer->id,
                'user_id' => $user ? $user->id : null,
                'sale_type' => 'online',
                'sale_date' => now()->toDateString(),
                'total_amount' => $subtotal,
                'discount' => 0,
                'tax_amount' => 0,
                'final_amount' => $grandTotal,
                'payment_method' => $validated['payment_method'],
                'payment_status' => $paymentStatus,
                'order_status' => 'processing',
                'shipping_address' => "{$validated['address']}, {$validated['city']}, {$validated['state']} (Phone: {$validated['phone']})",
                'notes' => $validated['notes'] ?? 'Online storefront order',
                'created_by' => null,
            ]);

            foreach ($cart as $item) {
                SaleItem::create([
                    'sale_id' => $sale->id,
                    'variant_id' => $item['variant_id'],
                    'quantity' => $item['quantity'],
                    'unit_price' => $item['price'],
                    'subtotal' => $item['price'] * $item['quantity'],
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
                    'remarks' => 'Online customer order #' . $sale->invoice_no,
                ]);
            }

            DB::commit();

            // Clear cart
            session()->forget('cart');

            return redirect()->route('client.order_success', $sale->invoice_no);
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withInput()->with('error', 'Checkout failed: ' . $e->getMessage());
        }
    }

    public function orderSuccess($invoice_no)
    {
        $sale = Sale::with(['customer', 'items.variant.product'])
            ->where('invoice_no', $invoice_no)
            ->firstOrFail();

        return view('client.checkout.success', compact('sale'));
    }
}
