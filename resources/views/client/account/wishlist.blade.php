@extends('layouts.client')

@section('title', 'My Wishlist - StyleStock')

@section('content')
<div class="bg-light py-4 border-bottom mb-4">
    <div class="container">
        <h1 class="h3 fw-bold text-dark mb-0 serif-font">My Wishlist</h1>
        <p class="text-muted small mb-0">Saved styles and favorite apparel you plan to purchase</p>
    </div>
</div>

<div class="container pb-5">
    <div class="row g-4">
        <!-- Account Sidebar -->
        <div class="col-lg-3">
            <div class="card border rounded-3 p-3 shadow-sm bg-white">
                <div class="d-flex align-items-center gap-3 mb-3 pb-3 border-bottom">
                    <div class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center fw-bold fs-5" style="width: 44px; height: 44px;">
                        {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                    </div>
                    <div>
                        <h6 class="fw-bold mb-0 text-dark">{{ Auth::user()->name }}</h6>
                        <span class="text-muted small">{{ Auth::user()->email }}</span>
                    </div>
                </div>

                <div class="list-group list-group-flush small">
                    <a href="{{ route('client.account.orders') }}" class="list-group-item list-group-item-action"><i class="fa-solid fa-box me-2"></i> My Orders</a>
                    <a href="{{ route('client.account.profile') }}" class="list-group-item list-group-item-action"><i class="fa-solid fa-gear me-2"></i> Profile Settings</a>
                    <a href="{{ route('client.account.wishlist') }}" class="list-group-item list-group-item-action fw-bold active"><i class="fa-solid fa-heart me-2"></i> My Wishlist</a>
                    <a href="{{ route('client.shop.index') }}" class="list-group-item list-group-item-action"><i class="fa-solid fa-bag-shopping me-2"></i> Browse Styles</a>
                </div>
            </div>
        </div>

        <div class="col-lg-9">
            <div class="card border rounded-3 shadow-sm">
                <div class="card-header bg-white py-3">
                    <span class="fw-bold text-dark">Saved Clothing Items ({{ $wishlists->count() }})</span>
                </div>
                <div class="card-body p-4">
                    @if($wishlists->isEmpty())
                        <div class="text-center py-5 text-muted">
                            <i class="fa-regular fa-heart display-4 mb-3 d-block opacity-50"></i>
                            <h6>Your wishlist is currently empty.</h6>
                            <p class="small text-muted mb-3">Found something you like? Click the heart icon on any product to save it here.</p>
                            <a href="{{ route('client.shop.index') }}" class="btn btn-primary btn-sm rounded-pill px-4">Browse Collection</a>
                        </div>
                    @else
                        <div class="row g-4">
                            @foreach($wishlists as $w)
                                @if($w->product)
                                    <div class="col-md-4 col-sm-6">
                                        <div class="product-card h-100">
                                            <div class="product-img-wrapper">
                                                <a href="{{ route('client.product.detail', $w->product->slug) }}">
                                                    <img src="{{ $w->product->image_url }}" alt="{{ $w->product->product_name }}">
                                                </a>
                                            </div>
                                            <div class="p-3">
                                                <span class="text-muted small text-uppercase">{{ $w->product->category->category_name ?? '' }}</span>
                                                <h6 class="fw-bold text-truncate mb-1">
                                                    <a href="{{ route('client.product.detail', $w->product->slug) }}" class="text-dark text-decoration-none">
                                                        {{ $w->product->product_name }}
                                                    </a>
                                                </h6>
                                                <div class="d-flex justify-content-between align-items-center mt-2">
                                                    <span class="fw-bold text-primary">₹{{ number_format($w->product->active_price, 2) }}</span>
                                                    <a href="{{ route('client.product.detail', $w->product->slug) }}" class="btn btn-outline-primary btn-sm rounded-pill px-3">
                                                        View Options
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endif
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
