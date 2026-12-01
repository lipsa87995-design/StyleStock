@extends('layouts.client')

@section('title', 'Shop Fashion & Apparel - StyleStock')

@section('content')
<div class="bg-light py-4 border-bottom mb-4">
    <div class="container">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
            <div>
                <h1 class="h3 fw-bold text-dark mb-0 serif-font">Apparel & Fashion Catalog</h1>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb small mb-0 mt-1">
                        <li class="breadcrumb-item"><a href="{{ route('client.home') }}" class="text-decoration-none">Home</a></li>
                        <li class="breadcrumb-item active">Shop Collection</li>
                    </ol>
                </nav>
            </div>
            <div>
                <span class="badge bg-primary rounded-pill px-3 py-2 fs-6">{{ $products->total() }} Products Available</span>
            </div>
        </div>
    </div>
</div>

<div class="container pb-5">
    <div class="row g-4">
        <!-- Sidebar Filters -->
        <div class="col-lg-3">
            <div class="card border rounded-3 p-3 shadow-sm">
                <div class="d-flex justify-content-between align-items-center mb-3 pb-2 border-bottom">
                    <span class="fw-bold text-dark"><i class="fa-solid fa-sliders me-1 text-primary"></i> Filter Styles</span>
                    <a href="{{ route('client.shop.index') }}" class="text-muted small text-decoration-none">Reset All</a>
                </div>

                <form action="{{ route('client.shop.index') }}" method="GET">
                    @if(request('search'))
                        <input type="hidden" name="search" value="{{ request('search') }}">
                    @endif

                    <!-- Categories Filter -->
                    <div class="mb-4">
                        <h6 class="small fw-bold text-uppercase text-muted mb-2">Category</h6>
                        @foreach($categories as $cat)
                            <div class="form-check mb-1">
                                <input class="form-check-input" type="radio" name="category" id="cat_{{ $cat->slug }}" value="{{ $cat->slug }}" {{ request('category') == $cat->slug ? 'checked' : '' }} onchange="this.form.submit()">
                                <label class="form-check-label small d-flex justify-content-between" for="cat_{{ $cat->slug }}">
                                    <span>{{ $cat->category_name }}</span>
                                    <span class="text-muted">({{ $cat->products_count }})</span>
                                </label>
                            </div>
                        @endforeach
                    </div>

                    <!-- Size Filter -->
                    <div class="mb-4">
                        <h6 class="small fw-bold text-uppercase text-muted mb-2">Garment Size</h6>
                        <div class="d-flex flex-wrap gap-1">
                            @foreach($sizes as $sz)
                                <input type="radio" class="btn-check" name="size" id="size_{{ $sz }}" value="{{ $sz }}" {{ request('size') == $sz ? 'checked' : '' }} onchange="this.form.submit()">
                                <label class="btn btn-outline-secondary btn-sm py-1 px-2" style="font-size: 0.75rem;" for="size_{{ $sz }}">{{ $sz }}</label>
                            @endforeach
                        </div>
                    </div>

                    <!-- Season Filter -->
                    <div class="mb-4">
                        <h6 class="small fw-bold text-uppercase text-muted mb-2">Season</h6>
                        <select name="season" class="form-select form-select-sm" onchange="this.form.submit()">
                            <option value="">All Seasons</option>
                            <option value="all_season" {{ request('season') == 'all_season' ? 'selected' : '' }}>All-Season Essential</option>
                            <option value="summer" {{ request('season') == 'summer' ? 'selected' : '' }}>Summer Wear</option>
                            <option value="winter" {{ request('season') == 'winter' ? 'selected' : '' }}>Winter Wear</option>
                            <option value="monsoon" {{ request('season') == 'monsoon' ? 'selected' : '' }}>Monsoon Special</option>
                            <option value="spring" {{ request('season') == 'spring' ? 'selected' : '' }}>Spring Collection</option>
                        </select>
                    </div>

                    <!-- Brand Filter -->
                    @if($brands->isNotEmpty())
                        <div class="mb-4">
                            <h6 class="small fw-bold text-uppercase text-muted mb-2">Brand</h6>
                            <select name="brand" class="form-select form-select-sm" onchange="this.form.submit()">
                                <option value="">All Brands</option>
                                @foreach($brands as $b)
                                    <option value="{{ $b }}" {{ request('brand') == $b ? 'selected' : '' }}>{{ $b }}</option>
                                @endforeach
                            </select>
                        </div>
                    @endif

                    <!-- Price Filter -->
                    <div class="mb-3">
                        <h6 class="small fw-bold text-uppercase text-muted mb-2">Price Range (₹)</h6>
                        <div class="d-flex gap-2">
                            <input type="number" name="min_price" class="form-control form-control-sm" placeholder="Min" value="{{ request('min_price') }}">
                            <input type="number" name="max_price" class="form-control form-control-sm" placeholder="Max" value="{{ request('max_price') }}">
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary btn-sm w-100 fw-semibold">
                        Apply Filters
                    </button>
                </form>
            </div>
        </div>

        <!-- Catalog Grid -->
        <div class="col-lg-9">
            <!-- Sort Bar -->
            <div class="card border p-3 mb-4 rounded-3 shadow-sm bg-white">
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
                    <span class="small text-muted">Showing {{ $products->firstItem() ?? 0 }} - {{ $products->lastItem() ?? 0 }} of {{ $products->total() }} results</span>

                    <form action="{{ route('client.shop.index') }}" method="GET" class="d-flex align-items-center gap-2">
                        @foreach(request()->except('sort') as $k => $v)
                            <input type="hidden" name="{{ $k }}" value="{{ $v }}">
                        @endforeach
                        <label class="small text-muted mb-0 text-nowrap">Sort By:</label>
                        <select name="sort" class="form-select form-select-sm" style="width: 170px;" onchange="this.form.submit()">
                            <option value="newest" {{ request('sort') == 'newest' ? 'selected' : '' }}>Newest Additions</option>
                            <option value="price_low" {{ request('sort') == 'price_low' ? 'selected' : '' }}>Price: Low to High</option>
                            <option value="price_high" {{ request('sort') == 'price_high' ? 'selected' : '' }}>Price: High to Low</option>
                            <option value="popular" {{ request('sort') == 'popular' ? 'selected' : '' }}>Most Popular</option>
                            <option value="trending" {{ request('sort') == 'trending' ? 'selected' : '' }}>Trending Clothes</option>
                        </select>
                    </form>
                </div>
            </div>

            <!-- Products Grid -->
            <div class="row g-4">
                @forelse($products as $product)
                    <div class="col-md-4 col-sm-6">
                        <div class="product-card h-100">
                            @if($product->has_discount)
                                <span class="product-badge-discount">{{ $product->discount_percentage }}% OFF</span>
                            @endif

                            @if($product->is_trending)
                                <span class="product-badge-season bg-danger"><i class="fa-solid fa-fire me-1"></i> Hot</span>
                            @else
                                <span class="product-badge-season">{{ str_replace('_', ' ', $product->season) }}</span>
                            @endif

                            <div class="product-img-wrapper">
                                <a href="{{ route('client.product.detail', $product->slug) }}">
                                    <img src="{{ $product->image_url }}" alt="{{ $product->product_name }}">
                                </a>
                            </div>

                            <div class="p-3 d-flex flex-column justify-content-between" style="min-height: 140px;">
                                <div>
                                    <span class="text-muted small text-uppercase fw-semibold">{{ $product->category->category_name ?? 'Apparel' }}</span>
                                    <h6 class="fw-bold text-dark text-truncate mb-1">
                                        <a href="{{ route('client.product.detail', $product->slug) }}" class="text-dark text-decoration-none">
                                            {{ $product->product_name }}
                                        </a>
                                    </h6>
                                </div>

                                <div class="d-flex justify-content-between align-items-center mt-2 pt-2 border-top">
                                    <div>
                                        <span class="fw-bold fs-6 text-dark">₹{{ number_format($product->active_price, 2) }}</span>
                                        @if($product->has_discount)
                                            <span class="text-muted text-decoration-line-through small ms-1">₹{{ number_format($product->selling_price, 2) }}</span>
                                        @endif
                                    </div>
                                    <a href="{{ route('client.product.detail', $product->slug) }}" class="btn btn-outline-primary btn-sm rounded-circle p-2" title="Select Size & Color">
                                        <i class="fa-solid fa-arrow-right"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12 text-center py-5">
                        <i class="fa-solid fa-shirt text-muted display-4 mb-3 d-block opacity-50"></i>
                        <h5>No clothing items match your search.</h5>
                        <p class="text-muted small">Try adjusting your category, size or price filter.</p>
                        <a href="{{ route('client.shop.index') }}" class="btn btn-primary btn-sm">Clear All Filters</a>
                    </div>
                @endforelse
            </div>

            <!-- Pagination -->
            @if($products->hasPages())
                <div class="mt-4 pt-3 d-flex justify-content-center">
                    {{ $products->links() }}
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
