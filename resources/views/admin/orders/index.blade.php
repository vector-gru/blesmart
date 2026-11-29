@extends('layouts.admin')

@section('title', 'Manage Orders')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Manage Orders</h2>
    </div>

    <div class="card">
        <div class="card-body table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Order ID</th>
                        <th>Customer</th>
                        <th>Items</th>
                        <th>Total</th>
                        <th>Status</th>
                        <th>Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($orders as $i => $order)
                        <tr>
                            <td>{{ $i + 1 }}</td>
                            <td><strong>#{{ $order->order_number }}</strong></td>
                            <td>
                                <div>{{ $order->user->username }}</div>
                                <small class="text-muted">{{ $order->user->email }}</small><br>
                                <small class="text-muted">{{ $order->user->phone_number }}</small>
                            </td>
                            <td>
                                <small>
                                    {{ $order->items->map(fn($i) => $i->product->item_name . ' (' . $i->quantity . ')')->join(', ') }}
                                </small>
                            </td>
                            <td>{{ $order->formatted_total }}</td>
                            <td>
                                <form method="POST" action="{{ route('admin.orders.update-status', $order) }}">
                                    @csrf @method('PATCH')
                                    <select name="status" class="form-select form-select-sm" onchange="this.form.submit()">
                                        @foreach(['pending', 'processing', 'completed', 'cancelled'] as $status)
                                            <option value="{{ $status }}" {{ $order->status === $status ? 'selected' : '' }}>
                                                {{ ucfirst($status) }}
                                            </option>
                                        @endforeach
                                    </select>
                                </form>
                            </td>
                            <td>{{ $order->created_at->format('M d, Y H:i') }}</td>
                            <td>
                                @php
                                    $items = $order->items->map(fn($i) => $i->product->item_name . ' (Qty: ' . $i->quantity . ')')->join(', ');
                                    $msg = "Order #{$order->order_number}\nCustomer: {$order->user->username}\nPhone: {$order->user->phone_number}\nItems: {$items}\nTotal: {$order->formatted_total}";
                                @endphp
                                <a href="https://wa.me/{{ $whatsappNumber }}?text={{ urlencode($msg) }}"
                                    class="btn btn-sm btn-success" target="_blank">
                                    <i class="fab fa-whatsapp"></i>
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center text-muted">No orders yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @if($orders->hasPages())
        <div class="d-flex justify-content-center mt-3">
            {{ $orders->links() }}
        </div>
    @endif
@endsection