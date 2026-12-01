@extends('layouts.admin')

@section('title', 'Tax Invoice ' . $sale->invoice_no)
@section('page_title', 'Invoice: ' . $sale->invoice_no)

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <a href="{{ route('admin.sales.index') }}" class="btn btn-outline-secondary btn-sm"><i class="fa-solid fa-arrow-left me-1"></i> Back to Sales</a>
    <div class="d-flex gap-2">
        <a href="{{ route('admin.pos') }}" class="btn btn-warning btn-sm"><i class="fa-solid fa-cash-register me-1"></i> New Sale</a>
        <button type="button" class="btn btn-dark btn-sm" onclick="window.print()">
            <i class="fa-solid fa-print me-1"></i> Print Invoice
        </button>
    </div>
</div>

<div class="card shadow-sm p-4 p-md-5 bg-white" id="printable-invoice">
    <!-- Invoice Header -->
    <div class="d-flex justify-content-between align-items-start border-bottom pb-4 mb-4">
        <div>
            <div class="d-flex align-items-center gap-2 mb-2">
                <i class="fa-solid fa-shirt text-primary fs-3"></i>
                <h4 class="fw-bold mb-0 text-dark">StyleStock</h4>
            </div>
            <p class="text-muted small mb-0">Smart Clothing Store & Inventory Retail Ltd.</p>
            <p class="text-muted small mb-0">Fashion Avenue, Bandra West, Mumbai, Maharashtra - 400050</p>
            <p class="text-muted small mb-0">GSTIN: 27AABCS1234F1Z1 | contact@stylestock.com | +91 98765 43210</p>
        </div>
        <div class="text-end">
            <span class="badge bg-success text-uppercase px-3 py-2 fs-6 mb-2">TAX INVOICE</span>
            <div class="fw-bold fs-5 text-dark font-monospace">{{ $sale->invoice_no }}</div>
            <div class="text-muted small">Date: <strong>{{ $sale->sale_date->format('d M Y') }}</strong></div>
            <div class="text-muted small">Channel: <span class="badge {{ $sale->sale_type == 'pos' ? 'bg-secondary' : 'bg-info' }}">{{ strtoupper($sale->sale_type) }}</span></div>
        </div>
    </div>

    <!-- Billed To & Billed By -->
    <div class="row mb-4">
        <div class="col-sm-6">
            <h6 class="text-uppercase text-muted fw-bold small">Customer / Bill To:</h6>
            <h5 class="fw-bold text-dark mb-1">{{ $sale->customer->customer_name ?? ($sale->user->name ?? 'Walk-In Customer') }}</h5>
            @if($sale->customer || $sale->user)
                <div class="small text-muted">Phone: {{ $sale->customer->phone ?? ($sale->user->phone ?? 'N/A') }}</div>
                <div class="small text-muted">Email: {{ $sale->customer->email ?? ($sale->user->email ?? 'N/A') }}</div>
                <div class="small text-muted">Address: {{ $sale->shipping_address ?? ($sale->customer->address ?? 'Store Counter') }}</div>
            @else
                <div class="small text-muted">Retail Counter Walk-in Sale</div>
            @endif
        </div>
        <div class="col-sm-6 text-sm-end">
            <h6 class="text-uppercase text-muted fw-bold small">Payment Information:</h6>
            <div class="small text-muted">Payment Mode: <strong class="text-dark text-uppercase">{{ $sale->payment_method }}</strong></div>
            <div class="small text-muted">Payment Status: 
                @if($sale->payment_status === 'paid')
                    <span class="badge bg-success-subtle text-success">Paid in Full</span>
                @else
                    <span class="badge bg-warning-subtle text-warning">{{ ucfirst($sale->payment_status) }}</span>
                @endif
            </div>
            <div class="small text-muted mt-2">Cashier / Staff: <strong>{{ $sale->creator->name ?? 'System / Online' }}</strong></div>
            <div class="small text-muted">Time: {{ $sale->created_at->format('h:i A') }}</div>
        </div>
    </div>

    <!-- Itemized Table -->
    <div class="table-responsive mb-4">
        <table class="table table-bordered align-middle">
            <thead class="table-light small text-uppercase">
                <tr>
                    <th style="width: 50px;">#</th>
                    <th>Product Item</th>
                    <th>Variant SKU</th>
                    <th>Size & Color</th>
                    <th class="text-center">Qty</th>
                    <th class="text-end">Unit Price (₹)</th>
                    <th class="text-end">Subtotal (₹)</th>
                </tr>
            </thead>
            <tbody>
                @foreach($sale->items as $idx => $item)
                    <tr>
                        <td>{{ $idx + 1 }}</td>
                        <td>
                            <strong class="text-dark">{{ $item->variant->product->product_name ?? 'N/A' }}</strong>
                            <div class="small text-muted">{{ $item->variant->product->category->category_name ?? '' }} | {{ $item->variant->product->brand_name ?? '' }}</div>
                        </td>
                        <td><span class="badge bg-light text-dark border font-monospace">{{ $item->variant->sku }}</span></td>
                        <td>
                            <span class="badge bg-secondary">{{ $item->variant->size }}</span>
                            <span class="badge bg-light text-dark border">{{ $item->variant->color }}</span>
                        </td>
                        <td class="text-center fw-bold">{{ $item->quantity }}</td>
                        <td class="text-end">₹{{ number_format($item->unit_price, 2) }}</td>
                        <td class="text-end fw-bold">₹{{ number_format($item->subtotal, 2) }}</td>
                    </tr>
                @endforeach
            </tbody>
            <tfoot>
                <tr>
                    <th colspan="6" class="text-end text-muted">Subtotal:</th>
                    <td class="text-end fw-semibold">₹{{ number_format($sale->total_amount, 2) }}</td>
                </tr>
                @if($sale->discount > 0)
                    <tr>
                        <th colspan="6" class="text-end text-danger">Discount / Offer:</th>
                        <td class="text-end text-danger fw-semibold">- ₹{{ number_format($sale->discount, 2) }}</td>
                    </tr>
                @endif
                <tr class="table-light">
                    <th colspan="6" class="text-end text-uppercase fs-6">Grand Total:</th>
                    <th class="text-end fw-bold text-success fs-5">₹{{ number_format($sale->final_amount, 2) }}</th>
                </tr>
            </tfoot>
        </table>
    </div>

    <div class="p-3 bg-light rounded border mb-4 text-center">
        <p class="small text-muted mb-0">Thank you for shopping at <strong>StyleStock</strong>! For exchange and return policy, please bring this bill within 7 days.</p>
    </div>

    <div class="row pt-4 mt-2 border-top">
        <div class="col-6 text-center">
            <span class="small text-muted">Customer Acknowledgement</span>
        </div>
        <div class="col-6 text-center">
            <div style="border-top: 1px dashed #94a3b8; width: 180px; margin: 0 auto 8px;"></div>
            <span class="small text-muted">Authorized Signature</span>
        </div>
    </div>
</div>
@endsection
