@extends('layouts.admin')

@section('title', 'Manage Products')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2>Manage Products</h2>
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addProductModal">
            <i class="fas fa-plus me-1"></i> Add Product
        </button>
    </div>

    {{-- Search & Filter --}}
    <form method="GET" action="{{ route('admin.products.index') }}" class="row g-2 mb-3">
        <div class="col-md-5">
            <div class="input-group">
                <span class="input-group-text"><i class="fas fa-search"></i></span>
                <input type="search" name="q" class="form-control" placeholder="Search by name or brand…"
                    value="{{ request('q') }}">
            </div>
        </div>
        <div class="col-md-4">
            <select name="category" class="form-select">
                <option value="">All Categories</option>
                <option value="top_sale" {{ request('category') === 'top_sale' ? 'selected' : '' }}>Top Sale</option>
                <option value="special_price" {{ request('category') === 'special_price' ? 'selected' : '' }}>Special Price
                </option>
                <option value="new_arrival" {{ request('category') === 'new_arrival' ? 'selected' : '' }}>New Arrivals
                </option>
                <option value="fairly_used" {{ request('category') === 'fairly_used' ? 'selected' : '' }}>Fairly Used</option>
            </select>
        </div>
        <div class="col-md-3 d-flex gap-2">
            <button type="submit" class="btn btn-outline-primary flex-fill">Filter</button>
            @if(request()->hasAny(['q', 'category']))
                <a href="{{ route('admin.products.index') }}" class="btn btn-outline-secondary">Clear</a>
            @endif
        </div>
    </form>

    <div class="card">
        <div class="card-body table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Image</th>
                        <th>Name</th>
                        <th>Brand</th>
                        <th>Price</th>
                        <th>Stock</th>
                        <th>Categories</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($products as $i => $product)
                        @php $img = $product->images->where('is_primary', true)->first() ?? $product->images->first(); @endphp
                        <tr>
                            <td>{{ $i + 1 }}</td>
                            <td>
                                @if($img)
                                    <img src="{{ $img->url }}" class="rounded" style="width:70px;height:70px;object-fit:cover;"
                                        alt="{{ $product->item_name }}">
                                @else
                                    <div class="bg-light rounded d-flex align-items-center justify-content-center"
                                        style="width:70px;height:70px;">
                                        <i class="fas fa-image text-muted"></i>
                                    </div>
                                @endif
                            </td>
                            <td>{{ $product->item_name }}</td>
                            <td>{{ $product->item_brand }}</td>
                            <td>
                                @if($product->old_price)
                                    <span class="text-muted text-decoration-line-through"
                                        style="font-size:12px;">{{ $product->formatted_old_price }}</span><br>
                                @endif
                                <span class="text-danger fw-bold">{{ $product->formatted_price }}</span>
                            </td>
                            <td>
                                <span class="badge bg-{{ $product->stock_quantity > 0 ? 'success' : 'danger' }}">
                                    {{ $product->stock_quantity }}
                                </span>
                            </td>
                            <td>
                                @if($product->is_top_sale)<span class="badge bg-warning text-dark me-1">Top Sale</span>@endif
                                @if($product->is_special_price)<span class="badge bg-danger me-1">Special Price</span>@endif
                                @if($product->is_new_arrival)<span class="badge bg-info me-1">New Arrival</span>@endif
                                @if($product->is_fairly_used)<span class="badge bg-secondary me-1">Fairly Used</span>@endif
                            </td>
                            <td>
                                <a href="{{ route('admin.products.edit', $product) }}" class="btn btn-sm btn-primary me-1">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form method="POST" action="{{ route('admin.products.destroy', $product) }}" class="d-inline"
                                    onsubmit="return confirm('Delete this product?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center text-muted">No products yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Pagination --}}
    @if($products->hasPages())
        <div class="d-flex justify-content-center mt-3">
            {{ $products->links() }}
        </div>
    @endif

    {{-- Add Product Modal --}}
    <div class="modal fade" id="addProductModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Add New Product</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form method="POST" action="{{ route('admin.products.store') }}" enctype="multipart/form-data">
                    @csrf
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Product Name *</label>
                                    <input type="text" class="form-control" name="item_name" required>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Brand *</label>
                                    <input type="text" class="form-control" name="item_brand" required>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Price *</label>
                                    <div class="input-group">
                                        <select class="form-select" name="currency" style="max-width:90px;">
                                            <option value="XAF">XAF</option>
                                            <option value="USD">USD</option>
                                        </select>
                                        <input type="number" class="form-control" name="item_price" step="0.01" min="0"
                                            required>
                                    </div>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Old Price (optional)</label>
                                    <input type="number" class="form-control" name="old_price" step="0.01" min="0">
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Stock Quantity *</label>
                                    <input type="number" class="form-control" name="stock_quantity" value="0" min="0"
                                        required>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Categories</label>
                                    @foreach(['is_top_sale' => 'Top Sale', 'is_special_price' => 'Special Price', 'is_new_arrival' => 'New Arrival', 'is_fairly_used' => 'Fairly Used'] as $field => $label)
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" name="{{ $field }}"
                                                id="add_{{ $field }}" value="1">
                                            <label class="form-check-label" for="add_{{ $field }}">{{ $label }}</label>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Product Images *</label>
                                    <input type="file" class="form-control" name="product_images[]" multiple
                                        accept="image/*" required>
                                    <small class="text-muted">First image will be the primary. Supported: JPG, PNG,
                                        WebP.</small>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Description *</label>
                                    <textarea class="form-control" name="item_description" rows="8" required></textarea>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary">Add Product</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection