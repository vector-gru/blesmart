@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="mb-0">Dashboard</h2>
</div>

{{-- Stats --}}
<div class="row mb-4">
    <div class="col-md-4">
        <div class="card bg-primary text-white">
            <div class="card-body">
                <h5 class="card-title">Total Products</h5>
                <h2 class="card-text">{{ $productCount }}</h2>
                <a href="{{ route('admin.products.index') }}" class="text-white">
                    Manage Products <i class="fas fa-arrow-right"></i>
                </a>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card bg-success text-white">
            <div class="card-body">
                <h5 class="card-title">Total Users</h5>
                <h2 class="card-text">{{ $userCount }}</h2>
                <a href="{{ route('admin.users.index') }}" class="text-white">
                    Manage Users <i class="fas fa-arrow-right"></i>
                </a>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card bg-warning text-white">
            <div class="card-body">
                <h5 class="card-title">Total Orders</h5>
                <h2 class="card-text">{{ $orderCount }}</h2>
                <a href="{{ route('admin.orders.index') }}" class="text-white">
                    Manage Orders <i class="fas fa-arrow-right"></i>
                </a>
            </div>
        </div>
    </div>
</div>

{{-- Recent activity --}}
<div class="row">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header"><h5 class="card-title mb-0">Recent Orders</h5></div>
            <div class="card-body">
                @forelse($recentOrders as $order)
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <div>
                            <h6 class="mb-0">Order #{{ $order->order_number }}</h6>
                            <small class="text-muted">By {{ $order->user->username }}</small>
                        </div>
                        <span class="badge bg-{{ $order->status_badge }}">{{ ucfirst($order->status) }}</span>
                    </div>
                @empty
                    <p class="text-muted">No recent orders.</p>
                @endforelse
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card">
            <div class="card-header"><h5 class="card-title mb-0">Recent Products</h5></div>
            <div class="card-body">
                @forelse($recentProducts as $product)
                    @php $img = $product->images->where('is_primary', true)->first() ?? $product->images->first(); @endphp
                    <div class="d-flex align-items-center mb-3">
                        <img src="{{ $img?->url ?? asset('assets/products/1.png') }}"
                             class="rounded me-3" style="width:50px;height:50px;object-fit:cover;" alt="{{ $product->item_name }}">
                        <div>
                            <h6 class="mb-0">{{ $product->item_name }}</h6>
                            <small class="text-muted">{{ $product->formatted_price }}</small>
                        </div>
                    </div>
                @empty
                    <p class="text-muted">No products added yet.</p>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection
