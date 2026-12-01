@extends('layouts.client')

@section('title', 'Contact Customer Care - StyleStock')

@section('content')
<div class="bg-light py-5 border-bottom mb-5">
    <div class="container text-center py-4">
        <span class="badge bg-primary text-uppercase px-3 py-1 mb-2 fw-bold">Support & Inquiries</span>
        <h1 class="display-5 fw-bold text-dark serif-font mb-3">We'd Love to Hear From You</h1>
        <p class="lead text-muted mx-auto" style="max-width: 650px;">
            Have questions about clothing sizing, bulk orders, or order tracking? Our customer support desk is ready to help.
        </p>
    </div>
</div>

<div class="container pb-5">
    <div class="row g-5">
        <div class="col-lg-7">
            <div class="card border rounded-4 shadow-sm p-4 p-md-5 bg-white">
                <h4 class="fw-bold serif-font mb-4">Send Us a Message</h4>
                <form onsubmit="alert('Thank you for contacting StyleStock! Our team will reply shortly.'); return false;">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold small">Your Name</label>
                            <input type="text" class="form-control" placeholder="Rahul Sharma" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold small">Email Address</label>
                            <input type="email" class="form-control" placeholder="name@example.com" required>
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-semibold small">Subject</label>
                            <input type="text" class="form-control" placeholder="Order Inquiry, Sizing Support, etc." required>
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-semibold small">Message</label>
                            <textarea class="form-control" rows="4" placeholder="How can we assist you today?" required></textarea>
                        </div>
                        <div class="col-12">
                            <button type="submit" class="btn btn-primary rounded-pill px-4 py-2 fw-semibold">
                                Send Message <i class="fa-solid fa-paper-plane ms-1"></i>
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <div class="col-lg-5">
            <div class="card border rounded-4 shadow-sm p-4 bg-light mb-4">
                <h5 class="fw-bold mb-3">Flagship Retail Store</h5>
                <div class="d-flex align-items-start gap-3 mb-3">
                    <i class="fa-solid fa-location-dot text-primary fs-5 mt-1"></i>
                    <div>
                        <strong class="text-dark">StyleStock Flagship Experience Store</strong>
                        <p class="small text-muted mb-0">Fashion Avenue, 4th Floor, Bandra West, Mumbai, MH - 400050</p>
                    </div>
                </div>

                <div class="d-flex align-items-start gap-3 mb-3">
                    <i class="fa-solid fa-phone text-success fs-5 mt-1"></i>
                    <div>
                        <strong class="text-dark">Helpline Support</strong>
                        <p class="small text-muted mb-0">+91 98765 43210 (Monday - Saturday, 10:00 AM - 8:00 PM)</p>
                    </div>
                </div>

                <div class="d-flex align-items-start gap-3">
                    <i class="fa-solid fa-envelope text-info fs-5 mt-1"></i>
                    <div>
                        <strong class="text-dark">Email Support</strong>
                        <p class="small text-muted mb-0">support@stylestock.com | sales@stylestock.com</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
