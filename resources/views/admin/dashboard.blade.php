@extends('layouts.admin')

@section('title', 'Admin Dashboard')
@section('page_title', 'Dashboard Overview')

@section('content')
<div class="row g-3 mb-4">
    <!-- Stat 1: Total Products -->
    <div class="col-xl-3 col-sm-6">
        <div class="card stat-card h-100 border-start border-4 border-primary">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <span class="text-muted small fw-bold text-uppercase">Total Products</span>
                    <h3 class="fw-bold my-1 text-dark">{{ number_format($totalProducts) }}</h3>
                    <span class="text-muted small"><i class="fa-solid fa-layer-group text-primary me-1"></i> In {{ $totalCategories }} Categories</span>
                </div>
                <div class="stat-icon bg-primary bg-opacity-10 text-primary">
                    <i class="fa-solid fa-shirt"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Stat 2: Total Sales Revenue -->
    <div class="col-xl-3 col-sm-6">
        <div class="card stat-card h-100 border-start border-4 border-success">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <span class="text-muted small fw-bold text-uppercase">Total Sales</span>
                    <h3 class="fw-bold my-1 text-success">₹{{ number_format($totalSalesAmount, 2) }}</h3>
                    <span class="text-muted small"><i class="fa-solid fa-arrow-trend-up text-success me-1"></i> All Paid Invoices</span>
                </div>
                <div class="stat-icon bg-success bg-opacity-10 text-success">
                    <i class="fa-solid fa-indian-rupee-sign"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Stat 3: Low Stock Alerts -->
    <div class="col-xl-3 col-sm-6">
        <div class="card stat-card h-100 border-start border-4 border-danger">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <span class="text-muted small fw-bold text-uppercase">Low Stock Alert</span>
                    <h3 class="fw-bold my-1 text-danger">{{ $lowStockCount }}</h3>
                    <span class="text-muted small"><i class="fa-solid fa-triangle-exclamation text-danger me-1"></i> Below reorder level</span>
                </div>
                <div class="stat-icon bg-danger bg-opacity-10 text-danger">
                    <i class="fa-solid fa-bell"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Stat 4: Customers & Suppliers -->
    <div class="col-xl-3 col-sm-6">
        <div class="card stat-card h-100 border-start border-4 border-info">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <span class="text-muted small fw-bold text-uppercase">Customers / Suppliers</span>
                    <h3 class="fw-bold my-1 text-dark">{{ $totalCustomers }} / {{ $totalSuppliers }}</h3>
                    <span class="text-muted small"><i class="fa-solid fa-users text-info me-1"></i> Active network</span>
                </div>
                <div class="stat-icon bg-info bg-opacity-10 text-info">
                    <i class="fa-solid fa-handshake"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Quick Action Shortcuts -->
<div class="card mb-4 bg-light border-0">
    <div class="card-body p-3 d-flex flex-wrap align-items-center justify-content-between gap-3">
        <div class="d-flex align-items-center gap-2">
            <span class="fw-bold small text-muted text-uppercase me-2"><i class="fa-solid fa-wand-magic-sparkles text-primary me-1"></i> Quick Actions:</span>
            <a href="{{ route('admin.pos') }}" class="btn btn-warning btn-sm fw-semibold shadow-sm">
                <i class="fa-solid fa-cash-register me-1"></i> New POS Bill
            </a>
            <a href="{{ route('admin.products.create') }}" class="btn btn-primary btn-sm fw-semibold shadow-sm">
                <i class="fa-solid fa-plus me-1"></i> Add Product
            </a>
            <a href="{{ route('admin.purchases.create') }}" class="btn btn-outline-dark btn-sm fw-semibold bg-white">
                <i class="fa-solid fa-truck-ramp-box me-1"></i> New Purchase (Stock In)
            </a>
            <a href="{{ route('admin.smart_analytics.index') }}" class="btn btn-outline-info btn-sm fw-semibold bg-white">
                <i class="fa-solid fa-brain me-1"></i> Smart Insights
            </a>
        </div>
        <div class="text-muted small">
            <i class="fa-regular fa-clock me-1"></i> System Time: <strong>{{ now()->format('d M Y, h:i A') }}</strong>
        </div>
    </div>
</div>

<!-- Charts Section -->
<div class="row g-3 mb-4">
    <!-- Chart 1: Sales Trend -->
    <div class="col-lg-8">
        <div class="card h-100 shadow-sm">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span class="fw-bold text-dark"><i class="fa-solid fa-chart-column text-primary me-2"></i> Monthly Sales Revenue (₹)</span>
                <span class="badge bg-primary bg-opacity-10 text-primary small">Actual Transactions</span>
            </div>
            <div class="card-body">
                <canvas id="salesChart" height="120"></canvas>
            </div>
        </div>
    </div>

    <!-- Chart 2: Category Breakdown -->
    <div class="col-lg-4">
        <div class="card h-100 shadow-sm">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span class="fw-bold text-dark"><i class="fa-solid fa-chart-pie text-secondary me-2"></i> Products by Category</span>
                <span class="badge bg-secondary bg-opacity-10 text-secondary small">{{ $categoryBreakdown->sum('products_count') }} Items</span>
            </div>
            <div class="card-body d-flex align-items-center justify-content-center">
                <div style="width: 250px; height: 250px;">
                    <canvas id="categoryChart"></canvas>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Two Columns: Low Stock Alerts & Recent Sales -->
