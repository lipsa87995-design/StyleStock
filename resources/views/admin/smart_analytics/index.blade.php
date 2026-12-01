@extends('layouts.admin')

@section('title', 'Smart Insights & Recommendations')
@section('page_title', 'Smart Clothing Analytics & Intelligence')

@section('content')
<!-- Top Season Intelligence Banner -->
<div class="card shadow-sm border-0 bg-primary text-white mb-4 overflow-hidden position-relative">
    <div class="card-body p-4 p-md-5 position-relative" style="z-index: 2;">
        <div class="row align-items-center">
            <div class="col-lg-8">
                <span class="badge bg-white text-primary text-uppercase px-3 py-1 mb-2 fw-bold">Live AI Season Detection</span>
                <h2 class="fw-bold mb-2">Current Active Season: <span class="text-warning text-capitalize">{{ $currentSeason }} Collection</span></h2>
                <p class="text-white-50 mb-0 pe-lg-5">
                    Based on current calendar intelligence, customer shopping behavior favors <strong>{{ ucfirst($currentSeason) }}</strong> attire. The algorithm has automated storefront recommendations to highlight these products.
                </p>
            </div>
            <div class="col-lg-4 text-lg-end mt-3 mt-lg-0">
                <div class="d-inline-flex p-3 rounded-circle bg-white bg-opacity-10 text-white">
                    <i class="fa-solid fa-cloud-sun fs-1"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- 1. Season-Based Clothing Recommendations Table -->
<div class="card shadow-sm mb-4">
    <div class="card-header bg-white d-flex justify-content-between align-items-center">
        <div>
            <span class="fw-bold"><i class="fa-solid fa-sun text-warning me-2"></i> Season-Based Recommended Inventory ({{ $seasonProducts->count() }} Items)</span>
            <div class="text-muted small">Products tagged for "{{ ucfirst($currentSeason) }}" and "All-Season" prioritized on storefront</div>
        </div>
        <span class="badge bg-primary-subtle text-primary">{{ ucfirst($currentSeason) }} Mode</span>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light small text-uppercase">
                    <tr>
                        <th>Product</th>
                        <th>Department</th>
                        <th>Brand</th>
                        <th class="text-end">Selling Price</th>
                        <th class="text-center">Stock Units</th>
                        <th class="text-center">Seasonal Suitability</th>
                        <th class="text-end">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($seasonProducts as $sp)
                        <tr>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <img src="{{ $sp->image_url }}" alt="{{ $sp->product_name }}" class="rounded object-fit-cover border" style="width: 44px; height: 44px;">
                                    <div>
                                        <div class="fw-bold text-dark">{{ $sp->product_name }}</div>
                                        <span class="badge bg-light text-muted border font-monospace" style="font-size: 0.68rem;">{{ $sp->product_code }}</span>
                                    </div>
                                </div>
                            </td>
                            <td><span class="badge bg-light text-primary border">{{ $sp->category->category_name ?? 'N/A' }}</span></td>
                            <td class="small">{{ $sp->brand_name ?? 'In-House' }}</td>
                            <td class="text-end fw-bold">₹{{ number_format($sp->active_price, 2) }}</td>
                            <td class="text-center">
                                <span class="badge bg-success-subtle text-success border">{{ $sp->total_stock }} in stock</span>
                            </td>
                            <td class="text-center">
                                <span class="badge bg-warning-subtle text-warning border text-capitalize">{{ str_replace('_', ' ', $sp->season) }}</span>
                            </td>
                            <td class="text-end">
                                <a href="{{ route('admin.products.edit', $sp->id) }}" class="btn btn-sm btn-light border"><i class="fa-solid fa-pen-to-square"></i></a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="row g-4 mb-4">
    <!-- 2. Trending Clothes Management -->
    <div class="col-lg-7">
        <div class="card shadow-sm h-100">
            <div class="card-header bg-white d-flex justify-content-between align-items-center">
                <div>
                    <span class="fw-bold"><i class="fa-solid fa-fire text-danger me-2"></i> Trending Clothes Ranking</span>
                    <div class="text-muted small">Computed using customer views, customer wishlists, and sales count</div>
                </div>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light small text-uppercase">
                            <tr>
                                <th>Item</th>
                                <th class="text-center">Views</th>
                                <th class="text-center">Wishlists</th>
                                <th class="text-center">Status</th>
                                <th class="text-end">Toggle Trend</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($trendingProducts as $tp)
                                <tr>
                                    <td>
                                        <div class="fw-bold text-dark small">{{ $tp->product_name }}</div>
                                        <span class="text-muted" style="font-size: 0.7rem;">{{ $tp->category->category_name ?? '' }}</span>
                                    </td>
                                    <td class="text-center fw-semibold text-primary">
                                        <i class="fa-regular fa-eye me-1"></i> {{ $tp->views_count }}
                                    </td>
                                    <td class="text-center fw-semibold text-danger">
                                        <i class="fa-regular fa-heart me-1"></i> {{ $tp->wishlists_count }}
                                    </td>
                                    <td class="text-center">
                                        @if($tp->is_trending)
                                            <span class="badge bg-danger text-uppercase" style="font-size: 0.65rem;">🔥 Trending</span>
                                        @else
                                            <span class="badge bg-light text-muted border">Standard</span>
                                        @endif
                                    </td>
                                    <td class="text-end">
                                        <form action="{{ route('admin.smart_analytics.toggle_trending', $tp->id) }}" method="POST" class="d-inline">
                                            @csrf
                                            <button type="submit" class="btn btn-sm {{ $tp->is_trending ? 'btn-outline-danger' : 'btn-outline-secondary' }} py-0 px-2" style="font-size: 0.72rem;">
                                                {{ $tp->is_trending ? 'Unmark' : 'Mark Trending' }}
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- 3. Size & Fit Analytics -->
    <div class="col-lg-5">
        <div class="card shadow-sm h-100">
            <div class="card-header bg-white">
                <span class="fw-bold"><i class="fa-solid fa-ruler-combined text-primary me-2"></i> Size & Fit Velocity Analytics</span>
                <div class="text-muted small">Most demanded apparel sizes across retail & storefront</div>
            </div>
            <div class="card-body p-4">
                <h6 class="small text-muted text-uppercase fw-bold mb-3">Units Sold by Garment Size:</h6>
                @if($sizeSales->isEmpty())
                    <p class="text-muted small">No sales data recorded yet.</p>
                @else
                    @foreach($sizeSales as $size => $count)
                        @php
                            $percentage = $totalUnitsSold > 0 ? round(($count / $totalUnitsSold) * 100) : 0;
                        @endphp
                        <div class="mb-3">
                            <div class="d-flex justify-content-between small fw-bold mb-1">
                                <span>Size: {{ $size }}</span>
                                <span class="text-primary">{{ $count }} Units ({{ $percentage }}%)</span>
                            </div>
                            <div class="progress" style="height: 10px;">
                                <div class="progress-bar bg-primary" role="progressbar" style="width: {{ $percentage }}%"></div>
                            </div>
                        </div>
                    @endforeach
                @endif

                <hr class="my-4">

                <h6 class="small text-muted text-uppercase fw-bold mb-2">Buyer Recommendation:</h6>
                <div class="p-3 bg-light rounded border small text-muted">
                    <i class="fa-solid fa-lightbulb text-warning me-1"></i> Sizes <strong>M</strong> and <strong>L</strong> represent the fastest turnover. Increase procurement quotas for sizes M & L by 25% during next inventory restock.
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
