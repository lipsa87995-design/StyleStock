@extends('layouts.client')

@section('title', 'Order ' . $order->invoice_no . ' - StyleStock')

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <a href="{{ route('client.account.orders') }}" class="btn btn-outline-secondary btn-sm"><i class="fa-solid fa-arrow-left me-1"></i> Back to Orders</a>
        <button type="button" class="btn btn-dark btn-sm" onclick="window.print()"><i class="fa-solid fa-print me-1"></i> Print Invoice</button>
    </div>

    <div class="card border rounded-4 shadow-sm p-4 p-md-5 bg-white">
        <div class="d-flex justify-content-between align-items-start border-bottom pb-4 mb-4">
            <div>
                <div class="d-flex align-items-center gap-2 mb-2">
                    <i class="fa-solid fa-shirt text-primary fs-3"></i>
                    <h4 class="fw-bold mb-0 text-dark">StyleStock</h4>
                </div>
                <p class="text-muted small mb-0">Smart Clothing Store & Retail Ltd.</p>
                <p class="text-muted small mb-0">Fashion Avenue, Bandra West, Mumbai, MH</p>
                <p class="text-muted small mb-0">support@stylestock.com | +91 98765 43210</p>
            </div>
            <div class="text-end">
                <span class="badge bg-success text-uppercase px-3 py-2 fs-6 mb-2">CUSTOMER BILL</span>
                <div class="fw-bold fs-5 text-dark font-monospace">{{ $order->invoice_no }}</div>
                <div class="text-muted small">Date: <strong>{{ $order->sale_date->format('d M Y') }}</strong></div>
                <div class="text-muted small">Status: <span class="badge bg-primary">{{ ucfirst($order->order_status) }}</span></div>
            </div>
        </div>

        <div class="row mb-4">
            <div class="col-sm-6">
                <h6 class="text-uppercase text-muted fw-bold small">Delivery Address:</h6>
                <h5 class="fw-bold text-dark mb-1">{{ $order->customer->customer_name ?? Auth::user()->name }}</h5>
                <div class="small text-muted">{{ $order->shipping_address }}</div>
                <div class="small text-muted">Phone: {{ $order->customer->phone ?? Auth::user()->phone }}</div>
            </div>
            <div class="col-sm-6 text-sm-end">
                <h6 class="text-uppercase text-muted fw-bold small">Payment Details:</h6>
                <div class="small text-muted">Mode: <strong class="text-dark text-uppercase">{{ $order->payment_method }}</strong></div>
                <div class="small text-muted">Payment Status: <span class="badge bg-success-subtle text-success">{{ ucfirst($order->payment_status) }}</span></div>
            </div>
        </div>

        <div class="table-responsive mb-4">
            <table class="table table-bordered align-middle">
                <thead class="table-light small text-uppercase">
                    <tr>
                        <th style="width: 50px;">#</th>
                        <th>Apparel Item</th>
                        <th>Size & Color</th>
                        <th class="text-center">Qty</th>
                        <th class="text-end">Price</th>
                        <th class="text-end">Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($order->items as $idx => $item)
                        <tr>
                            <td>{{ $idx + 1 }}</td>
                            <td>
                                <strong class="text-dark">{{ $item->variant->product->product_name ?? 'N/A' }}</strong>
                            </td>
                            <td>
                                <span class="badge bg-secondary">{{ $item->variant->size }}</span>
                                <span class="badge bg-light text-dark border">{{ $item->variant->color }}</span>
                            </td>
                            <td class="text-center">{{ $item->quantity }}</td>
                            <td class="text-end">₹{{ number_format($item->unit_price, 2) }}</td>
                            <td class="text-end fw-bold">₹{{ number_format($item->subtotal, 2) }}</td>
                        </tr>
                    @endforeach
                </tbody>
                <tfoot>
                    <tr>
                        <th colspan="5" class="text-end text-muted">Subtotal:</th>
                        <td class="text-end fw-semibold">₹{{ number_format($order->total_amount, 2) }}</td>
                    </tr>
                    @if($order->discount > 0)
                        <tr>
                            <th colspan="5" class="text-end text-danger">Discount:</th>
                            <td class="text-end text-danger fw-semibold">- ₹{{ number_format($order->discount, 2) }}</td>
                        </tr>
                    @endif
                    <tr class="table-light">
                        <th colspan="5" class="text-end text-uppercase fs-6">Grand Total:</th>
                        <th class="text-end fw-bold text-success fs-5">₹{{ number_format($order->final_amount, 2) }}</th>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
</div>
@endsection
