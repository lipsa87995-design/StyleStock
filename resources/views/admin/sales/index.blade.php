@extends('layouts.admin')

@section('title', 'Sales & Invoices')
@section('page_title', 'Sales & Invoices Management')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
    <div>
        <p class="text-muted small mb-0">Audit in-store POS receipts and online customer storefront orders</p>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('admin.pos') }}" class="btn btn-warning btn-sm fw-semibold shadow-sm">
            <i class="fa-solid fa-cash-register me-1"></i> Open POS Billing Counter
        </a>
    </div>
</div>

<!-- Filters Bar -->
<div class="card shadow-sm mb-4">
    <div class="card-body p-3">
        <form action="{{ route('admin.sales.index') }}" method="GET" class="row g-2 align-items-center">
            <div class="col-md-3">
                <input type="text" name="search" class="form-control form-control-sm" placeholder="Invoice #, customer name, phone..." value="{{ request('search') }}">
            </div>
            <div class="col-md-2">
                <select name="sale_type" class="form-select form-select-sm">
                    <option value="">All Channels</option>
                    <option value="pos" {{ request('sale_type') == 'pos' ? 'selected' : '' }}>POS (In-Store)</option>
                    <option value="online" {{ request('sale_type') == 'online' ? 'selected' : '' }}>Online Storefront</option>
                </select>
            </div>
            <div class="col-md-2">
                <select name="payment_status" class="form-select form-select-sm">
                    <option value="">Payment Status</option>
                    <option value="paid" {{ request('payment_status') == 'paid' ? 'selected' : '' }}>Paid</option>
                    <option value="pending" {{ request('payment_status') == 'pending' ? 'selected' : '' }}>Pending</option>
                    <option value="failed" {{ request('payment_status') == 'failed' ? 'selected' : '' }}>Failed</option>
                </select>
            </div>
            <div class="col-md-2">
                <input type="date" name="from_date" class="form-control form-control-sm" value="{{ request('from_date') }}" placeholder="From Date">
            </div>
            <div class="col-md-3 d-flex gap-2">
                <button type="submit" class="btn btn-primary btn-sm w-50"><i class="fa-solid fa-filter me-1"></i> Filter</button>
                <a href="{{ route('admin.sales.index') }}" class="btn btn-light border btn-sm w-50">Reset</a>
            </div>
        </form>
    </div>
</div>

<!-- Sales Table -->
<div class="card shadow-sm">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light text-uppercase small">
                    <tr>
                        <th>Invoice No</th>
                        <th>Customer / Contact</th>
                        <th>Channel</th>
                        <th>Date</th>
                        <th class="text-end">Total</th>
                        <th class="text-end">Discount</th>
                        <th class="text-end">Final Amount</th>
                        <th class="text-center">Payment</th>
                        <th class="text-center">Order Status</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($sales as $sale)
                        <tr>
                            <td>
                                <a href="{{ route('admin.sales.show', $sale->id) }}" class="fw-bold text-primary font-monospace text-decoration-none">
                                    {{ $sale->invoice_no }}
                                </a>
                                @if($sale->creator)
                                    <span class="text-muted d-block" style="font-size: 0.7rem;">Staff: {{ $sale->creator->name }}</span>
                                @endif
                            </td>
                            <td>
                                <div class="fw-semibold small text-dark">{{ $sale->customer->customer_name ?? ($sale->user->name ?? 'Walk-in Customer') }}</div>
                                <span class="small text-muted">{{ $sale->customer->phone ?? ($sale->user->phone ?? '') }}</span>
                            </td>
                            <td>
                                <span class="badge {{ $sale->sale_type == 'pos' ? 'bg-secondary' : 'bg-info' }}" style="font-size: 0.7rem;">
                                    {{ strtoupper($sale->sale_type) }}
                                </span>
                            </td>
                            <td class="small">{{ $sale->sale_date->format('d M Y') }}</td>
                            <td class="text-end text-muted small">₹{{ number_format($sale->total_amount, 2) }}</td>
                            <td class="text-end text-danger small">₹{{ number_format($sale->discount, 2) }}</td>
                            <td class="text-end fw-bold text-dark">₹{{ number_format($sale->final_amount, 2) }}</td>
                            <td class="text-center">
                                <span class="badge bg-light text-dark border font-monospace text-uppercase" style="font-size: 0.65rem;">{{ $sale->payment_method }}</span>
                                @if($sale->payment_status === 'paid')
                                    <span class="badge bg-success-subtle text-success border border-success-subtle d-block mt-1" style="font-size: 0.65rem;">Paid</span>
                                @else
                                    <span class="badge bg-warning-subtle text-warning border border-warning-subtle d-block mt-1" style="font-size: 0.65rem;">{{ ucfirst($sale->payment_status) }}</span>
                                @endif
                            </td>
                            <td class="text-center">
                                <form action="{{ route('admin.sales.status', $sale->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    <select name="order_status" class="form-select form-select-sm" style="font-size: 0.75rem; width: 110px;" onchange="this.form.submit()">
                                        <option value="completed" {{ $sale->order_status == 'completed' ? 'selected' : '' }}>Completed</option>
                                        <option value="processing" {{ $sale->order_status == 'processing' ? 'selected' : '' }}>Processing</option>
                                        <option value="shipped" {{ $sale->order_status == 'shipped' ? 'selected' : '' }}>Shipped</option>
                                        <option value="delivered" {{ $sale->order_status == 'delivered' ? 'selected' : '' }}>Delivered</option>
                                        <option value="cancelled" {{ $sale->order_status == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                                    </select>
                                </form>
                            </td>
                            <td class="text-end">
                                <a href="{{ route('admin.sales.show', $sale->id) }}" class="btn btn-sm btn-light border" title="View Printable Invoice">
                                    <i class="fa-solid fa-file-invoice-dollar text-primary me-1"></i> Invoice
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="10" class="text-center py-4 text-muted">No sales or orders found. Click "Open POS Billing Counter" to start billing.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($sales->hasPages())
        <div class="card-footer bg-white py-3">
            {{ $sales->links() }}
        </div>
    @endif
</div>
@endsection
