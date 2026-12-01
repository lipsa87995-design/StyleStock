@extends('layouts.admin')

@section('title', 'Suppliers Management')
@section('page_title', 'Garment Suppliers & Vendors')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <p class="text-muted small mb-0">Manage fabric mills, apparel distributors and purchase vendor partners</p>
    </div>
    <a href="{{ route('admin.suppliers.create') }}" class="btn btn-primary btn-sm fw-semibold">
        <i class="fa-solid fa-plus me-1"></i> Add Supplier
    </a>
</div>

<div class="card shadow-sm">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light text-uppercase small">
                    <tr>
                        <th>Supplier / Company</th>
                        <th>Contact Person</th>
                        <th>Phone & Email</th>
                        <th>GST Number</th>
                        <th>Location</th>
                        <th class="text-center">Orders</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($suppliers as $supplier)
                        <tr>
                            <td>
                                <a href="{{ route('admin.suppliers.show', $supplier->id) }}" class="fw-bold text-dark text-decoration-none d-block">
                                    {{ $supplier->supplier_name }}
                                </a>
                                <span class="badge bg-light text-muted border font-monospace" style="font-size: 0.7rem;">ID: SUP-{{ str_pad($supplier->id, 3, '0', STR_PAD_LEFT) }}</span>
                            </td>
                            <td>
                                <div class="fw-semibold small text-dark">{{ $supplier->contact_person ?? 'N/A' }}</div>
                            </td>
                            <td>
                                <div class="small text-dark"><i class="fa-solid fa-phone text-muted me-1"></i> {{ $supplier->phone ?? 'N/A' }}</div>
                                <div class="small text-muted"><i class="fa-solid fa-envelope text-muted me-1"></i> {{ $supplier->email ?? 'N/A' }}</div>
                            </td>
                            <td>
                                <span class="badge bg-light text-dark border font-monospace">{{ $supplier->gst_number ?? 'Unregistered' }}</span>
                            </td>
                            <td>
                                <div class="small text-dark">{{ $supplier->city ?? '' }}{{ $supplier->city && $supplier->state ? ', ' : '' }}{{ $supplier->state ?? '' }}</div>
                            </td>
                            <td class="text-center">
                                <span class="badge bg-primary rounded-pill px-3">{{ $supplier->purchases_count }} purchases</span>
                            </td>
                            <td class="text-end">
                                <a href="{{ route('admin.suppliers.show', $supplier->id) }}" class="btn btn-sm btn-light border text-info me-1" title="View Details">
                                    <i class="fa-solid fa-eye"></i>
                                </a>
                                <a href="{{ route('admin.suppliers.edit', $supplier->id) }}" class="btn btn-sm btn-light border text-primary me-1" title="Edit">
                                    <i class="fa-solid fa-pen-to-square"></i>
                                </a>
                                <form action="{{ route('admin.suppliers.destroy', $supplier->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this supplier?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-light border text-danger" title="Delete">
                                        <i class="fa-solid fa-trash-can"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-4 text-muted">No suppliers added yet. Click "Add Supplier" to create one.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($suppliers->hasPages())
        <div class="card-footer bg-white py-3">
            {{ $suppliers->links() }}
        </div>
    @endif
</div>
@endsection
