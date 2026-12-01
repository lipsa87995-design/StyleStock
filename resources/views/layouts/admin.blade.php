<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin Dashboard') - StyleStock Clothing Inventory</title>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Bootstrap 5.3 & Font Awesome 6 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <style>
        :root {
            --ss-primary: #1e3a8a;       /* Deep Navy Blue */
            --ss-primary-hover: #172554;
            --ss-secondary: #0ea5e9;     /* Vibrant Sky Blue */
            --ss-bg: #f8fafc;            /* Clean light gray background */
            --ss-sidebar-bg: #0f172a;    /* Sleek slate dark sidebar */
            --ss-card-border: #e2e8f0;
            --ss-text-main: #1e293b;
            --ss-text-muted: #64748b;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: var(--ss-bg);
            color: var(--ss-text-main);
            overflow-x: hidden;
        }

        /* Sidebar Styling */
        #sidebar-wrapper {
            width: 260px;
            min-height: 100vh;
            background-color: var(--ss-sidebar-bg);
            color: #e2e8f0;
            transition: all 0.3s;
            position: fixed;
            top: 0;
            bottom: 0;
            left: 0;
            z-index: 1000;
            overflow-y: auto;
        }

        #sidebar-wrapper .sidebar-heading {
            padding: 1.25rem 1.5rem;
            font-size: 1.25rem;
            font-weight: 700;
            color: #ffffff;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .sidebar-nav {
            padding: 1rem 0;
        }

        .nav-category {
            font-size: 0.72rem;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            color: #94a3b8;
            padding: 0.8rem 1.5rem 0.3rem;
            font-weight: 700;
        }

        .sidebar-link {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 0.65rem 1.5rem;
            color: #cbd5e1;
            text-decoration: none;
            font-size: 0.92rem;
            font-weight: 500;
            transition: all 0.2s ease-in-out;
            border-left: 3px solid transparent;
        }

        .sidebar-link:hover {
            color: #ffffff;
            background: rgba(255, 255, 255, 0.06);
            border-left-color: var(--ss-secondary);
        }

        .sidebar-link.active {
            color: #ffffff;
            background: rgba(14, 165, 233, 0.15);
            border-left-color: var(--ss-secondary);
            font-weight: 600;
        }

        .sidebar-link i {
            width: 20px;
            text-align: center;
            font-size: 1.05rem;
        }

        /* Main Content wrapper */
        #page-content-wrapper {
            margin-left: 260px;
            width: calc(100% - 260px);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            transition: all 0.3s;
        }

        /* Top Navbar */
        .admin-navbar {
            background: #ffffff;
            border-bottom: 1px solid var(--ss-card-border);
            padding: 0.8rem 1.8rem;
            position: sticky;
            top: 0;
            z-index: 999;
        }

        /* Cards & UI elements */
        .card {
            border: 1px solid var(--ss-card-border);
            border-radius: 12px;
            box-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.05);
            background: #ffffff;
        }

        .card-header {
            background: #ffffff;
            border-bottom: 1px solid var(--ss-card-border);
            padding: 1rem 1.25rem;
            font-weight: 600;
        }

        .stat-card {
            border-radius: 12px;
            padding: 1.25rem;
            transition: transform 0.2s, box-shadow 0.2s;
        }

        .stat-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.07);
        }

        .stat-icon {
            width: 50px;
            height: 50px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.4rem;
        }

        .badge-low-stock {
            background-color: #fee2e2;
            color: #dc2626;
            font-weight: 600;
        }

        .btn-primary {
            background-color: var(--ss-primary);
            border-color: var(--ss-primary);
        }

        .btn-primary:hover {
            background-color: var(--ss-primary-hover);
            border-color: var(--ss-primary-hover);
        }

        .table > :not(caption) > * > * {
            padding: 0.85rem 0.95rem;
            vertical-align: middle;
        }

        @media (max-width: 992px) {
            #sidebar-wrapper {
                margin-left: -260px;
            }
            #sidebar-wrapper.toggled {
                margin-left: 0;
            }
            #page-content-wrapper {
                margin-left: 0;
                width: 100%;
            }
        }
    </style>
    @yield('styles')
</head>
<body>

