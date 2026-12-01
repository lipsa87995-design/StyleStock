@extends('layouts.admin')

@section('title', 'Purchases & Stock In')
@section('page_title', 'Purchases & Stock Intake')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <p class="text-muted small mb-0">Record supplier purchase bills with automatic inventory stock replenishment</p>
    </div>
    <a href="{{ route('admin.purchases.create') }}" class="btn btn-primary btn-sm fw-semibold">
        <i class="fa-solid fa-plus me-1"></i> New Purchase Order
    </a>
</div>

<div class="card shadow-sm">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light text-uppercase small">
                    <tr>
                        <th>Purchase No</th>
                        <th>Supplier</th>
                        <th>Date</th>
                        <th>Items Count</th>
                        <th class="text-end">Total Amount</th>
                        <th class="text-center">Payment Status</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($purchases as $purchase)
                        <tr>
                            <td>
                                <a href="{{ route('admin.purchases.show', $purchase->id) }}" class="fw-bold text-primary font-monospace text-decoration-none">
                                    {{ $purchase->purchase_no }}
                                </a>
                                @if($purchase->user)
                                    <span class="text-muted d-block" style="font-size: 0.7rem;">By: {{ $purchase->user->name }}</span>
                                @endif
                            </td>
                            <td>
                                <div class="fw-bold text-dark">{{ $purchase->supplier->supplier_name ?? 'N/A' }}</div>
                                <span class="small text-muted">{{ $purchase->supplier->city ?? '' }}</span>
                            </td>
                            <td class="small text-dark">{{ $purchase->purchase_date->format('d M Y') }}</td>
                            <td>
                                <span class="badge bg-light text-dark border">{{ $purchase->items->count() }} line items</span>
                            </td>
                            <td class="text-end fw-bold text-dark">₹{{ number_format($purchase->total_amount, 2) }}</td>
                            <td class="text-center">
                                @if($purchase->payment_status === 'paid')
                                    <span class="badge bg-success-subtle text-success border border-success-subtle">Paid</span>
                                @elseif($purchase->payment_status === 'partial')
                                    <span class="badge bg-warning-subtle text-warning border border-warning-subtle">Partial</span>
                                @else
                                    <span class="badge bg-danger-subtle text-danger border border-danger-subtle">Pending</span>
                                @endif
                            </td>
                            <td class="text-end">
                                <a href="{{ route('admin.purchases.show', $purchase->id) }}" class="btn btn-sm btn-light border" title="View Purchase Order">
                                    <i class="fa-solid fa-file-invoice text-primary me-1"></i> Receipt
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-4 text-muted">No purchase orders recorded yet. Click "New Purchase Order" to stock in apparel.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($purchases->hasPages())
        <div class="card-footer bg-white py-3">
            {{ $purchases->links() }}
        </div>
    @endif
</div>
@endsection
