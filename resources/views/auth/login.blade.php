@extends('layouts.client')

@section('title', 'Sign In - StyleStock')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-5 col-md-8">
            <div class="card border-0 shadow-lg rounded-4 overflow-hidden">
                <div class="bg-primary bg-gradient text-white text-center p-4">
                    <div class="d-inline-flex p-3 rounded-circle bg-white text-primary mb-2 shadow-sm">
                        <i class="fa-solid fa-shirt fs-3"></i>
                    </div>
                    <h3 class="fw-bold mb-1">Welcome Back</h3>
                    <p class="text-white-50 small mb-0">Sign in to your StyleStock account (Admin, Staff, or Customer)</p>
                </div>

                <div class="card-body p-4 p-md-5">
                    <!-- Quick Demo Credentials Box -->
                    <div class="alert alert-light border shadow-sm mb-4">
                        <div class="d-flex align-items-center justify-content-between mb-2">
                            <span class="small fw-bold text-dark"><i class="fa-solid fa-key text-warning me-1"></i> Quick Demo Logins:</span>
                            <span class="badge bg-primary text-uppercase" style="font-size: 0.65rem;">1-Click Fill</span>
                        </div>
                        <div class="d-flex flex-wrap gap-2">
                            <button type="button" class="btn btn-sm btn-outline-dark" onclick="fillCreds('admin@stylestock.com', 'password123')">
                                <i class="fa-solid fa-shield-halved me-1 text-danger"></i> Admin
                            </button>
                            <button type="button" class="btn btn-sm btn-outline-dark" onclick="fillCreds('staff@stylestock.com', 'password123')">
                                <i class="fa-solid fa-user-tie me-1 text-primary"></i> Staff
                            </button>
                            <button type="button" class="btn btn-sm btn-outline-dark" onclick="fillCreds('customer@stylestock.com', 'password123')">
                                <i class="fa-solid fa-bag-shopping me-1 text-success"></i> Customer
                            </button>
                        </div>
                    </div>

                    <form action="{{ route('login.post') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label fw-semibold small">Email Address</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-end-0"><i class="fa-solid fa-envelope text-muted"></i></span>
                                <input type="email" name="email" id="email" class="form-control border-start-0 @error('email') is-invalid @enderror" placeholder="name@domain.com" value="{{ old('email') }}" required autofocus>
                            </div>
                            @error('email')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <div class="d-flex justify-content-between">
                                <label class="form-label fw-semibold small">Password</label>
                            </div>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-end-0"><i class="fa-solid fa-lock text-muted"></i></span>
                                <input type="password" name="password" id="password" class="form-control border-start-0 @error('password') is-invalid @enderror" placeholder="••••••••" required>
                            </div>
                            @error('password')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="remember" id="remember">
                                <label class="form-check-label small text-muted" for="remember">Keep me logged in</label>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-primary w-100 py-2 fw-semibold rounded-3 shadow-sm">
                            <i class="fa-solid fa-right-to-bracket me-2"></i> Sign In
                        </button>
                    </form>

                    <div class="text-center mt-4 pt-2 border-top">
                        <p class="small text-muted mb-0">Don't have a customer account? <a href="{{ route('register') }}" class="fw-bold text-primary text-decoration-none">Create Account</a></p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    function fillCreds(email, password) {
        document.getElementById('email').value = email;
        document.getElementById('password').value = password;
    }
</script>
@endsection
