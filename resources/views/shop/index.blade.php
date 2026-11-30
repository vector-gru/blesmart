@extends('layouts.app')

@section(
    'title',
    request('q')
    ? 'Search: "' . request('q') . '" — Blesmart'
    : (isset($activeCat) && $activeCat ? $activeCat->name . ' — Blesmart' : 'Shop All — Blesmart')
)

@section('content')
    <div class="container py-4">

        {{-- Page heading --}}
        <div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
            <div>
                @if(request('q'))
                    <h4 class="mb-0">
                        Results for "<strong>{{ request('q') }}</strong>"
                        <a href="{{ route('shop.index') }}" class="btn btn-sm btn-outline-secondary ms-2">
                            <i class="fas fa-times me-1"></i>Clear
                        </a>
                    </h4>
                @elseif(isset($activeCat) && $activeCat)
                    <h4 class="mb-0">{{ $activeCat->name }}</h4>
                @else
                    <h4 class="mb-0">All Products</h4>
                @endif
                <small class="text-muted">{{ $products->total() }} {{ Str::plural('product', $products->total()) }} found</small>
            </div>

            {{-- Sort --}}
            <form method="GET" action="{{ route('shop.index') }}" id="sort-form">
                @foreach(request()->except('sort', 'page') as $key => $val)
                    <input type="hidden" name="{{ $key }}" value="{{ $val }}">
                @endforeach
                <select name="sort" class="form-select form-select-sm"
                    onchange="document.getElementById('sort-form').submit()" style="width:auto;">
                    <option value="newest" {{ request('sort', 'newest') === 'newest' ? 'selected' : '' }}>Newest First</option>
                    <option value="price_asc" {{ request('sort') === 'price_asc' ? 'selected' : '' }}>Price: Low → High
                    </option>
                    <option value="price_desc" {{ request('sort') === 'price_desc' ? 'selected' : '' }}>Price: High → Low
                    </option>
                </select>
            </form>
        </div>

        {{-- Product category filter pills (DB-backed) --}}
        <div class="d-flex flex-wrap gap-2 mb-3">
            <a href="{{ route('shop.index', request()->except('cat', 'page')) }}"
                class="btn btn-sm {{ !request('cat') ? 'btn-primary' : 'btn-outline-secondary' }}">
                All
            </a>
            @foreach($categories as $cat)
                <a href="{{ route('shop.index', array_merge(request()->except('cat', 'page'), ['cat' => $cat->slug])) }}"
                    class="btn btn-sm {{ request('cat') === $cat->slug ? 'btn-primary' : 'btn-outline-secondary' }}">
                    {{ $cat->name }}
                </a>
            @endforeach
        </div>

        {{-- Promotional tag filter (optional sub-filter) --}}
        <div class="d-flex flex-wrap gap-2 mb-4 align-items-center">
            <small class="text-muted me-1">Promotions:</small>
            @foreach(['top_sale' => 'Top Sale', 'special_price' => 'Special Price', 'new_arrival' => 'New Arrivals', 'fairly_used' => 'Fairly Used'] as $key => $label)
                <a href="{{ route('shop.index', array_merge(request()->except('tag', 'page'), request('tag') === $key ? [] : ['tag' => $key])) }}"
                    class="btn btn-sm {{ request('tag') === $key ? 'btn-warning' : 'btn-outline-secondary' }}"
                    style="font-size:11px;">
                    {{ $label }}
                </a>
            @endforeach
            @if(request('tag'))
                <a href="{{ route('shop.index', request()->except('tag', 'page')) }}" class="btn btn-sm btn-link p-0 text-muted"
                    style="font-size:11px;">
                    Clear
                </a>
            @endif
        </div>

        {{-- Brand filter --}}
        @if($brands->isNotEmpty())
            <form method="GET" action="{{ route('shop.index') }}" id="brand-form" class="mb-4">
                @foreach(request()->except('brand', 'page') as $key => $val)
                    <input type="hidden" name="{{ $key }}" value="{{ $val }}">
                @endforeach
                <select name="brand" class="form-select form-select-sm d-inline-block w-auto"
                    onchange="document.getElementById('brand-form').submit()">
                    <option value="">All Brands</option>
                    @foreach($brands as $brand)
                        <option value="{{ $brand }}" {{ request('brand') === $brand ? 'selected' : '' }}>
                            {{ $brand }}
                        </option>
                    @endforeach
                </select>
                @if(request('brand'))
                    <a href="{{ route('shop.index', request()->except('brand', 'page')) }}"
                        class="btn btn-sm btn-outline-danger ms-1">
                        <i class="fas fa-times me-1"></i>{{ request('brand') }}
                    </a>
                @endif
            </form>
        @endif

        {{-- Product grid --}}
        @if($products->isEmpty())
            <div class="text-center py-5">
                <i class="fas fa-search fa-3x text-muted mb-3 d-block"></i>
                <h5 class="text-muted">No products found</h5>
                <p class="text-muted small">Try a different search term or browse all categories.</p>
                <a href="{{ route('shop.index') }}" class="btn btn-primary mt-2">Browse All Products</a>
            </div>
        @else
            <div class="row g-3">
                @foreach($products as $product)
                    <div class="col-6 col-md-4 col-lg-3">
                        @include('partials._product-card', compact('product'))
                    </div>
                @endforeach
            </div>

            @if($products->hasPages())
                <div class="d-flex justify-content-center mt-4">
                    {{ $products->links() }}
                </div>
            @endif
        @endif

    </div>
@endsection

@push('scripts')
    <script>
        $(document).on('click', '.add-to-cart-btn', function () {
            var btn = $(this), itemId = btn.data('item-id');
            btn.prop('disabled', true).text('Adding...');
            $.ajax({
                url: window.App.cartAddUrl, method: 'POST',
                data: { item_id: itemId, _token: window.App.csrfToken },
                success: function (res) {
                    if (res.success) {
                        btn.removeClass('btn-warning').addClass('btn-success')
                            .html('<i class="fas fa-check"></i> In Cart').prop('disabled', true);
                        $('.cart-count').text(parseInt($('.cart-count').text() || 0) + 1);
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
    </script>
@endpush