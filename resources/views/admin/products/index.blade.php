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
                        <th>Category</th>
                        <th>Price</th>
                        <th>Stock</th>
                        <th>Tags</th>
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
                                @if($product->category)
                                    <span class="badge bg-info text-dark">{{ $product->category->name }}</span>
                                @else
                                    <span class="text-muted small">—</span>
                                @endif
                            </td>
                            <td>
                                @if($product->old_price)
                                    <span class="text-muted text-decoration-line-through"
                                        style="font-size:12px;">{{ $product->formatted_old_price }}</span><br>
                                @endif
                                <span class="text-danger fw-bold">{{ $product->formatted_price }}</span>
                            </td>
                            <td>
                                <span class="badge bg-{{ $product->stock_quantity > 0 ? 'success' : 'danger' }} stock-badge"
                                    title="Click to quick-edit stock"
                                    data-url="{{ route('admin.products.update-stock', $product) }}"
                                    data-csrf="{{ csrf_token() }}" data-current="{{ $product->stock_quantity }}">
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
                                    <label class="form-label">Category</label>
                                    <select name="category_id" class="form-select">
                                        <option value="">— No Category —</option>
                                        @foreach($categories as $cat)
                                            <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                                        @endforeach
                                    </select>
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
                                    <div class="mt-2 pt-2 border-top">
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" name="is_custom_cleared"
                                                id="add_is_custom_cleared" value="1">
                                            <label class="form-check-label text-success fw-semibold"
                                                for="add_is_custom_cleared">
                                                <i class="fas fa-stamp me-1"></i>Custom Cleared
                                            </label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Product Images *</label>
                                    <input type="file" class="form-control" id="add-images-input" name="product_images[]"
                                        multiple accept="image/*" required>
                                    <div class="paste-zone mt-2" id="add-paste-zone" contenteditable="true" tabindex="0"
                                        spellcheck="false" aria-label="Paste images from clipboard">
                                        <i class="fas fa-clipboard me-2"></i>
                                        Click here then <kbd>Ctrl+V</kbd> / <kbd>&#x2318;V</kbd> to paste
                                    </div>
                                    <small class="text-muted">First image will be the primary. Supported: JPG, PNG, WebP.
                                        Multiple pastes accumulate.</small>
                                    <div class="upload-preview-grid" id="add-preview-grid"></div>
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

@push('scripts')
    <script>
        // ── Upload preview helpers ────────────────────────────────────────────
        (function () {
            var input = document.getElementById('add-images-input');
            var grid = document.getElementById('add-preview-grid');
            if (!input || !grid) return;

            // Create a 72×72 thumbnail.  Store _file so we can remove it later.
            function addPreviewItem(file) {
                var wrap = document.createElement('div');
                wrap.className = 'upload-preview-item';
                wrap._file = file;      // keep a File reference for removal
                var reader = new FileReader();
                reader.onload = function (ev) {
                    wrap.innerHTML = '<img src="' + ev.target.result + '" alt="preview">';
                    // Click anywhere on the thumb to remove it
                    wrap.addEventListener('click', function () {
                        var dt = new DataTransfer();
                        Array.from(grid.querySelectorAll('.upload-preview-item')).forEach(function (el) {
                            if (el !== wrap && el._file) dt.items.add(el._file);
                        });
                        input.files = dt.files;
                        wrap.remove();
                    });
                    grid.appendChild(wrap);
                };
                reader.readAsDataURL(file);
            }

            // File-picker change → rebuild grid + file list
            input.addEventListener('change', function () {
                grid.innerHTML = '';
                var dt = new DataTransfer();
                Array.from(this.files).forEach(function (file) {
                    dt.items.add(file);
                    addPreviewItem(file);
                });
                input.files = dt.files;
            });

            // Expose so the paste handler (below) can call it
            input._addPreviewItem = addPreviewItem;
        })();

        // ── Clipboard paste — contenteditable zone fires paste reliably on all browsers
        (function () {
            var input = document.getElementById('add-images-input');
            var grid = document.getElementById('add-preview-grid');
            var zone = document.getElementById('add-paste-zone');
            if (!input || !zone) return;

            // Block all keystrokes except the paste shortcut (Ctrl/Cmd+V) so the
            // user cannot accidentally type into the contenteditable zone.
            var saved = zone.innerHTML;
            zone.addEventListener('keydown', function (e) {
                var isPaste = (e.ctrlKey || e.metaKey) && e.key.toLowerCase() === 'v';
                if (!isPaste) e.preventDefault();
            });
            // Restore label if anything slips through
            zone.addEventListener('input', function () { zone.innerHTML = saved; });

            zone.addEventListener('paste', function (e) {
                e.preventDefault();
                // Clear any content the browser inserted before our handler ran
                zone.innerHTML = '';

                var items = e.clipboardData && e.clipboardData.items;
                if (!items) { zone.innerHTML = saved; return; }
                var newFiles = [];
                for (var i = 0; i < items.length; i++) {
                    if (items[i].type.startsWith('image/')) {
                        var f = items[i].getAsFile();
                        if (f) newFiles.push(f);
                    }
                }
                if (!newFiles.length) { zone.innerHTML = saved; return; }

                var dt = new DataTransfer();
                Array.from(input.files).forEach(function (f) { dt.items.add(f); });
                newFiles.forEach(function (f) {
                    dt.items.add(f);
                    if (input._addPreviewItem) input._addPreviewItem(f);
                });
                input.files = dt.files;

                saved = '<i class="fas fa-check-circle me-2 text-success"></i>'
                    + input.files.length
                    + ' image(s) ready &mdash; click a thumbnail to remove';
                zone.innerHTML = saved;
                zone.classList.add('paste-zone-active');
            });
            zone.classList.add('paste-zone-active');
        });
                }) ();
            });
                });

        // ── Inline stock quick-edit ────────────────────────────────────────────
        document.querySelectorAll('.stock-badge').forEach(function (badge) {
            badge.addEventListener('click', function () {
                var url = this.dataset.url;
                var csrf = this.dataset.csrf;
                var current = this.dataset.current;
                var cell = this.parentElement;

                var input = document.createElement('input');
                input.type = 'number'; input.min = '0'; input.value = current;
                input.className = 'form-control stock-inline-input';

                var save = function () {
                    var qty = parseInt(input.value);
                    if (isNaN(qty) || qty < 0) return;
                    fetch(url, {
                        method: 'PATCH',
                        headers: { 'X-CSRF-TOKEN': csrf, 'Content-Type': 'application/json', 'Accept': 'application/json' },
                        body: JSON.stringify({ stock_quantity: qty })
                    })
                        .then(function (r) { return r.json(); })
                        .then(function (data) {
                            if (data.success) {
                                badge.textContent = data.stock_quantity;
                                badge.dataset.current = data.stock_quantity;
                                badge.className = 'badge ' + (data.stock_quantity > 0 ? 'bg-success' : 'bg-danger') + ' stock-badge';
                                cell.innerHTML = '';
                                cell.appendChild(badge);
                                window.showToast('Stock updated.', 'success');
                            }
                        });
                };

                input.addEventListener('blur', save);
                input.addEventListener('keydown', function (e) { if (e.key === 'Enter') { e.preventDefault(); save(); } if (e.key === 'Escape') { cell.innerHTML = ''; cell.appendChild(badge); } });

                cell.innerHTML = '';
                cell.appendChild(input);
                input.focus(); input.select();
            });
        });
    </script>
@endpush