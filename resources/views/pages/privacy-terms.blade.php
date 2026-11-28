@extends('layouts.app')

@section('title', 'Privacy Policy & Terms — BLe-Smart Shop')

@push('styles')
<style>
    .section-padding { padding: 80px 0; }
    .section-title { color: #003859; font-weight: bold; margin-bottom: 30px; }
    .policy-card { border:1px solid #e0e0e0; border-radius:10px; padding:30px; margin-bottom:30px; }
    .policy-card:hover { box-shadow:0 5px 15px rgba(0,0,0,.1); transform:translateY(-2px); transition:all .3s; }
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
            <li class="breadcrumb-item active">Privacy Policy &amp; Terms</li>
        </ol>
    </nav>
</div>

<div class="container mt-4">
    <ul class="nav nav-pills justify-content-center" id="policyTabs">
        <li class="nav-item">
            <button class="nav-link active" data-bs-toggle="pill" data-bs-target="#privacy" type="button">
                <i class="fas fa-shield-alt me-2 theme-icon"></i>Privacy Policy
            </button>
        </li>
        <li class="nav-item">
            <button class="nav-link" id="terms-tab" data-bs-toggle="pill" data-bs-target="#terms" type="button">
                <i class="fas fa-file-contract me-2 theme-icon"></i>Terms &amp; Conditions
            </button>
        </li>
    </ul>
</div>

<div class="tab-content">
    {{-- Privacy Policy --}}
    <div class="tab-pane fade show active" id="privacy">
        <section class="section-padding">
            <div class="container">
                <div class="col-lg-8 mx-auto">
                    <h1 class="section-title">Privacy Policy</h1>
                    <small class="text-muted d-block mb-4">Last updated: January 2025</small>

                    <div class="policy-card">
                        <h4><i class="fas fa-database theme-icon me-2"></i>Information We Collect</h4>
                        <p>We collect personal information you provide when creating an account or placing an order: name, email address, phone number, and purchase history.</p>
                    </div>

                    <div class="policy-card">
                        <h4><i class="fas fa-lock theme-icon me-2"></i>How We Use Your Information</h4>
                        <ul>
                            <li>Processing and fulfilling orders</li>
                            <li>Communicating about your orders via WhatsApp</li>
                            <li>Improving our services</li>
                            <li>Sending promotional updates (with your consent)</li>
                        </ul>
                    </div>

                    <div class="policy-card">
                        <h4><i class="fas fa-share-alt theme-icon me-2"></i>Information Sharing</h4>
                        <p>We do not sell or share your personal information with third parties except as necessary to process your orders (e.g., delivery partners).</p>
                    </div>

                    <div class="policy-card">
                        <h4><i class="fas fa-phone theme-icon me-2"></i>Contact Us</h4>
                        <p>For privacy concerns: <strong>(+237) 678 50 95 20</strong> or <strong>info@blesmart.com</strong></p>
                    </div>
                </div>
            </div>
        </section>
    </div>

    {{-- Terms & Conditions --}}
    <div class="tab-pane fade" id="terms">
        <section class="section-padding">
            <div class="container">
                <div class="col-lg-8 mx-auto">
                    <h1 class="section-title">Terms &amp; Conditions</h1>
                    <small class="text-muted d-block mb-4">Last updated: January 2025</small>

                    <div class="policy-card">
                        <h4><i class="fas fa-shopping-bag theme-icon me-2"></i>Ordering &amp; Payment</h4>
                        <p>Orders are confirmed via WhatsApp. We accept mobile money (MTN, Orange) and cash on delivery.</p>
                    </div>

                    <div class="policy-card">
                        <h4><i class="fas fa-truck theme-icon me-2"></i>Delivery</h4>
                        <p>Free delivery within Bafoussam. Out-of-town delivery costs are communicated before order confirmation.</p>
                    </div>

                    <div class="policy-card">
                        <h4><i class="fas fa-retweet theme-icon me-2"></i>Returns &amp; Exchanges</h4>
                        <p>Items may be returned within 10 days in original condition. Contact us via WhatsApp to initiate a return.</p>
                    </div>

                    <div class="policy-card">
                        <h4><i class="fas fa-gavel theme-icon me-2"></i>Governing Law</h4>
                        <p>These terms are governed by the laws of Cameroon.</p>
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
    if (window.location.hash === '#terms') {
        new bootstrap.Tab(document.getElementById('terms-tab')).show();
    }
});
</script>
@endpush
