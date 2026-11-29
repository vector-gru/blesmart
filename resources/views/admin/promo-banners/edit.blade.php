@extends('layouts.admin')

@section('title', $banner->exists ? 'Edit Banner' : 'New Banner')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>{{ $banner->exists ? 'Edit Banner' : 'New Banner' }}</h2>
    <a href="{{ route('admin.promo-banners.index') }}" class="btn btn-outline-secondary">
        <i class="fas fa-arrow-left me-1"></i> Back
    </a>
</div>

<form method="POST"
      action="{{ $banner->exists ? route('admin.promo-banners.update', $banner) : route('admin.promo-banners.store') }}"
      enctype="multipart/form-data">
    @csrf
    @if($banner->exists) @method('PUT') @endif

    <div class="row g-4">

        {{-- Left column: text content --}}
        <div class="col-lg-7">
            <div class="card mb-4">
                <div class="card-header"><h6 class="mb-0">Content</h6></div>
                <div class="card-body">
                    <div class="mb-3">
                        <label class="form-label">Headline *</label>
                        <input type="text" name="title" class="form-control @error('title') is-invalid @enderror"
                               value="{{ old('title', $banner->title) }}"
                               placeholder="e.g. MEGA DEALS — UP TO 74% OFF" required>
                        @error('title')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Subtitle</label>
                        <input type="text" name="subtitle" class="form-control"
                               value="{{ old('subtitle', $banner->subtitle) }}"
                               placeholder="Supporting line of text">
                    </div>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">CTA Button Text *</label>
                            <input type="text" name="cta_text" class="form-control"
                                   value="{{ old('cta_text', $banner->cta_text ?? 'Shop Now') }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Sort Order</label>
                            <input type="number" name="sort_order" class="form-control"
                                   value="{{ old('sort_order', $banner->sort_order ?? 0) }}" min="0">
                        </div>
                    </div>
                </div>
            </div>

            {{-- Link destination --}}
            <div class="card mb-4">
                <div class="card-header"><h6 class="mb-0">CTA Link Destination</h6></div>
                <div class="card-body">
                    <div class="mb-3">
                        <label class="form-label">Link Type *</label>
                        <select name="link_type" id="link_type" class="form-select" required>
                            <option value="shop"  {{ old('link_type', $banner->link_type) === 'shop'  ? 'selected' : '' }}>Shop All Products</option>
                            <option value="tag"   {{ old('link_type', $banner->link_type) === 'tag'   ? 'selected' : '' }}>Marketing Tag (Top Sale, New Arrivals…)</option>
                            <option value="cat"   {{ old('link_type', $banner->link_type) === 'cat'   ? 'selected' : '' }}>Product Category</option>
                            <option value="url"   {{ old('link_type', $banner->link_type) === 'url'   ? 'selected' : '' }}>Custom URL</option>
                        </select>
                    </div>
                    <div id="link_value_wrapper">
                        <label class="form-label" id="link_value_label">Value</label>
                        <input type="text" name="link_value" id="link_value" class="form-control"
                               value="{{ old('link_value', $banner->link_value) }}"
                               placeholder="e.g. top_sale">
                        <small class="text-muted" id="link_value_hint"></small>
                    </div>
                    <div class="mt-2">
                        <div class="form-check">
                            <input type="checkbox" class="form-check-input" name="is_active"
                                   id="is_active" value="1"
                                   {{ old('is_active', $banner->is_active ?? true) ? 'checked' : '' }}>
                            <label class="form-check-label" for="is_active">Active (show on home page)</label>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Right column: colours + image --}}
        <div class="col-lg-5">
            <div class="card mb-4">
                <div class="card-header"><h6 class="mb-0">Background Gradient</h6></div>
                <div class="card-body">
                    <div class="row g-3 mb-3">
                        <div class="col-6">
                            <label class="form-label">Start Colour</label>
                            <input type="color" name="bg_from" class="form-control form-control-color w-100"
                                   value="{{ old('bg_from', $banner->bg_from ?? '#003859') }}" id="bg_from">
                        </div>
                        <div class="col-6">
                            <label class="form-label">End Colour</label>
                            <input type="color" name="bg_to" class="form-control form-control-color w-100"
                                   value="{{ old('bg_to', $banner->bg_to ?? '#00A5C4') }}" id="bg_to">
                        </div>
                    </div>
                    {{-- Live preview --}}
                    <div id="gradient-preview"
                         style="height:60px;border-radius:8px;
                                background:linear-gradient(135deg,
                                    {{ old('bg_from', $banner->bg_from ?? '#003859') }},
                                    {{ old('bg_to',   $banner->bg_to   ?? '#00A5C4') }});
                                transition:background .3s;">
                    </div>
                    <small class="text-muted">Preview updates as you pick colours.</small>
                </div>
            </div>

            <div class="card mb-4">
                <div class="card-header"><h6 class="mb-0">Hero Image (optional)</h6></div>
                <div class="card-body">
                    @if($banner->exists && $banner->image_path)
                        <div class="mb-2">
                            <img src="{{ $banner->image_url }}" class="img-thumbnail"
                                 style="max-height:120px;" alt="Current image">
                        </div>
                    @endif
                    <input type="file" name="image" class="form-control" accept="image/*"
                           id="banner-img-input">
                    <div id="banner-img-preview" class="mt-2"></div>
                    <small class="text-muted">
                        Shown on the right side of the banner (desktop only).<br>
                        Supported: JPG, PNG, WebP — max 5 MB.
                    </small>
                </div>
            </div>
        </div>
    </div>

    <div class="d-flex gap-2">
        <button type="submit" class="btn btn-primary px-4">
            <i class="fas fa-save me-1"></i>
            {{ $banner->exists ? 'Save Changes' : 'Create Banner' }}
        </button>
        <a href="{{ route('admin.promo-banners.index') }}" class="btn btn-secondary">Cancel</a>
    </div>
