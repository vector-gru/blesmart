@extends('layouts.app')

@section('title', 'Blesmart — Home')

@section('content')

    {{-- ── Hero Banner Carousel (top of home) ──────────────────────────── --}}
    @if($heroBanners->isNotEmpty())
        <section id="hero-banner-section">
            <div class="owl-carousel owl-theme" id="hero-banner-carousel">
                @foreach($heroBanners as $banner)
                    <div class="hero-slide theme-{{ $banner->theme }}"
                        style="background:linear-gradient(135deg,{{ $banner->bg_from }} 0%,{{ $banner->bg_to }} 100%);">
                        <div class="container">
                            <div class="row align-items-center">
                                <div class="{{ $banner->image_url ? 'col-md-6 col-lg-5' : 'col-md-8 col-lg-7' }}">
                                    @if($banner->label)
                                        <span class="hero-label font-rale">{{ $banner->label }}</span>
                                    @endif
                                    <h1 class="hero-title font-baloo">{{ $banner->title }}</h1>
                                    @if($banner->description)
                                        <p class="hero-desc font-rale">{{ $banner->description }}</p>
                                    @endif
                                    <a href="{{ $banner->link_url }}" class="hero-cta font-rubik">
                                        {{ $banner->cta_text }}
                                        <i class="fas fa-arrow-right"></i>
                                    </a>
                                </div>
                                @if($banner->image_url)
                                    <div class="col-md-6 col-lg-7 hero-img-col">
                                        <div class="hero-img-wrap">
                                            <img src="{{ $banner->image_url }}" alt="{{ $banner->title }}">
                                        </div>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </section>
    @else
        {{-- Fallback if no active hero banners --}}
        <section id="banner-area">
            <div class="owl-carousel owl-theme">
                <div class="item"><img src="{{ asset('assets/Banner1.png') }}" alt="Banner 1"></div>
                <div class="item"><img src="{{ asset('assets/Banner2.png') }}" alt="Banner 2"></div>
            </div>
        </section>
    @endif

    {{-- ── Top Sale ─────────────────────────────────────────────────────── --}}
    <section id="top-sale">
        <div class="container py-5">
            <h4 class="font-rubik font-size-20">Top Sale</h4>
            <hr>
            @if($topSaleProducts->isEmpty())
                <p class="text-muted">No products found.</p>
            @else
                <div class="owl-carousel owl-theme" id="top-sale-carousel">
                    @foreach($topSaleProducts as $product)
                        @include('partials._product-card', compact('product'))
                    @endforeach
                </div>
            @endif
        </div>
    </section>

    {{-- ── Special Price ────────────────────────────────────────────────── --}}
    <section id="special-price">
        <div class="container py-5">
            <h4 class="font-rubik font-size-20">Special Price</h4>

            @php
                $brands = $specialPriceProducts->pluck('item_brand')->unique()->sort()->values();
            @endphp

            {{-- Brand filter pills --}}
            <div id="sp-filters" class="sp-filter-bar mb-4">
                <button class="sp-filter-btn active" data-brand="*">All Brands</button>
                @foreach($brands as $brand)
                    <button class="sp-filter-btn" data-brand="{{ Str::slug($brand) }}">{{ $brand }}</button>
                @endforeach
            </div>

            {{-- Product grid — CSS Grid, no Isotope --}}
            <div class="sp-grid" id="special-price-grid">
                @foreach($specialPriceProducts as $product)
                    <div class="sp-item" data-brand="{{ Str::slug($product->item_brand) }}">
                        @include('partials._product-card', compact('product'))
                    </div>
                @endforeach
            </div>

            {{-- See more (mobile only, shown by JS when items > 6) --}}
            <div class="text-center mt-3 d-none" id="sp-see-more-wrap">
                <button type="button" class="btn btn-link text-secondary fw-semibold" id="sp-see-more-btn">
                    See more <i class="fas fa-chevron-down ms-1"></i>
                </button>
            </div>
        </div>
    </section>

    {{-- ── Promo Banner Carousel ─────────────────────────────────────────── --}}
    @if($promoBanners->isNotEmpty())
        <section id="promo-banner-section">
            <div class="owl-carousel owl-theme" id="promo-banner-carousel">
                @foreach($promoBanners as $banner)
                    <div class="promo-banner-slide"
                        style="background:linear-gradient(135deg,{{ $banner->bg_from }} 0%,{{ $banner->bg_to }} 100%);">
                        <div class="container">
                            <div class="row align-items-center">
                                <div class="{{ $banner->image_url ? 'col-md-7' : 'col-12 text-center' }}">
                                    <div class="banner-content">
                                        <h2 class="banner-title font-baloo">{{ $banner->title }}</h2>
                                        @if($banner->subtitle)
                                            <p class="banner-subtitle font-rale">{{ $banner->subtitle }}</p>
                                        @endif
                                        <a href="{{ $banner->link_url }}" class="banner-cta">
                                            {{ $banner->cta_text }}
                                            <i class="fas fa-arrow-right"></i>
                                        </a>
                                    </div>
                                </div>
                                @if($banner->image_url)
                                    <div class="col-md-5 d-flex justify-content-end promo-img-col">
                                        <div class="banner-image">
                                            <img src="{{ $banner->image_url }}" alt="{{ $banner->title }}">
                                        </div>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </section>
    @endif

    {{-- ── New Arrivals ─────────────────────────────────────────────────── --}}
    <section id="new-phones">
        <div class="container py-3">
            <h4 class="font-rubik font-size-20">New Arrivals</h4>
            <hr>
            @if($newArrivalProducts->isEmpty())
                <p class="text-muted">No products found.</p>
            @else
                <div class="owl-carousel owl-theme" id="new-arrivals-carousel">
                    @foreach($newArrivalProducts as $product)
                        @include('partials._product-card', compact('product'))
                    @endforeach
                </div>
            @endif
        </div>
    </section>

    {{-- ── Fairly Used ──────────────────────────────────────────────────── --}}
    <section id="fairly-used">
        <div class="container py-3">
            <h4 class="font-rubik font-size-20">Fairly Used</h4>
            <hr>
            @if($fairlyUsedProducts->isEmpty())
                <p class="text-muted">No products found.</p>
            @else
                <div class="owl-carousel owl-theme" id="fairly-used-carousel">
                    @foreach($fairlyUsedProducts as $product)
                        @include('partials._product-card', compact('product'))
                    @endforeach
                </div>
            @endif
        </div>
    </section>

