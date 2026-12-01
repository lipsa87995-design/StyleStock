@extends('layouts.client')

@section('title', 'My Orders - StyleStock')

@section('content')
<div class="bg-light py-4 border-bottom mb-4">
    <div class="container">
        <h1 class="h3 fw-bold text-dark mb-0 serif-font">My Orders</h1>
        <p class="text-muted small mb-0">Track your order statuses and download official invoice bills</p>
    </div>
</div>

<div class="container pb-5">
    <div class="row g-4">
        <!-- Account Nav Sidebar -->
        <div class="col-lg-3">
            <div class="card border rounded-3 p-3 shadow-sm bg-white">
                <div class="d-flex align-items-center gap-3 mb-3 pb-3 border-bottom">
                    <div class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center fw-bold fs-5" style="width: 44px; height: 44px;">
                        {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                    </div>
                    <div>
                        <h6 class="fw-bold mb-0 text-dark">{{ Auth::user()->name }}</h6>
                        <span class="text-muted small">{{ Auth::user()->email }}</span>
                    </div>
                </div>

                <div class="list-group list-group-flush small">
                    <a href="{{ route('client.account.orders') }}" class="list-group-item list-group-item-action fw-bold active"><i class="fa-solid fa-box me-2"></i> My Orders</a>
                    <a href="{{ route('client.account.profile') }}" class="list-group-item list-group-item-action"><i class="fa-solid fa-gear me-2"></i> Profile Settings</a>
                    <a href="{{ route('client.account.wishlist') }}" class="list-group-item list-group-item-action"><i class="fa-solid fa-heart me-2"></i> My Wishlist</a>
                    <a href="{{ route('client.shop.index') }}" class="list-group-item list-group-item-action"><i class="fa-solid fa-bag-shopping me-2"></i> Browse Styles</a>
                </div>
            </div>
        </div>

        <!-- Orders Table -->
        <div class="col-lg-9">
            <div class="card border rounded-3 shadow-sm">
                <div class="card-header bg-white py-3">
                    <span class="fw-bold text-dark">Order History ({{ $orders->total() }})</span>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light small text-uppercase">
                                <tr>
                                    <th>Invoice #</th>
                                    <th>Date</th>
                                    <th>Items</th>
                                    <th class="text-end">Total Amount</th>
                                    <th class="text-center">Delivery Status</th>
                                    <th class="text-end">Invoice</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($orders as $order)
                                    <tr>
                                        <td>
                                            <a href="{{ route('client.account.order_detail', $order->invoice_no) }}" class="fw-bold font-monospace text-primary text-decoration-none">
                                                {{ $order->invoice_no }}
                                            </a>
                                        </td>
                                        <td class="small">{{ $order->sale_date->format('d M Y') }}</td>
                                        <td>
                                            <span class="badge bg-light text-dark border">{{ $order->items->count() }} items</span>
                                        </td>
                                        <td class="text-end fw-bold text-dark">₹{{ number_format($order->final_amount, 2) }}</td>
                                        <td class="text-center">
                                            @if($order->order_status == 'delivered')
                                                <span class="badge bg-success-subtle text-success border border-success-subtle">Delivered</span>
                                            @elseif($order->order_status == 'shipped')
                                                <span class="badge bg-info-subtle text-info border border-info-subtle">Shipped</span>
                                            @elseif($order->order_status == 'processing')
                                                <span class="badge bg-primary-subtle text-primary border border-primary-subtle">Processing</span>
                                            @elseif($order->order_status == 'cancelled')
                                                <span class="badge bg-danger-subtle text-danger border border-danger-subtle">Cancelled</span>
                                            @else
                                                <span class="badge bg-warning-subtle text-warning border border-warning-subtle">Pending</span>
                                            @endif
                                        </td>
                                        <td class="text-end">
                                            <a href="{{ route('client.account.order_detail', $order->invoice_no) }}" class="btn btn-sm btn-light border">
                                                <i class="fa-solid fa-file-invoice text-primary me-1"></i> View Bill
                                            </a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="text-center py-5 text-muted">
                                            <i class="fa-solid fa-box-open display-4 mb-3 d-block opacity-50"></i>
                                            <h6>No orders placed yet.</h6>
                                            <a href="{{ route('client.shop.index') }}" class="btn btn-primary btn-sm rounded-pill mt-2">Explore Shop</a>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
                @if($orders->hasPages())
                    <div class="card-footer bg-white py-3">
                        {{ $orders->links() }}
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
