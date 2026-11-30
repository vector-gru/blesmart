@extends('layouts.app')

@section('title', $product->item_name . ' — Blesmart')

@section('content')

    {{-- ── Product Detail ───────────────────────────────────────────────── --}}
    <section id="product" class="py-3">
        <div class="container">
            <div class="row">

                {{-- Images --}}
                <div class="col-sm-6">
                    @php
                        $allImages = $product->images->sortByDesc('is_primary')->values();
                        $primaryImage = $allImages->first();
                        $imageUrls = $allImages->map(fn($i) => $i->url)->values()->toArray();
                    @endphp

                    {{-- Main image — click opens lightbox --}}
                    <div class="main-image-container mb-3 text-center">
                        <img src="{{ $primaryImage?->url ?? asset('assets/products/1.png') }}"
                            alt="{{ $product->item_name }}" class="img-fluid lightbox-trigger" id="main-product-image"
                            style="max-height:320px; object-fit:contain; cursor:zoom-in;" data-index="0">
                    </div>

                    @if($product->images->count() > 1)
                        <div class="d-flex flex-wrap gap-2 mb-3">
                            @foreach($allImages as $idx => $image)
                                <img src="{{ $image->url }}" alt="{{ $product->item_name }}"
                                    class="img-thumbnail product-thumbnail lightbox-trigger"
                                    style="width:72px;height:72px;object-fit:cover;cursor:zoom-in;" data-index="{{ $idx }}"
                                    onclick="swapMain('{{ $image->url }}', {{ $idx }})">
                            @endforeach
                        </div>
                    @endif

                    <div class="row pt-4 font-size-16 font-baloo">
                        <div class="col-md-4 mb-2">
                            @guest
                                <a href="{{ route('login') }}" class="btn btn-danger w-100">
                                    <i class="fas fa-bolt"></i> Proceed to Buy
                                </a>
                            @else
                                <button type="button" class="btn btn-danger w-100" id="proceed-to-buy-btn"
                                    data-item-id="{{ $product->item_id }}">
                                    <i class="fas fa-bolt"></i> Proceed to Buy
                                </button>
                            @endguest
                        </div>
                        <div class="col-md-4 mb-2">
                            @guest
                                <a href="{{ route('login') }}" class="btn btn-warning w-100">
                                    <i class="fas fa-cart-plus"></i> Add to Cart
                                </a>
                            @else
                                @if(in_array($product->item_id, $cartItemIds))
                                    <button disabled class="btn btn-success w-100">
                                        <i class="fas fa-shopping-cart"></i> In Cart
                                    </button>
                                @else
                                    <button type="button" class="btn btn-warning w-100 add-to-cart-btn"
                                        data-item-id="{{ $product->item_id }}" data-url="{{ route('cart.add') }}">
                                        <i class="fas fa-cart-plus"></i> Add to Cart
                                    </button>
                                @endif
                            @endguest
                        </div>
                        <div class="col-md-4 mb-2">
                            @guest
                                <a href="{{ route('login') }}" class="btn btn-info w-100">
                                    <i class="far fa-heart"></i> Wishlist
                                </a>
                            @else
                                @if(in_array($product->item_id, $wishlistItemIds))
                                    <button disabled class="btn btn-success w-100">
                                        <i class="fas fa-heart"></i> In Wishlist
                                    </button>
                                @else
                                    <button type="button" class="btn btn-info w-100 add-to-wishlist-btn"
                                        data-item-id="{{ $product->item_id }}" data-url="{{ route('wishlist.add') }}">
                                        <i class="far fa-heart"></i> Add to Wishlist
                                    </button>
                                @endif
                            @endguest
                        </div>
                    </div>

                    {{-- WhatsApp share --}}
                    @php
                        $shareText = $product->item_name . ' — ' . $product->formatted_price . "\n" . route('product.show', $product->item_id);
                    @endphp
                    <div class="mt-3">
                        <a href="https://wa.me/?text={{ urlencode($shareText) }}" target="_blank" rel="noopener"
                            class="btn btn-outline-success btn-sm w-100">
                            <i class="fab fa-whatsapp me-1"></i> Share on WhatsApp
                        </a>
                    </div>
                </div>

                {{-- Details --}}
                <div class="col-sm-6 py-5">
                    <h5 class="font-baloo font-size-20">{{ $product->item_name }}</h5>
                    <small class="text-muted">{{ $product->item_brand }}</small>

                    {{-- ── Rating display ──────────────────────────────────── --}}
                    <div class="mt-1">
                        @include('partials._star-rating', [
                            'rating' => $product->rating_average,
                            'count' => $product->rating_count,
                            'size' => 'sm',
                            'id' => 'product-detail-rating-display',
                        ])
                    </div>

                    {{-- ── Interactive rating (auth) / login prompt (guest) ── --}}
                    <div class="mt-2 mb-1">
                        @auth
                            <small class="text-muted d-block mb-1" id="rating-label">
                                @if($userRating)
                                    Your rating: {{ $userRating }}/5 &mdash; click to change
                                @else
                                    Rate this product:
                                @endif
                            </small>
                            <div class="d-flex gap-1" id="product-rating-input"
                                data-url="{{ route('product.rate', $product->item_id) }}"
                                data-user-rating="{{ $userRating ?? 0 }}">
                                @for ($i = 1; $i <= 5; $i++)
                                    <i class="star-input {{ ($userRating && $userRating >= $i) ? 'fas' : 'far' }} fa-star"
                                        data-value="{{ $i }}"></i>
                                @endfor
                            </div>
                        @else
                            <small class="text-muted">
                                <a href="{{ route('login') }}">Sign in</a> to rate this product
                            </small>
                        @endauth
                    </div>

                    <hr class="m-0">

                    <table class="my-3">
                        @if($product->old_price && $product->old_price > $product->item_price)
                            <tr class="font-rale font-size-14">
                                <td class="pe-3">M.R.P:</td>
                                <td><strike>{{ $product->formatted_old_price }}</strike></td>
                            </tr>
                        @endif
                        <tr class="font-rale font-size-14">
                            <td class="pe-3">Deal Price:</td>
                            <td class="font-size-20 text-danger">{{ $product->formatted_price }}</td>
                        </tr>
                        @if($product->savings_amount > 0)
                            <tr class="font-rale font-size-14">
                                <td class="pe-3">You Save:</td>
                                <td>
                                    <span class="badge bg-success savings-badge" data-bs-toggle="tooltip"
                                        title="Save {{ $product->formatted_savings }}">
                                        {{ $product->savings_percentage }}% off
                                    </span>
                                </td>
                            </tr>
                        @endif
                    </table>

                    <div class="mb-3">
                        @if($product->is_in_stock)
                            <span class="badge bg-success">In Stock ({{ $product->stock_quantity }} available)</span>
                        @else
                            <span class="badge bg-danger">Out of Stock</span>
                        @endif
                        @if($product->total_sold > 0)
                            <span class="badge bg-light text-muted border ms-1" data-bs-toggle="tooltip"
                                title="@if($product->last_purchased_at) Last purchased {{ $product->last_purchased_at->diffForHumans() }} @endif">
                                <i class="fas fa-shopping-bag me-1"></i>{{ number_format($product->total_sold) }} sold
                            </span>
                        @endif
                    </div>

                    <div id="policy">
                        <div class="d-flex gap-4">
                            <div class="text-center">
                                <div class="font-size-20 my-2 color-second">
                                    <span class="fas fa-retweet border p-3 rounded-pill"></span>
                                </div>
                                <small class="font-rale font-size-12">10 Days<br>Replacement</small>
                            </div>
                            <div class="text-center">
                                <div class="font-size-20 my-2 color-second">
                                    <span class="fas fa-truck border p-3 rounded-pill"></span>
                                </div>
                                <small class="font-rale font-size-12">Nationwide<br>Delivery</small>
                            </div>
                            <div class="text-center">
                                <div class="font-size-20 my-2 color-second">
                                    <span class="fas fa-check-double border p-3 rounded-pill"></span>
                                </div>
                                <small class="font-rale font-size-12">Quality<br>Assured</small>
                            </div>
                        </div>
                    </div>
                    <hr>

                    @if($product->sizes->isNotEmpty())
                        <div class="size my-3">
                            <h6 class="font-baloo">Size:</h6>
                            <div class="d-flex flex-wrap gap-2">
                                @foreach($product->sizes as $size)
                                    <div class="border p-2 rounded font-rubik">
                                        <span class="font-size-14">{{ $size->size_name }}: {{ $size->size_value }}</span>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif
                </div>

                {{-- Description --}}
                <div class="col-12 mt-3">
                    <h6 class="font-rubik">Product Description</h6>
                    <hr>
                    @if($product->item_description)
                        <p class="font-rale font-size-14">{!! nl2br(e($product->item_description)) !!}</p>
                    @else
                        <p class="text-muted font-size-14">No description available.</p>
                    @endif
                </div>

                {{-- ── Customer Reviews ───────────────────────────────────── --}}
                <div class="col-12 mt-4">
                    <h6 class="font-rubik">Customer Reviews</h6>
                    <hr>

                    {{-- Author's own pending review appears first, styled identically
                    to approved reviews — no approval language shown to the user --}}
                    @if($userReview && !$userReview->is_approved)
                        <div class="border rounded p-3 mb-3">
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <strong class="font-size-14">{{ auth()->user()->username }}</strong>
                                <small class="text-muted">{{ $userReview->created_at->format('d M Y') }}</small>
                            </div>
                            <p class="mb-0 font-size-14 font-rale">{{ $userReview->comment }}</p>
                        </div>
                    @endif

                    {{-- Approved public reviews --}}
                    @forelse($reviews as $review)
                        <div class="border rounded p-3 mb-3">
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <strong class="font-size-14">{{ $review->user?->username ?? 'Customer' }}</strong>
                                <small class="text-muted">{{ $review->created_at->format('d M Y') }}</small>
                            </div>
                            <p class="mb-0 font-size-14 font-rale">{{ $review->comment }}</p>
                        </div>
                    @empty
                        @if(!($userReview && !$userReview->is_approved))
                            <p class="text-muted font-size-14">No reviews yet. Be the first!</p>
                        @endif
                    @endforelse

                    {{-- Submit / edit form --}}
                    <div class="mt-4">
                        @auth
                            @if(session('review_submitted'))
                                <div class="alert alert-success alert-dismissible fade show">
                                    {{ session('review_submitted') }}
                                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                                </div>
                            @endif

                            <h6 class="font-rubik mb-2">
                                {{ $userReview ? 'Edit Your Review' : 'Leave a Review' }}
                            </h6>
                            <form method="POST" action="{{ route('product.review.store', $product->item_id) }}">
                                @csrf
                                <div class="mb-2">
                                    <textarea name="comment" rows="3"
                                        class="form-control @error('comment') is-invalid @enderror"
                                        placeholder="Share your experience with this product…" maxlength="2000"
                                        required>{{ old('comment', $userReview?->comment) }}</textarea>
                                    @error('comment')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <button type="submit" class="btn btn-sm btn-primary">
                                    <i class="fas fa-paper-plane me-1"></i>
                                    {{ $userReview ? 'Update Review' : 'Post Review' }}
                                </button>
                            </form>
                        @else
                            <p class="text-muted font-size-14">
                                <a href="{{ route('login') }}">Sign in</a> to leave a review.
                            </p>
                        @endauth
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- ── Related products ─────────────────────────────────────────────── --}}
    @if($relatedProducts->isNotEmpty())
        <section id="top-sale" class="mt-4">
            <div class="container py-3">
                <h4 class="font-rubik font-size-20">You May Also Like</h4>
                <hr>
                <div class="owl-carousel owl-theme" id="related-carousel">
                    @foreach($relatedProducts as $product)
                        @include('partials._product-card', compact('product'))
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- ── Lightbox modal ───────────────────────────────────────────────── --}}
    <div class="modal fade" id="lightboxModal" tabindex="-1" aria-label="Image lightbox">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                <div class="modal-body">
                    <button class="lightbox-nav prev" id="lb-prev" aria-label="Previous"><i
                            class="fas fa-chevron-left"></i></button>
                    <img src="" alt="{{ $product->item_name }}" class="lightbox-img" id="lb-img">
                    <button class="lightbox-nav next" id="lb-next" aria-label="Next"><i
                            class="fas fa-chevron-right"></i></button>
                    <div class="lightbox-counter" id="lb-counter"></div>
                </div>
            </div>
        </div>
    </div>

    {{-- ── Order confirmation modal ─────────────────────────────────────── --}}
    @auth
        <div class="modal fade" id="orderConfirmationModal" tabindex="-1">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Confirm Your Order</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-8">
                                <h6>Order Summary</h6>
                                <div id="order-items-summary">
                                    <p class="text-muted">Loading...</p>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="card bg-light">
                                    <div class="card-body">
                                        <h6>Order Details</h6>
                                        <div id="order-details-summary"></div>
                                        <hr>
                                        <button type="button" class="btn btn-success w-100 mb-2" id="confirm-order-btn">
                                            <i class="fas fa-check me-1"></i> Confirm Order
                                        </button>
                                        <button type="button" class="btn btn-secondary w-100" data-bs-dismiss="modal">
                                            Cancel
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endauth