<div class="row g-3">
    <!-- Low Stock Variants -->
    <div class="col-lg-5">
        <div class="card h-100 shadow-sm border-danger border-opacity-25">
            <div class="card-header bg-danger bg-opacity-10 d-flex justify-content-between align-items-center">
                <span class="fw-bold text-danger"><i class="fa-solid fa-triangle-exclamation me-2"></i> Low Stock Alerts ({{ $lowStockCount }})</span>
                <a href="{{ route('admin.products.low_stock') }}" class="btn btn-outline-danger btn-sm py-0 px-2" style="font-size: 0.75rem;">View All</a>
            </div>
            <div class="card-body p-0">
                @if($lowStockVariants->isEmpty())
                    <div class="p-4 text-center text-muted">
                        <i class="fa-solid fa-check-circle text-success fs-1 mb-2"></i>
                        <p class="mb-0">All product variants are sufficiently stocked!</p>
                    </div>
                @else
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light small text-uppercase">
                                <tr>
                                    <th>Item</th>
                                    <th>Size/Color</th>
                                    <th class="text-center">Stock</th>
                                    <th class="text-end">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($lowStockVariants->take(5) as $lv)
                                    <tr>
                                        <td>
                                            <div class="fw-semibold small text-truncate" style="max-width: 140px;">{{ $lv->product->product_name ?? 'N/A' }}</div>
                                            <span class="text-muted" style="font-size: 0.7rem;">SKU: {{ $lv->sku }}</span>
                                        </td>
                                        <td>
                                            <span class="badge bg-light text-dark border">{{ $lv->size }}</span>
                                            <span class="badge bg-light text-dark border">{{ $lv->color }}</span>
                                        </td>
                                        <td class="text-center">
                                            <span class="badge bg-danger rounded-pill px-2">{{ $lv->quantity }} left</span>
                                        </td>
                                        <td class="text-end">
                                            <a href="{{ route('admin.purchases.create') }}" class="btn btn-sm btn-outline-primary py-0 px-2" style="font-size: 0.75rem;" title="Restock item">
                                                Restock
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Recent Sales -->
    <div class="col-lg-7">
        <div class="card h-100 shadow-sm">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span class="fw-bold text-dark"><i class="fa-solid fa-receipt text-primary me-2"></i> Recent Sales & Orders</span>
                <a href="{{ route('admin.sales.index') }}" class="btn btn-outline-primary btn-sm py-0 px-2" style="font-size: 0.75rem;">View All Sales</a>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light small text-uppercase">
                            <tr>
                                <th>Invoice</th>
                                <th>Customer / Channel</th>
                                <th>Date</th>
                                <th class="text-end">Amount</th>
                                <th class="text-center">Status</th>
                                <th class="text-end">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($recentSales as $sale)
                                <tr>
                                    <td>
                                        <a href="{{ route('admin.sales.show', $sale->id) }}" class="fw-bold text-primary text-decoration-none">
                                            {{ $sale->invoice_no }}
                                        </a>
                                    </td>
                                    <td>
                                        <div class="small fw-semibold">{{ $sale->customer->customer_name ?? ($sale->user->name ?? 'Walk-in Customer') }}</div>
                                        <span class="badge {{ $sale->sale_type == 'pos' ? 'bg-secondary' : 'bg-info' }}" style="font-size: 0.65rem;">
                                            {{ strtoupper($sale->sale_type) }}
                                        </span>
                                    </td>
                                    <td class="small text-muted">{{ $sale->sale_date->format('d M Y') }}</td>
                                    <td class="text-end fw-bold text-dark">₹{{ number_format($sale->final_amount, 2) }}</td>
                                    <td class="text-center">
                                        @if($sale->payment_status === 'paid')
                                            <span class="badge bg-success-subtle text-success border border-success-subtle">Paid</span>
                                        @else
                                            <span class="badge bg-warning-subtle text-warning border border-warning-subtle">{{ ucfirst($sale->payment_status) }}</span>
                                        @endif
                                    </td>
                                    <td class="text-end">
                                        <a href="{{ route('admin.sales.show', $sale->id) }}" class="btn btn-sm btn-light border" title="View Invoice">
                                            <i class="fa-solid fa-eye text-muted"></i>
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center py-4 text-muted">No sales recorded yet.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    // 1. Monthly Sales Chart
    const salesCtx = document.getElementById('salesChart').getContext('2d');
    new Chart(salesCtx, {
        type: 'line',
        data: {
            labels: {!! json_encode($monthlySales->keys()) !!},
            datasets: [{
                label: 'Monthly Revenue (₹)',
                data: {!! json_encode($monthlySales->values()) !!},
                borderColor: '#1e3a8a',
                backgroundColor: 'rgba(30, 58, 138, 0.08)',
                fill: true,
                tension: 0.35,
                borderWidth: 3,
                pointBackgroundColor: '#0ea5e9',
                pointRadius: 5
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: { display: false }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        callback: function(value) { return '₹' + value; }
                    }
                }
            }
        }
    });

    // 2. Category Pie Chart
    const catCtx = document.getElementById('categoryChart').getContext('2d');
    new Chart(catCtx, {
        type: 'doughnut',
        data: {
            labels: {!! json_encode($categoryBreakdown->pluck('category_name')) !!},
            datasets: [{
                data: {!! json_encode($categoryBreakdown->pluck('products_count')) !!},
                backgroundColor: ['#1e3a8a', '#0ea5e9', '#10b981', '#f59e0b', '#8b5cf6', '#ec4899'],
                borderWidth: 2,
                borderColor: '#ffffff'
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: { position: 'bottom', labels: { boxWidth: 12, font: { size: 11 } } }
            }
        }
    });
</script>
@endsection
