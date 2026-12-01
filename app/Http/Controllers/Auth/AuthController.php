<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function showLoginForm()
    {
        if (Auth::check()) {
            $user = Auth::user();
            if ($user->role === 'admin') {
                return redirect()->route('admin.dashboard');
            }
            if ($user->role === 'staff') {
                return redirect()->route('admin.pos');
            }
            return redirect()->route('client.home');
        }
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $remember = $request->boolean('remember');

        if (Auth::attempt($credentials, $remember)) {
            $request->session()->regenerate();

            $user = Auth::user();
            $user->update(['last_login' => now()]);

            if ($user->status == 0) {
                Auth::logout();
                return back()->withErrors(['email' => 'Your account is deactivated. Please contact store administrator.']);
            }

            // Role-Based Access Control (RBAC) redirection
            if ($user->role === 'admin') {
                return redirect()->route('admin.dashboard')
                    ->with('success', 'Welcome back to StyleStock Admin Dashboard, ' . $user->name . '!');
            }

            if ($user->role === 'staff') {
                return redirect()->route('admin.pos')
                    ->with('success', 'Welcome back to StyleStock POS Billing, ' . $user->name . '!');
            }

            if ($user->role === 'customer') {
                return redirect()->route('client.home')
                    ->with('success', 'Welcome back, ' . $user->name . '!');
            }

            Auth::logout();
            return redirect()->route('login')
                ->withErrors(['email' => 'Unauthorized account role.']);
        }

        return back()->withErrors([
            'email' => 'Invalid email or password credentials.',
        ])->onlyInput('email');
    }

    public function showRegisterForm()
    {
        if (Auth::check()) {
            return redirect()->route('client.home');
        }
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|string|email|max:100|unique:users',
            'phone' => 'nullable|string|max:20',
            'password' => 'required|string|min:6|confirmed',
            'address' => 'nullable|string|max:255',
            'city' => 'nullable|string|max:50',
            'state' => 'nullable|string|max:50',
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'full_name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'] ?? null,
            'address' => $validated['address'] ?? null,
            'city' => $validated['city'] ?? null,
            'state' => $validated['state'] ?? null,
            'password' => Hash::make($validated['password']),
            'role' => 'customer',
            'status' => 1,
        ]);

        // Auto-create customer profile
        Customer::create([
            'user_id' => $user->id,
            'customer_name' => $user->name,
            'phone' => $user->phone,
            'email' => $user->email,
            'address' => $user->address,
            'city' => $user->city,
            'state' => $user->state,
        ]);

        Auth::login($user);

        return redirect()->route('client.home')->with('success', 'Welcome to StyleStock! Your account has been created.');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('info', 'You have been logged out.');
    }
}
