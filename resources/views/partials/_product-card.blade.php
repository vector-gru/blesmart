{{--
Reusable product card for carousel/grid sections.
Required: $product (Product model)
Injected by ViewComposer: $cartItemIds, $wishlistItemIds
--}}
<div class="item py-2">
    <div class="product font-rale">

        {{-- Image --}}
        <div class="position-relative">
            <a href="{{ route('product.show', $product->item_id) }}">
                <div class="product-img-wrap">
                    @if($product->primaryImagePath)
                        <img src="{{ $product->images->where('is_primary', true)->first()?->url ?? asset('assets/products/1.png') }}"
                            alt="{{ $product->item_name }}" loading="lazy">
                    @else
                        <img src="{{ asset('assets/products/1.png') }}" alt="{{ $product->item_name }}" loading="lazy">
                    @endif
                </div>
            </a>
        </div>

        {{-- Badge row: OOS left, Custom Cleared right, sits between image and name --}}
        @if(!$product->is_in_stock || $product->is_custom_cleared)
            <div class="product-badge-row">
                @if(!$product->is_in_stock)
                    <span class="oos-badge">Out of Stock</span>
                @else
                    <span></span>
                @endif
                @if($product->is_custom_cleared)
                    <span class="custom-cleared-badge" title="Official customs clearance confirmed">
                        <i class="fas fa-stamp me-1"></i>Custom Cleared
                    </span>
                @else
                    <span></span>
                @endif
            </div>
        @endif

        {{-- Card body --}}
        <div class="text-center mt-2 px-1">
            <h6 class="product-name" title="{{ $product->item_name }}">
                {{ $product->item_name }}
            </h6>
            <div class="rating text-warning font-size-12">
                @include('partials._star-rating', [
                    'rating' => $product->rating_average,
                    'count' => $product->rating_count,
                    'compact' => true,
                ])
            </div>

            {{-- Pricing --}}
            <div class="price py-1">
                @if($product->old_price && $product->old_price > $product->item_price)
                    <div class="text-muted text-decoration-line-through" style="font-size:11px;">
                        <span class="price-val" data-amount="{{ (float) $product->old_price }}"
                            data-currency="{{ $product->currency }}">{{ $product->formatted_old_price }}</span>
                    </div>
                @endif
                <span class="text-danger fw-bold price-val" data-amount="{{ (float) $product->item_price }}"
                    data-currency="{{ $product->currency }}">{{ $product->formatted_price }}</span>
                @if($product->savings_amount > 0)
                    <div class="mt-1">
                        <span class="badge bg-success savings-badge" data-bs-toggle="tooltip"
                            title="Save {{ $product->formatted_savings }}">
                            {{ $product->savings_percentage }}% off
                        </span>
                    </div>
                @endif
            </div>

            {{-- Social proof --}}
            @if($product->total_sold > 0)
                <div class="mb-1">
                    <small class="text-muted" style="font-size:11px;">
                        <i class="fas fa-shopping-bag me-1"></i>{{ number_format($product->total_sold) }} sold
                    </small>
                </div>
            @endif

            {{-- Cart button --}}
            @guest
                <a href="{{ route('login') }}" class="btn btn-warning btn-sm mt-1" style="font-size:12px;">
                    Add to Cart
                </a>
            @else
                @if(!$product->is_in_stock)
                    <button disabled class="btn btn-secondary btn-sm mt-1" style="font-size:12px;">
                        Out of Stock
                    </button>
                @elseif(in_array($product->item_id, $cartItemIds))
                    <button disabled class="btn btn-success btn-sm mt-1" style="font-size:12px;">
                        <i class="fas fa-check"></i> In Cart
                    </button>
                @else
                    <button type="button" class="btn btn-warning btn-sm mt-1 add-to-cart-btn" style="font-size:12px;"
                        data-item-id="{{ $product->item_id }}" data-url="{{ route('cart.add') }}">
                        Add to Cart
                    </button>
                @endif
            @endguest
        </div>

    </div>
</div>