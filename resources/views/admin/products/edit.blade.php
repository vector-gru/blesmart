@extends('layouts.admin')

@section('title', 'Edit Product — ' . $product->item_name)

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Edit Product</h2>
    <a href="{{ route('admin.products.index') }}" class="btn btn-outline-secondary">
        <i class="fas fa-arrow-left me-1"></i> Back to Products
    </a>
</div>

<form method="POST" action="{{ route('admin.products.update', $product) }}" enctype="multipart/form-data">
    @csrf @method('PUT')

    <div class="row">
        <div class="col-md-6">
            <div class="card mb-4">
                <div class="card-header"><h6 class="mb-0">Product Details</h6></div>
                <div class="card-body">
                    <div class="mb-3">
                        <label class="form-label">Product Name *</label>
                        <input type="text" class="form-control @error('item_name') is-invalid @enderror"
                               name="item_name" value="{{ old('item_name', $product->item_name) }}" required>
                        @error('item_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Brand *</label>
                        <input type="text" class="form-control @error('item_brand') is-invalid @enderror"
                               name="item_brand" value="{{ old('item_brand', $product->item_brand) }}" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Price *</label>
                        <div class="input-group">
                            <select class="form-select" name="currency" style="max-width:90px;">
                                <option value="XAF" {{ $product->currency === 'XAF' ? 'selected' : '' }}>XAF</option>
                                <option value="USD" {{ $product->currency === 'USD' ? 'selected' : '' }}>USD</option>
                            </select>
                            <input type="number" class="form-control" name="item_price"
                                   step="0.01" min="0" value="{{ old('item_price', $product->item_price) }}" required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Old Price (optional)</label>
                        <input type="number" class="form-control" name="old_price"
                               step="0.01" min="0" value="{{ old('old_price', $product->old_price) }}">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Stock Quantity *</label>
                        <input type="number" class="form-control" name="stock_quantity"
                               min="0" value="{{ old('stock_quantity', $product->stock_quantity) }}" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Categories</label>
                        @foreach(['is_top_sale' => 'Top Sale', 'is_special_price' => 'Special Price', 'is_new_arrival' => 'New Arrival', 'is_fairly_used' => 'Fairly Used'] as $field => $label)
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="{{ $field }}"
                                       id="edit_{{ $field }}" value="1"
                                       {{ old($field, $product->$field) ? 'checked' : '' }}>
                                <label class="form-check-label" for="edit_{{ $field }}">{{ $label }}</label>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card mb-4">
                <div class="card-header"><h6 class="mb-0">Description</h6></div>
                <div class="card-body">
                    <textarea class="form-control @error('item_description') is-invalid @enderror"
                              name="item_description" rows="8" required>{{ old('item_description', $product->item_description) }}</textarea>
                    @error('item_description')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
            </div>

            <div class="card mb-4">
                <div class="card-header"><h6 class="mb-0">Add More Images</h6></div>
                <div class="card-body">
                    <input type="file" class="form-control" name="product_images[]" multiple accept="image/*">
                    <small class="text-muted">Leave empty to keep existing images.</small>
                </div>
            </div>
        </div>
    </div>

    {{-- Current Images --}}
    @if($product->images->isNotEmpty())
    <div class="card mb-4">
        <div class="card-header"><h6 class="mb-0">Current Images</h6></div>
        <div class="card-body">
            <div class="d-flex flex-wrap gap-3">
                @foreach($product->images as $image)
                <div class="text-center" style="width:120px;">
                    <img src="{{ $image->url }}" class="img-thumbnail mb-1"
                         style="width:100px;height:100px;object-fit:cover;" alt="Product image">
                    @if($image->is_primary)
                        <span class="badge bg-success d-block mb-1">Primary</span>
                    @endif
                    <form method="POST"
                          action="{{ route('admin.products.delete-image', [$product, $image]) }}"
                          onsubmit="return confirm('Delete this image?')">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-danger w-100">
                            <i class="fas fa-trash"></i>
                        </button>
                    </form>
                </div>
                @endforeach
            </div>
        </div>
    </div>
    @endif

    {{-- Sizes --}}
    <div class="card mb-4">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h6 class="mb-0">Product Sizes</h6>
            <button type="button" class="btn btn-sm btn-outline-primary" id="add-size-row">
                <i class="fas fa-plus me-1"></i> Add Size
            </button>
        </div>
        <div class="card-body">
            @if($product->sizes->isNotEmpty())
                <h6 class="text-muted mb-2">Existing Sizes</h6>
                @foreach($product->sizes as $size)
                    <div class="d-flex align-items-center gap-2 mb-2">
                        <span class="form-control-plaintext border rounded px-2 py-1 flex-grow-1">
                            {{ $size->size_name }}: {{ $size->size_value }}
                        </span>
                        <form method="POST"
                              action="{{ route('admin.products.delete-size', [$product, $size]) }}">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-outline-danger">
                                <i class="fas fa-times"></i>
                            </button>
                        </form>
                    </div>
                @endforeach
                <hr>
            @endif

            <h6 class="text-muted mb-2">New Sizes</h6>
            <div id="new-sizes-container">
                <div class="row size-row mb-2">
                    <div class="col-md-5">
                        <input type="text" class="form-control" name="sizes[0][name]" placeholder="Size name (e.g. Storage)">
                    </div>
                    <div class="col-md-5">
                        <input type="text" class="form-control" name="sizes[0][value]" placeholder="Size value (e.g. 128GB)">
                    </div>
                    <div class="col-md-2">
                        <button type="button" class="btn btn-outline-danger w-100 remove-size-row">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="d-flex gap-2">
        <button type="submit" class="btn btn-primary px-4">
            <i class="fas fa-save me-1"></i> Save Changes
        </button>
        <a href="{{ route('admin.products.index') }}" class="btn btn-secondary">Cancel</a>
    </div>
</form>

@endsection

@push('scripts')
<script>
var sizeIndex = 1;
document.getElementById('add-size-row').addEventListener('click', function () {
    var row = '<div class="row size-row mb-2">' +
        '<div class="col-md-5"><input type="text" class="form-control" name="sizes[' + sizeIndex + '][name]" placeholder="Size name"></div>' +
        '<div class="col-md-5"><input type="text" class="form-control" name="sizes[' + sizeIndex + '][value]" placeholder="Size value"></div>' +
        '<div class="col-md-2"><button type="button" class="btn btn-outline-danger w-100 remove-size-row"><i class="fas fa-times"></i></button></div>' +
        '</div>';
    document.getElementById('new-sizes-container').insertAdjacentHTML('beforeend', row);
    sizeIndex++;
});

document.addEventListener('click', function (e) {
    if (e.target.closest('.remove-size-row')) {
        e.target.closest('.size-row').remove();
    }
});
</script>
@endpush
