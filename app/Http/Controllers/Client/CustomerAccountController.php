<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use App\Models\Product;
use App\Models\Sale;
use App\Models\Wishlist;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class CustomerAccountController extends Controller
{
    public function orders()
    {
        $user = Auth::user();
        $orders = Sale::with(['items.variant.product'])
            ->where('user_id', $user->id)
            ->latest()
            ->paginate(10);

        return view('client.account.orders', compact('orders'));
    }

    public function orderDetail($invoice_no)
    {
        $user = Auth::user();
        $order = Sale::with(['customer', 'items.variant.product'])
            ->where('invoice_no', $invoice_no)
            ->where('user_id', $user->id)
            ->firstOrFail();

        return view('client.account.order_detail', compact('order'));
    }

    public function profile()
    {
        $user = Auth::user();
        return view('client.account.profile', compact('user'));
    }

    public function updateProfile(Request $request)
    {
        $user = Auth::user();

        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string|max:255',
            'city' => 'nullable|string|max:50',
            'state' => 'nullable|string|max:50',
            'password' => 'nullable|string|min:6|confirmed',
        ]);

        $userData = [
            'name' => $validated['name'],
            'full_name' => $validated['name'],
            'phone' => $validated['phone'] ?? null,
            'address' => $validated['address'] ?? null,
            'city' => $validated['city'] ?? null,
            'state' => $validated['state'] ?? null,
        ];

        if (!empty($validated['password'])) {
            $userData['password'] = Hash::make($validated['password']);
        }

        $user->update($userData);

        Customer::updateOrCreate(
            ['user_id' => $user->id],
            [
                'customer_name' => $user->name,
                'phone' => $user->phone,
                'email' => $user->email,
                'address' => $user->address,
                'city' => $user->city,
                'state' => $user->state,
            ]
        );

        return back()->with('success', 'Profile updated successfully!');
    }

    public function wishlist()
    {
        $user = Auth::user();
        $wishlists = Wishlist::with('product.category')->where('user_id', $user->id)->latest()->get();

        return view('client.account.wishlist', compact('wishlists'));
    }

    public function toggleWishlist(Request $request, Product $product)
    {
        $user = Auth::user();
        $existing = Wishlist::where('user_id', $user->id)->where('product_id', $product->id)->first();

        if ($existing) {
            $existing->delete();
            $status = 'removed';
            $message = 'Removed from your wishlist.';
        } else {
            Wishlist::create([
                'user_id' => $user->id,
                'product_id' => $product->id,
            ]);
            $status = 'added';
            $message = 'Added to your wishlist!';
        }

        if ($request->wantsJson()) {
            return response()->json([
                'status' => $status,
                'message' => $message,
                'count' => Wishlist::where('user_id', $user->id)->count(),
            ]);
        }

        return back()->with('success', $message);
    }
}
