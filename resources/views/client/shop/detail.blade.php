@extends('layouts.client')

@section('title', $product->product_name . ' - StyleStock')

@section('content')
<div class="bg-light py-3 border-bottom mb-4">
    <div class="container">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb small mb-0">
                <li class="breadcrumb-item"><a href="{{ route('client.home') }}" class="text-decoration-none">Home</a></li>
                <li class="breadcrumb-item"><a href="{{ route('client.shop.index') }}" class="text-decoration-none">Shop</a></li>
                <li class="breadcrumb-item"><a href="{{ route('client.shop.index', ['category' => $product->category->slug ?? '']) }}" class="text-decoration-none">{{ $product->category->category_name ?? 'Apparel' }}</a></li>
                <li class="breadcrumb-item active text-truncate" style="max-width: 250px;">{{ $product->product_name }}</li>
            </ol>
        </nav>
    </div>
</div>

<div class="container pb-5">
    <div class="row g-5">
        <!-- Left: Product Image Gallery -->
        <div class="col-lg-6">
            <div class="card border rounded-4 overflow-hidden shadow-sm p-2 bg-light">
                <img src="{{ $product->image_url }}" alt="{{ $product->product_name }}" id="main-product-img" class="img-fluid rounded-3 w-100 object-fit-cover" style="max-height: 520px;">
            </div>
        </div>

        <!-- Right: Product Purchase Details -->
        <div class="col-lg-6">
            <div class="ps-lg-3">
                <div class="d-flex align-items-center gap-2 mb-2">
                    <span class="badge bg-primary text-uppercase">{{ $product->category->category_name ?? 'Garments' }}</span>
                    <span class="badge bg-light text-dark border">{{ $product->brand_name ?? 'In-House' }}</span>
                    @if($product->is_trending)
                        <span class="badge bg-danger text-uppercase"><i class="fa-solid fa-fire me-1"></i> Trending</span>
                    @endif
                </div>

                <h2 class="fw-bold text-dark serif-font mb-2">{{ $product->product_name }}</h2>
                <div class="small text-muted mb-3 font-monospace">Product SKU: {{ $product->product_code }}</div>

                <!-- Pricing Display -->
                <div class="d-flex align-items-center gap-3 mb-4 p-3 bg-light rounded-3 border">
                    <h3 class="fw-bold text-primary mb-0">₹{{ number_format($product->active_price, 2) }}</h3>
                    @if($product->has_discount)
                        <span class="text-muted text-decoration-line-through fs-5">₹{{ number_format($product->selling_price, 2) }}</span>
                        <span class="badge bg-danger rounded-pill px-3 py-1">{{ $product->discount_percentage }}% OFF</span>
                    @endif
                    <span class="ms-auto small text-muted"><i class="fa-solid fa-truck-fast text-success me-1"></i> Fast Delivery</span>
                </div>

                <!-- Variant Selection Form -->
                <form action="{{ route('client.cart.add') }}" method="POST" id="add-to-cart-form">
                    @csrf

                    <!-- Variant Selector Options -->
                    <div class="mb-4">
                        <label class="form-label fw-bold text-dark small text-uppercase">1. Select Size & Color Combination <span class="text-danger">*</span></label>
                        
                        <div class="d-flex flex-column gap-2" id="variants-list">
                            @foreach($product->variants as $idx => $v)
                                <div class="form-check p-0">
                                    <input type="radio" class="btn-check variant-radio" name="variant_id" id="v_{{ $v->id }}" value="{{ $v->id }}" 
                                        data-stock="{{ $v->quantity }}" 
                                        data-sku="{{ $v->sku }}"
                                        {{ $loop->first && $v->quantity > 0 ? 'checked' : '' }}
                                        {{ $v->quantity <= 0 ? 'disabled' : '' }} required>
                                    <label class="btn btn-outline-secondary w-100 text-start d-flex justify-content-between align-items-center p-2 rounded-3 {{ $v->quantity <= 0 ? 'opacity-50' : '' }}" for="v_{{ $v->id }}">
                                        <div>
                                            <span class="fw-bold text-dark me-2">Size: {{ $v->size }}</span>
                                            <span class="badge bg-light text-dark border">{{ $v->color }}</span>
                                            <span class="text-muted small ms-2 font-monospace">({{ $v->sku }})</span>
                                        </div>
                                        <div>
                                            @if($v->quantity <= 0)
                                                <span class="badge bg-secondary">Out of Stock</span>
                                            @elseif($v->quantity <= $v->reorder_level)
                                                <span class="badge bg-danger">Only {{ $v->quantity }} left!</span>
                                            @else
                                                <span class="badge bg-success-subtle text-success border">In Stock ({{ $v->quantity }})</span>
                                            @endif
                                        </div>
                                    </label>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <!-- Quantity -->
                    <div class="row align-items-center mb-4">
                        <div class="col-sm-4">
                            <label class="form-label fw-bold text-dark small text-uppercase">2. Quantity</label>
                            <div class="input-group">
                                <button type="button" class="btn btn-outline-secondary" onclick="stepQty(-1)">-</button>
                                <input type="number" name="quantity" id="quantity" class="form-control text-center fw-bold" value="1" min="1" max="50">
                                <button type="button" class="btn btn-outline-secondary" onclick="stepQty(1)">+</button>
                            </div>
                        </div>
                        <div class="col-sm-8 pt-3 pt-sm-0">
                            <span class="small text-muted d-block" id="stock-feedback"><i class="fa-solid fa-circle-check text-success me-1"></i> Live inventory synced with StyleStock warehouse</span>
                        </div>
                    </div>

                    <!-- Action Buttons -->
                    <div class="d-flex flex-wrap gap-2 mb-4">
                        <button type="submit" class="btn btn-primary btn-lg fw-bold flex-grow-1 rounded-pill shadow-sm py-3" id="cart-submit-btn">
                            <i class="fa-solid fa-bag-shopping me-2"></i> Add to Shopping Bag
                        </button>

                        <button type="button" class="btn btn-outline-danger btn-lg rounded-pill px-4" onclick="toggleWishlist({{ $product->id }})" title="Save to Wishlist">
                            <i class="fa-regular fa-heart"></i>
                        </button>
                    </div>
                </form>

                <!-- Product Features Tabs -->
                <ul class="nav nav-tabs" id="myTab" role="tablist">
                    <li class="nav-item">
                        <button class="nav-link active fw-semibold small" data-bs-toggle="tab" data-bs-target="#descTab">Description</button>
                    </li>
                    <li class="nav-item">
                        <button class="nav-link fw-semibold small" data-bs-toggle="tab" data-bs-target="#detailsTab">Specifications</button>
                    </li>
                    <li class="nav-item">
                        <button class="nav-link fw-semibold small" data-bs-toggle="tab" data-bs-target="#shippingTab">Delivery & Returns</button>
                    </li>
                </ul>
                <div class="tab-content p-3 border border-top-0 rounded-bottom bg-white small text-muted" id="myTabContent">
                    <div class="tab-pane fade show active" id="descTab">
                        <p class="mb-0">{{ $product->description ?? 'Crafted with premium quality fabric for enhanced durability and fashionable everyday comfort. StyleStock garments undergo strict quality inspection.' }}</p>
                    </div>
                    <div class="tab-pane fade" id="detailsTab">
                        <ul class="list-unstyled mb-0">
                            <li><strong>Season:</strong> {{ ucfirst(str_replace('_', ' ', $product->season)) }}</li>
                            <li><strong>Brand:</strong> {{ $product->brand_name ?? 'In-House' }}</li>
                            <li><strong>Fabric Feel:</strong> Breathable, Pre-shrunk & Color-fast</li>
                            <li><strong>Care:</strong> Machine wash cold with like colors, tumble dry low</li>
                        </ul>
                    </div>
                    <div class="tab-pane fade" id="shippingTab">
                        <p class="mb-1"><i class="fa-solid fa-check text-success me-1"></i> Express Dispatch within 24 hours of order.</p>
                        <p class="mb-0"><i class="fa-solid fa-check text-success me-1"></i> Easy 7-day size return and exchange policy.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Related Products -->
    @if($relatedProducts->isNotEmpty())
        <div class="mt-5 pt-4 border-top">
            <h4 class="fw-bold serif-font mb-4">You May Also Like</h4>
            <div class="row g-4">
                @foreach($relatedProducts as $rp)
                    <div class="col-lg-3 col-sm-6">
                        <div class="product-card h-100">
                            <div class="product-img-wrapper">
                                <a href="{{ route('client.product.detail', $rp->slug) }}">
                                    <img src="{{ $rp->image_url }}" alt="{{ $rp->product_name }}">
                                </a>
                            </div>
                            <div class="p-3">
                                <span class="text-muted small text-uppercase">{{ $rp->brand_name ?? 'In-House' }}</span>
                                <h6 class="fw-bold text-truncate mb-1">
                                    <a href="{{ route('client.product.detail', $rp->slug) }}" class="text-dark text-decoration-none">
                                        {{ $rp->product_name }}
                                    </a>
                                </h6>
                                <div class="fw-bold text-primary mt-2">₹{{ number_format($rp->active_price, 2) }}</div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @endif
</div>
@endsection

@section('scripts')
<script>
    function stepQty(delta) {
        const input = document.getElementById('quantity');
        let val = parseInt(input.value) || 1;
        val += delta;
        if (val < 1) val = 1;
        input.value = val;
    }

    function toggleWishlist(productId) {
        @auth
            fetch("{{ url('/wishlist/toggle') }}/" + productId, {
                method: "POST",
                headers: {
                    "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                    "Accept": "application/json"
                }
            })
            .then(res => res.json())
            .then(data => {
                alert(data.message);
            });
        @else
            window.location.href = "{{ route('login') }}";
        @endauth
    }
</script>
@endsection
