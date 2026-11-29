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
                                    $items = $order->items->map(fn($i) => ($i->product?->item_name ?? '(deleted)') . ' (Qty: ' . $i->quantity . ')')->join(', ');
                                    $msg = "Order #{$order->order_number}\nCustomer: " . ($order->user?->username ?? '(deleted)') . "\nPhone: " . ($order->user?->phone_number ?? '') . "\nItems: {$items}\nTotal: {$order->formatted_total}";
                                @endphp
                                <a href="https://wa.me/{{ $whatsappNumber }}?text={{ urlencode($msg) }}"
                                    class="btn btn-sm btn-success" target="_blank">
                                    <i class="fab fa-whatsapp"></i>
                                </a>
                                @php
                                    $orderItemsJson = $order->items->map(function ($i) use ($order) {
                                        return [
                                            'name' => $i->product?->item_name ?? '(deleted)',
                                            'qty' => $i->quantity,
                                            'price' => number_format($i->price, 2),
                                            'total' => number_format($i->price * $i->quantity, 2),
                                            'currency' => $order->currency,
                                        ];
                                    });
                                @endphp
                                <button type="button" class="btn btn-sm btn-info view-order-btn ms-1"
                                    data-order-number="{{ $order->order_number }}"
                                    data-customer="{{ $order->user?->username ?? '(deleted)' }}"
                                    data-email="{{ $order->user?->email ?? '' }}"
                                    data-phone="{{ $order->user?->phone_number ?? '' }}"
                                    data-total="{{ $order->formatted_total }}" data-status="{{ ucfirst($order->status) }}"
                                    data-date="{{ $order->created_at->format('d M Y, H:i') }}"
                                    data-items="{{ htmlspecialchars(json_encode($orderItemsJson), ENT_QUOTES) }}">
                                    <i class="fas fa-eye"></i>
                                </button>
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

    {{-- Order Detail Modal --}}
    <div class="modal fade" id="orderDetailModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Order <span id="od-number"></span></h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <h6>Customer</h6>
                            <p class="mb-0" id="od-customer"></p>
                        </div>
                        <div class="col-md-6 text-md-end">
                            <h6>Order Info</h6>
                            <p class="mb-0"><small id="od-date" class="text-muted"></small></p>
                            <span id="od-status" class="badge mt-1"></span>
                        </div>
                    </div>
                    <table class="table table-sm">
                        <thead>
                            <tr>
                                <th>Item</th>
                                <th class="text-center">Qty</th>
                                <th class="text-end">Unit</th>
                                <th class="text-end">Total</th>
                            </tr>
                        </thead>
                        <tbody id="od-items"></tbody>
                        <tfoot>
                            <tr class="fw-bold">
                                <td colspan="3" class="text-end">Grand Total</td>
                                <td class="text-end text-danger" id="od-total"></td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>

@endsection

@push('scripts')
    <script>
        document.querySelectorAll('.view-order-btn').forEach(function (btn) {
            btn.addEventListener('click', function () {
                var d = this.dataset;
                document.getElementById('od-number').textContent = '#' + d.orderNumber;
                document.getElementById('od-customer').innerHTML =
                    '<strong>' + d.customer + '</strong><br><small>' + d.email + '</small><br><small>' + d.phone + '</small>';
                document.getElementById('od-date').textContent = d.date;
                document.getElementById('od-total').textContent = d.total;

                var statusEl = document.getElementById('od-status');
                statusEl.textContent = d.status;
                statusEl.className = 'badge mt-1 bg-' + { Pending: 'warning', Processing: 'info', Completed: 'success', Cancelled: 'danger' }[d.status] || 'secondary';

                var items = JSON.parse(d.items);
                var rows = items.map(function (i) {
                    return '<tr><td>' + i.name + '</td><td class="text-center">' + i.qty + '</td><td class="text-end">' + i.currency + ' ' + i.price + '</td><td class="text-end text-danger fw-semibold">' + i.currency + ' ' + i.total + '</td></tr>';
                }).join('');
                document.getElementById('od-items').innerHTML = rows;

                new bootstrap.Modal(document.getElementById('orderDetailModal')).show();
            });
        });
    </script>
@endpush