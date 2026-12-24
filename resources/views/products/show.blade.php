@extends('layouts.app')

@section('title', $product->item_name . ' — Blesmart')

@push('meta')
    @php
        $ogImage = $product->images->sortByDesc('is_primary')->first()?->url
            ?? asset('assets/blLogo3.png');
        // Use plain number format (no K notation) so social crawl caches get
        // a stable, unambiguous price string regardless of admin K setting.
        $ogDesc = $product->item_description
            ? Str::limit(strip_tags($product->item_description), 160)
            : $product->item_name . ' — ' . number_format((float) $product->item_price, 0) . ' ' . ($product->currency === 'USD' ? 'USD' : 'FCFA');
        $ogUrl = route('product.show', $product->item_id);
    @endphp
    <meta property="og:type" content="product" />
    <meta property="og:url" content="{{ $ogUrl }}" />
    <meta property="og:title" content="{{ $product->item_name }} — Blesmart" />
    <meta property="og:description" content="{{ $ogDesc }}" />
    <meta property="og:image" content="{{ $ogImage }}" />
    <meta property="og:site_name" content="Blesmart" />
    <meta name="twitter:card" content="summary_large_image" />
    <meta name="twitter:title" content="{{ $product->item_name }} — Blesmart" />
    <meta name="twitter:description" content="{{ $ogDesc }}" />
    <meta name="twitter:image" content="{{ $ogImage }}" />