@endsection

@push('scripts')
    <script>
        $(document).ready(function () {
            // Banner carousel
            $('#banner-area .owl-carousel').owlCarousel({
                loop: true, autoplay: true, autoplayTimeout: 4000,
                nav: false, dots: true, items: 1
            });

            // Hero banner carousel (admin-managed, top of page)
            $('#hero-banner-carousel').owlCarousel({
                loop: true,
                items: 1,
                autoplay: true,
                autoplayTimeout: 5500,
                autoplayHoverPause: true,
                nav: true,
                dots: true,
                smartSpeed: 700,
                navText: [
                    '<i class="fas fa-chevron-left"></i>',
                    '<i class="fas fa-chevron-right"></i>'
                ]
            });

            // Promo banner carousel (between Special Price and New Arrivals)
            $('#promo-banner-carousel').owlCarousel({
                loop: true,
                items: 1,
                autoplay: true,
                autoplayTimeout: 5000,
                autoplayHoverPause: true,
                nav: true,
                dots: true,
                smartSpeed: 600,
                navText: [
                    '<i class="fas fa-chevron-left"></i>',
                    '<i class="fas fa-chevron-right"></i>'
                ]
            });

            const carouselOptions = {
                loop: true, nav: true, dots: false,
                navText: ['<i class="fas fa-chevron-left"></i>', '<i class="fas fa-chevron-right"></i>'],
                responsive: { 0: { items: 1 }, 600: { items: 3 }, 1000: { items: 5 } }
            };

            $('#top-sale-carousel').owlCarousel(carouselOptions);
            $('#new-arrivals-carousel').owlCarousel(carouselOptions);

            // Fairly Used: stagePadding on mobile creates a peek of the next item
            // so users know they can swipe for more
            $('#fairly-used-carousel').owlCarousel({
                loop: true, nav: true, dots: false,
                navText: ['<i class="fas fa-chevron-left"></i>', '<i class="fas fa-chevron-right"></i>'],
                responsive: {
                    0: { items: 1, stagePadding: 50, margin: 10 },
                    600: { items: 3, stagePadding: 0, margin: 0 },
                    1000: { items: 5, stagePadding: 0, margin: 0 }
                }
            });

            // Special Price: pure CSS Grid + plain JS filter, no Isotope
            (function () {
                var grid = document.getElementById('special-price-grid');
                var items = function () { return Array.from(grid.querySelectorAll('.sp-item')); };
                var seeMore = document.getElementById('sp-see-more-wrap');
                var LIMIT = 6; // show 6 items on mobile before "see more"

                // Brand filter
                document.getElementById('sp-filters').addEventListener('click', function (e) {
                    var btn = e.target.closest('.sp-filter-btn');
                    if (!btn) return;
                    document.querySelectorAll('.sp-filter-btn').forEach(function (b) { b.classList.remove('active'); });
                    btn.classList.add('active');
                    var brand = btn.dataset.brand;
                    items().forEach(function (el) {
                        el.style.display = (brand === '*' || el.dataset.brand === brand) ? '' : 'none';
                    });
                    applySeeMore();
                });

                // "See more" — mobile only
                function applySeeMore() {
                    if (window.innerWidth >= 576) { seeMore.classList.add('d-none'); return; }
                    var visible = items().filter(function (el) { return el.style.display !== 'none'; });
                    visible.forEach(function (el, i) { el.classList.toggle('sp-hidden', i >= LIMIT); });
                    seeMore.classList.toggle('d-none', visible.length <= LIMIT);
                }

                document.getElementById('sp-see-more-btn').addEventListener('click', function () {
                    items().forEach(function (el) { el.classList.remove('sp-hidden'); });
                    seeMore.classList.add('d-none');
                });

                applySeeMore();
            })();

            // Add to cart (AJAX)
            $(document).on('click', '.add-to-cart-btn', function () {
                var btn = $(this);
                var itemId = btn.data('item-id');
                var url = btn.data('url') || window.App.cartAddUrl;

                btn.prop('disabled', true).text('Adding...');

                $.ajax({
                    url: url, method: 'POST',
                    data: { item_id: itemId, _token: window.App.csrfToken },
                    success: function (res) {
                        if (res.success) {
                            btn.removeClass('btn-warning').addClass('btn-success')
                                .html('<i class="fas fa-check"></i> In Cart').prop('disabled', true);
                            var count = parseInt($('.cart-count').text()) || 0;
                            $('.cart-count').text(count + 1);
                            window.showToast('Added to cart!', 'success');
                        } else {
                            btn.prop('disabled', false).text('Add to Cart');
                            if (res.out_of_stock && res.whatsapp_url) {
                                window.showToast(res.message + ' <a href="' + res.whatsapp_url + '" target="_blank" rel="noopener" class="text-white fw-bold ms-1"><i class="fab fa-whatsapp me-1"></i>Contact us</a>', 'warning');
                            } else {
                                window.showToast(res.message || 'Could not add to cart.', 'error');
                            }
                        }
                    },
                    error: function (xhr) {
                        btn.prop('disabled', false).text('Add to Cart');
                        if (xhr.status === 401) window.location = window.App.loginUrl;
                        else window.showToast('Something went wrong.', 'error');
                    }
                });
            });
        });
    </script>
@endpush