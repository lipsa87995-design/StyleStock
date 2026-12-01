@extends('layouts.admin')

@section('title', 'Low Stock Alerts')
@section('page_title', 'Low Stock Alerts & Reorder Monitor')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <p class="text-muted small mb-0">Product variants whose on-hand quantity has fallen to or below the reorder threshold</p>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('admin.purchases.create') }}" class="btn btn-primary btn-sm fw-semibold">
            <i class="fa-solid fa-truck-ramp-box me-1"></i> Create Restock Purchase Order
        </a>
        <a href="{{ route('admin.products.index') }}" class="btn btn-outline-secondary btn-sm">
            <i class="fa-solid fa-boxes-stacked me-1"></i> All Products
        </a>
    </div>
</div>

<div class="card shadow-sm border-danger border-opacity-25">
    <div class="card-header bg-danger bg-opacity-10 d-flex justify-content-between align-items-center">
        <span class="fw-bold text-danger"><i class="fa-solid fa-bell me-2"></i> {{ $lowStockVariants->total() }} Variant(s) Need Reordering</span>
        <span class="badge bg-danger">Critical Attention</span>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light text-uppercase small">
                    <tr>
                        <th>Product Name</th>
                        <th>Variant SKU</th>
                        <th>Size</th>
                        <th>Color</th>
                        <th class="text-center">Current Stock</th>
                        <th class="text-center">Reorder Level</th>
                        <th>Supplier</th>
                        <th class="text-end">Quick Restock</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($lowStockVariants as $variant)
                        <tr>
                            <td>
                                <div class="fw-bold text-dark">{{ $variant->product->product_name ?? 'N/A' }}</div>
                                <span class="small text-muted">{{ $variant->product->category->category_name ?? '' }} | {{ $variant->product->brand_name ?? '' }}</span>
                            </td>
                            <td><span class="badge bg-secondary font-monospace">{{ $variant->sku }}</span></td>
                            <td><span class="badge bg-light text-dark border">{{ $variant->size }}</span></td>
                            <td><span class="badge bg-light text-dark border">{{ $variant->color }}</span></td>
                            <td class="text-center">
                                <span class="badge bg-danger rounded-pill px-3 fs-6">{{ $variant->quantity }} left</span>
                            </td>
                            <td class="text-center text-muted fw-semibold">{{ $variant->reorder_level }} units</td>
                            <td>
                                <div class="small fw-semibold text-dark">{{ $variant->product->supplier->supplier_name ?? 'Not Assigned' }}</div>
                                <span class="small text-muted">{{ $variant->product->supplier->phone ?? '' }}</span>
                            </td>
                            <td class="text-end">
                                <a href="{{ route('admin.purchases.create') }}" class="btn btn-sm btn-outline-primary fw-semibold">
                                    <i class="fa-solid fa-cart-plus me-1"></i> Order Stock
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center py-5 text-muted">
                                <i class="fa-solid fa-circle-check text-success display-4 mb-3 d-block"></i>
                                <h5>Great news! No low stock alerts right now.</h5>
                                <p class="small text-muted">All product variants are stocked comfortably above their reorder thresholds.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($lowStockVariants->hasPages())
        <div class="card-footer bg-white py-3">
            {{ $lowStockVariants->links() }}
        </div>
    @endif
</div>
@endsection
