@extends('layouts.client')

@section('title', 'Secure Checkout - StyleStock')

@section('content')
<div class="bg-light py-4 border-bottom mb-4">
    <div class="container">
        <h1 class="h3 fw-bold text-dark mb-0 serif-font">Secure Checkout</h1>
        <p class="text-muted small mb-0">Enter your shipping details and select preferred payment mode</p>
    </div>
</div>

<div class="container pb-5">
    <form action="{{ route('client.checkout.process') }}" method="POST">
        @csrf

        <div class="row g-4">
            <!-- Left: Delivery Information & Payment Method -->
            <div class="col-lg-8">
                <!-- Delivery Address Card -->
                <div class="card border rounded-3 shadow-sm p-4 mb-4">
                    <h5 class="fw-bold text-dark mb-3"><i class="fa-solid fa-location-dot text-primary me-2"></i> 1. Delivery Address</h5>

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold small">Full Name <span class="text-danger">*</span></label>
                            <input type="text" name="customer_name" class="form-control" value="{{ old('customer_name', $user->name ?? '') }}" placeholder="Enter recipient name" required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold small">Mobile Phone Number <span class="text-danger">*</span></label>
                            <input type="text" name="phone" class="form-control" value="{{ old('phone', $user->phone ?? '') }}" placeholder="10-digit mobile number" required>
                        </div>

                        <div class="col-12">
                            <label class="form-label fw-semibold small">Email Address <span class="text-danger">*</span></label>
                            <input type="email" name="email" class="form-control" value="{{ old('email', $user->email ?? '') }}" placeholder="order-confirmation@domain.com" required>
                            <span class="text-muted small">We will send invoice copy and dispatch notifications here.</span>
                        </div>

                        <div class="col-12">
                            <label class="form-label fw-semibold small">Street Address <span class="text-danger">*</span></label>
                            <textarea name="address" class="form-control" rows="2" placeholder="House/Flat number, Building name, Street" required>{{ old('address', $user->address ?? '') }}</textarea>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold small">City <span class="text-danger">*</span></label>
                            <input type="text" name="city" class="form-control" value="{{ old('city', $user->city ?? '') }}" placeholder="e.g. Mumbai, Pune, Delhi" required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold small">State <span class="text-danger">*</span></label>
                            <input type="text" name="state" class="form-control" value="{{ old('state', $user->state ?? '') }}" placeholder="e.g. Maharashtra, Gujarat" required>
                        </div>

                        <div class="col-12">
                            <label class="form-label fw-semibold small">Special Delivery Instructions (Optional)</label>
                            <input type="text" name="notes" class="form-control" placeholder="e.g. Leave at security desk, call before delivery" value="{{ old('notes') }}">
                        </div>
                    </div>
                </div>

                <!-- Payment Mode Selection -->
                <div class="card border rounded-3 shadow-sm p-4">
                    <h5 class="fw-bold text-dark mb-3"><i class="fa-solid fa-credit-card text-primary me-2"></i> 2. Payment Method</h5>

                    <div class="row g-3">
                        <div class="col-md-4">
                            <div class="card border p-3 h-100 bg-light">
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="payment_method" id="pay_upi" value="upi" checked>
                                    <label class="form-check-label fw-bold d-block" for="pay_upi">
                                        <i class="fa-solid fa-qrcode text-primary me-1"></i> UPI / QR Code
                                    </label>
                                    <span class="small text-muted d-block mt-1">Google Pay, PhonePe, Paytm QR</span>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="card border p-3 h-100 bg-light">
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="payment_method" id="pay_card" value="card">
                                    <label class="form-check-label fw-bold d-block" for="pay_card">
                                        <i class="fa-solid fa-credit-card text-info me-1"></i> Cards / NetBanking
                                    </label>
                                    <span class="small text-muted d-block mt-1">Visa, MasterCard, RuPay</span>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="card border p-3 h-100 bg-light">
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="payment_method" id="pay_cod" value="cod">
                                    <label class="form-check-label fw-bold d-block" for="pay_cod">
                                        <i class="fa-solid fa-hand-holding-dollar text-success me-1"></i> Cash on Delivery
                                    </label>
                                    <span class="small text-muted d-block mt-1">Pay cash when package arrives</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right: Order Summary Sidebar -->
            <div class="col-lg-4">
                <div class="card border rounded-3 shadow-sm p-4 bg-light">
                    <h5 class="fw-bold text-dark mb-3">Order Items ({{ count($cart) }})</h5>

                    <div class="mb-3" style="max-height: 220px; overflow-y: auto;">
                        @foreach($cart as $item)
                            <div class="d-flex justify-content-between align-items-center mb-2 pb-2 border-bottom">
                                <div class="d-flex align-items-center gap-2">
                                    <img src="{{ $item['image'] }}" alt="{{ $item['name'] }}" class="rounded object-fit-cover border" style="width: 44px; height: 44px;">
                                    <div>
                                        <h6 class="small fw-bold mb-0 text-dark text-truncate" style="max-width: 150px;">{{ $item['name'] }}</h6>
                                        <span class="text-muted" style="font-size: 0.72rem;">{{ $item['size'] }} | {{ $item['color'] }} x {{ $item['quantity'] }}</span>
                                    </div>
                                </div>
                                <span class="fw-semibold small">₹{{ number_format($item['price'] * $item['quantity'], 2) }}</span>
                            </div>
                        @endforeach
                    </div>

                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted small">Subtotal:</span>
                        <strong class="text-dark">₹{{ number_format($subtotal, 2) }}</strong>
                    </div>

                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted small">Express Delivery:</span>
                        @if($shipping == 0)
                            <span class="text-success fw-bold">FREE</span>
                        @else
                            <strong class="text-dark">₹{{ number_format($shipping, 2) }}</strong>
                        @endif
                    </div>

                    <hr>

                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <span class="fw-bold text-dark fs-5">Final Payable:</span>
                        <span class="fw-bold text-primary fs-4">₹{{ number_format($grandTotal, 2) }}</span>
                    </div>

                    <button type="submit" class="btn btn-primary btn-lg w-100 rounded-pill fw-bold shadow-sm py-3 text-uppercase">
                        Confirm & Place Order <i class="fa-solid fa-arrow-right ms-2"></i>
                    </button>

                    <div class="text-center mt-3 text-muted small">
                        <i class="fa-solid fa-lock text-success me-1"></i> Verified Safe & Secure Checkout
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>
@endsection
