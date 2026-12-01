@extends('layouts.admin')

@section('title', 'Customers Directory')
@section('page_title', 'Customers Directory')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <p class="text-muted small mb-0">Manage in-store retail clients, walk-in shoppers, and registered online customers</p>
    </div>
    <a href="{{ route('admin.customers.create') }}" class="btn btn-primary btn-sm fw-semibold">
        <i class="fa-solid fa-user-plus me-1"></i> Add Customer
    </a>
</div>

<div class="card shadow-sm mb-4">
    <div class="card-body p-3">
        <form action="{{ route('admin.customers.index') }}" method="GET" class="row g-2">
            <div class="col-md-9">
                <input type="text" name="search" class="form-control form-control-sm" placeholder="Search by customer name, phone number, email..." value="{{ request('search') }}">
            </div>
            <div class="col-md-3 d-flex gap-2">
                <button type="submit" class="btn btn-primary btn-sm w-50"><i class="fa-solid fa-magnifying-glass me-1"></i> Search</button>
                <a href="{{ route('admin.customers.index') }}" class="btn btn-light border btn-sm w-50">Reset</a>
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
                        <th>Customer Name</th>
                        <th>Contact Phone</th>
                        <th>Email</th>
                        <th>Location</th>
                        <th class="text-center">Orders Placed</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($customers as $customer)
                        <tr>
                            <td>
                                <a href="{{ route('admin.customers.show', $customer->id) }}" class="fw-bold text-dark text-decoration-none">
                                    {{ $customer->customer_name }}
                                </a>
                                @if($customer->user_id)
                                    <span class="badge bg-info-subtle text-info border ms-1" style="font-size: 0.65rem;">Registered Online</span>
                                @endif
                            </td>
                            <td><i class="fa-solid fa-phone text-muted me-1 small"></i> {{ $customer->phone ?? 'N/A' }}</td>
                            <td><i class="fa-solid fa-envelope text-muted me-1 small"></i> {{ $customer->email ?? 'N/A' }}</td>
                            <td>
                                <span class="small text-muted">{{ $customer->city ?? '' }}{{ $customer->city && $customer->state ? ', ' : '' }}{{ $customer->state ?? '' }}</span>
                            </td>
                            <td class="text-center">
                                <span class="badge bg-primary rounded-pill px-3">{{ $customer->sales_count }} sales</span>
                            </td>
                            <td class="text-end">
                                <a href="{{ route('admin.customers.show', $customer->id) }}" class="btn btn-sm btn-light border text-info me-1" title="View Invoices">
                                    <i class="fa-solid fa-eye"></i>
                                </a>
                                <a href="{{ route('admin.customers.edit', $customer->id) }}" class="btn btn-sm btn-light border text-primary me-1" title="Edit">
                                    <i class="fa-solid fa-pen-to-square"></i>
                                </a>
                                <form action="{{ route('admin.customers.destroy', $customer->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Remove this customer record?');">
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
                            <td colspan="6" class="text-center py-4 text-muted">No customers found. Click "Add Customer" to register one.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($customers->hasPages())
        <div class="card-footer bg-white py-3">
            {{ $customers->links() }}
        </div>
    @endif
</div>
@endsection
