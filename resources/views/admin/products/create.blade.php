@extends('layouts.admin')

@section('title', 'Add Product')
@section('page_title', 'Add New Apparel / Product')

@section('content')
<form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data">
    @csrf

    <div class="row g-4">
        <!-- Left: Product Master Details -->
        <div class="col-lg-8">
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-white">
                    <span class="fw-bold"><i class="fa-solid fa-shirt text-primary me-2"></i> Product Information</span>
                </div>
                <div class="card-body p-4">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Product Code / Master SKU <span class="text-danger">*</span></label>
                            <input type="text" name="product_code" id="product_code" class="form-control text-uppercase font-monospace" placeholder="e.g. PRD-M-005" value="{{ old('product_code', 'PRD-' . strtoupper(Str::random(5))) }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Product Title / Name <span class="text-danger">*</span></label>
                            <input type="text" name="product_name" class="form-control" placeholder="e.g. Pure Cotton Slim Fit Shirt" value="{{ old('product_name') }}" required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Category <span class="text-danger">*</span></label>
                            <select name="category_id" class="form-select" required>
                                <option value="">Select Category</option>
                                @foreach($categories as $cat)
                                    <option value="{{ $cat->id }}" {{ old('category_id') == $cat->id ? 'selected' : '' }}>{{ $cat->category_name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Brand / Manufacturer</label>
                            <input type="text" name="brand_name" class="form-control" placeholder="e.g. Arrow, Levi's, Zara" value="{{ old('brand_name') }}">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Supplier</label>
                            <select name="supplier_id" class="form-select">
                                <option value="">Select Supplier (Optional)</option>
                                @foreach($suppliers as $sup)
                                    <option value="{{ $sup->id }}" {{ old('supplier_id') == $sup->id ? 'selected' : '' }}>{{ $sup->supplier_name }} ({{ $sup->city }})</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Season Recommendation <span class="text-danger">*</span></label>
                            <select name="season" class="form-select" required>
                                <option value="all_season" {{ old('season') == 'all_season' ? 'selected' : '' }}>All-Season Essential</option>
                                <option value="summer" {{ old('season') == 'summer' ? 'selected' : '' }}>Summer Wear</option>
                                <option value="winter" {{ old('season') == 'winter' ? 'selected' : '' }}>Winter Wear</option>
                                <option value="monsoon" {{ old('season') == 'monsoon' ? 'selected' : '' }}>Monsoon Special</option>
                                <option value="spring" {{ old('season') == 'spring' ? 'selected' : '' }}>Spring Collection</option>
                            </select>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Cost Price (₹) <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text">₹</span>
                                <input type="number" step="0.01" name="cost_price" class="form-control" placeholder="0.00" value="{{ old('cost_price') }}" required>
                            </div>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Selling Price (₹) <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text">₹</span>
                                <input type="number" step="0.01" name="selling_price" class="form-control" placeholder="0.00" value="{{ old('selling_price') }}" required>
                            </div>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Discount Price (₹)</label>
                            <div class="input-group">
                                <span class="input-group-text">₹</span>
                                <input type="number" step="0.01" name="discount_price" class="form-control" placeholder="Optional" value="{{ old('discount_price') }}">
                            </div>
                        </div>

                        <div class="col-12">
                            <label class="form-label fw-semibold">Product Description</label>
                            <textarea name="description" class="form-control" rows="4" placeholder="Detailed product specifications, fabric composition, wash care instructions...">{{ old('description') }}</textarea>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Dynamic Product Variants (Size, Color, SKU, Quantity, Reorder Alert) -->
            <div class="card shadow-sm">
                <div class="card-header bg-white d-flex justify-content-between align-items-center">
                    <div>
                        <span class="fw-bold"><i class="fa-solid fa-tags text-primary me-2"></i> Product Variants & Stock Levels</span>
                        <div class="text-muted small">Specify inventory quantities for each size & color combination</div>
                    </div>
                    <button type="button" class="btn btn-outline-primary btn-sm fw-semibold" id="add-variant-btn">
                        <i class="fa-solid fa-plus me-1"></i> Add Variant Row
                    </button>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table align-middle mb-0" id="variants-table">
                            <thead class="table-light small text-uppercase">
                                <tr>
                                    <th>Size <span class="text-danger">*</span></th>
                                    <th>Color <span class="text-danger">*</span></th>
                                    <th>Variant SKU <span class="text-danger">*</span></th>
                                    <th style="width: 120px;">Initial Stock <span class="text-danger">*</span></th>
                                    <th style="width: 120px;">Reorder Alert <span class="text-danger">*</span></th>
                                    <th style="width: 50px;"></th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr class="variant-row">
                                    <td>
                                        <select name="variants[0][size]" class="form-select form-select-sm" required>
                                            <option value="S">S</option>
                                            <option value="M" selected>M</option>
                                            <option value="L">L</option>
                                            <option value="XL">XL</option>
                                            <option value="XXL">XXL</option>
                                            <option value="XS">XS</option>
                                            <option value="Free Size">Free Size</option>
                                        </select>
                                    </td>
                                    <td>
                                        <input type="text" name="variants[0][color]" class="form-control form-select-sm" placeholder="e.g. Navy Blue" value="Navy Blue" required>
                                    </td>
                                    <td>
                                        <input type="text" name="variants[0][sku]" class="form-control form-select-sm font-monospace text-uppercase" placeholder="SKU" value="SKU-{{ rand(1000, 9999) }}" required>
                                    </td>
                                    <td>
                                        <input type="number" name="variants[0][quantity]" class="form-control form-select-sm" min="0" value="10" required>
                                    </td>
                                    <td>
                                        <input type="number" name="variants[0][reorder_level]" class="form-control form-select-sm" min="0" value="5" required>
                                    </td>
                                    <td class="text-center">
                                        <button type="button" class="btn btn-sm btn-link text-danger p-0 delete-row-btn" disabled><i class="fa-solid fa-trash"></i></button>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Right: Image & Flags -->
        <div class="col-lg-4">
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-white">
                    <span class="fw-bold"><i class="fa-solid fa-image text-primary me-2"></i> Main Product Image</span>
                </div>
                <div class="card-body p-4 text-center">
                    <div class="border rounded-3 p-3 bg-light mb-3 text-center" id="image-preview-container">
                        <i class="fa-regular fa-image text-muted display-4"></i>
                        <p class="small text-muted mb-0 mt-2">Select an image to preview</p>
                    </div>
                    <input type="file" name="image" id="image-input" class="form-control form-control-sm" accept="image/*">
                    <div class="small text-muted mt-2">Accepted formats: JPG, PNG, WebP (Max 3MB)</div>
                </div>
            </div>

            <div class="card shadow-sm mb-4">
                <div class="card-header bg-white">
                    <span class="fw-bold"><i class="fa-solid fa-sliders text-primary me-2"></i> Smart Badges & Visibility</span>
                </div>
                <div class="card-body p-4">
                    <div class="form-check form-switch mb-3">
                        <input class="form-check-input" type="checkbox" name="is_trending" id="is_trending" value="1" {{ old('is_trending') ? 'checked' : '' }}>
                        <label class="form-check-label fw-semibold" for="is_trending">
                            <i class="fa-solid fa-fire text-danger me-1"></i> Mark as Trending
                        </label>
                        <div class="text-muted small">Showcase prominently on storefront trending sections</div>
                    </div>

                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" name="is_featured" id="is_featured" value="1" checked>
                        <label class="form-check-label fw-semibold" for="is_featured">
                            <i class="fa-solid fa-star text-warning me-1"></i> Featured Product
                        </label>
                        <div class="text-muted small">Highlight in home page featured rails</div>
                    </div>
                </div>
            </div>

            <div class="card shadow-sm">
                <div class="card-body p-4">
                    <button type="submit" class="btn btn-primary w-100 py-2 fw-semibold shadow-sm mb-2">
                        <i class="fa-solid fa-check me-2"></i> Save & Publish Product
                    </button>
                    <a href="{{ route('admin.products.index') }}" class="btn btn-light border w-100 py-2">
                        Cancel
                    </a>
                </div>
            </div>
        </div>
    </div>
</form>
@endsection

@section('scripts')
<script>
    let rowIndex = 1;

    document.getElementById('add-variant-btn').addEventListener('click', function () {
        const tableBody = document.querySelector('#variants-table tbody');
        const newRow = document.createElement('tr');
        newRow.className = 'variant-row';
        newRow.innerHTML = `
            <td>
                <select name="variants[${rowIndex}][size]" class="form-select form-select-sm" required>
                    <option value="S">S</option>
                    <option value="M">M</option>
                    <option value="L" selected>L</option>
                    <option value="XL">XL</option>
                    <option value="XXL">XXL</option>
                    <option value="XS">XS</option>
                    <option value="Free Size">Free Size</option>
                </select>
            </td>
            <td>
                <input type="text" name="variants[${rowIndex}][color]" class="form-control form-select-sm" placeholder="e.g. Black" required>
            </td>
            <td>
                <input type="text" name="variants[${rowIndex}][sku]" class="form-control form-select-sm font-monospace text-uppercase" placeholder="SKU" value="SKU-${Math.floor(1000 + Math.random() * 9000)}" required>
            </td>
            <td>
                <input type="number" name="variants[${rowIndex}][quantity]" class="form-control form-select-sm" min="0" value="10" required>
            </td>
            <td>
                <input type="number" name="variants[${rowIndex}][reorder_level]" class="form-control form-select-sm" min="0" value="5" required>
            </td>
            <td class="text-center">
                <button type="button" class="btn btn-sm btn-link text-danger p-0 delete-row-btn"><i class="fa-solid fa-trash"></i></button>
            </td>
        `;
        tableBody.appendChild(newRow);
        rowIndex++;
        updateDeleteButtons();
    });

    function updateDeleteButtons() {
        const deleteButtons = document.querySelectorAll('.delete-row-btn');
        if (deleteButtons.length === 1) {
            deleteButtons[0].disabled = true;
        } else {
            deleteButtons.forEach(btn => {
                btn.disabled = false;
                btn.onclick = function() {
                    btn.closest('tr').remove();
                    updateDeleteButtons();
                };
            });
        }
    }

    document.getElementById('image-input')?.addEventListener('change', function (e) {
        const file = e.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function (event) {
                document.getElementById('image-preview-container').innerHTML = `
                    <img src="${event.target.result}" class="rounded img-fluid" style="max-height: 180px;">
                `;
            };
            reader.readAsDataURL(file);
        }
    });
</script>
@endsection
