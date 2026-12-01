@extends('layouts.client')

@section('title', 'About StyleStock - Smart Clothing Platform')

@section('content')
<div class="bg-light py-5 border-bottom mb-5">
    <div class="container text-center py-4">
        <span class="badge bg-primary text-uppercase px-3 py-1 mb-2 fw-bold">Our Story & Mission</span>
        <h1 class="display-5 fw-bold text-dark serif-font mb-3">Redefining Fashion Retail & Smart Inventory</h1>
        <p class="lead text-muted mx-auto" style="max-width: 750px;">
            StyleStock bridges modern fashion storefront shopping with intelligent real-time inventory management, stock movement audit trails, and multi-variant synchronization.
        </p>
    </div>
</div>

<div class="container pb-5">
    <div class="row g-5 align-items-center mb-5">
        <div class="col-lg-6">
            <h2 class="fw-bold serif-font text-dark mb-3">Eliminating Stockouts with Smart Intelligence</h2>
            <p class="text-muted">
                Many retail clothing businesses struggle with manual spreadsheets, missing sizes, delayed reorders, and disconnected sales registers. <strong>StyleStock</strong> was architected from the ground up to solve these retail challenges.
            </p>
            <p class="text-muted">
                With real-time point-of-sale deduction, automated seasonal trend forecasting, and low stock warnings, store owners maintain optimal stock levels while shoppers experience zero out-of-stock friction.
            </p>
            <div class="row g-3 mt-3">
                <div class="col-sm-6">
                    <div class="p-3 bg-light rounded border">
                        <i class="fa-solid fa-arrows-rotate text-primary fs-4 mb-2"></i>
                        <h6 class="fw-bold mb-1">Live Stock Sync</h6>
                        <span class="small text-muted">Instant decrement upon purchase</span>
                    </div>
                </div>
                <div class="col-sm-6">
                    <div class="p-3 bg-light rounded border">
                        <i class="fa-solid fa-bell text-danger fs-4 mb-2"></i>
                        <h6 class="fw-bold mb-1">Reorder Alerts</h6>
                        <span class="small text-muted">Never run out of key sizes</span>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-6">
            <div class="rounded-4 overflow-hidden shadow-lg">
                <img src="https://images.unsplash.com/photo-1441984904996-e0b6ba687e04?auto=format&fit=crop&w=800&q=80" alt="StyleStock Storefront" class="img-fluid w-100">
            </div>
        </div>
    </div>
</div>
@endsection
