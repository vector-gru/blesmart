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
                                    {{-- Hidden input ensures the field is sent as 0 when the checkbox is unchecked --}}
                                    <input type="hidden" name="{{ $field }}" value="0">
                                    <input class="form-check-input" type="checkbox" name="{{ $field }}" id="edit_{{ $field }}"
                                        value="1" {{ old($field, $product->$field) ? 'checked' : '' }}>
                                    <label class="form-check-label" for="edit_{{ $field }}">{{ $label }}</label>
                                </div>
                            @endforeach

                            {{-- Stock & trust flags ─────────────────────────── --}}
                            <div class="mt-3 pt-3 border-top">
                                <div class="form-check mb-2">
                                    <input type="hidden" name="is_out_of_stock" value="0">
                                    <input class="form-check-input" type="checkbox" role="switch"
                                           name="is_out_of_stock" id="edit_is_out_of_stock" value="1"
                                           {{ old('is_out_of_stock', $product->is_out_of_stock) ? 'checked' : '' }}>
                                    <label class="form-check-label fw-semibold text-danger" for="edit_is_out_of_stock">
                                        Mark as Out of Stock
                                    </label>
                                    <small class="text-muted d-block" style="font-size:11px;">
                                        Blocks cart additions even when stock quantity is available.
                                    </small>
                                </div>
                                <div class="form-check">
                                    <input type="hidden" name="is_custom_cleared" value="0">
                                    <input class="form-check-input" type="checkbox"
                                           name="is_custom_cleared" id="edit_is_custom_cleared" value="1"
                                           {{ old('is_custom_cleared', $product->is_custom_cleared) ? 'checked' : '' }}>
                                    <label class="form-check-label fw-semibold text-success" for="edit_is_custom_cleared">
                                        <i class="fas fa-stamp me-1"></i>Custom Cleared
                                    </label>
                                    <small class="text-muted d-block" style="font-size:11px;">
                                        Displays a "Custom Cleared" badge on the product page and listing.
                                    </small>
                                </div>
                            </div>

                            {{-- Policy / trust badges per-product ─────────── --}}
                            <div class="mt-3 pt-3 border-top">
                                <div class="form-label fw-semibold mb-2">
                                    <i class="fas fa-shield-alt me-1 text-primary"></i>Trust / Policy Badges
                                </div>
                                <small class="text-muted d-block mb-2" style="font-size:11px;">
                                    Uncheck to hide a badge from this product's page.
                                </small>

                                <div class="form-check mb-2">
                                    <input type="hidden" name="policy_replacement" value="0">
                                    <input class="form-check-input" type="checkbox"
                                           name="policy_replacement" id="edit_policy_replacement" value="1"
                                           {{ old('policy_replacement', $product->policy_replacement ?? true) ? 'checked' : '' }}>
                                    <label class="form-check-label" for="edit_policy_replacement">
                                        <i class="fas fa-retweet text-secondary me-1"></i>10 Days Replacement
                                    </label>
                                </div>

                                <div class="form-check mb-2">
                                    <input type="hidden" name="policy_delivery" value="0">
                                    <input class="form-check-input" type="checkbox"
                                           name="policy_delivery" id="edit_policy_delivery" value="1"
                                           {{ old('policy_delivery', $product->policy_delivery ?? true) ? 'checked' : '' }}>
                                    <label class="form-check-label" for="edit_policy_delivery">
                                        <i class="fas fa-truck text-secondary me-1"></i>Nationwide Delivery
                                    </label>
                                </div>

                                <div class="form-check">
                                    <input type="hidden" name="policy_quality" value="0">
                                    <input class="form-check-input" type="checkbox"
                                           name="policy_quality" id="edit_policy_quality" value="1"
                                           {{ old('policy_quality', $product->policy_quality ?? true) ? 'checked' : '' }}>
                                    <label class="form-check-label" for="edit_policy_quality">
                                        <i class="fas fa-check-double text-secondary me-1"></i>Quality Assured
                                    </label>
                                </div>
                            </div>
                        </div>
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
                        <textarea class="paste-zone mt-2" id="edit-paste-zone"
                                  readonly tabindex="0" spellcheck="false" rows="2"
                                  aria-label="Paste images here">Click here then Ctrl+V / ⌘V to paste images</textarea>
                        <small class="text-muted">Keep existing images. Supported: JPG, PNG, WebP (max 5 MB each). Multiple pastes accumulate.</small>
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
                            {{-- Store the PATCH URL + image id on the wrapper div so JS
                            can rebuild Set Primary buttons after a swap --}}
                            <div class="text-center" id="img-wrap-{{ $image->id }}" style="width:120px;"
                                data-set-primary-url="{{ route('admin.products.set-primary-image', [$product, $image]) }}"
                                data-image-id="{{ $image->id }}">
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

        <div class="card mb-4">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h6 class="mb-0"><i class="fas fa-star me-1 text-warning"></i> Rating Boost</h6>
                <small class="text-muted">
                    Current: <strong id="boost-preview">{{ number_format($product->rating_average, 1) }}</strong>/5
                    &nbsp;({{ $product->rating_count }} real {{ Str::plural('rating', $product->rating_count) }})
                </small>
            </div>
            <div class="card-body">
                <p class="text-muted small mb-3">
                    Adds phantom votes to the displayed average without affecting the real rating count.
                    Leave <strong>Weight</strong> at 0 to disable the boost entirely.
                    <br>Formula: <code>(real_sum + score &times; weight) / (real_count + weight)</code>
                </p>
                <div class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label">Boost Score <span class="text-muted">(0 – 5)</span></label>
                        <input type="number" class="form-control" name="admin_rating_score" id="boost-score" min="0" max="5"
                            step="0.5" value="{{ old('admin_rating_score', $product->admin_rating_score) }}">
                        <small class="text-muted">The star value each phantom vote counts as.</small>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Weight <span class="text-muted">(0 – 9999)</span></label>
                        <input type="number" class="form-control" name="admin_rating_weight" id="boost-weight" min="0"
                            max="9999" step="1" value="{{ old('admin_rating_weight', $product->admin_rating_weight) }}">
                        <small class="text-muted">How many phantom votes to inject. 0 = off.</small>
                    </div>
                    <div class="col-md-4 d-flex flex-column justify-content-end">
                        <div class="border rounded p-2 text-center bg-light">
                            <small class="text-muted d-block">Preview after save</small>
                            <span class="text-warning fs-5" id="boost-stars-preview">
                                @php $preview = $product->rating_average; @endphp
                                @for ($i = 1; $i <= 5; $i++)
                                    @if ($preview >= $i - 0.25)
                                        <i class="fas fa-star"></i>
                                    @elseif ($preview >= $i - 0.75)
                                        <i class="fas fa-star-half-alt"></i>
                                    @else
                                        <i class="far fa-star"></i>
                                    @endif
                                @endfor
                            </span>
                            <strong class="d-block"
                                id="boost-avg-preview">{{ number_format($product->rating_average, 1) }}</strong>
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
        // ── Rating boost live preview ─────────────────────────────────────────
        (function () {
            var scoreEl = document.getElementById('boost-score');
            var weightEl = document.getElementById('boost-weight');
            var avgEl = document.getElementById('boost-avg-preview');
            var starsEl = document.getElementById('boost-stars-preview');
            if (!scoreEl || !weightEl) return;

            var realCount = {{ $product->rating_count }};
            var realSum = {{ (int) $ratingRealSum }};

            function renderBoostStars(avg) {
                var html = '';
                for (var i = 1; i <= 5; i++) {
                    if (avg >= i - 0.25) html += '<i class="fas fa-star"></i>';
                    else if (avg >= i - 0.75) html += '<i class="fas fa-star-half-alt"></i>';
                    else html += '<i class="far fa-star"></i>';
                }
                starsEl.innerHTML = html;
            }

            function updatePreview() {
                var score = parseFloat(scoreEl.value) || 0;
                var weight = parseInt(weightEl.value, 10) || 0;
                var total = realCount + weight;
                var avg = total > 0 ? (realSum + score * weight) / total : 0;
                avg = Math.min(5, Math.max(0, Math.round(avg * 10) / 10));
                avgEl.textContent = avg.toFixed(1);
                renderBoostStars(avg);
            }

            scoreEl.addEventListener('input', updatePreview);
            weightEl.addEventListener('input', updatePreview);
        })();
        // ── Add Size row ──────────────────────────────────────────────────────
        document.getElementById('add-size-row').addEventListener('click', function () {
            var container = document.getElementById('new-sizes-container');
            var idx = container.querySelectorAll('.size-row').length;
            var row = document.createElement('div');
            row.className = 'row size-row mb-2 align-items-center';
            row.innerHTML =
                '<div class="col-md-5"><input type="text" class="form-control" name="sizes[' + idx + '][name]" placeholder="Size name (e.g. Storage)"></div>' +
                '<div class="col-md-5"><input type="text" class="form-control" name="sizes[' + idx + '][value]" placeholder="Size value (e.g. 128GB)"></div>' +
                '<div class="col-md-2"><button type="button" class="btn btn-outline-danger w-100 remove-size-row"><i class="fas fa-times"></i></button></div>';
            container.appendChild(row);
            row.querySelector('input').focus();
            row.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
        });

        // ── Remove new size row ───────────────────────────────────────────────
        document.addEventListener('click', function (e) {
            if (e.target.closest('.remove-size-row')) {
                e.target.closest('.size-row').remove();
            }
        });

        // ── Image upload: file picker + paste, unified ───────────────────────
        (function () {
            var input    = document.getElementById('edit-images-input');
            var grid     = document.getElementById('edit-preview-grid');
            var zone     = document.getElementById('edit-paste-zone');
            if (!input || !grid || !zone) return;

            var ZONE_ORIG = zone.value;

            // Update the zone textarea label to reflect current image count
            function syncLabel() {
                var n = grid.querySelectorAll('.upload-preview-item').length;
                if (n === 0) {
                    zone.value = ZONE_ORIG;
                    zone.classList.remove('paste-zone-active');
                } else {
                    zone.value = n + ' image(s) ready \u2014 click a thumbnail to remove';
                    zone.classList.add('paste-zone-active');
                }
            }

            // Create a 72×72 thumbnail with click-to-remove
            function addPreviewItem(file) {
                var wrap = document.createElement('div');
                wrap.className = 'upload-preview-item';
                wrap._file = file;
                var reader = new FileReader();
                reader.onload = function (ev) {
                    wrap.innerHTML = '<img src="' + ev.target.result + '" alt="preview">';
                    wrap.addEventListener('click', function () {
                        var dt = new DataTransfer();
                        Array.from(grid.querySelectorAll('.upload-preview-item')).forEach(function (el) {
                            if (el !== wrap && el._file) dt.items.add(el._file);
                        });
                        input.files = dt.files;
                        wrap.remove();
                        syncLabel();
                    });
                    grid.appendChild(wrap);
                };
                reader.readAsDataURL(file);
            }

            // File picker: ACCUMULATE new files on top of existing ones
            input.addEventListener('change', function () {
                var newFiles = Array.from(this.files);
                if (!newFiles.length) return;
                // Existing file identities to skip true duplicates
                var seen = new Set(
                    Array.from(grid.querySelectorAll('.upload-preview-item'))
                        .filter(function (el) { return el._file; })
                        .map(function (el) { return el._file.name + '|' + el._file.size; })
                );
                var dt = new DataTransfer();
                // Keep existing files
                Array.from(grid.querySelectorAll('.upload-preview-item')).forEach(function (el) {
                    if (el._file) dt.items.add(el._file);
                });
                // Add new, non-duplicate files
                newFiles.forEach(function (file) {
                    var key = file.name + '|' + file.size;
                    if (!seen.has(key)) {
                        dt.items.add(file);
                        addPreviewItem(file);
                        seen.add(key);
                    }
                });
                input.files = dt.files;
                syncLabel();
            });

            // Paste: readonly textarea fires paste reliably on all platforms
            zone.addEventListener('paste', function (e) {
                e.preventDefault();
                var items = e.clipboardData && e.clipboardData.items;
                if (!items) return;
                var newFiles = [];
                for (var i = 0; i < items.length; i++) {
                    if (items[i].type.startsWith('image/')) {
                        var f = items[i].getAsFile();
                        if (f) newFiles.push(f);
                    }
                }
                if (!newFiles.length) return;
                var dt = new DataTransfer();
                Array.from(input.files).forEach(function (f) { dt.items.add(f); });
                newFiles.forEach(function (f) {
                    dt.items.add(f);
                    addPreviewItem(f);
                });
                input.files = dt.files;
                syncLabel();
            });
        })();

        // ── AJAX delete image ─────────────────────────────────────────────────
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

        // ── AJAX delete existing size ─────────────────────────────────────────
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

        // ── Set primary image ─────────────────────────────────────────────────
        document.addEventListener('click', function (e) {
            var btn = e.target.closest('.set-primary-btn');
            if (!btn) return;

            var url = btn.dataset.url;
            var csrf = btn.dataset.csrf;

            btn.disabled = true;
            btn.textContent = 'Saving…';

            fetch(url, {
                method: 'PATCH',
                headers: {
                    'X-CSRF-TOKEN': csrf,
                    'Accept': 'application/json',
                    'Content-Type': 'application/json'
                }
            })
                .then(function (r) {
                    if (!r.ok) throw new Error('HTTP ' + r.status);
                    return r.json();
                })
                .then(function (data) {
                    if (!data.success) throw new Error('Server returned success:false');

                    var newId = data.image_id;

                    // Full DOM rebuild — clears all badges/buttons, re-adds correctly
                    document.querySelectorAll('[id^="img-wrap-"]').forEach(function (wrap) {
                        var wId = parseInt(wrap.dataset.imageId);

                        // Remove old Primary badge
                        wrap.querySelectorAll('.badge.bg-success').forEach(function (b) { b.remove(); });

                        // Remove old Set Primary button
                        wrap.querySelectorAll('.set-primary-btn').forEach(function (b) { b.remove(); });

                        var col = wrap.querySelector('.d-flex.flex-column');
                        if (!col) return;

                        if (wId === newId) {
                            // Add Primary badge to new primary
                            var imgDiv = wrap.querySelector('.position-relative');
                            var badge = document.createElement('span');
                            badge.className = 'badge bg-success position-absolute top-0 start-0';
                            badge.style.fontSize = '10px';
                            badge.textContent = 'Primary';
                            imgDiv.appendChild(badge);
                        } else {
                            // Add Set Primary button to every other image
                            var nb = document.createElement('button');
                            nb.type = 'button';
                            nb.className = 'btn btn-outline-success set-primary-btn';
                            nb.style = 'font-size:11px;padding:2px 6px;';
                            nb.textContent = 'Set Primary';
                            nb.dataset.url = wrap.dataset.setPrimaryUrl;
                            nb.dataset.imageId = wrap.dataset.imageId;
                            nb.dataset.csrf = csrf;
                            col.prepend(nb);
                        }
                    });

                    alert('Primary image updated successfully!');
                })
                .catch(function (err) {
                    btn.disabled = false;
                    btn.textContent = 'Set Primary';
                    alert('Could not update primary image — ' + err.message);
                    console.error('Set primary error:', err);
                });
        });
    </script>
@endpush