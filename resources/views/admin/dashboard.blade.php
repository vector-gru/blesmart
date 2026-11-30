@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="mb-0">Dashboard</h2>
        <small class="text-muted">{{ now()->format('l, d M Y') }}</small>
    </div>

    {{-- Stats row --}}
    <div class="row g-3 mb-4">
        <div class="col-sm-6 col-xl-3">
            <div class="card bg-primary text-white h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <div class="small opacity-75 mb-1">Total Products</div>
                            <h3 class="mb-0">{{ $productCount }}</h3>
                        </div>
                        <i class="fas fa-box fa-2x opacity-50"></i>
                    </div>
                    <a href="{{ route('admin.products.index') }}" class="text-white small">Manage →</a>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="card bg-success text-white h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <div class="small opacity-75 mb-1">Total Users</div>
                            <h3 class="mb-0">{{ $userCount }}</h3>
                        </div>
                        <i class="fas fa-users fa-2x opacity-50"></i>
                    </div>
                    <a href="{{ route('admin.users.index') }}" class="text-white small">Manage →</a>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="card bg-warning text-white h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <div class="small opacity-75 mb-1">Total Orders</div>
                            <h3 class="mb-0">{{ $orderCount }}</h3>
                            @if($pendingCount > 0)
                                <span class="badge bg-danger mt-1">{{ $pendingCount }} pending</span>
                            @endif
                        </div>
                        <i class="fas fa-shopping-cart fa-2x opacity-50"></i>
                    </div>
                    <a href="{{ route('admin.orders.index') }}" class="text-white small">Manage →</a>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="card text-white h-100" style="background:#6f42c1;">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <div class="small opacity-75 mb-1">Revenue (Completed)</div>
                            <h3 class="mb-0" style="font-size:1.3rem;">
                                FCFA {{ number_format($totalRevenue, 0) }}
                            </h3>
                        </div>
                        <i class="fas fa-chart-line fa-2x opacity-50"></i>
                    </div>
                    <span class="text-white small opacity-75">processing + completed orders</span>
                </div>
            </div>
        </div>
    </div>

    {{-- Pending reviews notification ---------------------------------------- --}}
    @if($pendingReviewCount > 0)
        <div class="row g-3 mb-3">
            <div class="col-12">
                <div class="card border-warning border-2">
                    <div class="card-body d-flex align-items-center gap-3 py-3">
                        <div class="rounded-circle d-flex align-items-center justify-content-center flex-shrink-0"
                            style="width:46px;height:46px;background:rgba(255,193,7,.15);">
                            <i class="fas fa-comment-dots fa-lg text-warning"></i>
                        </div>
                        <div class="flex-grow-1">
                            <div class="fw-semibold">
                                {{ $pendingReviewCount }} customer {{ Str::plural('review', $pendingReviewCount) }} waiting for
                                your approval
                            </div>
                            <div class="text-muted small">
                                Reviews are hidden from other customers until you approve them.
                            </div>
                        </div>
                        <a href="{{ route('admin.reviews.index') }}" class="btn btn-warning btn-sm flex-shrink-0">
                            <i class="fas fa-check-circle me-1"></i> Review Now
                        </a>
                    </div>
                </div>
            </div>
        </div>
    @endif

    <div class="row g-3">

        {{-- Recent Orders --}}
        <div class="col-lg-6">
            <div class="card h-100">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h6 class="mb-0">Recent Orders</h6>
                    <a href="{{ route('admin.orders.index') }}" class="btn btn-sm btn-outline-secondary">View all</a>
                </div>
                <div class="card-body p-0">
                    @forelse($recentOrders as $order)
                        <div class="d-flex justify-content-between align-items-center px-3 py-2 border-bottom">
                            <div>
                                <div class="fw-semibold" style="font-size:13px;">#{{ $order->order_number }}</div>
                                <small class="text-muted">{{ $order->user?->username ?? '(deleted)' }} ·
                                    {{ $order->created_at->diffForHumans() }}</small>
                            </div>
                            <div class="text-end">
                                <div class="text-danger fw-bold" style="font-size:13px;">{{ $order->formatted_total }}</div>
                                <span class="badge bg-{{ $order->status_badge }}">{{ ucfirst($order->status) }}</span>
                            </div>
                        </div>
                    @empty
                        <p class="text-muted text-center py-4">No orders yet.</p>
                    @endforelse
                </div>
            </div>
        </div>

        {{-- Low Stock Alert --}}
        <div class="col-lg-6">
            <div class="card h-100">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h6 class="mb-0">
                        <i class="fas fa-exclamation-triangle text-warning me-1"></i>
                        Low Stock (≤ 5 units)
                    </h6>
                    <a href="{{ route('admin.products.index') }}" class="btn btn-sm btn-outline-secondary">View all</a>
                </div>
                <div class="card-body p-0">
                    @forelse($lowStockProducts as $product)
                        @php $img = $product->images->where('is_primary', true)->first() ?? $product->images->first(); @endphp
                        <div class="d-flex align-items-center px-3 py-2 border-bottom">
                            <img src="{{ $img?->url ?? asset('assets/products/1.png') }}" class="rounded me-2"
                                style="width:40px;height:40px;object-fit:cover;" alt="{{ $product->item_name }}">
                            <div class="flex-grow-1 overflow-hidden">
                                <div class="text-truncate fw-semibold" style="font-size:13px;">{{ $product->item_name }}</div>
                                <small class="text-muted">{{ $product->formatted_price }}</small>
                            </div>
                            <span
                                class="badge {{ $product->stock_quantity === 0 ? 'bg-danger' : 'bg-warning text-dark' }} ms-2">
                                {{ $product->stock_quantity }} left
                            </span>
                        </div>
                    @empty
                        <p class="text-success text-center py-4">
                            <i class="fas fa-check-circle me-1"></i> All products are well-stocked.
                        </p>
                    @endforelse
                </div>
            </div>
        </div>

        {{-- Recent Products --}}
        <div class="col-lg-6">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h6 class="mb-0">Recently Added Products</h6>
                    <a href="{{ route('admin.products.index') }}" class="btn btn-sm btn-outline-secondary">View all</a>
                </div>
                <div class="card-body p-0">
                    @forelse($recentProducts as $product)
                        @php $img = $product->images->where('is_primary', true)->first() ?? $product->images->first(); @endphp
                        <div class="d-flex align-items-center px-3 py-2 border-bottom">
                            <img src="{{ $img?->url ?? asset('assets/products/1.png') }}" class="rounded me-2"
                                style="width:40px;height:40px;object-fit:cover;" alt="{{ $product->item_name }}">
                            <div class="flex-grow-1 overflow-hidden">
                                <div class="text-truncate fw-semibold" style="font-size:13px;">{{ $product->item_name }}</div>
                                <small class="text-muted">{{ $product->formatted_price }}</small>
                            </div>
                            <a href="{{ route('admin.products.edit', $product) }}" class="btn btn-sm btn-outline-primary ms-2">
                                <i class="fas fa-edit"></i>
                            </a>
                        </div>
                    @empty
                        <p class="text-muted text-center py-4">No products added yet.</p>
                    @endforelse
                </div>
            </div>
        </div>

    </div>
@endsection