@extends('layouts.client')

@section('title', 'StyleStock - Smart Clothing & Modern Fashion')

@section('content')
<!-- Hero Banner Carousel -->
<div id="heroCarousel" class="carousel slide" data-bs-ride="carousel">
    <div class="carousel-indicators">
        <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="0" class="active"></button>
        <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="1"></button>
    </div>
    <div class="carousel-inner">
        <div class="carousel-item active" style="min-height: 480px; background: linear-gradient(rgba(15, 23, 42, 0.55), rgba(15, 23, 42, 0.7)), url('https://images.unsplash.com/photo-1490481651871-ab68de25d43d?auto=format&fit=crop&w=1600&q=80') center/cover;">
            <div class="container h-100 d-flex align-items-center py-5">
                <div class="col-lg-7 text-white py-5">
                    <span class="badge bg-warning text-dark text-uppercase px-3 py-2 mb-3 fw-bold tracking-wider">New Season Arrival 2026</span>
                    <h1 class="display-4 fw-bold mb-3 serif-font">Elevate Your Everyday Style With StyleStock</h1>
                    <p class="lead mb-4 text-white-50">Discover tailored oxford shirts, rugged winter denim, and breezy designer dresses crafted for unmatched comfort and elegance.</p>
                    <div class="d-flex flex-wrap gap-3">
                        <a href="{{ route('client.shop.index') }}" class="btn btn-warning btn-lg fw-bold px-4 rounded-pill shadow">
                            Explore Collection <i class="fa-solid fa-arrow-right ms-2"></i>
                        </a>
                        <a href="{{ route('client.shop.index', ['category' => 'mens-wear']) }}" class="btn btn-outline-light btn-lg fw-semibold px-4 rounded-pill">
                            Men's Fashion
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <div class="carousel-item" style="min-height: 480px; background: linear-gradient(rgba(15, 23, 42, 0.55), rgba(15, 23, 42, 0.7)), url('https://images.unsplash.com/photo-1441986300917-64674bd600d8?auto=format&fit=crop&w=1600&q=80') center/cover;">
            <div class="container h-100 d-flex align-items-center py-5">
                <div class="col-lg-7 text-white py-5">
                    <span class="badge bg-info text-white text-uppercase px-3 py-2 mb-3 fw-bold tracking-wider">Smart Clothing Intelligence</span>
                    <h1 class="display-4 fw-bold mb-3 serif-font">Flawless Fit & Smart Inventory Sync</h1>
                    <p class="lead mb-4 text-white-50">Real-time stock synchronization across sizes and colors ensures you never face out-of-stock disappointments.</p>
                    <div class="d-flex flex-wrap gap-3">
                        <a href="{{ route('client.shop.index', ['sort' => 'trending']) }}" class="btn btn-warning btn-lg fw-bold px-4 rounded-pill shadow">
                            Shop Trending Styles <i class="fa-solid fa-fire ms-2"></i>
                        </a>
                        <a href="{{ route('client.shop.index', ['category' => 'womens-wear']) }}" class="btn btn-outline-light btn-lg fw-semibold px-4 rounded-pill">
                            Women's Collection
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <button class="carousel-control-prev" type="button" data-bs-target="#heroCarousel" data-bs-slide="prev">
        <span class="carousel-control-prev-icon"></span>
    </button>
    <button class="carousel-control-next" type="button" data-bs-target="#heroCarousel" data-bs-slide="next">
        <span class="carousel-control-next-icon"></span>
    </button>
</div>

<!-- Features Strip -->
<div class="bg-light py-4 border-bottom">
    <div class="container">
        <div class="row g-4 text-center">
            <div class="col-md-3 col-6">
                <div class="d-flex align-items-center justify-content-center gap-3">
                    <i class="fa-solid fa-truck-fast text-primary fs-3"></i>
                    <div class="text-start">
                        <h6 class="fw-bold mb-0 text-dark">Free Express Shipping</h6>
                        <span class="text-muted small">On orders above ₹999</span>
                    </div>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="d-flex align-items-center justify-content-center gap-3">
                    <i class="fa-solid fa-shield-halved text-success fs-3"></i>
                    <div class="text-start">
                        <h6 class="fw-bold mb-0 text-dark">100% Genuine Apparel</h6>
                        <span class="text-muted small">Quality fabric checked</span>
                    </div>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="d-flex align-items-center justify-content-center gap-3">
                    <i class="fa-solid fa-rotate-left text-info fs-3"></i>
                    <div class="text-start">
                        <h6 class="fw-bold mb-0 text-dark">7-Day Easy Exchange</h6>
                        <span class="text-muted small">Hassle-free size change</span>
                    </div>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="d-flex align-items-center justify-content-center gap-3">
                    <i class="fa-solid fa-credit-card text-warning fs-3"></i>
                    <div class="text-start">
                        <h6 class="fw-bold mb-0 text-dark">Secure Payments</h6>
                        <span class="text-muted small">UPI, COD & Cards</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Featured Categories Showcase -->
