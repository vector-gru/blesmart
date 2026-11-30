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

            <div id="filters" class="button-group text-end font-baloo font-size-16 mb-3">
                <button class="btn is-checked" data-filter="*">All Brands</button>
                @foreach($brands as $brand)
                    <button class="btn" data-filter=".{{ Str::slug($brand) }}">{{ $brand }}</button>
                @endforeach
            </div>

            <div class="grid" id="special-price-grid">
                @foreach($specialPriceProducts as $product)
                    <div class="grid-item border {{ Str::slug($product->item_brand) }}">
                        <div class="item py-2" style="width:200px;">
                            <div class="product font-rale">
                                <a href="{{ route('product.show', $product->item_id) }}">
                                    <div class="product-img-wrap">
                                        @if($product->primaryImagePath)
                                            <img src="{{ $product->images->where('is_primary', true)->first()->url ?? asset('assets/products/1.png') }}"
                                                alt="{{ $product->item_name }}">
                                        @else
                                            <img src="{{ asset('assets/products/1.png') }}" alt="{{ $product->item_name }}">
                                        @endif
                                    </div>
                                </a>
                                <div class="text-center mt-1 px-1">
                                    <h6 class="product-name" title="{{ $product->item_name }}">{{ $product->item_name }}</h6>
                                    <div class="price py-1">
                                        @if($product->old_price && $product->old_price > $product->item_price)
                                            <div class="text-muted text-decoration-line-through" style="font-size:11px;">
                                                {{ $product->formatted_old_price }}
                                            </div>
                                        @endif
                                        <span class="text-danger fw-bold">{{ $product->formatted_price }}</span>
                                        @if($product->savings_amount > 0)
                                            <div class="mt-1">
                                                <span class="badge bg-success savings-badge"
                                                      data-bs-toggle="tooltip"
                                                      title="Save {{ $product->formatted_savings }}">
                                                    {{ $product->savings_percentage }}% off
                                                </span>
                                            </div>
                                        @endif
                                    </div>
                                    @guest
                                        <a href="{{ route('login') }}" class="btn btn-warning btn-sm mt-1" style="font-size:12px;">Add to Cart</a>
                                    @else
                                        @if(in_array($product->item_id, $cartItemIds))
                                            <button disabled class="btn btn-success btn-sm mt-1" style="font-size:12px;">In Cart</button>
                                        @else
                                            <button class="btn btn-warning btn-sm mt-1 add-to-cart-btn"
                                                style="font-size:12px;"
                                                data-item-id="{{ $product->item_id }}" data-url="{{ route('cart.add') }}">
                                                Add to Cart
                                            </button>
                                        @endif
                                    @endguest
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>{{-- /.grid --}}

            {{-- See more button — mobile only, shown via JS when items > 6 --}}
            <div class="text-center mt-2 d-none" id="sp-see-more-wrap">
                <button type="button" class="btn btn-link text-secondary fw-semibold" id="sp-see-more-btn">
                    See more... <i class="fas fa-chevron-down ms-1"></i>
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
                loop:               true,
                items:              1,
                autoplay:           true,
                autoplayTimeout:    5500,
                autoplayHoverPause: true,
                nav:                true,
                dots:               true,
                smartSpeed:         700,
                navText: [
                    '<i class="fas fa-chevron-left"></i>',
                    '<i class="fas fa-chevron-right"></i>'
                ]
            });

            // Promo banner carousel (between Special Price and New Arrivals)
            $('#promo-banner-carousel').owlCarousel({
                loop:               true,
                items:              1,
                autoplay:           true,
                autoplayTimeout:    5000,
                autoplayHoverPause: true,
                nav:                true,
                dots:               true,
                smartSpeed:         600,
                navText: [
                    '<i class="fas fa-chevron-left"></i>',
                    '<i class="fas fa-chevron-right"></i>'
                ]
            });

            const carouselOptions = {
                loop: true, nav: true, dots: true,
                navText: ['<i class="fas fa-chevron-left"></i>', '<i class="fas fa-chevron-right"></i>'],
                responsive: { 0: { items: 1 }, 600: { items: 3 }, 1000: { items: 5 } }
            };

            $('#top-sale-carousel').owlCarousel(carouselOptions);
            $('#new-arrivals-carousel').owlCarousel(carouselOptions);

            // Fairly Used: stagePadding on mobile creates a peek of the next item
            // so users know they can swipe for more
            $('#fairly-used-carousel').owlCarousel({
                loop: true, nav: true, dots: true,
                navText: ['<i class="fas fa-chevron-left"></i>', '<i class="fas fa-chevron-right"></i>'],
                responsive: {
                    0:    { items: 1, stagePadding: 50, margin: 10 },
                    600:  { items: 3, stagePadding: 0,  margin: 0  },
                    1000: { items: 5, stagePadding: 0,  margin: 0  }
                }
            });

            // Special Price: on mobile skip Isotope entirely (plain flex 2-col)
            // On desktop use Isotope with brand filter as before
            if (window.innerWidth >= 576) {
                var $grid = $('.grid').isotope({ itemSelector: '.grid-item', layoutMode: 'fitRows' });
                $('#filters').on('click', 'button', function () {
                    $grid.isotope({ filter: $(this).data('filter') });
                    $(this).addClass('is-checked').siblings().removeClass('is-checked');
                });
            } else {
                // Mobile: plain show/hide filter
                $('#filters').on('click', 'button', function () {
                    var filterClass = $(this).data('filter');
                    $(this).addClass('is-checked').siblings().removeClass('is-checked');
                    if (filterClass === '*') {
                        $('#special-price-grid .grid-item').show();
                    } else {
                        var cls = filterClass.replace('.', '');
                        $('#special-price-grid .grid-item').each(function () {
                            $(this).toggle($(this).hasClass(cls));
                        });
                    }
                    applySeeMore();
                });

                // "See more" — show 6 items initially, rest on button tap
                function applySeeMore() {
                    var visible = $('#special-price-grid .grid-item:visible');
                    visible.each(function (i) {
                        $(this).toggleClass('sp-hidden', i >= 6);
                    });
                    $('#sp-see-more-wrap').toggleClass('d-none', visible.length <= 6);
                }
                applySeeMore();

                $('#sp-see-more-btn').on('click', function () {
                    $('.sp-hidden').removeClass('sp-hidden');
                    $('#sp-see-more-wrap').addClass('d-none');
                });
            }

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
                            window.showToast(res.message || 'Could not add to cart.', 'error');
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