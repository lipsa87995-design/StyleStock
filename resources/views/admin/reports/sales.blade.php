@extends('layouts.admin')

@section('title', 'Sales Performance Report')
@section('page_title', 'Sales Performance & Revenue Report')

@section('content')
<!-- Date Filter Form -->
<div class="card shadow-sm mb-4">
    <div class="card-body p-3">
        <form action="{{ route('admin.reports.sales') }}" method="GET" class="row g-2 align-items-center">
            <div class="col-md-3">
                <label class="form-label small fw-bold text-muted mb-0">From Date</label>
                <input type="date" name="from_date" class="form-control form-control-sm" value="{{ $fromDate }}">
            </div>
            <div class="col-md-3">
                <label class="form-label small fw-bold text-muted mb-0">To Date</label>
                <input type="date" name="to_date" class="form-control form-control-sm" value="{{ $toDate }}">
            </div>
            <div class="col-md-3">
                <label class="form-label small fw-bold text-muted mb-0">Sales Channel</label>
                <select name="sale_type" class="form-select form-select-sm">
                    <option value="">All Channels (POS + Online)</option>
                    <option value="pos" {{ request('sale_type') == 'pos' ? 'selected' : '' }}>In-Store POS Only</option>
                    <option value="online" {{ request('sale_type') == 'online' ? 'selected' : '' }}>Online Storefront Only</option>
                </select>
            </div>
            <div class="col-md-3 d-flex align-items-end gap-2 pt-3">
                <button type="submit" class="btn btn-primary btn-sm w-50"><i class="fa-solid fa-filter me-1"></i> Generate</button>
                <button type="button" class="btn btn-dark btn-sm w-50" onclick="window.print()"><i class="fa-solid fa-print me-1"></i> Print</button>
            </div>
        </form>
    </div>
</div>

<!-- Summary Metrics Cards -->
<div class="row g-3 mb-4">
    <div class="col-md-3 col-sm-6">
        <div class="card p-3 border-start border-4 border-primary">
            <span class="small text-muted text-uppercase fw-bold">Invoices Count</span>
            <h3 class="fw-bold my-1 text-dark">{{ number_format($totalSalesCount) }}</h3>
        </div>
    </div>
    <div class="col-md-3 col-sm-6">
        <div class="card p-3 border-start border-4 border-secondary">
            <span class="small text-muted text-uppercase fw-bold">Gross Sales</span>
            <h3 class="fw-bold my-1 text-dark">₹{{ number_format($totalGross, 2) }}</h3>
        </div>
    </div>
    <div class="col-md-3 col-sm-6">
        <div class="card p-3 border-start border-4 border-danger">
            <span class="small text-muted text-uppercase fw-bold">Discounts Given</span>
            <h3 class="fw-bold my-1 text-danger">₹{{ number_format($totalDiscount, 2) }}</h3>
        </div>
    </div>
    <div class="col-md-3 col-sm-6">
        <div class="card p-3 border-start border-4 border-success">
            <span class="small text-muted text-uppercase fw-bold">Net Revenue Realized</span>
            <h3 class="fw-bold my-1 text-success">₹{{ number_format($totalNet, 2) }}</h3>
        </div>
    </div>
</div>

<!-- Detailed Sales Table -->
<div class="card shadow-sm">
    <div class="card-header bg-white d-flex justify-content-between align-items-center">
        <span class="fw-bold">Itemized Transactions ({{ $fromDate }} to {{ $toDate }})</span>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light small text-uppercase">
                    <tr>
                        <th>Invoice #</th>
                        <th>Date</th>
                        <th>Customer</th>
                        <th>Channel</th>
                        <th class="text-end">Gross</th>
                        <th class="text-end">Discount</th>
                        <th class="text-end">Net Total</th>
                        <th class="text-center">Payment</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($sales as $sale)
                        <tr>
                            <td>
                                <a href="{{ route('admin.sales.show', $sale->id) }}" class="fw-bold font-monospace text-primary text-decoration-none">
                                    {{ $sale->invoice_no }}
                                </a>
                            </td>
                            <td class="small">{{ $sale->sale_date->format('d M Y') }}</td>
                            <td>{{ $sale->customer->customer_name ?? ($sale->user->name ?? 'Walk-in Customer') }}</td>
                            <td><span class="badge {{ $sale->sale_type == 'pos' ? 'bg-secondary' : 'bg-info' }}">{{ strtoupper($sale->sale_type) }}</span></td>
                            <td class="text-end">₹{{ number_format($sale->total_amount, 2) }}</td>
                            <td class="text-end text-danger">-₹{{ number_format($sale->discount, 2) }}</td>
                            <td class="text-end fw-bold text-success">₹{{ number_format($sale->final_amount, 2) }}</td>
                            <td class="text-center">
                                <span class="badge bg-light text-dark border text-uppercase" style="font-size: 0.65rem;">{{ $sale->payment_method }}</span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center py-4 text-muted">No sales found in selected date range.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
