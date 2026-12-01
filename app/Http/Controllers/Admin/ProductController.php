<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\StockMovement;
use App\Models\Supplier;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::with(['category', 'supplier', 'variants']);

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('product_name', 'like', "%{$search}%")
                  ->orWhere('product_code', 'like', "%{$search}%")
                  ->orWhere('brand_name', 'like', "%{$search}%");
            });
        }

        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        if ($request->filled('season')) {
            $query->where('season', $request->season);
        }

        if ($request->filled('stock_status')) {
            if ($request->stock_status === 'low') {
                $query->whereHas('variants', function ($q) {
                    $q->whereColumn('quantity', '<=', 'reorder_level');
                });
            } elseif ($request->stock_status === 'out') {
                $query->whereHas('variants', function ($q) {
                    $q->where('quantity', '<=', 0);
                });
            }
        }

        $products = $query->latest()->paginate(12)->withQueryString();
        $categories = Category::where('status', 1)->get();

        return view('admin.products.index', compact('products', 'categories'));
    }

    public function lowStock()
    {
        $lowStockVariants = ProductVariant::with(['product.category', 'product.supplier'])
            ->whereColumn('quantity', '<=', 'reorder_level')
            ->orderBy('quantity', 'ASC')
            ->paginate(15);

        return view('admin.products.low_stock', compact('lowStockVariants'));
    }

    public function create()
    {
        $categories = Category::where('status', 1)->get();
        $suppliers = Supplier::where('status', 1)->get();
        return view('admin.products.create', compact('categories', 'suppliers'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'product_code' => 'required|string|max:50|unique:products,product_code',
            'product_name' => 'required|string|max:150',
            'category_id' => 'required|exists:categories,id',
            'brand_name' => 'nullable|string|max:100',
            'supplier_id' => 'nullable|exists:suppliers,id',
            'cost_price' => 'required|numeric|min:0',
            'selling_price' => 'required|numeric|min:0',
            'discount_price' => 'nullable|numeric|min:0',
            'season' => 'required|in:all_season,summer,winter,monsoon,spring',
            'is_trending' => 'nullable|boolean',
            'is_featured' => 'nullable|boolean',
            'description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:3072',
            'variants' => 'required|array|min:1',
            'variants.*.size' => 'required|string|max:20',
            'variants.*.color' => 'required|string|max:50',
            'variants.*.sku' => 'required|string|max:60|unique:product_variants,sku',
            'variants.*.quantity' => 'required|integer|min:0',
            'variants.*.reorder_level' => 'required|integer|min:0',
        ]);

        $imagePath = null;
        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $imageName = time() . '_' . Str::slug($request->product_name) . '.' . $image->getClientOriginalExtension();
            $image->move(public_path('uploads/products'), $imageName);
            $imagePath = asset('uploads/products/' . $imageName);
        }

        $product = Product::create([
            'product_code' => strtoupper($validated['product_code']),
            'product_name' => $validated['product_name'],
            'slug' => Str::slug($validated['product_name'] . '-' . rand(100, 999)),
            'category_id' => $validated['category_id'],
            'brand_name' => $validated['brand_name'] ?? null,
            'supplier_id' => $validated['supplier_id'] ?? null,
            'cost_price' => $validated['cost_price'],
            'selling_price' => $validated['selling_price'],
            'discount_price' => $validated['discount_price'] ?? null,
            'season' => $validated['season'],
            'is_trending' => $request->boolean('is_trending'),
            'is_featured' => $request->boolean('is_featured'),
            'description' => $validated['description'] ?? null,
            'image' => $imagePath,
            'status' => 1,
        ]);

        foreach ($validated['variants'] as $v) {
            $variant = ProductVariant::create([
                'product_id' => $product->id,
                'size' => $v['size'],
                'color' => $v['color'],
                'sku' => strtoupper($v['sku']),
                'quantity' => $v['quantity'],
                'reorder_level' => $v['reorder_level'],
            ]);

            // Track initial opening stock
            if ($v['quantity'] > 0) {
                StockMovement::create([
                    'variant_id' => $variant->id,
                    'movement_type' => 'adjustment',
                    'quantity' => $v['quantity'],
                    'balance_after' => $v['quantity'],
                    'remarks' => 'Opening inventory balance for ' . $product->product_name,
                ]);
            }
        }

        return redirect()->route('admin.products.index')->with('success', 'Product and variants created successfully!');
    }

    public function edit(Product $product)
    {
        $product->load('variants');
        $categories = Category::where('status', 1)->get();
        $suppliers = Supplier::where('status', 1)->get();
        return view('admin.products.edit', compact('product', 'categories', 'suppliers'));
    }

    public function update(Request $request, Product $product)
    {
        $validated = $request->validate([
            'product_code' => 'required|string|max:50|unique:products,product_code,' . $product->id,
            'product_name' => 'required|string|max:150',
            'category_id' => 'required|exists:categories,id',
            'brand_name' => 'nullable|string|max:100',
            'supplier_id' => 'nullable|exists:suppliers,id',
            'cost_price' => 'required|numeric|min:0',
            'selling_price' => 'required|numeric|min:0',
            'discount_price' => 'nullable|numeric|min:0',
            'season' => 'required|in:all_season,summer,winter,monsoon,spring',
            'is_trending' => 'nullable|boolean',
            'is_featured' => 'nullable|boolean',
            'description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:3072',
            'status' => 'required|in:0,1',
        ]);

        $imagePath = $product->image;
        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $imageName = time() . '_' . Str::slug($request->product_name) . '.' . $image->getClientOriginalExtension();
            $image->move(public_path('uploads/products'), $imageName);
            $imagePath = asset('uploads/products/' . $imageName);
        }

        $product->update([
            'product_code' => strtoupper($validated['product_code']),
            'product_name' => $validated['product_name'],
            'category_id' => $validated['category_id'],
            'brand_name' => $validated['brand_name'] ?? null,
            'supplier_id' => $validated['supplier_id'] ?? null,
            'cost_price' => $validated['cost_price'],
            'selling_price' => $validated['selling_price'],
            'discount_price' => $validated['discount_price'] ?? null,
            'season' => $validated['season'],
            'is_trending' => $request->boolean('is_trending'),
            'is_featured' => $request->boolean('is_featured'),
            'description' => $validated['description'] ?? null,
            'image' => $imagePath,
            'status' => $validated['status'],
        ]);

        // If existing variants were updated
        if ($request->has('existing_variants')) {
            foreach ($request->existing_variants as $vId => $vData) {
                $variant = ProductVariant::where('product_id', $product->id)->find($vId);
                if ($variant) {
                    $diff = $vData['quantity'] - $variant->quantity;
                    $variant->update([
                        'size' => $vData['size'],
                        'color' => $vData['color'],
                        'sku' => $vData['sku'],
                        'quantity' => $vData['quantity'],
                        'reorder_level' => $vData['reorder_level'],
                    ]);

                    if ($diff != 0) {
                        StockMovement::create([
                            'variant_id' => $variant->id,
                            'movement_type' => 'adjustment',
                            'quantity' => $diff,
                            'balance_after' => $vData['quantity'],
                            'remarks' => 'Manual stock count update from admin',
                        ]);
                    }
                }
            }
        }

        // If new variants were added
        if ($request->has('new_variants')) {
            foreach ($request->new_variants as $nv) {
                if (!empty($nv['sku']) && !empty($nv['size'])) {
                    $newVar = ProductVariant::create([
                        'product_id' => $product->id,
                        'size' => $nv['size'],
                        'color' => $nv['color'],
                        'sku' => strtoupper($nv['sku']),
                        'quantity' => $nv['quantity'] ?? 0,
                        'reorder_level' => $nv['reorder_level'] ?? 5,
                    ]);

                    if (($nv['quantity'] ?? 0) > 0) {
                        StockMovement::create([
                            'variant_id' => $newVar->id,
                            'movement_type' => 'adjustment',
                            'quantity' => $nv['quantity'],
                            'balance_after' => $nv['quantity'],
                            'remarks' => 'New variant added: ' . $nv['sku'],
                        ]);
                    }
                }
            }
        }

        return redirect()->route('admin.products.index')->with('success', 'Product updated successfully!');
    }

    public function destroy(Product $product)
    {
        $product->delete();
        return redirect()->route('admin.products.index')->with('success', 'Product deleted successfully!');
    }
}
