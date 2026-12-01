@extends('layouts.admin')

@section('title', 'Purchase Order ' . $purchase->purchase_no)
@section('page_title', 'Purchase Order: ' . $purchase->purchase_no)

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <a href="{{ route('admin.purchases.index') }}" class="btn btn-outline-secondary btn-sm"><i class="fa-solid fa-arrow-left me-1"></i> Back to Purchases</a>
    <button type="button" class="btn btn-dark btn-sm" onclick="window.print()">
        <i class="fa-solid fa-print me-1"></i> Print Purchase Voucher
    </button>
</div>

<div class="card shadow-sm p-4 p-md-5 bg-white" id="printable-voucher">
    <div class="d-flex justify-content-between align-items-start border-bottom pb-4 mb-4">
        <div>
            <div class="d-flex align-items-center gap-2 mb-2">
                <i class="fa-solid fa-shirt text-primary fs-3"></i>
                <h4 class="fw-bold mb-0 text-dark">StyleStock</h4>
            </div>
            <p class="text-muted small mb-0">Smart Clothing Inventory Management System</p>
            <p class="text-muted small mb-0">Fashion Avenue, Bandra West, Mumbai, Maharashtra</p>
            <p class="text-muted small mb-0">GSTIN: 27AABCS1234F1Z1 | contact@stylestock.com</p>
        </div>
        <div class="text-end">
            <span class="badge bg-primary text-uppercase px-3 py-2 fs-6 mb-2">STOCK-IN VOUCHER</span>
            <div class="fw-bold fs-5 text-dark font-monospace">{{ $purchase->purchase_no }}</div>
            <div class="text-muted small">Date: <strong>{{ $purchase->purchase_date->format('d M Y') }}</strong></div>
            <div class="text-muted small">Status: <span class="badge bg-success-subtle text-success">{{ ucfirst($purchase->payment_status) }}</span></div>
        </div>
    </div>

    <!-- Supplier & Auditor Details -->
    <div class="row mb-4">
        <div class="col-sm-6">
            <h6 class="text-uppercase text-muted fw-bold small">Supplier Details:</h6>
            <h5 class="fw-bold text-dark mb-1">{{ $purchase->supplier->supplier_name }}</h5>
            <div class="small text-muted">Contact: {{ $purchase->supplier->contact_person ?? 'N/A' }}</div>
            <div class="small text-muted">Phone: {{ $purchase->supplier->phone ?? 'N/A' }} | Email: {{ $purchase->supplier->email ?? 'N/A' }}</div>
            <div class="small text-muted">Address: {{ $purchase->supplier->address ?? '' }} {{ $purchase->supplier->city }} {{ $purchase->supplier->state }}</div>
            <div class="small text-muted">GST: {{ $purchase->supplier->gst_number ?? 'N/A' }}</div>
        </div>
        <div class="col-sm-6 text-sm-end">
            <h6 class="text-uppercase text-muted fw-bold small">Received & Recorded By:</h6>
            <div class="fw-bold text-dark">{{ $purchase->user->name ?? 'Administrator' }}</div>
            <div class="small text-muted">Store Manager / Staff</div>
            <div class="small text-muted mt-2">Recorded At: {{ $purchase->created_at->format('d M Y, h:i A') }}</div>
        </div>
    </div>

    <!-- Line Items Table -->
    <div class="table-responsive mb-4">
        <table class="table table-bordered align-middle">
            <thead class="table-light small text-uppercase">
                <tr>
                    <th style="width: 50px;">#</th>
                    <th>Product & Variant Description</th>
                    <th>SKU</th>
                    <th>Size / Color</th>
                    <th class="text-center">Stocked Qty</th>
                    <th class="text-end">Unit Cost (₹)</th>
                    <th class="text-end">Subtotal (₹)</th>
                </tr>
            </thead>
            <tbody>
                @foreach($purchase->items as $idx => $item)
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
                        <td class="text-end">₹{{ number_format($item->unit_cost, 2) }}</td>
                        <td class="text-end fw-bold">₹{{ number_format($item->subtotal, 2) }}</td>
                    </tr>
                @endforeach
            </tbody>
            <tfoot>
                <tr>
                    <th colspan="6" class="text-end text-uppercase">Grand Total:</th>
                    <th class="text-end fw-bold text-success fs-5">₹{{ number_format($purchase->total_amount, 2) }}</th>
                </tr>
            </tfoot>
        </table>
    </div>

    @if($purchase->notes)
        <div class="p-3 bg-light rounded border mb-4">
            <strong class="small text-dark">Notes / Remarks:</strong>
            <p class="small text-muted mb-0">{{ $purchase->notes }}</p>
        </div>
    @endif

    <div class="row pt-5 mt-4 border-top">
        <div class="col-6 text-center">
            <div style="border-top: 1px dashed #94a3b8; width: 200px; margin: 0 auto 8px;"></div>
            <span class="small text-muted">Supplier / Courier Signature</span>
        </div>
        <div class="col-6 text-center">
            <div style="border-top: 1px dashed #94a3b8; width: 200px; margin: 0 auto 8px;"></div>
            <span class="small text-muted">Authorized Store Officer</span>
        </div>
    </div>
</div>
@endsection
