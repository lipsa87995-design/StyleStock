@extends('layouts.admin')

@section('title', 'Edit Product')
@section('page_title', 'Edit: ' . $product->product_name)

@section('content')
<form action="{{ route('admin.products.update', $product->id) }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')

    <div class="row g-4">
        <div class="col-lg-8">
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-white">
                    <span class="fw-bold"><i class="fa-solid fa-shirt text-primary me-2"></i> Product Information</span>
                </div>
                <div class="card-body p-4">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Product Code / SKU <span class="text-danger">*</span></label>
                            <input type="text" name="product_code" class="form-control text-uppercase font-monospace" value="{{ old('product_code', $product->product_code) }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Product Title <span class="text-danger">*</span></label>
                            <input type="text" name="product_name" class="form-control" value="{{ old('product_name', $product->product_name) }}" required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Category <span class="text-danger">*</span></label>
                            <select name="category_id" class="form-select" required>
                                @foreach($categories as $cat)
                                    <option value="{{ $cat->id }}" {{ old('category_id', $product->category_id) == $cat->id ? 'selected' : '' }}>{{ $cat->category_name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Brand / Manufacturer</label>
                            <input type="text" name="brand_name" class="form-control" value="{{ old('brand_name', $product->brand_name) }}">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Supplier</label>
                            <select name="supplier_id" class="form-select">
                                <option value="">Select Supplier (Optional)</option>
                                @foreach($suppliers as $sup)
                                    <option value="{{ $sup->id }}" {{ old('supplier_id', $product->supplier_id) == $sup->id ? 'selected' : '' }}>{{ $sup->supplier_name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Season Recommendation <span class="text-danger">*</span></label>
                            <select name="season" class="form-select" required>
                                <option value="all_season" {{ old('season', $product->season) == 'all_season' ? 'selected' : '' }}>All-Season Essential</option>
                                <option value="summer" {{ old('season', $product->season) == 'summer' ? 'selected' : '' }}>Summer Wear</option>
                                <option value="winter" {{ old('season', $product->season) == 'winter' ? 'selected' : '' }}>Winter Wear</option>
                                <option value="monsoon" {{ old('season', $product->season) == 'monsoon' ? 'selected' : '' }}>Monsoon Special</option>
                                <option value="spring" {{ old('season', $product->season) == 'spring' ? 'selected' : '' }}>Spring Collection</option>
                            </select>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Cost Price (₹) <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text">₹</span>
                                <input type="number" step="0.01" name="cost_price" class="form-control" value="{{ old('cost_price', $product->cost_price) }}" required>
                            </div>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Selling Price (₹) <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text">₹</span>
                                <input type="number" step="0.01" name="selling_price" class="form-control" value="{{ old('selling_price', $product->selling_price) }}" required>
                            </div>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Discount Price (₹)</label>
                            <div class="input-group">
                                <span class="input-group-text">₹</span>
                                <input type="number" step="0.01" name="discount_price" class="form-control" value="{{ old('discount_price', $product->discount_price) }}">
                            </div>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Publication Status <span class="text-danger">*</span></label>
                            <select name="status" class="form-select" required>
                                <option value="1" {{ old('status', $product->status) == '1' ? 'selected' : '' }}>Active / Visible</option>
                                <option value="0" {{ old('status', $product->status) == '0' ? 'selected' : '' }}>Draft / Inactive</option>
                            </select>
                        </div>

                        <div class="col-12">
                            <label class="form-label fw-semibold">Product Description</label>
                            <textarea name="description" class="form-control" rows="4">{{ old('description', $product->description) }}</textarea>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Existing Variants Table -->
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-white d-flex justify-content-between align-items-center">
                    <div>
                        <span class="fw-bold"><i class="fa-solid fa-tags text-primary me-2"></i> Manage Variants & Stock</span>
                        <div class="text-muted small">Update stock quantities, size, colors, and SKU codes</div>
                    </div>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table align-middle mb-0">
                            <thead class="table-light small text-uppercase">
                                <tr>
                                    <th>Size</th>
                                    <th>Color</th>
                                    <th>SKU</th>
                                    <th style="width: 120px;">Stock Qty</th>
                                    <th style="width: 120px;">Reorder Alert</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($product->variants as $variant)
                                    <tr>
                                        <td>
                                            <input type="text" name="existing_variants[{{ $variant->id }}][size]" class="form-control form-control-sm" value="{{ $variant->size }}" required>
                                        </td>
                                        <td>
                                            <input type="text" name="existing_variants[{{ $variant->id }}][color]" class="form-control form-control-sm" value="{{ $variant->color }}" required>
                                        </td>
                                        <td>
                                            <input type="text" name="existing_variants[{{ $variant->id }}][sku]" class="form-control form-control-sm font-monospace text-uppercase" value="{{ $variant->sku }}" required>
                                        </td>
                                        <td>
                                            <input type="number" name="existing_variants[{{ $variant->id }}][quantity]" class="form-control form-control-sm" min="0" value="{{ $variant->quantity }}" required>
                                        </td>
                                        <td>
                                            <input type="number" name="existing_variants[{{ $variant->id }}][reorder_level]" class="form-control form-control-sm" min="0" value="{{ $variant->reorder_level }}" required>
                                        </td>
                                        <td>
                                            @if($variant->quantity <= $variant->reorder_level)
                                                <span class="badge bg-danger">Low Stock</span>
                                            @else
                                                <span class="badge bg-success-subtle text-success">Adequate</span>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-white">
                    <span class="fw-bold"><i class="fa-solid fa-image text-primary me-2"></i> Product Image</span>
                </div>
                <div class="card-body p-4 text-center">
                    <div class="mb-3">
                        <img src="{{ $product->image_url }}" alt="{{ $product->product_name }}" class="rounded img-fluid border" style="max-height: 180px;">
                    </div>
                    <label class="form-label small fw-semibold text-start d-block">Replace Image (Optional)</label>
                    <input type="file" name="image" class="form-control form-control-sm" accept="image/*">
                </div>
            </div>

            <div class="card shadow-sm mb-4">
                <div class="card-header bg-white">
                    <span class="fw-bold"><i class="fa-solid fa-sliders text-primary me-2"></i> Visibility</span>
                </div>
                <div class="card-body p-4">
                    <div class="form-check form-switch mb-3">
                        <input class="form-check-input" type="checkbox" name="is_trending" id="is_trending" value="1" {{ old('is_trending', $product->is_trending) ? 'checked' : '' }}>
                        <label class="form-check-label fw-semibold" for="is_trending">
                            <i class="fa-solid fa-fire text-danger me-1"></i> Mark as Trending
                        </label>
                    </div>

                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" name="is_featured" id="is_featured" value="1" {{ old('is_featured', $product->is_featured) ? 'checked' : '' }}>
                        <label class="form-check-label fw-semibold" for="is_featured">
                            <i class="fa-solid fa-star text-warning me-1"></i> Featured Product
                        </label>
                    </div>
                </div>
            </div>

            <div class="card shadow-sm">
                <div class="card-body p-4">
                    <button type="submit" class="btn btn-primary w-100 py-2 fw-semibold shadow-sm mb-2">
                        <i class="fa-solid fa-check me-2"></i> Update Product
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
