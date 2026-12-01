@extends('layouts.client')

@section('title', 'Your Shopping Bag - StyleStock')

@section('content')
<div class="bg-light py-4 border-bottom mb-4">
    <div class="container">
        <h1 class="h3 fw-bold text-dark mb-0 serif-font">Shopping Bag</h1>
        <p class="text-muted small mb-0">Review apparel items, adjust quantities, and proceed to secure checkout</p>
    </div>
</div>

<div class="container pb-5">
    @if(empty($cart))
        <div class="text-center py-5">
            <div class="d-inline-flex p-4 rounded-circle bg-light text-muted mb-3 border">
                <i class="fa-solid fa-bag-shopping display-3"></i>
            </div>
            <h4 class="fw-bold text-dark">Your Shopping Bag is Empty</h4>
            <p class="text-muted small mb-4">You haven't added any clothing items to your shopping bag yet.</p>
            <a href="{{ route('client.shop.index') }}" class="btn btn-primary rounded-pill px-4 py-2 fw-semibold">
                Start Exploring Clothes <i class="fa-solid fa-arrow-right ms-2"></i>
            </a>
        </div>
    @else
        <div class="row g-4">
            <!-- Left: Cart Items List -->
            <div class="col-lg-8">
                <div class="card border rounded-3 shadow-sm mb-3">
                    <div class="card-header bg-white d-flex justify-content-between align-items-center py-3">
                        <span class="fw-bold text-dark">Bag Items ({{ count($cart) }})</span>
                        <a href="{{ route('client.cart.clear') }}" class="text-danger small text-decoration-none" onclick="return confirm('Clear entire shopping bag?');">
                            <i class="fa-solid fa-trash me-1"></i> Clear Bag
                        </a>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table align-middle mb-0">
                                <thead class="table-light small text-uppercase">
                                    <tr>
                                        <th>Product</th>
                                        <th class="text-end">Price</th>
                                        <th class="text-center" style="width: 140px;">Quantity</th>
                                        <th class="text-end">Total</th>
                                        <th style="width: 40px;"></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($cart as $item)
                                        <tr>
                                            <td>
                                                <div class="d-flex align-items-center gap-3">
                                                    <img src="{{ $item['image'] }}" alt="{{ $item['name'] }}" class="rounded object-fit-cover border" style="width: 64px; height: 64px;">
                                                    <div>
                                                        <h6 class="fw-bold mb-1 text-dark">{{ $item['name'] }}</h6>
                                                        <span class="badge bg-light text-dark border">Size: {{ $item['size'] }}</span>
                                                        <span class="badge bg-light text-dark border">Color: {{ $item['color'] }}</span>
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="text-end fw-semibold">₹{{ number_format($item['price'], 2) }}</td>
                                            <td class="text-center">
                                                <form action="{{ route('client.cart.update') }}" method="POST" class="d-inline">
                                                    @csrf
                                                    <input type="hidden" name="variant_id" value="{{ $item['variant_id'] }}">
                                                    <div class="input-group input-group-sm">
                                                        <input type="number" name="quantity" class="form-control text-center" value="{{ $item['quantity'] }}" min="1" max="{{ $item['max_stock'] }}" onchange="this.form.submit()">
                                                    </div>
                                                </form>
                                                <span class="text-muted small" style="font-size: 0.68rem;">{{ $item['max_stock'] }} in stock</span>
                                            </td>
                                            <td class="text-end fw-bold text-dark">₹{{ number_format($item['price'] * $item['quantity'], 2) }}</td>
                                            <td class="text-center">
                                                <a href="{{ route('client.cart.remove', $item['variant_id']) }}" class="btn btn-sm btn-link text-danger p-0" title="Remove item">
                                                    <i class="fa-solid fa-xmark fs-6"></i>
                                                </a>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <div class="d-flex justify-content-between align-items-center">
                    <a href="{{ route('client.shop.index') }}" class="btn btn-outline-dark btn-sm rounded-pill px-3">
                        <i class="fa-solid fa-arrow-left me-1"></i> Continue Shopping
                    </a>
                </div>
            </div>

            <!-- Right: Order Summary Box -->
            <div class="col-lg-4">
                <div class="card border rounded-3 shadow-sm p-4 bg-light">
                    <h5 class="fw-bold text-dark mb-3">Order Summary</h5>

                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted">Bag Subtotal:</span>
                        <strong class="text-dark">₹{{ number_format($subtotal, 2) }}</strong>
                    </div>

                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted">Estimated Delivery:</span>
                        @if($shipping == 0)
                            <span class="text-success fw-bold">FREE</span>
                        @else
                            <strong class="text-dark">₹{{ number_format($shipping, 2) }}</strong>
                        @endif
                    </div>

                    @if($shipping > 0)
                        <div class="alert alert-warning py-2 px-3 small border-0 mb-3">
                            <i class="fa-solid fa-truck-fast me-1"></i> Add items worth <strong>₹{{ number_format(1000 - $subtotal, 2) }}</strong> more for <strong>FREE Delivery!</strong>
                        </div>
                    @else
                        <div class="alert alert-success py-2 px-3 small border-0 mb-3">
                            <i class="fa-solid fa-circle-check me-1"></i> You've unlocked <strong>FREE Express Delivery!</strong>
                        </div>
                    @endif

                    <hr>

                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <span class="fw-bold fs-5 text-dark">Estimated Total:</span>
                        <span class="fw-bold fs-4 text-primary">₹{{ number_format($grandTotal, 2) }}</span>
                    </div>

                    <a href="{{ route('client.checkout.index') }}" class="btn btn-primary btn-lg w-100 rounded-pill fw-bold shadow-sm py-3 text-uppercase">
                        Proceed to Checkout <i class="fa-solid fa-lock ms-2"></i>
                    </a>

                    <div class="text-center mt-3 text-muted small">
                        <i class="fa-solid fa-shield-halved me-1 text-success"></i> 256-Bit SSL Encrypted Checkout
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>
@endsection