@endsection

@push('scripts')
    <script>
        var _images = @json($imageUrls);
        var _current = 0;

        // ── Social proof toast ───────────────────────────────────────────────
        @if($product->last_purchased_at && $product->last_purchased_at->diffInHours(now()) <= 24)
            setTimeout(function () {
                window.showToast(
                    '<i class="fas fa-fire text-warning me-1"></i> Someone recently purchased this product!',
                    'info'
                );
            }, 1800);
        @endif
        (function () {
            var wrap = document.getElementById('product-rating-input');
            if (!wrap) return; // guest — no interactive stars

            var stars = Array.from(wrap.querySelectorAll('.star-input'));
            var userRating = parseInt(wrap.dataset.userRating) || 0;
            var rateUrl = wrap.dataset.url;
            var submitting = false;

            function paintInput(fill) {
                stars.forEach(function (s, i) {
                    s.className = 'star-input ' + (i < fill ? 'fas' : 'far') + ' fa-star';
                });
            }

            function paintDisplay(avg) {
                var displayWrap = document.getElementById('product-detail-rating-display');
                if (!displayWrap) return;
                var starSpan = displayWrap.querySelector('.rating-stars');
                if (starSpan) {
                    var html = '';
                    for (var i = 1; i <= 5; i++) {
                        if (avg >= i - 0.25) html += '<i class="fas fa-star"></i>';
                        else if (avg >= i - 0.75) html += '<i class="fas fa-star-half-alt"></i>';
                        else html += '<i class="far fa-star"></i>';
                    }
                    starSpan.innerHTML = html;
                }
            }

            function updateCountText(avg, count) {
                var displayWrap = document.getElementById('product-detail-rating-display');
                if (!displayWrap) return;
                var el = displayWrap.querySelector('.rating-count-text');
                if (el) {
                    el.dataset.count = count;
                    el.textContent = avg.toFixed(1) + '\u00a0(' + count + (count === 1 ? ' rating' : ' ratings') + ')';
                }
            }

            paintInput(userRating);

            stars.forEach(function (star, idx) {
                star.addEventListener('mouseenter', function () { paintInput(idx + 1); });
                star.addEventListener('mouseleave', function () { paintInput(userRating); });
                star.addEventListener('click', function () {
                    if (submitting) return;
                    submitting = true;
                    var rating = idx + 1;
                    fetch(rateUrl, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                            'Accept': 'application/json',
                        },
                        body: JSON.stringify({ rating: rating }),
                    })
                        .then(function (r) { return r.json(); })
                        .then(function (data) {
                            userRating = rating;
                            paintInput(userRating);
                            paintDisplay(data.average);
                            updateCountText(data.average, data.count);
                            var label = document.getElementById('rating-label');
                            if (label) label.textContent = 'Your rating: ' + userRating + '/5 \u2014 click to change';
                            window.showToast('Thank you for rating!', 'success');
                        })
                        .catch(function () {
                            window.showToast('Could not submit rating. Please try again.', 'error');
                        })
                        .finally(function () { submitting = false; });
                });
            });
        })();

        function swapMain(src, idx) {
            document.getElementById('main-product-image').src = src;
            _current = idx;
        }

        function openLightbox(idx) {
            _current = idx;
            updateLightbox();
            new bootstrap.Modal(document.getElementById('lightboxModal')).show();
        }

        function updateLightbox() {
            var src = _images[_current] || '{{ asset('assets/products/1.png') }}';
            document.getElementById('lb-img').src = src;
            document.getElementById('lb-counter').textContent = (_current + 1) + ' / ' + _images.length;
            document.getElementById('lb-prev').style.display = _images.length > 1 ? 'flex' : 'none';
            document.getElementById('lb-next').style.display = _images.length > 1 ? 'flex' : 'none';
        }

        document.getElementById('lb-prev').addEventListener('click', function () {
            _current = (_current - 1 + _images.length) % _images.length;
            updateLightbox();
        });
        document.getElementById('lb-next').addEventListener('click', function () {
            _current = (_current + 1) % _images.length;
            updateLightbox();
        });
        document.querySelectorAll('.lightbox-trigger').forEach(function (el) {
            el.addEventListener('click', function () { openLightbox(parseInt(this.dataset.index) || 0); });
        });
        document.addEventListener('keydown', function (e) {
            if (!document.getElementById('lightboxModal').classList.contains('show')) return;
            if (e.key === 'ArrowLeft') { _current = (_current - 1 + _images.length) % _images.length; updateLightbox(); }
            if (e.key === 'ArrowRight') { _current = (_current + 1) % _images.length; updateLightbox(); }
        });

        $(document).ready(function () {
            // Related products carousel
            $('#related-carousel').owlCarousel({
                loop: true, nav: false, dots: true,
                responsive: { 0: { items: 1 }, 600: { items: 3 }, 1000: { items: 5 } }
            });

            // Add to cart
            $(document).on('click', '.add-to-cart-btn', function () {
                var btn = $(this), itemId = btn.data('item-id');
                btn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i>');
                $.post(window.App.cartAddUrl, { item_id: itemId, _token: window.App.csrfToken }, function (res) {
                    if (res.success) {
                        btn.removeClass('btn-warning').addClass('btn-success')
                            .html('<i class="fas fa-check"></i> In Cart');
                        $('.cart-count').text(parseInt($('.cart-count').text() || 0) + 1);
                        window.showToast('Added to cart!', 'success');
                    } else {
                        btn.prop('disabled', false).html('<i class="fas fa-cart-plus"></i> Add to Cart');
                        window.showToast(res.message || 'Could not add to cart.', 'error');
                    }
                });
            });

            // Add to wishlist
            $(document).on('click', '.add-to-wishlist-btn', function () {
                var btn = $(this), itemId = btn.data('item-id');
                btn.prop('disabled', true);
                $.post(window.App.wishlistAddUrl, { item_id: itemId, _token: window.App.csrfToken }, function (res) {
                    if (res.success) {
                        btn.removeClass('btn-info').addClass('btn-success')
                            .html('<i class="fas fa-heart"></i> In Wishlist');
                        $('.wishlist-count').text(parseInt($('.wishlist-count').text() || 0) + 1);
                        window.showToast('Added to wishlist!', 'success');
                    } else {
                        btn.prop('disabled', false);
                        window.showToast(res.message || 'Could not add to wishlist.', 'error');
                    }
                });
            });

            // Proceed to buy
            $('#proceed-to-buy-btn').on('click', function () {
                var itemId = $(this).data('item-id');
                $.post(window.App.cartAddUrl, { item_id: itemId, _token: window.App.csrfToken }, function (res) {
                    if (res.success) {
                        loadOrderModal();
                        new bootstrap.Modal(document.getElementById('orderConfirmationModal')).show();
                    }
                });
            });

            // Load order modal content
            function loadOrderModal() {
                $.get(window.App.cartDataUrl, function (data) {
                    if (!data.success) return;
                    var items = data.cart_items, html = '', total = 0, count = 0, currency = 'XAF';
                    items.forEach(function (i) {
                        var p = i.product || {};
                        var lt = parseFloat(p.item_price || 0) * parseInt(i.quantity);
                        total += lt; count += parseInt(i.quantity); currency = p.currency || 'XAF';
                        var label = currency === 'USD' ? 'USD' : 'FCFA';
                        html += '<div class="d-flex justify-content-between mb-2 pb-2 border-bottom"><div><strong>' +
                            (p.item_name || 'Unknown') + '</strong><br><small>Qty: ' + i.quantity + '</small></div>' +
                            '<div class="text-end"><strong>' + label + ' ' + lt.toFixed(2) + '</strong></div></div>';
                    });
                    var label = currency === 'USD' ? 'USD' : 'FCFA';
                    $('#order-items-summary').html(html || '<p class="text-muted">No items</p>');
                    $('#order-details-summary').html(
                        '<div class="d-flex justify-content-between"><span>Items (' + count + '):</span><span>' + label + ' ' + total.toFixed(2) + '</span></div>' +
                        '<div class="d-flex justify-content-between"><span>Delivery:</span><span class="text-success">FREE</span></div>' +
                        '<hr><div class="d-flex justify-content-between fw-bold"><span>Total:</span><span>' + label + ' ' + total.toFixed(2) + '</span></div>'
                    );
                });
            }

            $('#orderConfirmationModal').on('show.bs.modal', loadOrderModal);

            // Confirm order
            $(document).on('click', '#confirm-order-btn', function () {
                var btn = $(this);
                btn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin me-1"></i> Processing...');
                $.ajax({
                    url: window.App.orderProcessUrl, method: 'POST',
                    data: { _token: window.App.csrfToken },
                    success: function (res) {
                        if (res.success) {
                            bootstrap.Modal.getInstance(document.getElementById('orderConfirmationModal')).hide();
                            window.open(res.whatsapp_url, '_blank');
                            window.location = '/order/confirmed/' + res.order_number;
                        } else {
                            alert(res.error || 'Error processing order.');
                            btn.prop('disabled', false).html('<i class="fas fa-check me-1"></i> Confirm Order');
                        }
                    },
                    error: function () {
                        alert('Something went wrong. Please try again.');
                        btn.prop('disabled', false).html('<i class="fas fa-check me-1"></i> Confirm Order');
                    }
                });
            });
        });
    </script>
@endpush