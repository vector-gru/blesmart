@extends('layouts.admin')

@section('title', 'Manage Orders')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2>Manage Orders</h2>
    </div>

    {{-- Search & Filter --}}
    <form method="GET" action="{{ route('admin.orders.index') }}" class="row g-2 mb-3">
        <div class="col-md-5">
            <div class="input-group">
                <span class="input-group-text"><i class="fas fa-search"></i></span>
                <input type="search" name="q" class="form-control" placeholder="Order number or customer username…"
                    value="{{ request('q') }}">
            </div>
        </div>
        <div class="col-md-3">
            <select name="status" class="form-select">
                <option value="">All Statuses</option>
                @foreach(['pending', 'processing', 'completed', 'cancelled'] as $status)
                    <option value="{{ $status }}" {{ request('status') === $status ? 'selected' : '' }}>
                        {{ ucfirst($status) }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="col-md-4 d-flex gap-2">
            <button type="submit" class="btn btn-outline-primary flex-fill">Filter</button>
            @if(request()->hasAny(['q', 'status']))
                <a href="{{ route('admin.orders.index') }}" class="btn btn-outline-secondary">Clear</a>
            @endif
        </div>
    </form>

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