<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'StyleStock - Smart Clothing & Fashion Store')</title>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=Playfair+Display:ital,wght@0,600;0,700;1,600&display=swap" rel="stylesheet">

    <!-- Bootstrap 5.3 & Font Awesome 6 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <style>
        :root {
            --ss-primary: #1e3a8a;
            --ss-primary-dark: #172554;
            --ss-accent: #f97316;
            --ss-dark: #0f172a;
            --ss-light-gray: #f8fafc;
            --ss-border: #e2e8f0;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            color: #1e293b;
            background-color: #ffffff;
            overflow-x: hidden;
        }

        .serif-font {
            font-family: 'Playfair Display', Georgia, serif;
        }

        /* Top Announcement */
        .announcement-bar {
            background: #0f172a;
            color: #e2e8f0;
            font-size: 0.82rem;
            padding: 0.45rem 0;
            font-weight: 500;
            letter-spacing: 0.02em;
        }

        /* Main Navbar */
        .store-navbar {
            background: #ffffff;
            border-bottom: 1px solid var(--ss-border);
            padding: 0.9rem 0;
            position: sticky;
            top: 0;
            z-index: 1020;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.03);
        }

        .brand-logo {
            font-size: 1.55rem;
            font-weight: 800;
            letter-spacing: -0.03em;
            color: var(--ss-primary);
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .brand-logo:hover {
            color: var(--ss-primary-dark);
        }

        .nav-menu-link {
            font-weight: 600;
            font-size: 0.95rem;
            color: #334155;
            padding: 0.5rem 0.9rem !important;
            transition: color 0.2s ease;
        }

        .nav-menu-link:hover, .nav-menu-link.active {
            color: var(--ss-primary) !important;
        }

        /* Buttons & Badges */
        .btn-theme {
            background-color: var(--ss-primary);
            color: #ffffff;
            border: 1px solid var(--ss-primary);
            font-weight: 600;
            border-radius: 8px;
            padding: 0.65rem 1.4rem;
            transition: all 0.2s;
        }

        .btn-theme:hover {
            background-color: var(--ss-primary-dark);
            color: #ffffff;
            box-shadow: 0 4px 12px rgba(30, 58, 138, 0.25);
        }

        .btn-theme-outline {
            background-color: transparent;
            color: var(--ss-primary);
            border: 2px solid var(--ss-primary);
            font-weight: 600;
            border-radius: 8px;
            padding: 0.6rem 1.3rem;
            transition: all 0.2s;
        }

        .btn-theme-outline:hover {
            background-color: var(--ss-primary);
            color: #ffffff;
        }

        /* Product Card */
        .product-card {
            border: 1px solid #eef2f6;
            border-radius: 12px;
            overflow: hidden;
            transition: all 0.25s ease;
            background: #ffffff;
            position: relative;
        }

        .product-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 12px 24px -8px rgba(0, 0, 0, 0.12);
            border-color: #cbd5e1;
        }

        .product-img-wrapper {
            position: relative;
            padding-top: 110%;
            overflow: hidden;
            background-color: #f1f5f9;
        }

        .product-img-wrapper img {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.4s ease;
        }

        .product-card:hover .product-img-wrapper img {
            transform: scale(1.05);
        }

        .product-badge-discount {
            position: absolute;
            top: 12px;
            left: 12px;
            background: #ef4444;
            color: #ffffff;
            font-size: 0.72rem;
            font-weight: 700;
            padding: 3px 8px;
            border-radius: 6px;
            z-index: 2;
        }

        .product-badge-season {
            position: absolute;
            top: 12px;
            right: 12px;
            background: rgba(15, 23, 42, 0.75);
            backdrop-filter: blur(4px);
            color: #ffffff;
            font-size: 0.7rem;
            font-weight: 600;
            padding: 3px 8px;
            border-radius: 6px;
            z-index: 2;
            text-transform: capitalize;
        }

        /* Footer */
        .store-footer {
            background: #0f172a;
            color: #94a3b8;
            padding: 4rem 0 2rem;
        }

        .footer-heading {
            color: #ffffff;
            font-weight: 700;
            font-size: 1.05rem;
            margin-bottom: 1.25rem;
        }

        .footer-link {
            color: #94a3b8;
            text-decoration: none;
            display: block;
            margin-bottom: 0.6rem;
            font-size: 0.9rem;
            transition: color 0.2s;
        }

        .footer-link:hover {
            color: #ffffff;
            padding-left: 3px;
        }
    </style>
    @yield('styles')