@endpush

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

                    {{-- Main image — click opens lightbox, swipe left/right on mobile --}}
                    <div class="main-image-container mb-3 text-center" id="main-image-wrap">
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
                        {{-- Row 1: Proceed to Buy + Add to Cart --}}
                        <div class="col-6 mb-2">
                            @guest
                                <a href="{{ route('login') }}" class="btn btn-danger w-100">
                                    <i class="fas fa-bolt"></i> Proceed to Buy
                                </a>
                            @else
                                @if(!$product->is_in_stock)
                                    <button disabled class="btn btn-secondary w-100">
                                        <i class="fas fa-ban me-1"></i> Out of Stock
                                    </button>
                                @else
                                    <button type="button" class="btn btn-danger w-100" id="proceed-to-buy-btn"
                                        data-item-id="{{ $product->item_id }}">
                                        <i class="fas fa-bolt"></i> Proceed to Buy
                                    </button>
                                @endif
                            @endguest
                        </div>
                        <div class="col-6 mb-2">
                            @guest
                                <a href="{{ route('login') }}" class="btn btn-warning w-100">
                                    <i class="fas fa-cart-plus"></i> Add to Cart
                                </a>
                            @else
                                @if(!$product->is_in_stock)
                                    <button disabled class="btn btn-secondary w-100">
                                        <i class="fas fa-ban me-1"></i> Out of Stock
                                    </button>
                                @elseif(in_array($product->item_id, $cartItemIds))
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

                        {{-- Row 2: Wishlist + Buy on WhatsApp --}}
                        @php
                            // Build the "Buy on WhatsApp" message.
                            // Strip WhatsApp markdown characters (* _ ~ `) from name and price
                            // so they can't corrupt the bold/italic formatting in chat.
                            $productUrl = route('product.show', $product->item_id);
                            $safeName = preg_replace('/[*_~`]/', '', $product->item_name);
                            $safePrice = preg_replace('/[*_~`]/', '', $product->formatted_price);
                            $imageUrl = $primaryImage?->url ?? asset('assets/blLogo3.png');

                            if ($festiveMode ?? false) {
                                $waMsg = "🎄 Happy Holidays from Blesmart! 🎁\n\nHello Blesmart! 👋\n\nI'm interested in purchasing:\n*{$safeName}*\nPrice: {$safePrice}\n🖼 {$imageUrl}\n\n{$productUrl}\n\nPlease let me know the next steps!\n\n☃️ Merry Christmas & Happy New Year! 🥂";
                            } else {
                                $waMsg = "Hello Blesmart! 👋\n\nI'm interested in purchasing:\n*{$safeName}*\nPrice: {$safePrice}\n🖼 {$imageUrl}\n\n{$productUrl}\n\nPlease let me know the next steps!";
                            }
                            $waHref = 'https://wa.me/' . $waNumber . '?text=' . rawurlencode($waMsg);
                        @endphp
                        <div class="col-6 mb-2">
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
                        <div class="col-6 mb-2">
                            {{-- Buy on WhatsApp — no login required --}}
                            <a href="{{ $waHref }}" target="_blank" rel="noopener"
                                class="btn btn-success w-100 d-flex align-items-center justify-content-center gap-1">
                                <i class="fab fa-whatsapp" style="font-size:1.1em;"></i>
                                <span>Buy on WhatsApp</span>
                            </a>
                        </div>
                    </div>

                    {{-- Social share buttons --}}
                    @php
                        $shareUrl = route('product.show', $product->item_id);
                        $shareCaption = ($festiveMode ?? false)
                            ? '🎄 Festive deal at Blesmart: ' . $product->item_name . ' — ' . $product->formatted_price
                            : $product->item_name . ' — ' . $product->formatted_price;
                        $waText = urlencode($shareCaption . "\n" . $shareUrl);
                        $fbUrl = urlencode($shareUrl);
                        $xText = urlencode($shareCaption . ' ' . $shareUrl);
                        $threadsText = urlencode($shareCaption . ' ' . $shareUrl);
                    @endphp
                    <div class="mt-3">
                        <small class="text-muted d-block mb-2 font-rale">Share this product:</small>
                        <div class="d-flex gap-2 flex-wrap">
                            {{-- WhatsApp --}}
                            <a href="https://wa.me/?text={{ $waText }}" target="_blank" rel="noopener"
                                class="btn btn-sm social-share-btn share-wa" title="Share on WhatsApp"
                                aria-label="Share on WhatsApp">
                                <i class="fab fa-whatsapp"></i>
                            </a>
                            {{-- Facebook --}}
                            <a href="https://www.facebook.com/sharer/sharer.php?u={{ $fbUrl }}" target="_blank"
                                rel="noopener" class="btn btn-sm social-share-btn share-fb" title="Share on Facebook"
                                aria-label="Share on Facebook">
                                <i class="fab fa-facebook-f"></i>
                            </a>
                            {{-- X (Twitter) — inline SVG, no FA5 icon available --}}
                            <a href="https://twitter.com/intent/tweet?text={{ $xText }}" target="_blank" rel="noopener"
                                class="btn btn-sm social-share-btn share-x" title="Share on X" aria-label="Share on X">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="14" height="14"
                                    fill="currentColor" aria-hidden="true">
                                    <path
                                        d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-4.714-6.231-5.401 6.231H2.747l7.73-8.835L1.254 2.25H8.08l4.253 5.622zm-1.161 17.52h1.833L7.084 4.126H5.117z" />
                                </svg>
                            </a>
                            {{-- Instagram — no web share URL; copies link + prompts user --}}
                            <button type="button" class="btn btn-sm social-share-btn share-ig" id="share-ig-btn"
                                data-url="{{ $shareUrl }}" data-caption="{{ $shareCaption }}" title="Share on Instagram"
                                aria-label="Copy link for Instagram">
                                <i class="fab fa-instagram"></i>
                            </button>
                            {{-- Threads --}}
                            <a href="https://www.threads.net/intent/post?text={{ $threadsText }}" target="_blank"
                                rel="noopener" class="btn btn-sm social-share-btn share-threads" title="Share on Threads"
                                aria-label="Share on Threads">
                                {{-- Threads SVG (not in FA5) --}}
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 192 192" width="14" height="14"
                                    fill="currentColor" aria-hidden="true">
                                    <path
                                        d="M141.537 88.988a66.667 66.667 0 00-2.518-.672c-1.479-20.076-12.013-31.512-30.315-31.63h-.256c-10.996 0-20.172 4.692-25.838 13.197l13.111 9.003c4.213-6.401 10.838-7.769 16.964-7.769h.173c6.559.042 11.511 1.945 14.715 5.658 2.337 2.724 3.902 6.498 4.665 11.3-5.808-1.07-12.059-1.389-18.715-.952-18.812 1.086-30.896 12.133-30.102 27.489.405 7.802 4.342 14.516 11.093 18.896 5.73 3.711 13.138 5.521 20.846 5.11 10.144-.551 18.112-4.428 23.681-11.519 4.252-5.37 6.902-12.311 7.981-21.158 4.782 2.887 8.312 6.694 10.219 11.207 3.414 8.137 3.619 21.494-7.025 32.054-9.244 9.168-20.371 13.13-37.14 13.254-18.638-.138-32.728-6.108-41.891-17.742-8.5-10.818-12.882-26.63-13.052-47.013.17-20.383 4.552-36.195 13.052-47.013 9.163-11.634 23.253-17.605 41.891-17.741 18.724.137 33.237 6.137 43.139 17.835 4.919 5.805 8.63 13.016 11.098 21.407l15.556-4.144c-3.009-10.52-7.859-19.593-14.509-27.044-12.611-14.878-30.941-22.47-54.254-22.627h-.306c-23.274.157-41.237 7.779-53.397 22.657C20.138 56.937 14.55 76.56 14.33 101.14v.726c.22 24.58 5.808 44.202 16.624 58.3 12.16 14.878 30.123 22.5 53.397 22.657h.306c20.832-.141 35.472-5.608 47.537-17.588 15.916-15.818 15.459-35.656 10.219-47.834-3.714-8.86-10.909-16.208-20.876-21.413zM96.796 128.4c-8.232.475-16.797-3.233-17.198-10.945-.311-5.98 4.244-12.654 18.021-13.471 1.579-.091 3.126-.136 4.642-.136 4.683 0 9.067.455 12.995 1.332-1.479 18.464-9.733 22.682-18.46 23.22z" />
                                </svg>
                            </a>
                        </div>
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
                                <td><strike><span class="price-val" data-amount="{{ (float) $product->old_price }}"
                                            data-currency="{{ $product->currency }}">{{ $product->formatted_old_price }}</span></strike>
                                </td>
                            </tr>
                        @endif
                        <tr class="font-rale font-size-14">
                            <td class="pe-3">Deal Price:</td>
                            <td class="font-size-20 text-danger">
                                <span class="price-val" data-amount="{{ (float) $product->item_price }}"
                                    data-currency="{{ $product->currency }}">{{ $product->formatted_price }}</span>
                            </td>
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
                            @if($product->policy_replacement)
                                <div class="text-center">
                                    <div class="font-size-20 my-2 color-second">
                                        <span class="fas fa-retweet border p-3 rounded-pill"></span>
                                    </div>
                                    <small class="font-rale font-size-12">10 Days<br>Replacement</small>
                                </div>
                            @endif
                            @if($product->policy_delivery)
                                <div class="text-center">
                                    <div class="font-size-20 my-2 color-second">
                                        <span class="fas fa-truck border p-3 rounded-pill"></span>
                                    </div>
                                    <small class="font-rale font-size-12">Nationwide<br>Delivery</small>
                                </div>
                            @endif
                            @if($product->policy_quality)
                                <div class="text-center">
                                    <div class="font-size-20 my-2 color-second">
                                        <span class="fas fa-check-double border p-3 rounded-pill"></span>
                                    </div>
                                    <small class="font-rale font-size-12">Quality<br>Assured</small>
                                </div>
                            @endif
                            @if($product->is_custom_cleared)
                                <div class="text-center">
                                    <div class="font-size-20 my-2 text-success">
                                        <span class="fas fa-stamp border border-success p-3 rounded-pill"></span>
                                    </div>
                                    <small class="font-rale font-size-12 text-success fw-semibold">Customs<br>Cleared</small>
                                </div>
                            @endif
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

                                                                            // ── Instagram share: copy link (Instagram has no web share URL) ───────
                                                                            var igBtn = document.getElementById('share-ig-btn');
        if (igBtn) {
            igBtn.addEventListener('click', function () {
                var url = this.dataset.url;
                var caption = this.dataset.caption;
                if (navigator.share) {
                    navigator.share({ title: caption, url: url });
                } else if (navigator.clipboard) {
                    navigator.clipboard.writeText(url).then(function () {
                        window.showToast('<i class="fab fa-instagram me-1"></i> Link copied — paste it on Instagram!', 'info');
                    });
                } else {
                    window.showToast('Copy this link: ' + url, 'info');
                }
            });
        }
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

        // ── Touch swipe on main product image ────────────────────────────────
        (function () {
            if (_images.length < 2) return;
            var wrap = document.getElementById('main-image-wrap');
            if (!wrap) return;

            var startX = 0, startY = 0, startTime = 0;
            var SWIPE_THRESHOLD = 40;   // px minimum horizontal travel
            var RATIO_THRESHOLD = 1.5;  // must be more horizontal than vertical
            var TIME_LIMIT = 400;       // ms max gesture duration

            wrap.addEventListener('touchstart', function (e) {
                var t = e.touches[0];
                startX = t.clientX;
                startY = t.clientY;
                startTime = Date.now();
            }, { passive: true });

            wrap.addEventListener('touchend', function (e) {
                var t = e.changedTouches[0];
                var dx = t.clientX - startX;
                var dy = t.clientY - startY;
                var dt = Date.now() - startTime;

                if (dt > TIME_LIMIT) return;
                if (Math.abs(dx) < SWIPE_THRESHOLD) return;
                if (Math.abs(dy) > 0 && Math.abs(dx) / Math.abs(dy) < RATIO_THRESHOLD) return;

                if (dx < 0) {
                    // Swipe left → next image
                    _current = (_current + 1) % _images.length;
                } else {
                    // Swipe right → prev image
                    _current = (_current - 1 + _images.length) % _images.length;
                }

                var src = _images[_current];
                document.getElementById('main-product-image').src = src;

                // Sync thumbnail highlight
                document.querySelectorAll('.product-thumbnail').forEach(function (el, i) {
                    el.classList.toggle('border-primary', i === _current);
                    el.classList.toggle('border-2', i === _current);
                });
            }, { passive: true });
        })();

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
                loop: true, nav: true, dots: false,
                navText: ['<i class="fas fa-chevron-left"></i>', '<i class="fas fa-chevron-right"></i>'],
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
                        if (res.out_of_stock && res.whatsapp_url) {
                            window.showToast(res.message + ' <a href="' + res.whatsapp_url + '" target="_blank" rel="noopener" class="text-white fw-bold ms-1"><i class="fab fa-whatsapp me-1"></i>Contact us</a>', 'warning');
                        } else {
                            window.showToast(res.message || 'Could not add to cart.', 'error');
                        }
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
                            '<div class="text-end"><strong>' + window.formatPrice(lt, currency) + '</strong></div></div>';
                    });
                    var label = currency === 'USD' ? 'USD' : 'FCFA';
                    $('#order-items-summary').html(html || '<p class="text-muted">No items</p>');
                    $('#order-details-summary').html(
                        '<div class="d-flex justify-content-between"><span>Items (' + count + '):</span><span>' + window.formatPrice(total, currency) + '</span></div>' +
                        '<div class="d-flex justify-content-between"><span>Delivery:</span><span class="text-success">FREE</span></div>' +
                        '<hr><div class="d-flex justify-content-between fw-bold"><span>Total:</span><span>' + window.formatPrice(total, currency) + '</span></div>'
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