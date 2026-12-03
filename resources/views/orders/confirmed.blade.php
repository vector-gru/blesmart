@extends('layouts.app')

@section('title', 'Order Confirmed — Blesmart')

@section('content')
    <div class="container py-5" style="max-width:680px;">

        {{-- Success icon --}}
        <div class="text-center mb-4">
            <div class="order-confirmed-icon">
                <i class="fas fa-check"></i>
            </div>
            <h2 class="font-baloo" style="color:#003859;">Order Placed!</h2>
            <p class="text-muted">
                Your order <strong>#{{ $order->order_number }}</strong> has been received.
                Complete it by sending the details to us on WhatsApp — we'll confirm delivery from there.
            </p>
        </div>

        {{-- Order summary card --}}
        <div class="card shadow-sm mb-4">
            <div class="card-header d-flex justify-content-between align-items-center">
                <strong>Order Summary</strong>
                <span class="badge bg-{{ $order->status_badge }} text-capitalize">{{ $order->status }}</span>
            </div>
            <div class="card-body p-0">
                <table class="table mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Item</th>
                            <th class="text-center">Qty</th>
                            <th class="text-end">Price</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($order->items as $item)
                            <tr>
                                <td>{{ $item->product?->item_name ?? '(item)' }}</td>
                                <td class="text-center">{{ $item->quantity }}</td>
                                <td class="text-end text-danger fw-bold">
                                    <span class="price-val" data-amount="{{ (float) ($item->price * $item->quantity) }}"
                                        data-currency="{{ $order->currency }}">{{ \App\Services\PriceFormatter::format((float) ($item->price * $item->quantity), $order->currency) }}</span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                    <tfoot class="table-light">
                        <tr>
                            <td colspan="2" class="text-end fw-bold">Total</td>
                            <td class="text-end text-danger fw-bold">
                                <span class="price-val" data-amount="{{ (float) $order->total_amount }}"
                                    data-currency="{{ $order->currency }}">{{ $order->formatted_total }}</span>
                            </td>
                        </tr>
                        <tr>
                            <td colspan="2" class="text-end text-success small">Delivery (Bafoussam)</td>
                            <td class="text-end text-success small fw-bold">FREE</td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>

        {{-- WhatsApp CTA --}}
        <div class="card border-success mb-4">
            <div class="card-body text-center py-4">
                <i class="fab fa-whatsapp text-success" style="font-size:2.5rem;"></i>
                <h5 class="mt-2 mb-1">Confirm via WhatsApp</h5>
                <p class="text-muted mb-3" style="font-size:14px;">
                    Tap the button below to send your order details directly to us on WhatsApp.
                    We'll confirm and arrange delivery.
                </p>
                @php
                    $phone = ltrim(env('SHOP_WHATSAPP_NUMBER', '+237678509520'), '+');
                    $items = $order->items->map(fn($i) => '- ' . ($i->product?->item_name ?? 'Item') . ' (Qty: ' . $i->quantity . ') — ' . \App\Services\PriceFormatter::format((float) ($i->price * $i->quantity), $order->currency))->join("\n");
                    $message = "New Order #{$order->order_number}\n\nCustomer: " . auth()->user()->username . "\nPhone: " . auth()->user()->phone_number . "\n\nItems:\n{$items}\n\nTotal: {$order->formatted_total}";
                @endphp
                <a href="https://wa.me/{{ $phone }}?text={{ urlencode($message) }}" target="_blank" rel="noopener"
                    class="btn btn-success btn-lg px-5">
                    <i class="fab fa-whatsapp me-2"></i> Send Order on WhatsApp
                </a>
            </div>
        </div>

        {{-- Navigation --}}
        <div class="d-flex justify-content-between">
            <a href="{{ route('home') }}" class="btn btn-outline-secondary">
                <i class="fas fa-home me-1"></i> Continue Shopping
            </a>
            <a href="{{ route('cart.index') }}" class="btn btn-outline-primary">
                <i class="fas fa-list me-1"></i> My Orders
            </a>
        </div>

    </div>
@endsection