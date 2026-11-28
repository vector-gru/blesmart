@extends('layouts.app')

@section('title', 'About Us & Delivery — BLe-Smart Shop')

@push('styles')
<style>
    .section-padding { padding: 80px 0; }
    .section-title { color: #003859; font-weight: bold; margin-bottom: 30px; position: relative; }
    .section-title::after { content:''; position:absolute; bottom:-10px; left:0; width:60px; height:3px; background:#00A5C4; }
    .delivery-card { border:1px solid #e0e0e0; border-radius:10px; padding:30px; margin-bottom:30px; transition:all .3s ease; }
    .delivery-card:hover { box-shadow:0 5px 15px rgba(0,0,0,.1); transform:translateY(-2px); }
    .delivery-icon { font-size:3rem; color:#00A5C4; margin-bottom:20px; }
    .nav-pills .nav-link { color:#003859; border-radius:25px; margin:0 5px; padding:10px 25px; }
    .nav-pills .nav-link.active { background-color:#00A5C4; color:#fff; }
    .theme-icon { color:#00A5C4; }
</style>
@endpush

@section('content')

<div class="container mt-4">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
            <li class="breadcrumb-item active">About Us &amp; Delivery</li>
        </ol>
    </nav>
</div>

<div class="container mt-4">
    <ul class="nav nav-pills justify-content-center" id="pageTabs" role="tablist">
        <li class="nav-item">
            <button class="nav-link active" id="about-tab" data-bs-toggle="pill" data-bs-target="#about" type="button">
                <i class="fas fa-info-circle me-2 theme-icon"></i>About Us
            </button>
        </li>
        <li class="nav-item">
            <button class="nav-link" id="delivery-tab" data-bs-toggle="pill" data-bs-target="#delivery" type="button">
                <i class="fas fa-truck me-2 theme-icon"></i>Delivery Information
            </button>
        </li>
    </ul>
</div>

<div class="tab-content">
    {{-- About Us --}}
    <div class="tab-pane fade show active" id="about" role="tabpanel">
        <section class="section-padding">
            <div class="container">
                <div class="col-lg-8 mx-auto text-center">
                    <h1 class="section-title">About BLe-Smart Shop</h1>
                    <p class="lead mb-4">Welcome to BLe-Smart Shop, your premier online shopping destination in Bafoussam, Cameroon.</p>

                    <div class="row mt-5">
                        <div class="col-md-6 mb-4 text-center">
                            <i class="fas fa-heart delivery-icon"></i>
                            <h4>Our Mission</h4>
                            <p>To provide a seamless shopping experience with quality products at competitive prices while supporting local businesses.</p>
                        </div>
                        <div class="col-md-6 mb-4 text-center">
                            <i class="fas fa-eye delivery-icon"></i>
                            <h4>Our Vision</h4>
                            <p>To become the leading e-commerce platform in the West Region of Cameroon, known for reliability and customer satisfaction.</p>
                        </div>
                    </div>

                    <div class="mt-5 text-start">
                        <h3>Contact Information</h3>
                        <p><i class="fas fa-map-marker-alt theme-icon me-2"></i><strong>Address:</strong> Bafoussam, West Region, Cameroon</p>
                        <p><i class="fas fa-phone theme-icon me-2"></i><strong>Phone:</strong> (+237) 678 50 95 20 / 650 15 41 83 / 683 70 41 82</p>
                        <p><i class="fas fa-envelope theme-icon me-2"></i><strong>Email:</strong> info@blesmart.com</p>
                        <p><i class="fas fa-clock theme-icon me-2"></i><strong>Hours:</strong> Monday–Saturday: 8:00 AM – 8:00 PM</p>
                    </div>
                </div>
            </div>
        </section>
    </div>

    {{-- Delivery --}}
    <div class="tab-pane fade" id="delivery" role="tabpanel">
        <section class="section-padding">
            <div class="container">
                <div class="col-lg-10 mx-auto">
                    <h1 class="section-title text-center">Delivery Information</h1>
                    <div class="row">
                        <div class="col-lg-6 mb-4">
                            <div class="delivery-card text-center">
                                <i class="fas fa-home delivery-icon"></i>
                                <h4>Local Delivery (Bafoussam)</h4>
                                <p class="mb-3">Eligible for <strong class="text-success">FREE Delivery</strong>.</p>
                                <ul class="list-unstyled text-start">
                                    <li><i class="fas fa-check theme-icon me-2"></i>Free delivery for all orders</li>
                                    <li><i class="fas fa-check theme-icon me-2"></i>Same-day (before 2 PM)</li>
                                    <li><i class="fas fa-check theme-icon me-2"></i>Next-day (after 2 PM)</li>
                                    <li><i class="fas fa-check theme-icon me-2"></i>Delivery: 9 AM – 7 PM</li>
                                </ul>
                            </div>
                        </div>
                        <div class="col-lg-6 mb-4">
                            <div class="delivery-card text-center">
                                <i class="fas fa-plane delivery-icon"></i>
                                <h4>Out-of-Town Delivery</h4>
                                <p class="mb-3">Via trusted third-party courier services.</p>
                                <ul class="list-unstyled text-start">
                                    <li><i class="fas fa-info-circle theme-icon me-2"></i>Customer pays shipping fees</li>
                                    <li><i class="fas fa-info-circle theme-icon me-2"></i>2–5 business days</li>
                                    <li><i class="fas fa-info-circle theme-icon me-2"></i>Tracking number provided</li>
                                    <li><i class="fas fa-info-circle theme-icon me-2"></i>Insurance included</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>
</div>

@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    if (window.location.hash === '#delivery') {
        new bootstrap.Tab(document.getElementById('delivery-tab')).show();
    }
    document.querySelectorAll('[data-bs-toggle="pill"]').forEach(function (tab) {
        tab.addEventListener('click', function () {
            window.location.hash = this.dataset.bsTarget === '#delivery' ? 'delivery' : '';
        });
    });
});
</script>
@endpush
