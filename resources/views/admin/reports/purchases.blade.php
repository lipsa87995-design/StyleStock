@extends('layouts.admin')

@section('title', 'Purchases Report')
@section('page_title', 'Supplier Purchases & Procurement Report')

@section('content')
<div class="card shadow-sm mb-4">
    <div class="card-body p-3">
        <form action="{{ route('admin.reports.purchases') }}" method="GET" class="row g-2 align-items-center">
            <div class="col-md-3">
                <label class="form-label small fw-bold text-muted mb-0">From Date</label>
                <input type="date" name="from_date" class="form-control form-control-sm" value="{{ $fromDate }}">
            </div>
            <div class="col-md-3">
                <label class="form-label small fw-bold text-muted mb-0">To Date</label>
                <input type="date" name="to_date" class="form-control form-control-sm" value="{{ $toDate }}">
            </div>
            <div class="col-md-3">
                <label class="form-label small fw-bold text-muted mb-0">Filter Supplier</label>
                <select name="supplier_id" class="form-select form-select-sm">
                    <option value="">All Suppliers</option>
                    @foreach($suppliers as $sup)
                        <option value="{{ $sup->id }}" {{ request('supplier_id') == $sup->id ? 'selected' : '' }}>
                            {{ $sup->supplier_name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3 d-flex align-items-end gap-2 pt-3">
                <button type="submit" class="btn btn-primary btn-sm w-50"><i class="fa-solid fa-filter me-1"></i> Filter</button>
                <button type="button" class="btn btn-dark btn-sm w-50" onclick="window.print()"><i class="fa-solid fa-print me-1"></i> Print</button>
            </div>
        </form>
    </div>
</div>

<div class="card p-3 mb-4 bg-light border-0">
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <span class="text-muted small text-uppercase fw-bold">Total Procurement Expenditure:</span>
            <h3 class="fw-bold my-1 text-primary">₹{{ number_format($totalPurchasesAmount, 2) }}</h3>
        </div>
        <div class="text-muted small">
            Period: <strong>{{ $fromDate }}</strong> to <strong>{{ $toDate }}</strong>
        </div>
    </div>
</div>

<div class="card shadow-sm">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light small text-uppercase">
                    <tr>
                        <th>Purchase Order #</th>
                        <th>Supplier</th>
                        <th>Date</th>
                        <th class="text-end">Total Amount (₹)</th>
                        <th class="text-center">Status</th>
                        <th class="text-end">Receipt</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($purchases as $p)
                        <tr>
                            <td><span class="fw-bold font-monospace text-primary">{{ $p->purchase_no }}</span></td>
                            <td>
                                <strong class="text-dark">{{ $p->supplier->supplier_name ?? 'N/A' }}</strong>
                                <div class="small text-muted">{{ $p->supplier->city ?? '' }}</div>
                            </td>
                            <td class="small">{{ $p->purchase_date->format('d M Y') }}</td>
                            <td class="text-end fw-bold text-dark">₹{{ number_format($p->total_amount, 2) }}</td>
                            <td class="text-center">
                                <span class="badge bg-success-subtle text-success border border-success-subtle">{{ ucfirst($p->payment_status) }}</span>
                            </td>
                            <td class="text-end">
                                <a href="{{ route('admin.purchases.show', $p->id) }}" class="btn btn-sm btn-light border"><i class="fa-solid fa-eye"></i></a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-4 text-muted">No purchase orders found for selected criteria.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
