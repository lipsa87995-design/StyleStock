<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        // 1. Featured Categories
        $categories = Category::where('status', 1)->withCount('products')->get();

        // 2. Current season detection
        $month = (int) date('n');
        $season = 'all_season';
        if ($month >= 3 && $month <= 5) $season = 'spring';
        elseif ($month >= 6 && $month <= 8) $season = 'summer';
        elseif ($month >= 9 && $month <= 10) $season = 'monsoon';
        else $season = 'winter';

        // Season-based recommendation products
        $seasonProducts = Product::with(['category', 'variants'])
            ->where('status', 1)
            ->where(function ($q) use ($season) {
                $q->where('season', $season)
                  ->orWhere('season', 'all_season');
            })
            ->latest()
            ->take(8)
            ->get();

        // 3. Trending Clothes
        $trendingProducts = Product::with(['category', 'variants'])
            ->where('status', 1)
            ->where('is_trending', 1)
            ->take(8)
            ->get();

        if ($trendingProducts->count() < 4) {
            $trendingProducts = Product::with(['category', 'variants'])
                ->where('status', 1)
                ->orderBy('views_count', 'DESC')
                ->take(8)
                ->get();
        }

        // 4. New Arrivals
        $newArrivals = Product::with(['category', 'variants'])
            ->where('status', 1)
            ->latest()
            ->take(8)
            ->get();

        return view('client.home', compact(
            'categories',
            'season',
            'seasonProducts',
            'trendingProducts',
            'newArrivals'
        ));
    }

    public function about()
    {
        return view('client.about');
    }

    public function contact()
    {
        return view('client.contact');
    }
}
