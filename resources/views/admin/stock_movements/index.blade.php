@extends('layouts.admin')

@section('title', 'Stock Movements & Audit')
@section('page_title', 'Stock Movements & Audit Log')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <p class="text-muted small mb-0">Complete audit trail of every stock increase, decrease, POS sale, and physical audit adjustment</p>
    </div>
    <button type="button" class="btn btn-primary btn-sm fw-semibold" data-bs-toggle="modal" data-bs-target="#adjustmentModal">
        <i class="fa-solid fa-sliders me-1"></i> New Stock Adjustment
    </button>
</div>

<!-- Filters -->
<div class="card shadow-sm mb-4">
    <div class="card-body p-3">
        <form action="{{ route('admin.stock_movements.index') }}" method="GET" class="row g-2">
            <div class="col-md-4">
                <select name="movement_type" class="form-select form-select-sm">
                    <option value="">All Movement Types</option>
                    <option value="purchase" {{ request('movement_type') == 'purchase' ? 'selected' : '' }}>Purchases (Stock In)</option>
                    <option value="sale" {{ request('movement_type') == 'sale' ? 'selected' : '' }}>Sales (Stock Out)</option>
                    <option value="adjustment" {{ request('movement_type') == 'adjustment' ? 'selected' : '' }}>Adjustments</option>
                    <option value="return" {{ request('movement_type') == 'return' ? 'selected' : '' }}>Returns</option>
                </select>
            </div>
            <div class="col-md-5">
                <select name="variant_id" class="form-select form-select-sm">
                    <option value="">All Apparel Variants</option>
                    @foreach($variants as $v)
                        <option value="{{ $v->id }}" {{ request('variant_id') == $v->id ? 'selected' : '' }}>
                            {{ $v->product->product_name }} ({{ $v->size }} | {{ $v->color }} - {{ $v->sku }})
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3 d-flex gap-2">
                <button type="submit" class="btn btn-primary btn-sm w-50"><i class="fa-solid fa-filter me-1"></i> Filter</button>
                <a href="{{ route('admin.stock_movements.index') }}" class="btn btn-light border btn-sm w-50">Reset</a>
            </div>
        </form>
    </div>
</div>

<div class="card shadow-sm">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light text-uppercase small">
                    <tr>
                        <th>Date & Time</th>
                        <th>Apparel Item</th>
                        <th>Variant Details</th>
                        <th>Movement Type</th>
                        <th class="text-center">Quantity</th>
                        <th class="text-center">Balance After</th>
                        <th>Remarks / Reference</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($movements as $m)
                        <tr>
                            <td class="small text-muted">{{ $m->created_at->format('d M Y, h:i A') }}</td>
                            <td>
                                <strong class="text-dark">{{ $m->variant->product->product_name ?? 'N/A' }}</strong>
                            </td>
                            <td>
                                <span class="badge bg-light text-dark border font-monospace">{{ $m->variant->sku ?? '' }}</span>
                                <span class="badge bg-secondary">{{ $m->variant->size ?? '' }}</span>
                                <span class="badge bg-light text-dark border">{{ $m->variant->color ?? '' }}</span>
                            </td>
                            <td>
                                @if($m->movement_type === 'purchase')
                                    <span class="badge bg-success-subtle text-success border border-success-subtle"><i class="fa-solid fa-arrow-down me-1"></i> Purchase In</span>
                                @elseif($m->movement_type === 'sale')
                                    <span class="badge bg-danger-subtle text-danger border border-danger-subtle"><i class="fa-solid fa-arrow-up me-1"></i> Sale Out</span>
                                @elseif($m->movement_type === 'return')
                                    <span class="badge bg-info-subtle text-info border border-info-subtle"><i class="fa-solid fa-rotate-left me-1"></i> Return</span>
                                @else
                                    <span class="badge bg-warning-subtle text-warning border border-warning-subtle"><i class="fa-solid fa-wrench me-1"></i> Adjustment</span>
                                @endif
                            </td>
                            <td class="text-center fw-bold {{ $m->quantity >= 0 ? 'text-success' : 'text-danger' }}">
                                {{ $m->quantity > 0 ? '+' : '' }}{{ $m->quantity }}
                            </td>
                            <td class="text-center fw-bold text-dark">
                                {{ $m->balance_after }} units
                            </td>
                            <td class="small text-muted">{{ $m->remarks ?? 'N/A' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-4 text-muted">No stock movements recorded yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($movements->hasPages())
        <div class="card-footer bg-white py-3">
            {{ $movements->links() }}
        </div>
    @endif
</div>

<!-- Stock Adjustment Modal -->
<div class="modal fade" id="adjustmentModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="{{ route('admin.stock_movements.adjust') }}" method="POST">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title fw-bold"><i class="fa-solid fa-sliders text-primary me-2"></i> Manual Stock Adjustment</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Select Apparel Variant <span class="text-danger">*</span></label>
                        <select name="variant_id" class="form-select" required>
                            <option value="">Choose Variant...</option>
                            @foreach($variants as $v)
                                <option value="{{ $v->id }}">
                                    {{ $v->product->product_name }} ({{ $v->size }} | {{ $v->color }}) - Cur Stock: {{ $v->quantity }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Adjustment Quantity (+ or -) <span class="text-danger">*</span></label>
                        <input type="number" name="quantity" class="form-control" placeholder="e.g. +5 or -2" required>
                        <span class="text-muted small">Enter positive value (e.g. 5) to add stock, or negative (e.g. -2) for damaged/lost stock.</span>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Reason / Remarks <span class="text-danger">*</span></label>
                        <textarea name="remarks" class="form-control" rows="2" placeholder="e.g. Annual stock audit discrepancy / damaged during transit" required></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light border" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary fw-semibold"><i class="fa-solid fa-check me-1"></i> Apply Adjustment</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