<div class="container py-5">
    <div class="d-flex justify-content-between align-items-end mb-4">
        <div>
            <span class="text-primary fw-bold text-uppercase small tracking-wider">Curated Collections</span>
            <h2 class="fw-bold text-dark serif-font mb-0">Shop by Department</h2>
        </div>
        <a href="{{ route('client.shop.index') }}" class="btn btn-outline-dark btn-sm rounded-pill px-3">
            View All <i class="fa-solid fa-arrow-right ms-1"></i>
        </a>
    </div>

    <div class="row g-4">
        @foreach($categories as $cat)
            <div class="col-lg-3 col-sm-6">
                <a href="{{ route('client.shop.index', ['category' => $cat->slug]) }}" class="text-decoration-none">
                    <div class="card border-0 rounded-4 overflow-hidden shadow-sm h-100 position-relative category-card">
                        <div style="height: 280px; overflow: hidden; background: #e2e8f0;">
                            @if($cat->image)
                                <img src="{{ $cat->image }}" alt="{{ $cat->category_name }}" class="w-100 h-100 object-fit-cover transition-transform" style="transition: transform 0.4s ease;">
                            @else
                                <div class="w-100 h-100 d-flex align-items-center justify-content-center bg-secondary bg-opacity-10 text-muted">
                                    <i class="fa-solid fa-shirt display-4"></i>
                                </div>
                            @endif
                        </div>
                        <div class="position-absolute bottom-0 start-0 end-0 p-3 bg-gradient text-white" style="background: linear-gradient(to top, rgba(15,23,42,0.9), transparent);">
                            <h5 class="fw-bold mb-1">{{ $cat->category_name }}</h5>
                            <span class="small text-white-50">{{ $cat->products_count }} Products available</span>
                        </div>
                    </div>
                </a>
            </div>
        @endforeach
    </div>
</div>

<!-- Smart Feature 1: Season-Based Recommendation Spotlight -->
<div class="bg-light py-5">
    <div class="container">
        <div class="d-flex flex-wrap justify-content-between align-items-end mb-4">
            <div>
                <span class="badge bg-warning text-dark text-uppercase px-3 py-1 mb-2 fw-bold">
                    <i class="fa-solid fa-wand-magic-sparkles me-1"></i> Smart Seasonal Recommendation
                </span>
                <h2 class="fw-bold text-dark serif-font mb-0">Curated For {{ ucfirst($season) }}</h2>
                <p class="text-muted small mb-0">Smart algorithm curated clothing matching today's climatic and fashion trend</p>
            </div>
            <a href="{{ route('client.shop.index', ['season' => $season]) }}" class="btn btn-outline-primary btn-sm rounded-pill px-3 mt-2 mt-md-0">
                Browse {{ ucfirst($season) }} Rail <i class="fa-solid fa-arrow-right ms-1"></i>
            </a>
        </div>

        <div class="row g-4">
            @foreach($seasonProducts->take(4) as $product)
                <div class="col-lg-3 col-sm-6">
                    <div class="product-card h-100">
                        @if($product->has_discount)
                            <span class="product-badge-discount">{{ $product->discount_percentage }}% OFF</span>
                        @endif
                        <span class="product-badge-season">{{ str_replace('_', ' ', $product->season) }}</span>

                        <div class="product-img-wrapper">
                            <a href="{{ route('client.product.detail', $product->slug) }}">
                                <img src="{{ $product->image_url }}" alt="{{ $product->product_name }}">
                            </a>
                        </div>

                        <div class="p-3 d-flex flex-column justify-content-between" style="min-height: 140px;">
                            <div>
                                <span class="text-muted small text-uppercase fw-semibold">{{ $product->brand_name ?? 'In-House' }}</span>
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
                                <a href="{{ route('client.product.detail', $product->slug) }}" class="btn btn-outline-primary btn-sm rounded-circle p-2" title="View Options">
                                    <i class="fa-solid fa-arrow-right"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</div>

<!-- Smart Feature 2: Trending Clothes Showcase -->
<div class="container py-5">
    <div class="d-flex justify-content-between align-items-end mb-4">
        <div>
            <span class="text-danger fw-bold text-uppercase small tracking-wider"><i class="fa-solid fa-fire me-1"></i> Hot Sellers</span>
            <h2 class="fw-bold text-dark serif-font mb-0">Trending This Week</h2>
            <p class="text-muted small mb-0">Top-rated outfits with maximum shopper views and sales volume</p>
        </div>
        <a href="{{ route('client.shop.index', ['sort' => 'trending']) }}" class="btn btn-outline-dark btn-sm rounded-pill px-3">
            All Trending <i class="fa-solid fa-arrow-right ms-1"></i>
        </a>
    </div>

    <div class="row g-4">
        @foreach($trendingProducts->take(4) as $product)
            <div class="col-lg-3 col-sm-6">
                <div class="product-card h-100">
                    <span class="product-badge-discount bg-danger"><i class="fa-solid fa-fire me-1"></i> Trending</span>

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
                            <a href="{{ route('client.product.detail', $product->slug) }}" class="btn btn-primary btn-sm rounded-circle p-2" title="Select Size & Color">
                                <i class="fa-solid fa-bag-shopping"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</div>

<!-- Promo Callout Banner -->
<div class="container pb-5">
    <div class="card border-0 rounded-4 overflow-hidden p-4 p-md-5 text-white" style="background: linear-gradient(135deg, #1e3a8a 0%, #0f172a 100%);">
        <div class="row align-items-center">
            <div class="col-lg-8">
                <span class="badge bg-warning text-dark text-uppercase px-3 py-1 mb-2 fw-bold">Live Inventory Architecture</span>
                <h2 class="display-6 fw-bold mb-2 serif-font">Are you a Retailer or Store Owner?</h2>
                <p class="text-white-50 lead mb-0">StyleStock integrates POS barcode counter checkout with online ecommerce storefront inventory in real-time.</p>
            </div>
            <div class="col-lg-4 text-lg-end mt-4 mt-lg-0">
                <a href="{{ route('login') }}" class="btn btn-warning btn-lg fw-bold rounded-pill px-4 shadow">
                    Launch Admin POS <i class="fa-solid fa-bolt ms-1"></i>
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
