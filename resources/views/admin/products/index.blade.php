@extends('layouts.admin')

@section('title', 'Clothing Inventory Products')
@section('page_title', 'Products & Stock Inventory')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
    <div>
        <p class="text-muted small mb-0">Track all apparel items, size/color variant stock levels, and pricing</p>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('admin.products.low_stock') }}" class="btn btn-outline-danger btn-sm fw-semibold">
            <i class="fa-solid fa-triangle-exclamation me-1"></i> Low Stock Alerts
        </a>
        <a href="{{ route('admin.products.create') }}" class="btn btn-primary btn-sm fw-semibold">
            <i class="fa-solid fa-plus me-1"></i> Add New Product
        </a>
    </div>
</div>

<!-- Filters Bar -->
<div class="card shadow-sm mb-4">
    <div class="card-body p-3">
        <form action="{{ route('admin.products.index') }}" method="GET" class="row g-2 align-items-center">
            <div class="col-md-3">
                <input type="text" name="search" class="form-control form-control-sm" placeholder="Search product, code, brand..." value="{{ request('search') }}">
            </div>
            <div class="col-md-2">
                <select name="category_id" class="form-select form-select-sm">
                    <option value="">All Categories</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" {{ request('category_id') == $cat->id ? 'selected' : '' }}>{{ $cat->category_name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <select name="season" class="form-select form-select-sm">
                    <option value="">All Seasons</option>
                    <option value="all_season" {{ request('season') == 'all_season' ? 'selected' : '' }}>All-Season</option>
                    <option value="summer" {{ request('season') == 'summer' ? 'selected' : '' }}>Summer</option>
                    <option value="winter" {{ request('season') == 'winter' ? 'selected' : '' }}>Winter</option>
                    <option value="monsoon" {{ request('season') == 'monsoon' ? 'selected' : '' }}>Monsoon</option>
                    <option value="spring" {{ request('season') == 'spring' ? 'selected' : '' }}>Spring</option>
                </select>
            </div>
            <div class="col-md-2">
                <select name="stock_status" class="form-select form-select-sm">
                    <option value="">Stock Status</option>
                    <option value="low" {{ request('stock_status') == 'low' ? 'selected' : '' }}>Low Stock Alerts</option>
                    <option value="out" {{ request('stock_status') == 'out' ? 'selected' : '' }}>Out of Stock</option>
                </select>
            </div>
            <div class="col-md-3 d-flex gap-2">
                <button type="submit" class="btn btn-primary btn-sm w-50"><i class="fa-solid fa-filter me-1"></i> Filter</button>
                <a href="{{ route('admin.products.index') }}" class="btn btn-light border btn-sm w-50">Reset</a>
            </div>
        </form>
    </div>
</div>

<!-- Products Table -->
<div class="card shadow-sm">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light text-uppercase small">
                    <tr>
                        <th style="width: 70px;">Item</th>
                        <th>Product Details</th>
                        <th>Category / Brand</th>
                        <th class="text-end">Cost Price</th>
                        <th class="text-end">Selling Price</th>
                        <th class="text-center">Total Stock</th>
                        <th class="text-center">Season / Tag</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($products as $product)
                        @php
                            $totalStock = $product->total_stock;
                            $hasLowStock = $product->variants->contains(fn($v) => $v->quantity <= $v->reorder_level);
                        @endphp
                        <tr>
                            <td>
                                <img src="{{ $product->image_url }}" alt="{{ $product->product_name }}" class="rounded object-fit-cover border" style="width: 52px; height: 52px;">
                            </td>
                            <td>
                                <a href="{{ route('admin.products.edit', $product->id) }}" class="fw-bold text-dark text-decoration-none d-block">
                                    {{ $product->product_name }}
                                </a>
                                <span class="badge bg-light text-muted border font-monospace" style="font-size: 0.72rem;">{{ $product->product_code }}</span>
                                <span class="text-muted small ms-1">({{ $product->variants->count() }} Variants)</span>
                            </td>
                            <td>
                                <div class="fw-semibold small text-primary">{{ $product->category->category_name ?? 'N/A' }}</div>
                                <div class="text-muted small">{{ $product->brand_name ?? 'Generic' }}</div>
                            </td>
                            <td class="text-end text-muted small">₹{{ number_format($product->cost_price, 2) }}</td>
                            <td class="text-end">
                                <div class="fw-bold text-dark">₹{{ number_format($product->selling_price, 2) }}</div>
                                @if($product->discount_price)
                                    <span class="badge bg-success-subtle text-success" style="font-size: 0.65rem;">Sale: ₹{{ number_format($product->discount_price, 2) }}</span>
                                @endif
                            </td>
                            <td class="text-center">
                                @if($totalStock <= 0)
                                    <span class="badge bg-danger rounded-pill px-2">Out of Stock</span>
                                @elseif($hasLowStock)
                                    <span class="badge bg-warning text-dark rounded-pill px-2" title="Some variants low in stock">
                                        {{ $totalStock }} units <i class="fa-solid fa-triangle-exclamation ms-1 text-danger"></i>
                                    </span>
                                @else
                                    <span class="badge bg-success-subtle text-success border rounded-pill px-3">{{ $totalStock }} units</span>
                                @endif
                            </td>
                            <td class="text-center">
                                <span class="badge bg-light text-dark border text-capitalize">{{ str_replace('_', ' ', $product->season) }}</span>
                                @if($product->is_trending)
                                    <span class="badge bg-danger text-uppercase" style="font-size: 0.65rem;"><i class="fa-solid fa-fire me-1"></i>Trending</span>
                                @endif
                            </td>
                            <td class="text-end">
                                <a href="{{ route('client.product.detail', $product->slug) }}" target="_blank" class="btn btn-sm btn-light border text-secondary me-1" title="View in Store">
                                    <i class="fa-solid fa-arrow-up-right-from-square"></i>
                                </a>
                                <a href="{{ route('admin.products.edit', $product->id) }}" class="btn btn-sm btn-light border text-primary me-1" title="Edit">
                                    <i class="fa-solid fa-pen-to-square"></i>
                                </a>
                                <form action="{{ route('admin.products.destroy', $product->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this product? All variants and history will be affected.');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-light border text-danger" title="Delete">
                                        <i class="fa-solid fa-trash-can"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center py-4 text-muted">No products found matching your filter criteria.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($products->hasPages())
        <div class="card-footer bg-white py-3">
            {{ $products->links() }}
        </div>
    @endif
</div>
@endsection
