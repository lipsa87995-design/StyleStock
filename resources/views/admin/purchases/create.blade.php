@extends('layouts.admin')

@section('title', 'New Purchase (Stock In)')
@section('page_title', 'Create Purchase Order (Stock In)')

@section('content')
<form action="{{ route('admin.purchases.store') }}" method="POST" id="purchase-form">
    @csrf

    <div class="row g-4 mb-4">
        <!-- Purchase Header Card -->
        <div class="col-lg-4">
            <div class="card shadow-sm h-100">
                <div class="card-header bg-white">
                    <span class="fw-bold"><i class="fa-solid fa-file-invoice text-primary me-2"></i> Purchase Details</span>
                </div>
                <div class="card-body p-4">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Purchase Order # <span class="text-danger">*</span></label>
                        <input type="text" name="purchase_no" class="form-control font-monospace text-uppercase" value="{{ old('purchase_no', $autoPurchaseNo) }}" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Supplier / Vendor <span class="text-danger">*</span></label>
                        <select name="supplier_id" class="form-select" required>
                            <option value="">Select Supplier</option>
                            @foreach($suppliers as $supplier)
                                <option value="{{ $supplier->id }}" {{ old('supplier_id') == $supplier->id ? 'selected' : '' }}>
                                    {{ $supplier->supplier_name }} ({{ $supplier->city }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Purchase Date <span class="text-danger">*</span></label>
                        <input type="date" name="purchase_date" class="form-control" value="{{ old('purchase_date', date('Y-m-d')) }}" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Payment Status <span class="text-danger">*</span></label>
                        <select name="payment_status" class="form-select" required>
                            <option value="paid">Paid in Full</option>
                            <option value="pending">Pending Payment</option>
                            <option value="partial">Partially Paid</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Notes / Remarks</label>
                        <textarea name="notes" class="form-control" rows="2" placeholder="e.g. Seasonal festive restock batch...">{{ old('notes') }}</textarea>
                    </div>

                    <!-- Grand Total Box -->
                    <div class="p-3 bg-light rounded border text-center">
                        <span class="small text-muted text-uppercase fw-bold">Order Grand Total</span>
                        <h3 class="fw-bold text-success my-1" id="grand-total-display">₹0.00</h3>
                        <span class="badge bg-success-subtle text-success small"><i class="fa-solid fa-arrows-rotate me-1"></i> Auto Stock Increment</span>
                    </div>

                    <div class="mt-4">
                        <button type="submit" class="btn btn-primary w-100 py-2 fw-semibold shadow-sm">
                            <i class="fa-solid fa-check me-2"></i> Confirm & Stock In
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Line Items Table -->
        <div class="col-lg-8">
            <div class="card shadow-sm h-100">
                <div class="card-header bg-white d-flex justify-content-between align-items-center">
                    <div>
                        <span class="fw-bold"><i class="fa-solid fa-boxes-stacked text-primary me-2"></i> Items to Stock In</span>
                        <div class="text-muted small">Select clothing variants and input received unit costs and quantities</div>
                    </div>
                    <button type="button" class="btn btn-outline-primary btn-sm fw-semibold" id="add-item-btn">
                        <i class="fa-solid fa-plus me-1"></i> Add Another Item
                    </button>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table align-middle mb-0" id="purchase-items-table">
                            <thead class="table-light small text-uppercase">
                                <tr>
                                    <th style="min-width: 250px;">Product & Variant <span class="text-danger">*</span></th>
                                    <th style="width: 140px;">Unit Cost (₹) <span class="text-danger">*</span></th>
                                    <th style="width: 130px;">Stock In Qty <span class="text-danger">*</span></th>
                                    <th style="width: 140px;" class="text-end">Subtotal (₹)</th>
                                    <th style="width: 50px;"></th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr class="item-row">
                                    <td>
                                        <select name="items[0][variant_id]" class="form-select form-select-sm variant-select" required>
                                            <option value="">Select Apparel Variant...</option>
                                            @foreach($variants as $v)
                                                <option value="{{ $v->id }}" data-cost="{{ $v->product->cost_price }}">
                                                    {{ $v->product->product_name }} ({{ $v->size }} | {{ $v->color }}) - Cur Stock: {{ $v->quantity }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </td>
                                    <td>
                                        <input type="number" step="0.01" name="items[0][unit_cost]" class="form-control form-control-sm unit-cost-input" placeholder="0.00" value="0.00" required>
                                    </td>
                                    <td>
                                        <input type="number" name="items[0][quantity]" class="form-control form-control-sm qty-input" min="1" value="10" required>
                                    </td>
                                    <td class="text-end fw-bold row-subtotal">₹0.00</td>
                                    <td class="text-center">
                                        <button type="button" class="btn btn-sm btn-link text-danger p-0 delete-item-btn" disabled><i class="fa-solid fa-trash"></i></button>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</form>
@endsection

@section('scripts')
<script>
    let pItemIndex = 1;
    const variantsData = @json($variants->map(fn($v) => [
        'id' => $v->id,
        'label' => "{$v->product->product_name} ({$v->size} | {$v->color}) - Cur Stock: {$v->quantity}",
        'cost' => $v->product->cost_price
    ]));

    function calculateTotals() {
        let grandTotal = 0;
        document.querySelectorAll('#purchase-items-table tbody tr').forEach(row => {
            const cost = parseFloat(row.querySelector('.unit-cost-input').value) || 0;
            const qty = parseInt(row.querySelector('.qty-input').value) || 0;
            const subtotal = cost * qty;
            row.querySelector('.row-subtotal').textContent = '₹' + subtotal.toFixed(2);
            grandTotal += subtotal;
        });
        document.getElementById('grand-total-display').textContent = '₹' + grandTotal.toFixed(2);
    }

    document.getElementById('purchase-items-table').addEventListener('change', function(e) {
        if (e.target.classList.contains('variant-select')) {
            const selectedOpt = e.target.options[e.target.selectedIndex];
            const defaultCost = selectedOpt.getAttribute('data-cost');
            const row = e.target.closest('tr');
            if (defaultCost) {
                row.querySelector('.unit-cost-input').value = parseFloat(defaultCost).toFixed(2);
            }
            calculateTotals();
        }
    });

    document.getElementById('purchase-items-table').addEventListener('input', function(e) {
        if (e.target.classList.contains('unit-cost-input') || e.target.classList.contains('qty-input')) {
            calculateTotals();
        }
    });

    document.getElementById('add-item-btn').addEventListener('click', function() {
        const tbody = document.querySelector('#purchase-items-table tbody');
        let optionsHtml = '<option value="">Select Apparel Variant...</option>';
        variantsData.forEach(v => {
            optionsHtml += `<option value="${v.id}" data-cost="${v.cost}">${v.label}</option>`;
        });

        const newRow = document.createElement('tr');
        newRow.className = 'item-row';
        newRow.innerHTML = `
            <td>
                <select name="items[${pItemIndex}][variant_id]" class="form-select form-select-sm variant-select" required>
                    ${optionsHtml}
                </select>
            </td>
            <td>
                <input type="number" step="0.01" name="items[${pItemIndex}][unit_cost]" class="form-control form-control-sm unit-cost-input" placeholder="0.00" value="0.00" required>
            </td>
            <td>
                <input type="number" name="items[${pItemIndex}][quantity]" class="form-control form-control-sm qty-input" min="1" value="10" required>
            </td>
            <td class="text-end fw-bold row-subtotal">₹0.00</td>
            <td class="text-center">
                <button type="button" class="btn btn-sm btn-link text-danger p-0 delete-item-btn"><i class="fa-solid fa-trash"></i></button>
            </td>
        `;
        tbody.appendChild(newRow);
        pItemIndex++;
        updateDeleteButtons();
        calculateTotals();
    });

    function updateDeleteButtons() {
        const btns = document.querySelectorAll('.delete-item-btn');
        if (btns.length === 1) {
            btns[0].disabled = true;
        } else {
            btns.forEach(btn => {
                btn.disabled = false;
                btn.onclick = function() {
                    btn.closest('tr').remove();
                    updateDeleteButtons();
                    calculateTotals();
                };
            });
        }
    }
</script>
@endsection
