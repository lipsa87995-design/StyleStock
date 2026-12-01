@extends('layouts.client')

@section('title', 'Order Confirmed - StyleStock')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card border rounded-4 shadow-sm p-4 p-md-5 text-center bg-white mb-4">
                <div class="d-inline-flex p-3 rounded-circle bg-success bg-opacity-10 text-success mb-3">
                    <i class="fa-solid fa-circle-check display-3"></i>
                </div>
                <h2 class="fw-bold text-dark serif-font mb-2">Thank You! Your Order is Confirmed</h2>
                <p class="text-muted mb-4">We have received your order and our fulfillment team has started packing your apparel.</p>

                <div class="p-3 bg-light rounded-3 border d-inline-block text-start mb-4 w-100">
                    <div class="row g-3">
                        <div class="col-sm-6">
                            <span class="small text-muted d-block">Invoice Order Number:</span>
                            <span class="fw-bold font-monospace text-primary fs-5">{{ $sale->invoice_no }}</span>
                        </div>
                        <div class="col-sm-6 text-sm-end">
                            <span class="small text-muted d-block">Order Date:</span>
                            <span class="fw-bold text-dark">{{ $sale->sale_date->format('d M Y') }}</span>
                        </div>
                        <div class="col-sm-6">
                            <span class="small text-muted d-block">Payment Mode & Status:</span>
                            <span class="badge bg-light text-dark border text-uppercase me-1">{{ $sale->payment_method }}</span>
                            <span class="badge bg-success-subtle text-success border border-success-subtle">{{ ucfirst($sale->payment_status) }}</span>
                        </div>
                        <div class="col-sm-6 text-sm-end">
                            <span class="small text-muted d-block">Total Amount Billed:</span>
                            <span class="fw-bold text-success fs-5">₹{{ number_format($sale->final_amount, 2) }}</span>
                        </div>
                        <div class="col-12 border-top pt-2">
                            <span class="small text-muted d-block">Delivering To:</span>
                            <strong class="text-dark">{{ $sale->customer->customer_name ?? '' }}</strong>
                            <div class="small text-muted">{{ $sale->shipping_address }}</div>
                        </div>
                    </div>
                </div>

                <!-- Itemized Breakdown -->
                <div class="table-responsive text-start border rounded mb-4">
                    <table class="table align-middle mb-0">
                        <thead class="table-light small text-uppercase">
                            <tr>
                                <th>Item</th>
                                <th>Variant</th>
                                <th class="text-center">Qty</th>
                                <th class="text-end">Price</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($sale->items as $item)
                                <tr>
                                    <td>
                                        <div class="fw-semibold small text-dark">{{ $item->variant->product->product_name ?? 'N/A' }}</div>
                                    </td>
                                    <td>
                                        <span class="badge bg-light text-dark border">{{ $item->variant->size }}</span>
                                        <span class="badge bg-light text-dark border">{{ $item->variant->color }}</span>
                                    </td>
                                    <td class="text-center">{{ $item->quantity }}</td>
                                    <td class="text-end fw-bold">₹{{ number_format($item->subtotal, 2) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="d-flex justify-content-center gap-3">
                    <button type="button" class="btn btn-outline-dark rounded-pill px-4" onclick="window.print()">
                        <i class="fa-solid fa-print me-1"></i> Print Invoice
                    </button>
                    <a href="{{ route('client.shop.index') }}" class="btn btn-primary rounded-pill px-4">
                        Continue Shopping <i class="fa-solid fa-arrow-right ms-1"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
