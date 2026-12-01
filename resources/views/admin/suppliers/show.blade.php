@extends('layouts.admin')

@section('title', 'Supplier Profile')
@section('page_title', $supplier->supplier_name)

@section('content')
<div class="row g-4 mb-4">
    <div class="col-lg-4">
        <div class="card shadow-sm h-100">
            <div class="card-header bg-white d-flex justify-content-between align-items-center">
                <span class="fw-bold">Company Profile</span>
                <a href="{{ route('admin.suppliers.edit', $supplier->id) }}" class="btn btn-sm btn-outline-primary"><i class="fa-solid fa-pen-to-square me-1"></i> Edit</a>
            </div>
            <div class="card-body p-4">
                <h5 class="fw-bold text-dark mb-1">{{ $supplier->supplier_name }}</h5>
                <span class="badge bg-secondary font-monospace mb-3">GST: {{ $supplier->gst_number ?? 'N/A' }}</span>

                <div class="mb-3">
                    <span class="text-muted small d-block">Contact Person:</span>
                    <strong class="text-dark">{{ $supplier->contact_person ?? 'N/A' }}</strong>
                </div>

                <div class="mb-3">
                    <span class="text-muted small d-block">Phone:</span>
                    <strong class="text-dark">{{ $supplier->phone ?? 'N/A' }}</strong>
                </div>

                <div class="mb-3">
                    <span class="text-muted small d-block">Email:</span>
                    <strong class="text-dark">{{ $supplier->email ?? 'N/A' }}</strong>
                </div>

                <div class="mb-3">
                    <span class="text-muted small d-block">Address:</span>
                    <span class="text-dark">{{ $supplier->address ?? '' }} {{ $supplier->city }} {{ $supplier->state }}</span>
                </div>

                <div>
                    <span class="text-muted small d-block">Status:</span>
                    @if($supplier->status == 1)
                        <span class="badge bg-success">Active Partner</span>
                    @else
                        <span class="badge bg-danger">Inactive</span>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-8">
        <div class="card shadow-sm h-100">
            <div class="card-header bg-white d-flex justify-content-between align-items-center">
                <span class="fw-bold"><i class="fa-solid fa-cart-flatbed text-primary me-2"></i> Purchase Orders History</span>
                <a href="{{ route('admin.purchases.create') }}" class="btn btn-primary btn-sm"><i class="fa-solid fa-plus me-1"></i> New Purchase</a>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light small text-uppercase">
                            <tr>
                                <th>Purchase #</th>
                                <th>Date</th>
                                <th class="text-end">Total Amount</th>
                                <th class="text-center">Status</th>
                                <th class="text-end">View</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($supplier->purchases as $pur)
                                <tr>
                                    <td><span class="fw-bold text-primary font-monospace">{{ $pur->purchase_no }}</span></td>
                                    <td class="small">{{ $pur->purchase_date->format('d M Y') }}</td>
                                    <td class="text-end fw-bold">₹{{ number_format($pur->total_amount, 2) }}</td>
                                    <td class="text-center">
                                        <span class="badge bg-success-subtle text-success border border-success-subtle">{{ ucfirst($pur->payment_status) }}</span>
                                    </td>
                                    <td class="text-end">
                                        <a href="{{ route('admin.purchases.show', $pur->id) }}" class="btn btn-sm btn-light border"><i class="fa-solid fa-eye"></i></a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center py-4 text-muted">No purchase orders recorded with this supplier yet.</td>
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
