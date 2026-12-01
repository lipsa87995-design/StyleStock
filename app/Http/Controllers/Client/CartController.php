<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\ProductVariant;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index()
    {
        $cart = session()->get('cart', []);
        $subtotal = 0;

        foreach ($cart as $item) {
            $subtotal += ($item['price'] * $item['quantity']);
        }

        $shipping = ($subtotal > 999 || $subtotal == 0) ? 0 : 99; // Free shipping above 999
        $grandTotal = $subtotal + $shipping;

        return view('client.cart.index', compact('cart', 'subtotal', 'shipping', 'grandTotal'));
    }

    public function add(Request $request)
    {
        $validated = $request->validate([
            'variant_id' => 'required|exists:product_variants,id',
            'quantity' => 'nullable|integer|min:1',
        ]);

        $quantity = $validated['quantity'] ?? 1;
        $variant = ProductVariant::with('product')->findOrFail($validated['variant_id']);

        if ($variant->quantity < $quantity) {
            return back()->with('error', "Sorry! Only {$variant->quantity} units available in stock for {$variant->size} - {$variant->color}.");
        }

        $cart = session()->get('cart', []);

        if (isset($cart[$variant->id])) {
            $newQty = $cart[$variant->id]['quantity'] + $quantity;
            if ($newQty > $variant->quantity) {
                return back()->with('error', "You cannot add more than {$variant->quantity} units of this item.");
            }
            $cart[$variant->id]['quantity'] = $newQty;
        } else {
            $cart[$variant->id] = [
                'variant_id' => $variant->id,
                'product_id' => $variant->product->id,
                'name' => $variant->product->product_name,
                'slug' => $variant->product->slug,
                'image' => $variant->product->image_url,
                'size' => $variant->size,
                'color' => $variant->color,
                'price' => $variant->product->active_price,
                'quantity' => $quantity,
                'max_stock' => $variant->quantity,
            ];
        }

        session()->put('cart', $cart);

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Item added to your shopping bag!',
                'cartCount' => array_sum(array_column($cart, 'quantity')),
            ]);
        }

        return redirect()->route('client.cart.index')->with('success', 'Item added to your shopping bag!');
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'variant_id' => 'required|exists:product_variants,id',
            'quantity' => 'required|integer|min:1',
        ]);

        $variant = ProductVariant::findOrFail($validated['variant_id']);
        $cart = session()->get('cart', []);

        if (isset($cart[$variant->id])) {
            if ($validated['quantity'] > $variant->quantity) {
                return back()->with('error', "Only {$variant->quantity} units are available.");
            }
            $cart[$variant->id]['quantity'] = $validated['quantity'];
            session()->put('cart', $cart);
        }

        return redirect()->route('client.cart.index')->with('success', 'Cart updated successfully!');
    }

    public function remove($variantId)
    {
        $cart = session()->get('cart', []);

        if (isset($cart[$variantId])) {
            unset($cart[$variantId]);
            session()->put('cart', $cart);
        }

        return redirect()->route('client.cart.index')->with('success', 'Item removed from shopping bag.');
    }

    public function clear()
    {
        session()->forget('cart');
        return redirect()->route('client.cart.index')->with('info', 'Shopping bag has been cleared.');
    }
}