</head>
<body>

    <!-- Announcement Bar -->
    <div class="announcement-bar text-center">
        <div class="container d-flex justify-content-between align-items-center">
            <span class="d-none d-md-inline">✨ Smart Clothing Store — Live Stock Inventory Sync</span>
            <span class="mx-auto mx-md-0"><i class="fa-solid fa-truck-fast me-1 text-warning"></i> FREE Express Delivery on orders over ₹999</span>
            <span class="d-none d-md-inline"><i class="fa-solid fa-phone me-1"></i> Helpline: +91 98765 43210</span>
        </div>
    </div>

    <!-- Main Navigation Bar -->
    <header class="store-navbar">
        <div class="container">
            <div class="d-flex align-items-center justify-content-between">
                <!-- Mobile toggler -->
                <button class="navbar-toggler d-lg-none border-0 fs-4 p-0 text-dark" type="button" data-bs-toggle="offcanvas" data-bs-target="#mobileMenu">
                    <i class="fa-solid fa-bars"></i>
                </button>

                <!-- Brand Logo -->
                <a href="{{ route('client.home') }}" class="brand-logo">
                    <i class="fa-solid fa-shirt"></i>
                    <span>Style<span class="text-warning">Stock</span></span>
                </a>

                <!-- Desktop Nav Links -->
                <nav class="d-none d-lg-flex align-items-center gap-1">
                    <a href="{{ route('client.home') }}" class="nav-menu-link {{ request()->routeIs('client.home') ? 'active' : '' }}">Home</a>
                    <a href="{{ route('client.shop.index') }}" class="nav-menu-link {{ request()->routeIs('client.shop.index') && !request()->filled('category') ? 'active' : '' }}">All Shop</a>
                    <a href="{{ route('client.shop.index', ['category' => 'mens-wear']) }}" class="nav-menu-link {{ request('category') == 'mens-wear' ? 'active' : '' }}">Men</a>
                    <a href="{{ route('client.shop.index', ['category' => 'womens-wear']) }}" class="nav-menu-link {{ request('category') == 'womens-wear' ? 'active' : '' }}">Women</a>
                    <a href="{{ route('client.shop.index', ['category' => 'kids-wear']) }}" class="nav-menu-link {{ request('category') == 'kids-wear' ? 'active' : '' }}">Kids</a>
                    <a href="{{ route('client.shop.index', ['category' => 'accessories']) }}" class="nav-menu-link {{ request('category') == 'accessories' ? 'active' : '' }}">Accessories</a>
                    <a href="{{ route('client.about') }}" class="nav-menu-link {{ request()->routeIs('client.about') ? 'active' : '' }}">About Us</a>
                    <a href="{{ route('client.contact') }}" class="nav-menu-link {{ request()->routeIs('client.contact') ? 'active' : '' }}">Contact</a>
                </nav>

                <!-- Right Actions: Search, Wishlist, Cart, Account -->
                <div class="d-flex align-items-center gap-3">
                    <!-- Search Icon / Input -->
                    <form action="{{ route('client.shop.index') }}" method="GET" class="d-none d-xl-flex">
                        <div class="input-group input-group-sm" style="width: 220px;">
                            <input type="text" name="search" class="form-control" placeholder="Search clothes..." value="{{ request('search') }}">
                            <button class="btn btn-outline-secondary" type="submit"><i class="fa-solid fa-magnifying-glass"></i></button>
                        </div>
                    </form>

                    <!-- Wishlist -->
                    <a href="{{ route('client.account.wishlist') }}" class="btn btn-light rounded-circle p-2 position-relative" title="Wishlist">
                        <i class="fa-regular fa-heart fs-6 text-dark"></i>
                    </a>

                    <!-- Shopping Cart -->
                    @php
                        $cart = session()->get('cart', []);
                        $cartCount = array_sum(array_column($cart, 'quantity'));
                    @endphp
                    <a href="{{ route('client.cart.index') }}" class="btn btn-light rounded-circle p-2 position-relative" title="Shopping Bag">
                        <i class="fa-solid fa-bag-shopping fs-6 text-dark"></i>
                        @if($cartCount > 0)
                            <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" style="font-size: 0.65rem;">
                                {{ $cartCount }}
                            </span>
                        @endif
                    </a>

                    <!-- User Account Dropdown -->
                    @auth
                        <div class="dropdown">
                            <button class="btn btn-light btn-sm border rounded-pill px-3 py-1 dropdown-toggle d-flex align-items-center gap-2" data-bs-toggle="dropdown">
                                <i class="fa-solid fa-user-circle text-primary fs-6"></i>
                                <span class="fw-semibold small d-none d-sm-inline">{{ Str::limit(Auth::user()->name, 12) }}</span>
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end shadow border-0 mt-2">
                                <li><h6 class="dropdown-header">{{ Auth::user()->name }} ({{ ucfirst(Auth::user()->role) }})</h6></li>
                                @if(Auth::user()->isStaff())
                                    <li><a class="dropdown-item fw-bold text-primary" href="{{ route('admin.dashboard') }}"><i class="fa-solid fa-gauge-high me-2"></i>Admin Dashboard</a></li>
                                    <li><a class="dropdown-item" href="{{ route('admin.pos') }}"><i class="fa-solid fa-cash-register me-2"></i>POS Billing</a></li>
                                    <li><hr class="dropdown-divider"></li>
                                @endif
                                <li><a class="dropdown-item" href="{{ route('client.account.orders') }}"><i class="fa-solid fa-box me-2 text-muted"></i>My Orders</a></li>
                                <li><a class="dropdown-item" href="{{ route('client.account.profile') }}"><i class="fa-solid fa-gear me-2 text-muted"></i>My Profile</a></li>
                                <li><a class="dropdown-item" href="{{ route('client.account.wishlist') }}"><i class="fa-solid fa-heart me-2 text-muted"></i>My Wishlist</a></li>
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <form action="{{ route('logout') }}" method="POST">
                                        @csrf
                                        <button type="submit" class="dropdown-item text-danger"><i class="fa-solid fa-right-from-bracket me-2"></i>Log Out</button>
                                    </form>
                                </li>
                            </ul>
                        </div>
                    @else
                        <a href="{{ route('login') }}" class="btn btn-outline-primary btn-sm fw-semibold rounded-pill px-3">
                            <i class="fa-solid fa-user me-1"></i> Sign In
                        </a>
                    @endauth
                </div>
            </div>
        </div>
    </header>

    <!-- Mobile Offcanvas Menu -->
    <div class="offcanvas offcanvas-start" tabindex="-1" id="mobileMenu">
        <div class="offcanvas-header border-bottom">
            <h5 class="offcanvas-title brand-logo"><i class="fa-solid fa-shirt"></i> Style<span class="text-warning">Stock</span></h5>
            <button type="button" class="btn-close" data-bs-dismiss="offcanvas"></button>
        </div>
        <div class="offcanvas-body p-0">
            <div class="p-3 border-bottom">
                <form action="{{ route('client.shop.index') }}" method="GET">
                    <div class="input-group">
                        <input type="text" name="search" class="form-control" placeholder="Search styles...">
                        <button class="btn btn-primary" type="submit"><i class="fa-solid fa-magnifying-glass"></i></button>
                    </div>
                </form>
            </div>
            <div class="list-group list-group-flush">
                <a href="{{ route('client.home') }}" class="list-group-item list-group-item-action py-3 fw-semibold"><i class="fa-solid fa-house me-3 text-primary"></i> Home</a>
                <a href="{{ route('client.shop.index') }}" class="list-group-item list-group-item-action py-3 fw-semibold"><i class="fa-solid fa-grid-2 me-3 text-primary"></i> All Shop</a>
                <a href="{{ route('client.shop.index', ['category' => 'mens-wear']) }}" class="list-group-item list-group-item-action py-3 fw-semibold"><i class="fa-solid fa-mars me-3 text-primary"></i> Men's Wear</a>
                <a href="{{ route('client.shop.index', ['category' => 'womens-wear']) }}" class="list-group-item list-group-item-action py-3 fw-semibold"><i class="fa-solid fa-venus me-3 text-primary"></i> Women's Wear</a>
                <a href="{{ route('client.shop.index', ['category' => 'kids-wear']) }}" class="list-group-item list-group-item-action py-3 fw-semibold"><i class="fa-solid fa-child me-3 text-primary"></i> Kids' Wear</a>
                <a href="{{ route('client.shop.index', ['category' => 'accessories']) }}" class="list-group-item list-group-item-action py-3 fw-semibold"><i class="fa-solid fa-gem me-3 text-primary"></i> Accessories</a>
                <a href="{{ route('client.about') }}" class="list-group-item list-group-item-action py-3 fw-semibold"><i class="fa-solid fa-circle-info me-3 text-primary"></i> About Us</a>
                <a href="{{ route('client.contact') }}" class="list-group-item list-group-item-action py-3 fw-semibold"><i class="fa-solid fa-envelope me-3 text-primary"></i> Contact</a>
            </div>
        </div>
    </div>

    <!-- Flash Alerts -->
    <div class="container mt-3">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
                <i class="fa-solid fa-circle-check me-2"></i> {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show shadow-sm" role="alert">
                <i class="fa-solid fa-circle-exclamation me-2"></i> {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if(session('info'))
            <div class="alert alert-info alert-dismissible fade show shadow-sm" role="alert">
                <i class="fa-solid fa-circle-info me-2"></i> {{ session('info') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif
    </div>

    <!-- Main Storefront Content -->
    <main>
        @yield('content')
    </main>

    <!-- Store Footer -->
    <footer class="store-footer mt-5">
        <div class="container">
            <div class="row g-4 pb-4">
                <div class="col-lg-4 col-md-6">
                    <a href="{{ route('client.home') }}" class="brand-logo text-white mb-3">
                        <i class="fa-solid fa-shirt text-warning"></i>
                        <span>Style<span class="text-warning">Stock</span></span>
                    </a>
                    <p class="small text-muted pe-lg-4">
                        StyleStock is a next-generation Smart Clothing Inventory & Fashion Retail platform. Featuring live multi-variant stock synchronization, smart seasonal recommendations, and point-of-sale integration.
                    </p>
                    <div class="d-flex gap-2 mt-3">
                        <a href="#" class="btn btn-outline-light btn-sm rounded-circle" style="width: 36px; height: 36px;"><i class="fa-brands fa-facebook-f"></i></a>
                        <a href="#" class="btn btn-outline-light btn-sm rounded-circle" style="width: 36px; height: 36px;"><i class="fa-brands fa-instagram"></i></a>
                        <a href="#" class="btn btn-outline-light btn-sm rounded-circle" style="width: 36px; height: 36px;"><i class="fa-brands fa-whatsapp"></i></a>
                        <a href="#" class="btn btn-outline-light btn-sm rounded-circle" style="width: 36px; height: 36px;"><i class="fa-brands fa-twitter"></i></a>
                    </div>
                </div>

                <div class="col-lg-2 col-md-6 col-6">
                    <h6 class="footer-heading">Collections</h6>
                    <a href="{{ route('client.shop.index', ['category' => 'mens-wear']) }}" class="footer-link">Men's Wear</a>
                    <a href="{{ route('client.shop.index', ['category' => 'womens-wear']) }}" class="footer-link">Women's Wear</a>
                    <a href="{{ route('client.shop.index', ['category' => 'kids-wear']) }}" class="footer-link">Kids' Wear</a>
                    <a href="{{ route('client.shop.index', ['category' => 'accessories']) }}" class="footer-link">Accessories</a>
                    <a href="{{ route('client.shop.index', ['sort' => 'trending']) }}" class="footer-link">Trending Now</a>
                </div>

                <div class="col-lg-2 col-md-6 col-6">
                    <h6 class="footer-heading">Quick Links</h6>
                    <a href="{{ route('client.shop.index') }}" class="footer-link">Browse All Products</a>
                    <a href="{{ route('client.about') }}" class="footer-link">About StyleStock</a>
                    <a href="{{ route('client.contact') }}" class="footer-link">Customer Support</a>
                    <a href="{{ route('client.account.orders') }}" class="footer-link">Track Orders</a>
                    <a href="{{ route('login') }}" class="footer-link">Admin / Staff Login</a>
                </div>

                <div class="col-lg-4 col-md-6">
                    <h6 class="footer-heading">Store Information</h6>
                    <p class="small text-muted mb-2"><i class="fa-solid fa-location-dot me-2 text-warning"></i> Fashion Avenue, Bandra West, Mumbai, MH - 400050</p>
                    <p class="small text-muted mb-2"><i class="fa-solid fa-phone me-2 text-warning"></i> +91 98765 43210 (10 AM - 8 PM)</p>
                    <p class="small text-muted mb-3"><i class="fa-solid fa-envelope me-2 text-warning"></i> support@stylestock.com</p>

                    <div class="p-3 rounded bg-dark border border-secondary border-opacity-25">
                        <span class="small fw-bold text-white d-block mb-1">Guaranteed Safe Checkout</span>
                        <div class="d-flex gap-2 fs-4 text-secondary">
                            <i class="fa-brands fa-cc-visa"></i>
                            <i class="fa-brands fa-cc-mastercard"></i>
                            <i class="fa-brands fa-google-pay"></i>
                            <i class="fa-solid fa-money-bill-wave"></i>
                            <i class="fa-solid fa-qrcode"></i>
                        </div>
                    </div>
                </div>
            </div>

            <hr class="border-secondary my-4 opacity-25">

            <div class="d-flex flex-column flex-md-row justify-content-between align-items-center small text-muted">
                <p class="mb-md-0">&copy; {{ date('Y') }} StyleStock Retail Technologies. All rights reserved.</p>
                <div class="d-flex gap-3">
                    <a href="#" class="text-muted text-decoration-none">Privacy Policy</a>
                    <a href="#" class="text-muted text-decoration-none">Terms of Service</a>
                    <a href="#" class="text-muted text-decoration-none">Shipping & Returns</a>
                </div>
            </div>
        </div>
    </footer>

    <!-- Bootstrap 5.3 Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @yield('scripts')
</body>
</html>
