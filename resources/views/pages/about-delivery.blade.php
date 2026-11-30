@extends('layouts.app')

@section('title', 'About Us & Delivery — Blesmart')

@push('styles')
    <style>
        .section-padding {
            padding: 80px 0;
        }

        .section-title {
            color: #003859;
            font-weight: bold;
            margin-bottom: 30px;
            position: relative;
        }

        .section-title::after {
            content: '';
            position: absolute;
            bottom: -10px;
            left: 0;
            width: 60px;
            height: 3px;
            background: #00A5C4;
        }

        .delivery-card {
            border: 1px solid #e0e0e0;
            border-radius: 10px;
            padding: 30px;
            margin-bottom: 30px;
            transition: all .3s ease;
        }

        .delivery-card:hover {
            box-shadow: 0 5px 15px rgba(0, 0, 0, .1);
            transform: translateY(-2px);
        }

        .delivery-icon {
            font-size: 3rem;
            color: #00A5C4;
            margin-bottom: 20px;
        }

        .nav-pills .nav-link {
            color: #003859;
            border-radius: 25px;
            margin: 0 5px;
            padding: 10px 25px;
        }

        .nav-pills .nav-link.active {
            background-color: #00A5C4;
            color: #fff;
        }

        .theme-icon {
            color: #00A5C4;
        }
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
                    <div class="col-lg-8 mx-auto">
                        <h1 class="section-title">About Blesmart</h1>
                        @if($about)
                            <div class="about-content mt-4">{!! $about !!}</div>
                        @else
                            <p class="text-muted mt-4">About us content coming soon.</p>
                        @endif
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
                        @if($delivery)
                            <div class="delivery-content mt-4">{!! $delivery !!}</div>
                        @else
                            <p class="text-muted mt-4">Delivery information coming soon.</p>
                        @endif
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