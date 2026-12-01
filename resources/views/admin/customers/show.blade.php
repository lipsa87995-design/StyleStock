@extends('layouts.admin')

@section('title', 'Customer History')
@section('page_title', $customer->customer_name)

@section('content')
<div class="row g-4">
    <div class="col-lg-4">
        <div class="card shadow-sm h-100">
            <div class="card-header bg-white d-flex justify-content-between align-items-center">
                <span class="fw-bold">Customer Details</span>
                <a href="{{ route('admin.customers.edit', $customer->id) }}" class="btn btn-sm btn-outline-primary"><i class="fa-solid fa-pen-to-square me-1"></i> Edit</a>
            </div>
            <div class="card-body p-4">
                <div class="d-flex align-items-center gap-3 mb-3">
                    <div class="rounded-circle bg-primary bg-opacity-10 text-primary d-flex align-items-center justify-content-center fw-bold fs-4" style="width: 56px; height: 56px;">
                        {{ strtoupper(substr($customer->customer_name, 0, 1)) }}
                    </div>
                    <div>
                        <h5 class="fw-bold text-dark mb-0">{{ $customer->customer_name }}</h5>
                        <span class="text-muted small">Customer since {{ $customer->created_at->format('M Y') }}</span>
                    </div>
                </div>

                <div class="mb-3">
                    <span class="text-muted small d-block">Phone:</span>
                    <strong class="text-dark">{{ $customer->phone ?? 'N/A' }}</strong>
                </div>

                <div class="mb-3">
                    <span class="text-muted small d-block">Email:</span>
                    <strong class="text-dark">{{ $customer->email ?? 'N/A' }}</strong>
                </div>

                <div class="mb-3">
                    <span class="text-muted small d-block">Address:</span>
                    <span class="text-dark">{{ $customer->address ?? '' }} {{ $customer->city }} {{ $customer->state }}</span>
                </div>

                <div class="p-3 rounded bg-light border">
                    <div class="d-flex justify-content-between mb-1">
                        <span class="text-muted small">Total Orders:</span>
                        <strong class="text-dark">{{ $customer->sales->count() }}</strong>
                    </div>
                    <div class="d-flex justify-content-between">
                        <span class="text-muted small">Lifetime Spend:</span>
                        <strong class="text-success">₹{{ number_format($customer->sales->sum('final_amount'), 2) }}</strong>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-8">
        <div class="card shadow-sm h-100">
            <div class="card-header bg-white">
                <span class="fw-bold"><i class="fa-solid fa-receipt text-primary me-2"></i> Invoices & Order History</span>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light small text-uppercase">
                            <tr>
                                <th>Invoice #</th>
                                <th>Channel</th>
                                <th>Date</th>
                                <th class="text-end">Final Amount</th>
                                <th class="text-center">Status</th>
                                <th class="text-end">View</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($customer->sales as $sale)
                                <tr>
                                    <td>
                                        <a href="{{ route('admin.sales.show', $sale->id) }}" class="fw-bold text-primary font-monospace text-decoration-none">
                                            {{ $sale->invoice_no }}
                                        </a>
                                    </td>
                                    <td>
                                        <span class="badge {{ $sale->sale_type == 'pos' ? 'bg-secondary' : 'bg-info' }}" style="font-size: 0.65rem;">
                                            {{ strtoupper($sale->sale_type) }}
                                        </span>
                                    </td>
                                    <td class="small">{{ $sale->sale_date->format('d M Y') }}</td>
                                    <td class="text-end fw-bold">₹{{ number_format($sale->final_amount, 2) }}</td>
                                    <td class="text-center">
                                        <span class="badge bg-success-subtle text-success border border-success-subtle">{{ ucfirst($sale->payment_status) }}</span>
                                    </td>
                                    <td class="text-end">
                                        <a href="{{ route('admin.sales.show', $sale->id) }}" class="btn btn-sm btn-light border"><i class="fa-solid fa-eye"></i></a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center py-4 text-muted">No sales recorded for this customer yet.</td>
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
