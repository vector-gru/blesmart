{{--
    Reusable product card.
    Props: $product (Product model)
    Uses $cartItemIds / $wishlistItemIds from view composer.
--}}
<div class="item py-2">
    <div class="product font-rale">
        <a href="{{ route('product.show', $product->item_id) }}">
            @if($product->primaryImagePath)
                <img src="{{ $product->images->where('is_primary', true)->first()->url ?? asset('assets/products/1.png') }}"
                     alt="{{ $product->item_name }}" class="img-fluid">
            @else
                <img src="{{ asset('assets/products/1.png') }}"
                     alt="{{ $product->item_name }}" class="img-fluid">
            @endif
        </a>
        <div class="text-center">
            <h6>{{ $product->item_name }}</h6>
            <div class="rating text-warning font-size-12">
                <i class="fas fa-star"></i><i class="fas fa-star"></i>
                <i class="fas fa-star"></i><i class="fas fa-star"></i>
                <i class="far fa-star"></i>
            </div>
            <div class="price py-2">
                @if($product->old_price && $product->old_price > $product->item_price)
                    <span class="text-muted text-decoration-line-through">
                        {{ $product->formatted_old_price }}
                    </span><br>
                @endif
                <span class="text-danger fw-bold">{{ $product->formatted_price }}</span>
                @if($product->savings_amount > 0)
                    <br>
                    <small class="text-success">
                        Save {{ $product->formatted_price }} ({{ $product->savings_percentage }}% off)
                    </small>
                @endif
            </div>

            @guest
                <a href="{{ route('login') }}" class="btn btn-warning font-size-12">Add to Cart</a>
            @else
                @if(in_array($product->item_id, $cartItemIds))
                    <button type="button" disabled class="btn btn-success font-size-12">
                        <i class="fas fa-check"></i> In Cart
                    </button>
                @else
                    <button type="button"
                            class="btn btn-warning font-size-12 add-to-cart-btn"
                            data-item-id="{{ $product->item_id }}"
                            data-url="{{ route('cart.add') }}">
                        Add to Cart
                    </button>
                @endif
            @endguest
        </div>
    </div>
</div>