</form>
@endsection

@push('scripts')
<script>
// Gradient preview
var bgFrom = document.getElementById('bg_from');
var bgTo   = document.getElementById('bg_to');
var prev   = document.getElementById('gradient-preview');

function updatePreview() {
    prev.style.background = 'linear-gradient(135deg,' + bgFrom.value + ',' + bgTo.value + ')';
}
bgFrom.addEventListener('input', updatePreview);
bgTo.addEventListener('input', updatePreview);

// Link value hints
var linkTypeEl  = document.getElementById('link_type');
var linkValueEl = document.getElementById('link_value');
var labelEl     = document.getElementById('link_value_label');
var hintEl      = document.getElementById('link_value_hint');
var wrapperEl   = document.getElementById('link_value_wrapper');

var hints = {
    tag:  { label: 'Tag key',          hint: 'top_sale | special_price | new_arrival | fairly_used', placeholder: 'e.g. top_sale' },
    cat:  { label: 'Category slug',    hint: 'e.g. smartphones (from Admin → Categories)', placeholder: 'e.g. smartphones' },
    url:  { label: 'Full URL',         hint: 'https://… — links to any page', placeholder: 'https://…' },
    shop: { label: '',                 hint: '', placeholder: '' },
};

function updateLinkUI() {
    var v = linkTypeEl.value;
    if (v === 'shop') {
        wrapperEl.style.display = 'none';
    } else {
        wrapperEl.style.display = '';
        labelEl.textContent     = hints[v].label;
        hintEl.textContent      = hints[v].hint;
        linkValueEl.placeholder = hints[v].placeholder;
    }
}
linkTypeEl.addEventListener('change', updateLinkUI);
updateLinkUI();

// Image upload preview
document.getElementById('banner-img-input').addEventListener('change', function () {
    var preview = document.getElementById('banner-img-preview');
    preview.innerHTML = '';
    if (this.files[0]) {
        var reader = new FileReader();
        reader.onload = function (e) {
            var img = document.createElement('img');
            img.src = e.target.result;
            img.className = 'img-thumbnail';
            img.style.maxHeight = '100px';
            preview.appendChild(img);
        };
        reader.readAsDataURL(this.files[0]);
    }
});
</script>
@endpush
