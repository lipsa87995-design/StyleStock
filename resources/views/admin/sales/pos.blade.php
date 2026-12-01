@extends('layouts.admin')

@section('title', 'POS Billing Terminal')
@section('page_title', 'Point of Sale (POS) Counter')

@section('styles')
<style>
    .pos-product-card {
        cursor: pointer;
        transition: transform 0.15s, box-shadow 0.15s;
        border: 1px solid #e2e8f0;
        background: #ffffff;
    }
    .pos-product-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
        border-color: #0ea5e9;
    }
    .pos-cart-panel {
        position: sticky;
        top: 80px;
    }
</style>
@endsection

@section('content')
<div class="row g-4">
    <!-- Left Column: Apparel Catalog Grid -->
    <div class="col-xl-7 col-lg-6">
        <!-- Search & Filter Bar -->
        <div class="card shadow-sm mb-3">
            <div class="card-body p-3">
                <div class="row g-2">
                    <div class="col-md-7">
                        <div class="input-group input-group-sm">
                            <span class="input-group-text bg-white"><i class="fa-solid fa-magnifying-glass text-muted"></i></span>
                            <input type="text" id="pos-search" class="form-control" placeholder="Search clothes by name or SKU...">
                        </div>
                    </div>
                    <div class="col-md-5">
                        <select id="pos-cat-filter" class="form-select form-select-sm">
                            <option value="all">All Departments</option>
                            @foreach($products->pluck('category.category_name')->unique() as $cName)
                                @if($cName)
                                    <option value="{{ Str::slug($cName) }}">{{ $cName }}</option>
                                @endif
                            @endforeach
                        </select>
                    </div>
                </div>
            </div>
        </div>

        <!-- Products Grid -->
        <div class="row g-3" id="pos-items-grid">
            @foreach($products as $product)
                @if($product->variants->where('quantity', '>', 0)->count() > 0)
                    <div class="col-md-6 col-sm-12 pos-item-wrapper" data-name="{{ strtolower($product->product_name) }}" data-category="{{ Str::slug($product->category->category_name ?? '') }}">
                        <div class="card pos-product-card h-100 p-2">
                            <div class="d-flex gap-2">
                                <img src="{{ $product->image_url }}" alt="{{ $product->product_name }}" class="rounded object-fit-cover border" style="width: 72px; height: 72px;">
                                <div class="flex-grow-1 overflow-hidden">
                                    <h6 class="fw-bold mb-0 text-truncate text-dark" title="{{ $product->product_name }}">{{ $product->product_name }}</h6>
                                    <div class="d-flex justify-content-between align-items-center my-1">
                                        <span class="small text-muted">{{ $product->brand_name ?? 'In-House' }}</span>
                                        <span class="fw-bold text-primary">₹{{ number_format($product->active_price, 2) }}</span>
                                    </div>
                                    <div class="small text-muted" style="font-size: 0.72rem;">Available Sizes & Colors:</div>
                                </div>
                            </div>

                            <!-- Variant Buttons -->
                            <div class="d-flex flex-wrap gap-1 mt-2 pt-2 border-top">
                                @foreach($product->variants as $variant)
                                    @if($variant->quantity > 0)
                                        <button type="button" class="btn btn-outline-secondary btn-sm py-0 px-2 small add-to-pos-btn" 
                                            data-id="{{ $variant->id }}"
                                            data-name="{{ $product->product_name }}"
                                            data-size="{{ $variant->size }}"
                                            data-color="{{ $variant->color }}"
                                            data-price="{{ $product->active_price }}"
                                            data-stock="{{ $variant->quantity }}"
                                            style="font-size: 0.72rem;">
                                            <span class="fw-bold">{{ $variant->size }}</span> ({{ $variant->color }})
                                            <span class="badge bg-light text-dark border ms-1">{{ $variant->quantity }}</span>
                                        </button>
                                    @endif
                                @endforeach
                            </div>
                        </div>
                    </div>
                @endif
            @endforeach
        </div>
    </div>

    <!-- Right Column: Current Billing Ticket & Checkout Form -->
    <div class="col-xl-5 col-lg-6">
        <div class="card shadow-sm pos-cart-panel">
            <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                <span class="fw-bold"><i class="fa-solid fa-receipt me-2"></i> Current Sale Ticket</span>
                <span class="badge bg-white text-primary font-monospace">{{ $autoInvoiceNo }}</span>
            </div>

            <div class="card-body p-3">
                <form action="{{ route('admin.sales.store') }}" method="POST" id="pos-billing-form">
                    @csrf
                    <input type="hidden" name="invoice_no" value="{{ $autoInvoiceNo }}">
                    <input type="hidden" name="sale_date" value="{{ date('Y-m-d') }}">

                    <!-- Customer Selection / Walk-in -->
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-muted text-uppercase mb-1">Customer</label>
                        <select name="customer_id" class="form-select form-select-sm">
                            <option value="">Walk-In Cash Customer</option>
                            @foreach($customers as $c)
                                <option value="{{ $c->id }}">{{ $c->customer_name }} ({{ $c->phone }})</option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Cart Line Items Table -->
                    <div class="table-responsive border rounded mb-3" style="max-height: 280px; overflow-y: auto;">
                        <table class="table table-sm align-middle mb-0" id="pos-ticket-table">
                            <thead class="table-light small text-uppercase">
                                <tr>
                                    <th>Item</th>
                                    <th style="width: 80px;" class="text-center">Qty</th>
                                    <th style="width: 90px;" class="text-end">Price</th>
                                    <th style="width: 30px;"></th>
                                </tr>
                            </thead>
                            <tbody id="pos-ticket-body">
                                <tr id="empty-cart-row">
                                    <td colspan="4" class="text-center py-4 text-muted small">
                                        <i class="fa-solid fa-basket-shopping fs-3 mb-2 d-block text-muted opacity-50"></i>
                                        Click apparel variants on the left to add items to bill.
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <!-- Pricing Calculation -->
                    <div class="p-3 bg-light rounded border mb-3">
                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-muted small">Subtotal:</span>
                            <span class="fw-bold text-dark" id="pos-subtotal">₹0.00</span>
                        </div>

                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="text-muted small">Discount (₹):</span>
                            <input type="number" step="0.01" name="discount" id="pos-discount" class="form-control form-control-sm text-end" style="width: 100px;" value="0" min="0">
                        </div>

                        <hr class="my-2">

                        <div class="d-flex justify-content-between align-items-center">
                            <span class="fw-bold text-dark fs-6">Payable Grand Total:</span>
                            <span class="fw-bold text-success fs-4" id="pos-grand-total">₹0.00</span>
                        </div>
                    </div>

                    <!-- Payment Method Selection -->
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-muted text-uppercase mb-2">Payment Method</label>
                        <div class="d-flex gap-2">
                            <div class="form-check form-check-inline flex-fill text-center border rounded p-2 m-0 bg-white">
                                <input class="form-check-input" type="radio" name="payment_method" id="pay_cash" value="cash" checked>
                                <label class="form-check-label small fw-semibold" for="pay_cash"><i class="fa-solid fa-money-bill-wave me-1 text-success"></i> Cash</label>
                            </div>
                            <div class="form-check form-check-inline flex-fill text-center border rounded p-2 m-0 bg-white">
                                <input class="form-check-input" type="radio" name="payment_method" id="pay_upi" value="upi">
                                <label class="form-check-label small fw-semibold" for="pay_upi"><i class="fa-solid fa-qrcode me-1 text-primary"></i> UPI</label>
                            </div>
                            <div class="form-check form-check-inline flex-fill text-center border rounded p-2 m-0 bg-white">
                                <input class="form-check-input" type="radio" name="payment_method" id="pay_card" value="card">
                                <label class="form-check-label small fw-semibold" for="pay_card"><i class="fa-solid fa-credit-card me-1 text-info"></i> Card</label>
                            </div>
                        </div>
                    </div>

                    <input type="hidden" name="payment_status" value="paid">

                    <button type="submit" class="btn btn-success w-100 py-3 fw-bold shadow-sm text-uppercase" id="checkout-btn" disabled>
                        <i class="fa-solid fa-print me-2"></i> Complete Sale & Print Invoice
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    let posCart = {};

    // Live search & category filtering
    const searchInput = document.getElementById('pos-search');
    const catFilter = document.getElementById('pos-cat-filter');

    function filterItems() {
        const query = searchInput.value.toLowerCase();
        const selectedCat = catFilter.value;

        document.querySelectorAll('.pos-item-wrapper').forEach(item => {
            const name = item.getAttribute('data-name');
            const category = item.getAttribute('data-category');

            const matchesQuery = name.includes(query);
            const matchesCat = (selectedCat === 'all' || category === selectedCat);

            item.style.display = (matchesQuery && matchesCat) ? 'block' : 'none';
        });
    }

    searchInput.addEventListener('input', filterItems);
    catFilter.addEventListener('change', filterItems);

    // Add variant to ticket
    document.querySelectorAll('.add-to-pos-btn').forEach(btn => {
        btn.addEventListener('click', function() {
            const id = this.getAttribute('data-id');
            const name = this.getAttribute('data-name');
            const size = this.getAttribute('data-size');
            const color = this.getAttribute('data-color');
            const price = parseFloat(this.getAttribute('data-price'));
            const maxStock = parseInt(this.getAttribute('data-stock'));

            if (posCart[id]) {
                if (posCart[id].quantity < maxStock) {
                    posCart[id].quantity++;
                } else {
                    alert('Maximum available inventory (' + maxStock + ') reached for this item.');
                }
            } else {
                posCart[id] = {
                    variant_id: id,
                    name: name,
                    size: size,
                    color: color,
                    price: price,
                    quantity: 1,
                    maxStock: maxStock
                };
            }

            renderPosCart();
        });
    });

    function renderPosCart() {
        const tbody = document.getElementById('pos-ticket-body');
        tbody.innerHTML = '';

        const keys = Object.keys(posCart);
        if (keys.length === 0) {
            tbody.innerHTML = `
                <tr id="empty-cart-row">
                    <td colspan="4" class="text-center py-4 text-muted small">
                        <i class="fa-solid fa-basket-shopping fs-3 mb-2 d-block text-muted opacity-50"></i>
                        Click apparel variants on the left to add items to bill.
                    </td>
                </tr>
            `;
            document.getElementById('checkout-btn').disabled = true;
            document.getElementById('pos-subtotal').textContent = '₹0.00';
            document.getElementById('pos-grand-total').textContent = '₹0.00';
            return;
        }

        let subtotal = 0;
        let index = 0;

        keys.forEach(k => {
            const item = posCart[k];
            const rowTotal = item.price * item.quantity;
            subtotal += rowTotal;

            const tr = document.createElement('tr');
            tr.innerHTML = `
                <td>
                    <div class="fw-semibold small text-truncate text-dark" style="max-width: 150px;">${item.name}</div>
                    <span class="badge bg-light text-dark border" style="font-size: 0.68rem;">${item.size} | ${item.color}</span>
                    <input type="hidden" name="items[${index}][variant_id]" value="${item.variant_id}">
                    <input type="hidden" name="items[${index}][unit_price]" value="${item.price}">
                    <input type="hidden" name="items[${index}][quantity]" value="${item.quantity}">
                </td>
                <td class="text-center">
                    <div class="d-flex align-items-center justify-content-center gap-1">
                        <button type="button" class="btn btn-sm btn-light border py-0 px-1" onclick="changeQty('${k}', -1)">-</button>
                        <span class="fw-bold px-1">${item.quantity}</span>
                        <button type="button" class="btn btn-sm btn-light border py-0 px-1" onclick="changeQty('${k}', 1)">+</button>
                    </div>
                </td>
                <td class="text-end fw-bold">₹${rowTotal.toFixed(2)}</td>
                <td class="text-center">
                    <button type="button" class="btn btn-sm btn-link text-danger p-0" onclick="removeItem('${k}')"><i class="fa-solid fa-trash"></i></button>
                </td>
            `;
            tbody.appendChild(tr);
            index++;
        });

        const discount = parseFloat(document.getElementById('pos-discount').value) || 0;
        const grandTotal = Math.max(0, subtotal - discount);

        document.getElementById('pos-subtotal').textContent = '₹' + subtotal.toFixed(2);
        document.getElementById('pos-grand-total').textContent = '₹' + grandTotal.toFixed(2);
        document.getElementById('checkout-btn').disabled = false;
    }

    window.changeQty = function(id, delta) {
        if (posCart[id]) {
            const newQty = posCart[id].quantity + delta;
            if (newQty <= 0) {
                delete posCart[id];
            } else if (newQty > posCart[id].maxStock) {
                alert('Only ' + posCart[id].maxStock + ' items available in stock.');
            } else {
                posCart[id].quantity = newQty;
            }
            renderPosCart();
        }
    };

    window.removeItem = function(id) {
        delete posCart[id];
        renderPosCart();
    };

    document.getElementById('pos-discount').addEventListener('input', function() {
        renderPosCart();
    });
</script>
@endsection
