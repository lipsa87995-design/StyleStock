<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Customer;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\Purchase;
use App\Models\Sale;
use App\Models\Supplier;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $totalProducts = Product::count();
        $totalCategories = Category::count();
        $totalSuppliers = Supplier::count();
        $totalCustomers = Customer::count();
        $totalSalesAmount = Sale::where('payment_status', 'paid')->sum('final_amount');
        $totalPurchasesAmount = Purchase::sum('total_amount');

        // Low stock items
        $lowStockVariants = ProductVariant::with('product')
            ->whereColumn('quantity', '<=', 'reorder_level')
            ->get();
        $lowStockCount = $lowStockVariants->count();

        // Recent sales
        $recentSales = Sale::with('customer', 'user', 'items.variant.product')
            ->latest()
            ->take(6)
            ->get();

        // Monthly sales for Chart.js
        $monthlySales = Sale::select(
                DB::raw('DATE_FORMAT(sale_date, "%b %Y") as month_label'),
                DB::raw('SUM(final_amount) as total')
            )
            ->where('sale_date', '>=', now()->subMonths(5)->startOfMonth())
            ->groupBy('month_label')
            ->orderBy(DB::raw('MIN(sale_date)'), 'ASC')
            ->pluck('total', 'month_label');

        if ($monthlySales->isEmpty()) {
            $monthlySales = collect([now()->format('M Y') => $totalSalesAmount]);
        }

        // Category breakdown for Pie Chart
        $categoryBreakdown = Category::withCount('products')->get();

        return view('admin.dashboard', compact(
            'totalProducts',
            'totalCategories',
            'totalSuppliers',
            'totalCustomers',
            'totalSalesAmount',
            'totalPurchasesAmount',
            'lowStockVariants',
            'lowStockCount',
            'recentSales',
            'monthlySales',
            'categoryBreakdown'
        ));
    }
}