<div class="d-flex" id="wrapper">

    <!-- Sidebar -->
    <div id="sidebar-wrapper">
        <div class="sidebar-heading">
            <i class="fa-solid fa-shirt text-info"></i>
            <span>StyleStock <small class="badge bg-primary text-uppercase" style="font-size: 0.6rem;">Admin</small></span>
        </div>

        <div class="sidebar-nav">
            <a href="{{ route('admin.dashboard') }}" class="sidebar-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                <i class="fa-solid fa-gauge-high"></i>
                <span>Dashboard</span>
            </a>

            <a href="{{ route('admin.pos') }}" class="sidebar-link {{ request()->routeIs('admin.pos') ? 'active' : '' }}">
                <i class="fa-solid fa-cash-register text-warning"></i>
                <span>POS Billing Counter</span>
            </a>

            <div class="nav-category">INVENTORY & CATALOG</div>

            <a href="{{ route('admin.products.index') }}" class="sidebar-link {{ request()->routeIs('admin.products.index') ? 'active' : '' }}">
                <i class="fa-solid fa-boxes-stacked"></i>
                <span>Products List</span>
            </a>

            <a href="{{ route('admin.products.create') }}" class="sidebar-link {{ request()->routeIs('admin.products.create') ? 'active' : '' }}">
                <i class="fa-solid fa-square-plus"></i>
                <span>Add Product</span>
            </a>

            <a href="{{ route('admin.products.low_stock') }}" class="sidebar-link {{ request()->routeIs('admin.products.low_stock') ? 'active' : '' }}">
                <i class="fa-solid fa-triangle-exclamation text-danger"></i>
                <span>Low Stock Alerts</span>
            </a>

            <a href="{{ route('admin.categories.index') }}" class="sidebar-link {{ request()->routeIs('admin.categories.*') ? 'active' : '' }}">
                <i class="fa-solid fa-layer-group"></i>
                <span>Categories</span>
            </a>

            <a href="{{ route('admin.stock_movements.index') }}" class="sidebar-link {{ request()->routeIs('admin.stock_movements.*') ? 'active' : '' }}">
                <i class="fa-solid fa-arrow-right-arrow-left"></i>
                <span>Stock Movements</span>
            </a>

            <div class="nav-category">PROCUREMENT & SALES</div>

            <a href="{{ route('admin.suppliers.index') }}" class="sidebar-link {{ request()->routeIs('admin.suppliers.*') ? 'active' : '' }}">
                <i class="fa-solid fa-truck-field"></i>
                <span>Suppliers</span>
            </a>

            <a href="{{ route('admin.purchases.index') }}" class="sidebar-link {{ request()->routeIs('admin.purchases.*') ? 'active' : '' }}">
                <i class="fa-solid fa-cart-flatbed"></i>
                <span>Purchases (Stock In)</span>
            </a>

            <a href="{{ route('admin.customers.index') }}" class="sidebar-link {{ request()->routeIs('admin.customers.*') ? 'active' : '' }}">
                <i class="fa-solid fa-users"></i>
                <span>Customers</span>
            </a>

            <a href="{{ route('admin.sales.index') }}" class="sidebar-link {{ request()->routeIs('admin.sales.*') ? 'active' : '' }}">
                <i class="fa-solid fa-receipt"></i>
                <span>Sales & Invoices</span>
            </a>

            <div class="nav-category">SMART ANALYTICS & REPORTS</div>

            <a href="{{ route('admin.smart_analytics.index') }}" class="sidebar-link {{ request()->routeIs('admin.smart_analytics.*') ? 'active' : '' }}">
                <i class="fa-solid fa-wand-magic-sparkles text-info"></i>
                <span>Smart Insights</span>
            </a>

            <a href="{{ route('admin.reports.sales') }}" class="sidebar-link {{ request()->routeIs('admin.reports.sales') ? 'active' : '' }}">
                <i class="fa-solid fa-chart-line"></i>
                <span>Sales Reports</span>
            </a>

            <a href="{{ route('admin.reports.inventory') }}" class="sidebar-link {{ request()->routeIs('admin.reports.inventory') ? 'active' : '' }}">
                <i class="fa-solid fa-warehouse"></i>
                <span>Inventory Valuation</span>
            </a>

            <div class="nav-category">STOREFRONT & SYSTEM</div>

            <a href="{{ route('client.home') }}" target="_blank" class="sidebar-link">
                <i class="fa-solid fa-store text-success"></i>
                <span>Live Storefront <i class="fa-solid fa-arrow-up-right-from-square small ms-1"></i></span>
            </a>

            <form action="{{ route('logout') }}" method="POST" class="px-3 pt-3">
                @csrf
                <button type="submit" class="btn btn-outline-danger btn-sm w-100 d-flex align-items-center justify-content-center gap-2">
                    <i class="fa-solid fa-right-from-bracket"></i>
                    <span>Log Out</span>
                </button>
            </form>
        </div>
    </div>

    <!-- Page Content Wrapper -->
    <div id="page-content-wrapper">

        <!-- Top Header / Navbar -->
        <nav class="admin-navbar d-flex align-items-center justify-content-between">
            <div class="d-flex align-items-center gap-3">
                <button class="btn btn-sm btn-light border d-lg-none" id="sidebar-toggle">
                    <i class="fa-solid fa-bars"></i>
                </button>
                <h5 class="mb-0 fw-bold text-dark">@yield('page_title', 'Dashboard')</h5>
            </div>

            <div class="d-flex align-items-center gap-3">
                <a href="{{ route('admin.pos') }}" class="btn btn-warning btn-sm fw-semibold shadow-sm px-3">
                    <i class="fa-solid fa-bolt me-1"></i> Quick POS
                </a>

                <div class="dropdown">
                    <button class="btn btn-light btn-sm border dropdown-toggle d-flex align-items-center gap-2 px-3 py-1" type="button" data-bs-toggle="dropdown">
                        <div class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center" style="width: 28px; height: 28px; font-size: 0.8rem; font-weight: 700;">
                            {{ strtoupper(substr(Auth::user()->name ?? 'A', 0, 1)) }}
                        </div>
                        <span class="fw-semibold text-dark">{{ Auth::user()->name ?? 'Admin' }}</span>
                        <span class="badge bg-secondary" style="font-size: 0.65rem;">{{ ucfirst(Auth::user()->role ?? 'Admin') }}</span>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end shadow border-0">
                        <li><span class="dropdown-item-text small text-muted">{{ Auth::user()->email ?? '' }}</span></li>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item" href="{{ route('client.home') }}"><i class="fa-solid fa-store me-2 text-muted"></i>View Storefront</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li>
                            <form action="{{ route('logout') }}" method="POST">
                                @csrf
                                <button type="submit" class="dropdown-item text-danger"><i class="fa-solid fa-arrow-right-from-bracket me-2"></i>Sign Out</button>
                            </form>
                        </li>
                    </ul>
                </div>
            </div>
        </nav>

        <!-- Main Body -->
        <main class="p-4 flex-grow-1">
            <!-- Flash Notifications -->
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
                    <i class="fa-solid fa-circle-check me-2"></i>
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show shadow-sm" role="alert">
                    <i class="fa-solid fa-circle-exclamation me-2"></i>
                    {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if(session('info'))
                <div class="alert alert-info alert-dismissible fade show shadow-sm" role="alert">
                    <i class="fa-solid fa-circle-info me-2"></i>
                    {{ session('info') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if($errors->any())
                <div class="alert alert-danger alert-dismissible fade show shadow-sm" role="alert">
                    <div class="fw-bold mb-1"><i class="fa-solid fa-triangle-exclamation me-2"></i>Please correct the following errors:</div>
                    <ul class="mb-0 ps-3">
                        @foreach($errors->all() as $err)
                            <li>{{ $err }}</li>
                        @endforeach
                    </ul>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @yield('content')
        </main>

        <!-- Footer -->
        <footer class="bg-white border-top py-3 px-4 text-center text-muted small">
            &copy; {{ date('Y') }} <strong>StyleStock</strong> Clothing Inventory Management System. Powered by Laravel & MySQL.
        </footer>
    </div>
</div>

<!-- Scripts -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    document.getElementById('sidebar-toggle')?.addEventListener('click', function () {
        document.getElementById('sidebar-wrapper').classList.toggle('toggled');
    });
</script>
@yield('scripts')
</body>
</html>
