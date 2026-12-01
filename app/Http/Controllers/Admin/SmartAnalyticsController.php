<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\SaleItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SmartAnalyticsController extends Controller
{
    public function index()
    {
        // 1. Season identification
        $currentMonth = (int) date('n');
        $currentSeason = 'all_season';
        if ($currentMonth >= 3 && $currentMonth <= 5) {
            $currentSeason = 'spring';
        } elseif ($currentMonth >= 6 && $currentMonth <= 8) {
            $currentSeason = 'summer';
        } elseif ($currentMonth >= 9 && $currentMonth <= 10) {
            $currentSeason = 'monsoon';
        } else {
            $currentSeason = 'winter';
        }

        // Season products breakdown
        $seasonProducts = Product::with('category', 'variants')
            ->where(function ($q) use ($currentSeason) {
                $q->where('season', $currentSeason)
                  ->orWhere('season', 'all_season');
            })
            ->where('status', 1)
            ->get();

        // 2. Trending clothes analytics (sales volume + views + wishlist)
        $trendingProducts = Product::with(['category', 'variants'])
            ->withCount(['wishlists'])
            ->orderBy('views_count', 'DESC')
            ->take(10)
            ->get();

        // 3. Size & Fit Analytics: units sold grouped by size
        $sizeSales = SaleItem::join('product_variants', 'sale_items.variant_id', '=', 'product_variants.id')
            ->select('product_variants.size', DB::raw('SUM(sale_items.quantity) as total_sold'))
            ->groupBy('product_variants.size')
            ->orderByDesc('total_sold')
            ->pluck('total_sold', 'size');

        $totalUnitsSold = $sizeSales->sum();

        // Color preference analytics
        $colorSales = SaleItem::join('product_variants', 'sale_items.variant_id', '=', 'product_variants.id')
            ->select('product_variants.color', DB::raw('SUM(sale_items.quantity) as total_sold'))
            ->groupBy('product_variants.color')
            ->orderByDesc('total_sold')
            ->take(6)
            ->pluck('total_sold', 'color');

        return view('admin.smart_analytics.index', compact(
            'currentSeason',
            'seasonProducts',
            'trendingProducts',
            'sizeSales',
            'totalUnitsSold',
            'colorSales'
        ));
    }

    public function toggleTrending(Request $request, Product $product)
    {
        $product->is_trending = !$product->is_trending;
        $product->save();

        return back()->with('success', "Updated trending status for {$product->product_name}!");
    }
}
