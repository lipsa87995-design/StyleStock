<?php

use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\CustomerController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\PurchaseController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Admin\SaleController;
use App\Http\Controllers\Admin\SmartAnalyticsController;
use App\Http\Controllers\Admin\StockMovementController;
use App\Http\Controllers\Admin\SupplierController;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Client\CartController;
use App\Http\Controllers\Client\CheckoutController;
use App\Http\Controllers\Client\CustomerAccountController;
use App\Http\Controllers\Client\HomeController;
use App\Http\Controllers\Client\ShopController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// ==========================================
// 1. Client / Storefront Public Routes
// ==========================================
Route::get('/', [HomeController::class, 'index'])->name('client.home');
Route::get('/about', [HomeController::class, 'about'])->name('client.about');
Route::get('/contact', [HomeController::class, 'contact'])->name('client.contact');

Route::get('/shop', [ShopController::class, 'index'])->name('client.shop.index');
Route::get('/product/{slug}', [ShopController::class, 'show'])->name('client.product.detail');

Route::get('/cart', [CartController::class, 'index'])->name('client.cart.index');
Route::post('/cart/add', [CartController::class, 'add'])->name('client.cart.add');
Route::post('/cart/update', [CartController::class, 'update'])->name('client.cart.update');
Route::get('/cart/remove/{variantId}', [CartController::class, 'remove'])->name('client.cart.remove');
Route::get('/cart/clear', [CartController::class, 'clear'])->name('client.cart.clear');

Route::get('/checkout', [CheckoutController::class, 'index'])->name('client.checkout.index');
Route::post('/checkout/process', [CheckoutController::class, 'process'])->name('client.checkout.process');
Route::get('/order-success/{invoice_no}', [CheckoutController::class, 'orderSuccess'])->name('client.order_success');

// ==========================================
// 2. Authentication Routes
// ==========================================
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// ==========================================
// 3. Customer Account (Authenticated)
// ==========================================
Route::middleware('auth')->group(function () {
    Route::get('/my-orders', [CustomerAccountController::class, 'orders'])->name('client.account.orders');
    Route::get('/my-orders/{invoice_no}', [CustomerAccountController::class, 'orderDetail'])->name('client.account.order_detail');
    Route::get('/my-profile', [CustomerAccountController::class, 'profile'])->name('client.account.profile');
    Route::post('/my-profile/update', [CustomerAccountController::class, 'updateProfile'])->name('client.account.update_profile');
    Route::get('/my-wishlist', [CustomerAccountController::class, 'wishlist'])->name('client.account.wishlist');
    Route::post('/wishlist/toggle/{product}', [CustomerAccountController::class, 'toggleWishlist'])->name('client.account.toggle_wishlist');
});

// ==========================================
// 4. Admin & Staff Protected Routes (RBAC)
// ==========================================
Route::prefix('admin')->as('admin.')->group(function () {

    // ------------------------------------------
    // A. Exclusive Admin Routes (role:admin only)
    // ------------------------------------------
    Route::middleware(['auth', 'role:admin'])->group(function () {
        // Executive Dashboard
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

        // Product Management (Create, Edit, Delete)
        Route::get('products/create', [ProductController::class, 'create'])->name('products.create');
        Route::post('products', [ProductController::class, 'store'])->name('products.store');
        Route::get('products/{product}/edit', [ProductController::class, 'edit'])->name('products.edit');
        Route::put('products/{product}', [ProductController::class, 'update'])->name('products.update');
        Route::delete('products/{product}', [ProductController::class, 'destroy'])->name('products.destroy');

        // Category Management (Create, Edit, Delete)
        Route::get('categories/create', [CategoryController::class, 'create'])->name('categories.create');
        Route::post('categories', [CategoryController::class, 'store'])->name('categories.store');
        Route::get('categories/{category}/edit', [CategoryController::class, 'edit'])->name('categories.edit');
        Route::put('categories/{category}', [CategoryController::class, 'update'])->name('categories.update');
        Route::delete('categories/{category}', [CategoryController::class, 'destroy'])->name('categories.destroy');

        // Suppliers Management
        Route::resource('suppliers', SupplierController::class);

        // Purchases (Stock In)
        Route::resource('purchases', PurchaseController::class)->only(['index', 'create', 'store', 'show']);

        // Stock Adjustments (Manual Audit)
        Route::post('stock-movements/adjust', [StockMovementController::class, 'adjust'])->name('stock_movements.adjust');

        // Smart Analytics (Season, Trending, Size & Fit)
        Route::get('smart-analytics', [SmartAnalyticsController::class, 'index'])->name('smart_analytics.index');
        Route::post('smart-analytics/{product}/toggle-trending', [SmartAnalyticsController::class, 'toggleTrending'])->name('smart_analytics.toggle_trending');

        // Reports Suite
        Route::get('reports/sales', [ReportController::class, 'sales'])->name('reports.sales');
        Route::get('reports/inventory', [ReportController::class, 'inventory'])->name('reports.inventory');
        Route::get('reports/purchases', [ReportController::class, 'purchases'])->name('reports.purchases');
    });

    // ------------------------------------------
    // B. Staff & Admin Shared Routes (role:admin,staff)
    // ------------------------------------------
    Route::middleware(['auth', 'role:admin,staff'])->group(function () {
        // POS Billing Counter
        Route::get('pos', [SaleController::class, 'pos'])->name('pos');

        // Sales & Invoices
        Route::resource('sales', SaleController::class)->only(['index', 'store', 'show']);
        Route::post('sales/{sale}/status', [SaleController::class, 'updateStatus'])->name('sales.status');

        // Products & Stock Viewing
        Route::get('products/low-stock', [ProductController::class, 'lowStock'])->name('products.low_stock');
        Route::get('products', [ProductController::class, 'index'])->name('products.index');
        Route::get('products/{product}', [ProductController::class, 'show'])->name('products.show');

        // Categories List
        Route::get('categories', [CategoryController::class, 'index'])->name('categories.index');

        // Customers Directory
        Route::resource('customers', CustomerController::class);

        // Stock Movements Audit Trail View
        Route::get('stock-movements', [StockMovementController::class, 'index'])->name('stock_movements.index');
    });
});

