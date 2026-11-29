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
                    <div class="card-header">
                        <h6 class="mb-0">Product Details</h6>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label class="form-label">Product Name *</label>
                            <input type="text" class="form-control @error('item_name') is-invalid @enderror"
                                name="item_name" value="{{ old('item_name', $product->item_name) }}" required>
                            @error('item_name')
                            <div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Brand *</label>
                            <input type="text" class="form-control @error('item_brand') is-invalid @enderror"
                                name="item_brand" value="{{ old('item_brand', $product->item_brand) }}" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Category</label>
                            <select name="category_id" class="form-select">
                                <option value="">— No Category —</option>
                                @foreach($categories as $cat)
                                    <option value="{{ $cat->id }}" {{ old('category_id', $product->category_id) == $cat->id ? 'selected' : '' }}>
                                        {{ $cat->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Price *</label>
                            <div class="input-group">
                                <select class="form-select" name="currency" style="max-width:90px;">
                                    <option value="XAF" {{ $product->currency === 'XAF' ? 'selected' : '' }}>XAF</option>
                                    <option value="USD" {{ $product->currency === 'USD' ? 'selected' : '' }}>USD</option>
                                </select>
                                <input type="number" class="form-control" name="item_price" step="0.01" min="0"
                                    value="{{ old('item_price', $product->item_price) }}" required>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Old Price (optional)</label>
                            <input type="number" class="form-control" name="old_price" step="0.01" min="0"
                                value="{{ old('old_price', $product->old_price) }}">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Stock Quantity *</label>
                            <input type="number" class="form-control" name="stock_quantity" min="0"
                                value="{{ old('stock_quantity', $product->stock_quantity) }}" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Categories</label>
                            @foreach(['is_top_sale' => 'Top Sale', 'is_special_price' => 'Special Price', 'is_new_arrival' => 'New Arrival', 'is_fairly_used' => 'Fairly Used'] as $field => $label)
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="{{ $field }}" id="edit_{{ $field }}"
                                        value="1" {{ old($field, $product->$field) ? 'checked' : '' }}>
                                    <label class="form-check-label" for="edit_{{ $field }}">{{ $label }}</label>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-6">
                <div class="card mb-4">
                    <div class="card-header">
                        <h6 class="mb-0">Description</h6>
                    </div>
                    <div class="card-body">
                        <textarea class="form-control @error('item_description') is-invalid @enderror"
                            name="item_description" rows="8"
                            required>{{ old('item_description', $product->item_description) }}</textarea>
                        @error('item_description')
                        <div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>

                <div class="card mb-4">
                    <div class="card-header">
                        <h6 class="mb-0">Add More Images</h6>
                    </div>
                    <div class="card-body">
                        <input type="file" class="form-control upload-input" name="product_images[]" multiple
                            accept="image/*" id="edit-images-input">
                        <small class="text-muted">Leave empty to keep existing images. Supported: JPG, PNG, WebP (max 5 MB
                            each).</small>
                        <div class="upload-preview-grid" id="edit-preview-grid"></div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Current Images --}}
        @if($product->images->isNotEmpty())
            <div class="card mb-4">
                <div class="card-header">
                    <h6 class="mb-0">Current Images</h6>
                </div>
                <div class="card-body">
                    <div class="d-flex flex-wrap gap-3">
                        @foreach($product->images->sortByDesc('is_primary') as $image)
                            <div class="text-center" id="img-wrap-{{ $image->id }}" style="width:120px;">
                                <div class="position-relative mb-1">
                                    <img src="{{ $image->url }}" class="rounded" style="width:110px;height:110px;object-fit:cover;"
                                        alt="Product image">
                                    @if($image->is_primary)
                                        <span class="badge bg-success position-absolute top-0 start-0"
                                            style="font-size:10px;">Primary</span>
                                    @endif
                                </div>
                                <div class="d-flex flex-column gap-1">
                                    @unless($image->is_primary)
                                        <button type="button" class="btn btn-outline-success set-primary-btn"
                                            style="font-size:11px;padding:2px 6px;"
                                            data-url="{{ route('admin.products.set-primary-image', [$product, $image]) }}"
                                            data-image-id="{{ $image->id }}" data-csrf="{{ csrf_token() }}">
                                            Set Primary
                                        </button>
                                    @endunless
                                    {{-- ⚠ No nested <form> here — AJAX delete avoids breaking the outer form --}}
                                        <button type="button" class="btn btn-danger delete-image-btn"
                                            style="font-size:11px;padding:2px 6px;"
                                            data-url="{{ route('admin.products.delete-image', [$product, $image]) }}"
                                            data-image-id="{{ $image->id }}" data-csrf="{{ csrf_token() }}">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                </div>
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
                        <div class="d-flex align-items-center gap-2 mb-2" id="size-row-{{ $size->id }}">
                            <span class="form-control-plaintext border rounded px-2 py-1 flex-grow-1">
                                {{ $size->size_name }}: {{ $size->size_value }}
                            </span>
                            {{-- ⚠ No nested <form> — AJAX delete --}}
                                <button type="button" class="btn btn-sm btn-outline-danger delete-size-btn"
                                    data-url="{{ route('admin.products.delete-size', [$product, $size]) }}"
                                    data-size-id="{{ $size->id }}" data-csrf="{{ csrf_token() }}">
                                    <i class="fas fa-times"></i>
                                </button>
                        </div>
                    @endforeach
                    <hr>
                @endif

                <h6 class="text-muted mb-2">New Sizes</h6>
                <div id="new-sizes-container">
                    <div class="row size-row mb-2">
                        <div class="col-md-5">
                            <input type="text" class="form-control" name="sizes[0][name]"
                                placeholder="Size name (e.g. Storage)">
                        </div>
                        <div class="col-md-5">
                            <input type="text" class="form-control" name="sizes[0][value]"
                                placeholder="Size value (e.g. 128GB)">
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
            // Derive the next index from how many .size-row elements are currently
            // in the container — reliable even after rows are removed.
            var container = document.getElementById('new-sizes-container');
            var idx = container.querySelectorAll('.size-row').length;

            var row = document.createElement('div');
            row.className = 'row size-row mb-2 align-items-center';
            row.innerHTML =
                '<div class="col-md-5"><input type="text" class="form-control" name="sizes[' + idx + '][name]"  placeholder="Size name (e.g. Storage)"></div>' +
                '<div class="col-md-5"><input type="text" class="form-control" name="sizes[' + idx + '][value]" placeholder="Size value (e.g. 128GB)"></div>' +
                '<div class="col-md-2"><button type="button" class="btn btn-outline-danger w-100 remove-size-row"><i class="fas fa-times"></i></button></div>';

            container.appendChild(row);
            row.querySelector('input').focus();   // move cursor into the new row
            row.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
        });

        document.addEventListener('click', function (e) {
            if (e.target.closest('.remove-size-row')) {
                e.target.closest('.size-row').remove();
            }
        });

        // ── AJAX delete image (no nested form needed) ─────────────────────
        document.addEventListener('click', function (e) {
            var btn = e.target.closest('.delete-image-btn');
            if (!btn) return;
            if (!confirm('Delete this image?')) return;
            fetch(btn.dataset.url, {
                method: 'DELETE',
                headers: { 'X-CSRF-TOKEN': btn.dataset.csrf, 'Accept': 'application/json' }
            })
                .then(function (r) { return r.json(); })
                .then(function (data) {
                    if (data.success) {
                        var wrap = document.getElementById('img-wrap-' + btn.dataset.imageId);
                        if (wrap) wrap.remove();
                    }
                });
        });

        // ── AJAX delete existing size ─────────────────────────────────────
        document.addEventListener('click', function (e) {
            var btn = e.target.closest('.delete-size-btn');
            if (!btn) return;
            if (!confirm('Delete this size?')) return;
            fetch(btn.dataset.url, {
                method: 'DELETE',
                headers: { 'X-CSRF-TOKEN': btn.dataset.csrf, 'Accept': 'application/json' }
            })
                .then(function (r) { return r.json(); })
                .then(function (data) {
                    if (data.success) {
                        var row = document.getElementById('size-row-' + btn.dataset.sizeId);
                        if (row) row.remove();
                    }
                });
        });

        // ── Upload preview ────────────────────────────────────────────────        document.getElementById('edit-images-input').addEventListener('change', function () {
        var grid = document.getElementById('edit-preview-grid');
        grid.innerHTML = '';
        Array.from(this.files).forEach(function (file) {
            var reader = new FileReader();
            reader.onload = function (e) {
                var item = document.createElement('div');
                item.className = 'upload-preview-item';
                item.innerHTML = '<img src="' + e.target.result + '" alt="preview">';
                grid.appendChild(item);
            };
            reader.readAsDataURL(file);
        });
                    });

        // ── Set primary image (AJAX) ──────────────────────────────────────
        document.addEventListener('click', function (e) {
            var btn = e.target.closest('.set-primary-btn');
            if (!btn) return;
            var url = btn.dataset.url, csrf = btn.dataset.csrf;
            fetch(url, {
                method: 'PATCH',
                headers: { 'X-CSRF-TOKEN': csrf, 'Accept': 'application/json' }
            })
                .then(function (r) { return r.json(); })
                .then(function (data) {
                    if (data.success) {
                        // Remove all primary badges and re-enable all set-primary buttons
                        document.querySelectorAll('[id^="img-wrap-"]').forEach(function (wrap) {
                            var badge = wrap.querySelector('.badge');
                            if (badge) badge.remove();
                            var sb = wrap.querySelector('.set-primary-btn');
                            if (sb) { sb.textContent = 'Set Primary'; sb.disabled = false; }
                        });
                        // Mark selected as primary
                        var wrap = document.getElementById('img-wrap-' + data.image_id);
                        if (wrap) {
                            var imgDiv = wrap.querySelector('.position-relative');
                            var badge = document.createElement('span');
                            badge.className = 'badge bg-success position-absolute top-0 start-0';
                            badge.style.fontSize = '10px';
                            badge.textContent = 'Primary';
                            imgDiv.appendChild(badge);
                            btn.remove();
                        }
                    }
                });
        });
    </script>
@endpush