@extends('layouts.app')

@section('title', 'My Orders — Blesmart')

@section('content')
    <div class="container py-4" style="max-width:860px;">

        <div class="d-flex justify-content-between align-items-center mb-4">
            <h4 class="font-baloo mb-0"><i class="fas fa-box me-2 color-second"></i>My Orders</h4>
            <a href="{{ route('shop.index') }}" class="btn btn-outline-primary btn-sm">
                <i class="fas fa-shopping-bag me-1"></i>Continue Shopping
            </a>
        </div>

        @if($orders->isEmpty())
            <div class="text-center py-5">
                <i class="fas fa-shopping-bag fa-3x text-muted mb-3 d-block"></i>
                <h5 class="text-muted">No orders yet</h5>
                <p class="text-muted">Start shopping and your orders will appear here.</p>
                <a href="{{ route('shop.index') }}" class="btn btn-primary mt-2">Shop Now</a>
            </div>
        @else
            @foreach($orders as $order)
                <div class="card mb-3 shadow-sm">
                    <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2 py-2">
                        <div>
                            <strong>#{{ $order->order_number }}</strong>
                            <span class="text-muted small ms-2">{{ $order->created_at->format('d M Y, H:i') }}</span>
                        </div>
                        <div class="d-flex align-items-center gap-2">
                            <span class="badge bg-{{ $order->status_badge }} text-capitalize">
                                {{ $order->status }}
                            </span>
                            <strong class="text-danger">
                                <span class="price-val" data-amount="{{ (float) $order->total_amount }}"
                                    data-currency="{{ $order->currency }}">{{ $order->formatted_total }}</span>
                            </strong>
                        </div>
                    </div>

                    <div class="card-body p-0">
                        @foreach($order->items as $item)
                            @php $img = $item->product?->images->where('is_primary', true)->first()
                            ?? $item->product?->images->first(); @endphp
                            <div class="d-flex align-items-center px-3 py-2 border-bottom gap-3">
                                <img src="{{ $img?->url ?? asset('assets/products/1.png') }}"
                                    style="width:52px;height:52px;object-fit:contain;border-radius:4px;"
                                    alt="{{ $item->product?->item_name ?? 'Product' }}">
                                <div class="flex-grow-1">
                                    <div class="fw-semibold" style="font-size:14px;">
                                        {{ $item->product?->item_name ?? '(item no longer available)' }}
                                    </div>
                                    <small class="text-muted">
                                        <span class="price-val" data-amount="{{ (float) $item->price }}"
                                            data-currency="{{ $order->currency }}">{{ \App\Services\PriceFormatter::format((float) $item->price, $order->currency) }}</span>
                                        × {{ $item->quantity }}
                                    </small>
                                </div>
                                <div class="text-end text-danger fw-bold" style="font-size:14px; white-space:nowrap;">
                                    <span class="price-val" data-amount="{{ (float) ($item->price * $item->quantity) }}"
                                        data-currency="{{ $order->currency }}">{{ \App\Services\PriceFormatter::format((float) ($item->price * $item->quantity), $order->currency) }}</span>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <div class="card-footer d-flex justify-content-between align-items-center py-2 bg-white">
                        <small class="text-muted">{{ $order->items->count() }}
                            {{ Str::plural('item', $order->items->count()) }}</small>
                        @php
                            $phone = ltrim(env('SHOP_WHATSAPP_NUMBER', '+237678509520'), '+');
                            $items = $order->items->map(fn($i) => '- ' . ($i->product?->item_name ?? 'Item') . ' (Qty: ' . $i->quantity . ')')->join(', ');
                            $message = "Order enquiry: #{$order->order_number} — {$items} — Total: {$order->formatted_total}";
                        @endphp
                        <a href="https://wa.me/{{ $phone }}?text={{ urlencode($message) }}" target="_blank" rel="noopener"
                            class="btn btn-sm btn-outline-success">
                            <i class="fab fa-whatsapp me-1"></i>Contact about this order
                        </a>
                    </div>
                </div>
            @endforeach

            @if($orders->hasPages())
                <div class="d-flex justify-content-center mt-3">
                    {{ $orders->links() }}
                </div>
            @endif
        @endif

    </div>
@endsection