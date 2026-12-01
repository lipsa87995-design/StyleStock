@extends('layouts.admin')

@section('title', 'Add Supplier')
@section('page_title', 'Create New Supplier')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card shadow-sm">
            <div class="card-header bg-white d-flex justify-content-between align-items-center">
                <span class="fw-bold">Supplier Information</span>
                <a href="{{ route('admin.suppliers.index') }}" class="btn btn-outline-secondary btn-sm"><i class="fa-solid fa-arrow-left me-1"></i> Back to List</a>
            </div>
            <div class="card-body p-4">
                <form action="{{ route('admin.suppliers.store') }}" method="POST">
                    @csrf
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Supplier / Company Name <span class="text-danger">*</span></label>
                            <input type="text" name="supplier_name" class="form-control" placeholder="e.g. Apex Garments Ltd" value="{{ old('supplier_name') }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Contact Person</label>
                            <input type="text" name="contact_person" class="form-control" placeholder="e.g. Rajesh Patel" value="{{ old('contact_person') }}">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Phone Number</label>
                            <input type="text" name="phone" class="form-control" placeholder="e.g. 9876543210" value="{{ old('phone') }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Email Address</label>
                            <input type="email" name="email" class="form-control" placeholder="orders@supplier.com" value="{{ old('email') }}">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold">GST / Tax Number</label>
                            <input type="text" name="gst_number" class="form-control text-uppercase font-monospace" placeholder="e.g. 24BBBBB1111B2Z6" value="{{ old('gst_number') }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Status <span class="text-danger">*</span></label>
                            <select name="status" class="form-select" required>
                                <option value="1" {{ old('status', '1') == '1' ? 'selected' : '' }}>Active Partner</option>
                                <option value="0" {{ old('status') == '0' ? 'selected' : '' }}>Inactive / Blocked</option>
                            </select>
                        </div>

                        <div class="col-12">
                            <label class="form-label fw-semibold">Street Address</label>
                            <textarea name="address" class="form-control" rows="2" placeholder="Warehouse / Factory / Office address">{{ old('address') }}</textarea>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold">City</label>
                            <input type="text" name="city" class="form-control" placeholder="e.g. Surat, Ahmedabad, Mumbai" value="{{ old('city') }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">State</label>
                            <input type="text" name="state" class="form-control" placeholder="e.g. Gujarat, Maharashtra" value="{{ old('state') }}">
                        </div>
                    </div>

                    <div class="d-flex justify-content-end gap-2 mt-4 pt-2 border-top">
                        <a href="{{ route('admin.suppliers.index') }}" class="btn btn-light border px-4">Cancel</a>
                        <button type="submit" class="btn btn-primary px-4 fw-semibold"><i class="fa-solid fa-check me-1"></i> Save Supplier</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
