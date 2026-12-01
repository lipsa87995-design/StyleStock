@extends('layouts.client')

@section('title', 'Profile Settings - StyleStock')

@section('content')
<div class="bg-light py-4 border-bottom mb-4">
    <div class="container">
        <h1 class="h3 fw-bold text-dark mb-0 serif-font">Profile Settings</h1>
        <p class="text-muted small mb-0">Update your account information, default delivery address, and security password</p>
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
                    <a href="{{ route('client.account.profile') }}" class="list-group-item list-group-item-action fw-bold active"><i class="fa-solid fa-gear me-2"></i> Profile Settings</a>
                    <a href="{{ route('client.account.wishlist') }}" class="list-group-item list-group-item-action"><i class="fa-solid fa-heart me-2"></i> My Wishlist</a>
                    <a href="{{ route('client.shop.index') }}" class="list-group-item list-group-item-action"><i class="fa-solid fa-bag-shopping me-2"></i> Browse Styles</a>
                </div>
            </div>
        </div>

        <div class="col-lg-9">
            <div class="card border rounded-3 shadow-sm">
                <div class="card-header bg-white py-3">
                    <span class="fw-bold text-dark">Personal Information & Address</span>
                </div>
                <div class="card-body p-4">
                    <form action="{{ route('client.account.update_profile') }}" method="POST">
                        @csrf
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label fw-semibold small">Full Name <span class="text-danger">*</span></label>
                                <input type="text" name="name" class="form-control" value="{{ old('name', $user->name) }}" required>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-semibold small">Email Address</label>
                                <input type="email" class="form-control bg-light" value="{{ $user->email }}" readonly disabled>
                                <span class="text-muted small">Email cannot be modified directly.</span>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-semibold small">Phone Number</label>
                                <input type="text" name="phone" class="form-control" value="{{ old('phone', $user->phone) }}">
                            </div>

                            <div class="col-12">
                                <label class="form-label fw-semibold small">Default Delivery Address</label>
                                <textarea name="address" class="form-control" rows="2">{{ old('address', $user->address) }}</textarea>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-semibold small">City</label>
                                <input type="text" name="city" class="form-control" value="{{ old('city', $user->city) }}">
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-semibold small">State</label>
                                <input type="text" name="state" class="form-control" value="{{ old('state', $user->state) }}">
                            </div>

                            <div class="col-12 pt-3 border-top">
                                <h6 class="fw-bold small text-muted text-uppercase mb-3">Change Password (Leave blank to keep current)</h6>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-semibold small">New Password</label>
                                <input type="password" name="password" class="form-control" placeholder="••••••••">
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-semibold small">Confirm New Password</label>
                                <input type="password" name="password_confirmation" class="form-control" placeholder="••••••••">
                            </div>
                        </div>

                        <div class="mt-4 pt-3 border-top">
                            <button type="submit" class="btn btn-primary fw-semibold rounded-pill px-4">
                                <i class="fa-solid fa-check me-1"></i> Save Changes
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
