@extends('layouts.app')

@section('title', 'Cart & Wishlist — Blesmart')

@section('content')

    {{-- ── Shopping Cart ─────────────────────────────────────────────────── --}}
    <section id="cart" class="py-3 mb-5">
        <div class="container-fluid w-75">
            <h5 class="font-baloo font-size-20">Shopping Cart</h5>

            @if($cartItems->isEmpty())
                <div class="text-center py-5">
                    <i class="fas fa-shopping-cart fa-3x text-muted mb-3"></i>
                    <h6 class="text-muted">Your cart is empty</h6>
                    <a href="{{ route('home') }}" class="btn btn-warning mt-2">Continue Shopping</a>
                </div>
            @else
                <div class="row">
                    <div class="col-sm-9">
                        @foreach($cartItems as $item)
                            @php $p = $item->product; @endphp
                            <div class="row border-top py-3 mt-3" id="cart-item-{{ $item->item_id }}">
                                <div class="col-sm-2">
                                    @php $img = $p->images->where('is_primary', true)->first() ?? $p->images->first(); @endphp
                                    <img src="{{ $img?->url ?? asset('assets/products/1.png') }}" style="height:120px;"
                                        alt="{{ $p->item_name }}" class="img-fluid">
                                </div>
                                <div class="col-sm-8">
                                    <h5 class="font-baloo font-size-20 {{ !$p->is_in_stock ? 'text-muted' : '' }}">
                                        {{ $p->item_name }}
                                        @if(!$p->is_in_stock)
                                            <span class="badge bg-danger ms-2" style="font-size:11px;">Out of Stock</span>
                                        @endif
                                    </h5>
                                    <small class="text-muted">by {{ $p->item_brand }}</small>

                                    <div class="qty d-flex pt-2 align-items-center gap-2">
                                        <div class="d-flex">
                                            <button class="qty-up border bg-light px-2" data-id="{{ $item->item_id }}"
                                                data-url="{{ route('cart.update', $item->item_id) }}">
                                                <i class="fas fa-angle-up"></i>
                                            </button>
                                            <input type="text" class="qty_input border px-2 bg-light text-center"
                                                style="width:48px;" disabled data-id="{{ $item->item_id }}"
                                                value="{{ $item->quantity }}">
                                            <button class="qty-down border bg-light px-2" data-id="{{ $item->item_id }}"
                                                data-url="{{ route('cart.update', $item->item_id) }}">
                                                <i class="fas fa-angle-down"></i>
                                            </button>
                                        </div>
                                        <button type="button" class="btn btn-link text-danger p-0 remove-cart-btn"
                                            data-id="{{ $item->item_id }}" data-url="{{ route('cart.remove', $item->item_id) }}">
                                            Delete
                                        </button>
                                        <button type="button" class="btn btn-link text-secondary p-0 save-later-btn"
                                            data-id="{{ $item->item_id }}"
                                            data-url="{{ route('cart.save-for-later', $item->item_id) }}">
                                            Save for Later
                                        </button>
                                    </div>
                                </div>
                                <div class="col-sm-2 text-end">
                                    <div class="font-size-20 text-danger font-baloo item-total" data-id="{{ $item->item_id }}">
                                        @if($p->old_price && $p->old_price > $p->item_price)
                                            <div class="text-muted text-decoration-line-through" style="font-size:14px;">
                                                <span class="price-val" data-amount="{{ (float) $p->old_price }}"
                                                    data-currency="{{ $p->currency }}">{{ $p->formatted_old_price }}</span>
                                            </div>
                                        @endif
                                        <div><span class="price-val" data-amount="{{ (float) $p->item_price }}"
                                                data-currency="{{ $p->currency }}">{{ $p->formatted_price }}</span></div>
                                        @if($p->savings_amount > 0)
                                            <span class="badge bg-success savings-badge mt-1" data-bs-toggle="tooltip"
                                                title="Save {{ $p->formatted_savings }}">
                                                {{ $p->savings_percentage }}% off
                                            </span>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    {{-- Subtotal --}}
                    <div class="col-sm-3">
                        <div class="sub-total border text-center mt-2">
                            <h6 class="font-size-12 font-rale text-success py-3">
                                <i class="fas fa-check"></i>
                                Your order is eligible for FREE Delivery in Bafoussam.
                            </h6>
                            <div class="border-top py-4">
                                <h5 class="font-baloo font-size-20">
                                    Subtotal (<span id="cart-item-count">{{ $cartItems->sum('quantity') }}</span>
                                    item(s)):&nbsp;
                                    <span class="text-danger" id="cart-subtotal">
                                        @php $cartCurrency = $cartItems->first()?->product?->currency ?? 'XAF'; @endphp
                                        <span class="price-val" data-amount="{{ $cartTotal }}"
                                            data-currency="{{ $cartCurrency }}">{{ \App\Services\PriceFormatter::format((float) $cartTotal, $cartCurrency) }}</span>
                                    </span>
                                </h5>

                                @if(!empty($oosItemIds))
                                    {{-- OOS items blocking checkout --}}
                                    <div class="alert alert-warning py-2 px-3 mb-3 text-start" style="font-size:13px;">
                                        <i class="fas fa-exclamation-triangle me-1"></i>
                                        <strong>{{ count($oosItemIds) }} item(s) out of stock.</strong>
                                        Remove them to proceed, or
                                        @php
                                            $waNum = ltrim(config('services.whatsapp.number', '+237678509520'), '+');
                                            $waMsg = urlencode('Hi Blesmart, some items in my cart are out of stock. Can you help with availability?');
                                        @endphp
                                        <a href="https://wa.me/{{ $waNum }}?text={{ $waMsg }}" target="_blank" rel="noopener"
                                            class="alert-link">
                                            <i class="fab fa-whatsapp me-1"></i>contact us
                                        </a>.
                                    </div>
                                    <button type="button" class="btn btn-secondary mt-3" disabled
                                        title="Remove out-of-stock items to proceed">
                                        <i class="fas fa-lock me-1"></i>Proceed to Buy
                                    </button>
                                @else
                                    <button type="button" class="btn btn-warning mt-3" data-bs-toggle="modal"
                                        data-bs-target="#orderConfirmationModal">
                                        Proceed to Buy
                                    </button>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </section>

    {{-- ── Wishlist ──────────────────────────────────────────────────────── --}}
    @if(auth()->check())
        <section id="wishlist" class="py-3 mb-5">
            <div class="container-fluid w-75">
                <h5 class="font-baloo font-size-20">Wishlist</h5>

                @if($wishlistItems->isEmpty())
                    <div class="text-center py-4">
                        <i class="fas fa-heart fa-2x text-muted mb-2"></i>
                        <p class="text-muted">Your wishlist is empty.</p>
                    </div>
                @else
                    <div class="row">
                        <div class="col-sm-9">
                            @foreach($wishlistItems as $item)
                                @php $p = $item->product; @endphp
                                <div class="row border-top py-3 mt-3">
                                    <div class="col-sm-2">
                                        @php $img = $p->images->where('is_primary', true)->first() ?? $p->images->first(); @endphp
                                        <img src="{{ $img?->url ?? asset('assets/products/1.png') }}" style="height:120px;"
                                            alt="{{ $p->item_name }}" class="img-fluid">
                                    </div>
                                    <div class="col-sm-8">
                                        <h5 class="font-baloo font-size-20">{{ $p->item_name }}</h5>
                                        <small class="text-muted">by {{ $p->item_brand }}</small>
                                        <div class="d-flex gap-3 pt-2">
                                            <button type="button" class="btn btn-link text-danger p-0 remove-wishlist-btn"
                                                data-id="{{ $item->item_id }}"
                                                data-url="{{ route('wishlist.remove', $item->item_id) }}">
                                                Delete
                                            </button>
                                            <button type="button" class="btn btn-link text-primary p-0 move-to-cart-btn"
                                                data-id="{{ $item->item_id }}"
                                                data-url="{{ route('wishlist.move-to-cart', $item->item_id) }}">
                                                Add to Cart
                                            </button>
                                        </div>
                                    </div>
                                    <div class="col-sm-2 text-end">
                                        <div class="font-size-20 text-danger font-baloo">
                                            @if($p->old_price && $p->old_price > $p->item_price)
                                                <div class="text-muted text-decoration-line-through" style="font-size:14px;">
                                                    {{ $p->formatted_old_price }}
                                                </div>
                                            @endif
                                            <div>{{ $p->formatted_price }}</div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>
        </section>
    @endif

    {{-- ── My Orders ─────────────────────────────────────────────────────── --}}
    @auth
        <section id="my-orders" class="py-3 mb-5">
            <div class="container-fluid w-75">
                <h5 class="font-baloo font-size-20">My Orders</h5>
                @if($orders->isEmpty())
                    <div class="text-center py-4">
                        <i class="fas fa-shopping-bag fa-2x text-muted mb-2"></i>
                        <p class="text-muted">No orders yet. Start shopping!</p>
                    </div>
                @else
                    @foreach($orders as $order)
                        <div class="card mb-3">
                            <div class="card-body">
                                <div class="row align-items-center">
                                    <div class="col-md-3">
                                        <h6 class="font-baloo mb-1">Order #{{ $order->order_number }}</h6>
                                        <small class="text-muted">{{ $order->created_at->format('M d, Y H:i') }}</small>
                                    </div>
                                    <div class="col-md-4">
                                        <small>{{ $order->items->map(fn($i) => $i->product->item_name . ' (' . $i->quantity . ')')->join(', ') }}</small>
                                    </div>
                                    <div class="col-md-2 text-center">
                                        <span class="badge bg-{{ $order->status_badge }}">{{ ucfirst($order->status) }}</span>
                                    </div>
                                    <div class="col-md-2 text-center">
                                        <h6 class="text-danger mb-0">{{ $order->formatted_total }}</h6>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                @endif
            </div>
        </section>
    @endauth

    {{-- ── New Arrivals / Fairly Used teaser ───────────────────────────── --}}
    @if($newArrivalProducts->isNotEmpty())
        <section id="new-phones" class="py-3">
            <div class="container">
                <h4 class="font-rubik font-size-20">New Arrivals</h4>
                <hr>
                <div class="owl-carousel owl-theme" id="new-arrivals-carousel">
                    @foreach($newArrivalProducts as $product)
                        @include('partials._product-card', compact('product'))
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- ── Order Confirmation Modal ─────────────────────────────────────── --}}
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
                                        <button type="button" id="confirm-order-btn" class="btn btn-success w-100 mb-2">
                                            <i class="fas fa-check me-1"></i> Confirm Order
                                        </button>
                                        <button type="button" class="btn btn-secondary w-100"
                                            data-bs-dismiss="modal">Cancel</button>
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
        $(document).ready(function () {
            var CSRF = window.App.csrfToken;

            // Owl Carousel
            $('#new-arrivals-carousel').owlCarousel({
                loop: true, nav: false, dots: true,
                responsive: { 0: { items: 1 }, 600: { items: 3 }, 1000: { items: 5 } }
            });

            // Load order modal
            function loadOrderModal() {
                $.get(window.App.cartDataUrl, function (data) {
                    if (!data.success) return;
                    var items = data.cart_items, html = '', total = 0, count = 0, currency = 'XAF';
                    items.forEach(function (i) {
                        var p = i.product || {};
                        var lt = parseFloat(p.item_price || 0) * parseInt(i.quantity);
                        total += lt; count += parseInt(i.quantity); currency = p.currency || 'XAF';
                        var label = currency === 'USD' ? 'USD' : 'FCFA';
                        html += '<div class="d-flex justify-content-between mb-2 pb-2 border-bottom">' +
                            '<div><strong>' + (p.item_name || 'Unknown') + '</strong><br><small>Qty: ' + i.quantity + '</small></div>' +
                            '<div class="text-end"><strong>' + window.formatPrice(lt, currency) + '</strong></div></div>';
                    });
                    var label = currency === 'USD' ? 'USD' : 'FCFA';
                    $('#order-items-summary').html(html || '<p class="text-muted">Cart is empty</p>');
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
                    data: { _token: CSRF },
                    success: function (res) {
                        if (res.success) {
                            bootstrap.Modal.getInstance(document.getElementById('orderConfirmationModal')).hide();
                            window.open(res.whatsapp_url, '_blank');
                            window.location = '/order/confirmed/' + res.order_number;
                        } else {
                            window.showToast(res.error || 'Error processing order.', 'error');
                            btn.prop('disabled', false).html('<i class="fas fa-check me-1"></i> Confirm Order');
                        }
                    }
                });
            });

            // Recalculate total item count — prefer server-supplied value,
            // fall back to summing DOM inputs when no server value is given.
            function syncItemCount(serverTotal) {
                var totalQty = serverTotal !== undefined
                    ? serverTotal
                    : (function () {
                        var t = 0;
                        $('.qty_input').each(function () { t += parseInt($(this).val()) || 0; });
                        return t;
                    }());
                $('#cart-item-count').text(totalQty);
                $('.cart-count').text(totalQty);
            }

            // Cart quantity
            $(document).on('click', '.qty-up, .qty-down', function () {
                var btn = $(this);
                var itemId = btn.data('id');
                var url = btn.data('url');
                var action = btn.hasClass('qty-up') ? 'increase' : 'decrease';

                $.ajax({
                    url: url, method: 'PATCH',
                    data: { action: action, _token: CSRF },
                    success: function (res) {
                        if (res.removed) {
                            $('#cart-item-' + itemId).fadeOut(300, function () { $(this).remove(); syncItemCount(res.cart_total_quantity); });
                            return;
                        }
                        $('.qty_input[data-id="' + itemId + '"]').val(res.quantity);
                        var currency = res.currency || 'XAF';
                        var formatted = window.formatPrice(parseFloat(res.item_total), currency);
                        $('.item-total[data-id="' + itemId + '"]').find('div:last').text(formatted);
                        var totalFormatted = window.formatPrice(parseFloat(res.cart_total), currency);
                        $('#cart-subtotal').text(totalFormatted);
                        syncItemCount(res.cart_total_quantity);
                    }
                });
            });

            // Remove from cart
            $(document).on('click', '.remove-cart-btn', function () {
                var btn = $(this), itemId = btn.data('id'), url = btn.data('url');
                $.ajax({
                    url: url, method: 'DELETE', data: { _token: CSRF },
                    success: function () {
                        $('#cart-item-' + itemId).fadeOut(300, function () { $(this).remove(); });
                        var count = parseInt($('.cart-count').text() || 1) - 1;
                        $('.cart-count').text(Math.max(0, count));
                        window.showToast('Item removed from cart.', 'info');
                    }
                });
            });

            // Save for later
            $(document).on('click', '.save-later-btn', function () {
                var btn = $(this), itemId = btn.data('id'), url = btn.data('url');
                $.post(url, { _token: CSRF }, function () {
                    window.showToast('Saved for later.', 'info');
                    location.reload();
                });
            });

            // Remove from wishlist
            $(document).on('click', '.remove-wishlist-btn', function () {
                var btn = $(this), url = btn.data('url');
                $.ajax({
                    url: url, method: 'DELETE', data: { _token: CSRF },
                    success: function () { btn.closest('.row.border-top').fadeOut(300, function () { $(this).remove(); }); }
                });
            });

            // Move wishlist item to cart
            $(document).on('click', '.move-to-cart-btn', function () {
                var btn = $(this), url = btn.data('url');
                $.post(url, { _token: CSRF }, function () { location.reload(); });
            });

            // Add to cart (product cards)
            $(document).on('click', '.add-to-cart-btn', function () {
                var btn = $(this), itemId = btn.data('item-id');
                btn.prop('disabled', true).text('Adding...');
                $.post(window.App.cartAddUrl, { item_id: itemId, _token: CSRF }, function (res) {
                    if (res.success) {
                        btn.removeClass('btn-warning').addClass('btn-success').text('In Cart').prop('disabled', true);
                        $('.cart-count').text(parseInt($('.cart-count').text() || 0) + 1);
                    } else {
                        btn.prop('disabled', false).text('Add to Cart');
                    }
                });
            });
        });
    </script>
@endpush