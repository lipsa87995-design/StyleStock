<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductVariant;
use Illuminate\Http\Request;

class ShopController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::with(['category', 'variants'])->where('status', 1);

        if ($request->filled('category')) {
            $catSlug = $request->category;
            $query->whereHas('category', function ($q) use ($catSlug) {
                $q->where('slug', $catSlug);
            });
        }

        if ($request->filled('brand')) {
            $query->where('brand_name', $request->brand);
        }

        if ($request->filled('season')) {
            $query->where('season', $request->season);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('product_name', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%")
                  ->orWhere('brand_name', 'like', "%{$search}%");
            });
        }

        if ($request->filled('size')) {
            $size = $request->size;
            $query->whereHas('variants', function ($q) use ($size) {
                $q->where('size', $size)->where('quantity', '>', 0);
            });
        }

        if ($request->filled('color')) {
            $color = $request->color;
            $query->whereHas('variants', function ($q) use ($color) {
                $q->where('color', 'like', "%{$color}%")->where('quantity', '>', 0);
            });
        }

        if ($request->filled('min_price')) {
            $query->where('selling_price', '>=', $request->min_price);
        }

        if ($request->filled('max_price')) {
            $query->where('selling_price', '<=', $request->max_price);
        }

        // Sorting
        $sort = $request->input('sort', 'newest');
        switch ($sort) {
            case 'price_low':
                $query->orderBy('selling_price', 'ASC');
                break;
            case 'price_high':
                $query->orderBy('selling_price', 'DESC');
                break;
            case 'popular':
                $query->orderBy('views_count', 'DESC');
                break;
            case 'trending':
                $query->where('is_trending', 1)->latest();
                break;
            default:
                $query->latest();
                break;
        }

        $products = $query->paginate(12)->withQueryString();

        // Filters sidebar data
        $categories = Category::where('status', 1)->withCount('products')->get();
        $brands = Product::whereNotNull('brand_name')->distinct()->pluck('brand_name');
        $sizes = ProductVariant::distinct()->pluck('size');

        return view('client.shop.index', compact('products', 'categories', 'brands', 'sizes'));
    }

    public function show($slug)
    {
        $product = Product::with(['category', 'variants'])->where('slug', $slug)->firstOrFail();

        // Increment view count for smart popularity analytics
        $product->increment('views_count');

        // Related products from same category
        $relatedProducts = Product::with(['category', 'variants'])
            ->where('category_id', $product->category_id)
            ->where('id', '!=', $product->id)
            ->where('status', 1)
            ->take(4)
            ->get();

        return view('client.shop.detail', compact('product', 'relatedProducts'));
    }
}
