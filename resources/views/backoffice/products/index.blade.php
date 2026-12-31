@extends('layouts.backoffice')
@section('title', 'Products & Stock')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2 class="mb-0">Products & Stock</h2>
    @if(auth()->user()->is_admin)
        <a href="{{ route('backoffice.products.create') }}" class="btn btn-primary">
            <i class="fas fa-plus me-1"></i> Add Product
        </a>
    @endif
</div>

{{-- Search & Filter --}}
<form method="GET" action="{{ route('backoffice.products.index') }}" class="row g-2 mb-3">
    <div class="col-md-5">
        <div class="input-group">
            <span class="input-group-text"><i class="fas fa-search"></i></span>
            <input type="search" name="q" class="form-control" placeholder="Search by name or category…"
                   value="{{ request('q') }}">
        </div>
    </div>
    <div class="col-md-4">
        <select name="status" class="form-select">
            <option value="">All Status</option>
            <option value="in_stock"     {{ request('status') === 'in_stock'     ? 'selected' : '' }}>In Stock</option>
            <option value="low_stock"    {{ request('status') === 'low_stock'    ? 'selected' : '' }}>Low Stock</option>
            <option value="out_of_stock" {{ request('status') === 'out_of_stock' ? 'selected' : '' }}>Out of Stock</option>
        </select>
    </div>
    <div class="col-md-3 d-flex gap-2">
        <button type="submit" class="btn btn-outline-primary flex-fill">Filter</button>
        @if(request()->hasAny(['q', 'status']))
            <a href="{{ route('backoffice.products.index') }}" class="btn btn-outline-secondary">Clear</a>
        @endif
    </div>
</form>

{{-- Stock legend --}}
<div class="mb-3 d-flex gap-3 small text-muted">
    <span><span class="badge bg-success">●</span> In Stock</span>
    <span><span class="badge bg-warning text-dark">●</span> Low Stock</span>
    <span><span class="badge bg-danger">●</span> Out of Stock</span>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body table-responsive p-0">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th style="width:60px">Image</th>
                    <th>Name</th>
                    <th>Category</th>
                    <th>Buying Price</th>
                    <th>Selling Price</th>
                    <th>Margin</th>
                    <th>Qty</th>
                    <th>Status</th>
                    @if(auth()->user()->is_admin)
                    <th>Actions</th>
                    @endif
                </tr>
            </thead>
            <tbody>
                @forelse($products as $product)
                    <tr class="{{ $product->stock_status === 'out_of_stock' ? 'table-danger' : ($product->stock_status === 'low_stock' ? 'table-warning' : '') }}">
                        <td>
                            @if($product->image_path)
                                <img src="{{ Storage::url($product->image_path) }}"
                                     alt="{{ $product->name }}"
                                     class="biz-product-thumb">
                            @else
                                <div class="biz-product-thumb-placeholder">
                                    <i class="fas fa-box text-muted"></i>
                                </div>
                            @endif
                        </td>
                        <td class="fw-semibold">{{ $product->name }}</td>
                        <td><span class="badge bg-secondary-subtle text-secondary">{{ $product->category ?? '—' }}</span></td>
                        <td class="text-muted small">{{ \App\Services\BizFormatter::money($product->buying_price) }}</td>
                        <td class="fw-semibold">{{ \App\Services\BizFormatter::money($product->selling_price) }}</td>
                        <td><span class="text-success small fw-semibold">{{ $product->margin_percent }}%</span></td>
                        <td class="fw-bold">{{ $product->quantity }}</td>
                        <td>
                            <span class="badge bg-{{ $product->stock_badge_class }}">
                                {{ $product->stock_label }}
                            </span>
                        </td>
                        @if(auth()->user()->is_admin)
                        <td>
                            <div class="d-flex gap-1">
                                <a href="{{ route('backoffice.products.edit', $product) }}"
                                   class="btn btn-sm btn-outline-primary" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form method="POST" action="{{ route('backoffice.products.destroy', $product) }}"
                                      onsubmit="return confirm('Delete this product? This cannot be undone.')">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger" title="Delete">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                        @endif
                    </tr>
                @empty
                    <tr>
                        <td colspan="{{ auth()->user()->is_admin ? 9 : 8 }}" class="text-center text-muted py-4">
                            No products found.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@if($products->hasPages())
    <div class="d-flex justify-content-center mt-3">
        {{ $products->links() }}
    </div>
@endif
@endsection
