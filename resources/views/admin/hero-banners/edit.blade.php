@extends('layouts.admin')
@section('title', $banner->exists ? 'Edit Hero Banner' : 'New Hero Banner')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>{{ $banner->exists ? 'Edit Hero Banner' : 'New Hero Banner' }}</h2>
    <a href="{{ route('admin.hero-banners.index') }}" class="btn btn-outline-secondary">
        <i class="fas fa-arrow-left me-1"></i> Back
    </a>
</div>

<form method="POST"
      action="{{ $banner->exists ? route('admin.hero-banners.update', $banner) : route('admin.hero-banners.store') }}"
      enctype="multipart/form-data">
    @csrf
    @if($banner->exists) @method('PUT') @endif

    <div class="row g-4">
        <div class="col-lg-7">
            <div class="card mb-4">
                <div class="card-header"><h6 class="mb-0">Content</h6></div>
                <div class="card-body">
                    <div class="mb-3">
                        <label class="form-label">Label <small class="text-muted">(small text above title)</small></label>
                        <input type="text" name="label" class="form-control"
                               value="{{ old('label', $banner->label) }}"
                               placeholder="e.g. Mobile Ready · Just Arrived · Limited Offer">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Title *</label>
                        <input type="text" name="title" class="form-control @error('title') is-invalid @enderror"
                               value="{{ old('title', $banner->title) }}"
                               placeholder="e.g. Xiaomi Redmi Note 5" required>
                        @error('title')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Description</label>
                        <textarea name="description" class="form-control" rows="3"
                                  placeholder="Short supporting paragraph">{{ old('description', $banner->description) }}</textarea>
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

            <div class="card mb-4">
                <div class="card-header"><h6 class="mb-0">Link Destination</h6></div>
                <div class="card-body">
                    <div class="mb-3">
                        <select name="link_type" id="link_type" class="form-select">
                            <option value="shop"  {{ old('link_type', $banner->link_type) === 'shop'  ? 'selected':'' }}>Shop All</option>
                            <option value="tag"   {{ old('link_type', $banner->link_type) === 'tag'   ? 'selected':'' }}>Marketing Tag</option>
                            <option value="cat"   {{ old('link_type', $banner->link_type) === 'cat'   ? 'selected':'' }}>Product Category</option>
                            <option value="url"   {{ old('link_type', $banner->link_type) === 'url'   ? 'selected':'' }}>Custom URL</option>
                        </select>
                    </div>
                    <div id="lv_wrap">
                        <input type="text" name="link_value" id="link_value" class="form-control"
                               value="{{ old('link_value', $banner->link_value) }}"
                               placeholder="e.g. top_sale">
                        <small class="text-muted" id="lv_hint"></small>
                    </div>
                    <div class="mt-3">
                        <div class="form-check">
                            <input type="checkbox" class="form-check-input" name="is_active" id="is_active" value="1"
                                   {{ old('is_active', $banner->is_active ?? true) ? 'checked':'' }}>
                            <label class="form-check-label" for="is_active">Active</label>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-5">
            <div class="card mb-4">
                <div class="card-header"><h6 class="mb-0">Background Gradient + Theme</h6></div>
                <div class="card-body">
                    <div class="row g-3 mb-3">
                        <div class="col-6">
                            <label class="form-label">Start Colour</label>
                            <input type="color" name="bg_from" class="form-control form-control-color w-100" id="bg_from"
                                   value="{{ old('bg_from', $banner->bg_from ?? '#e0f7fa') }}">
                        </div>
                        <div class="col-6">
                            <label class="form-label">End Colour</label>
                            <input type="color" name="bg_to" class="form-control form-control-color w-100" id="bg_to"
                                   value="{{ old('bg_to', $banner->bg_to ?? '#00bcd4') }}">
                        </div>
                    </div>
                    <div id="grad-preview" style="height:52px;border-radius:8px;margin-bottom:.75rem;
                            background:linear-gradient(135deg,
                                {{ old('bg_from', $banner->bg_from ?? '#e0f7fa') }},
                                {{ old('bg_to',   $banner->bg_to   ?? '#00bcd4') }});
                            transition:background .3s;"></div>
                    <div class="mb-3">
                        <label class="form-label">Text Theme *</label>
                        <select name="theme" class="form-select">
                            <option value="light" {{ old('theme', $banner->theme ?? 'light') === 'light' ? 'selected':'' }}>
                                Light — dark text (use with pale/light gradients)
                            </option>
                            <option value="dark" {{ old('theme', $banner->theme) === 'dark' ? 'selected':'' }}>
                                Dark — white text (use with vivid/dark gradients)
                            </option>
                        </select>
                    </div>
                </div>
            </div>

            <div class="card mb-4">
                <div class="card-header"><h6 class="mb-0">Product Image (optional)</h6></div>
                <div class="card-body">
                    @if($banner->exists && $banner->image_path)
                        <img src="{{ $banner->image_url }}" class="img-thumbnail mb-2" style="max-height:120px;" alt="current">
                    @endif
                    <input type="file" name="image" class="form-control" accept="image/*" id="img-input">
                    <div id="img-preview" class="mt-2"></div>
                    <small class="text-muted">Displayed on the right side of the banner (desktop).<br>
                    Works best with a transparent-background PNG.</small>
                </div>
            </div>
        </div>
    </div>

    <div class="d-flex gap-2">
        <button type="submit" class="btn btn-primary px-4">
            <i class="fas fa-save me-1"></i> {{ $banner->exists ? 'Save Changes' : 'Create Banner' }}
        </button>
        <a href="{{ route('admin.hero-banners.index') }}" class="btn btn-secondary">Cancel</a>
    </div>
</form>
@endsection

@push('scripts')
<script>
var bgFrom = document.getElementById('bg_from');
var bgTo   = document.getElementById('bg_to');
var prev   = document.getElementById('grad-preview');
function updatePrev() { prev.style.background='linear-gradient(135deg,'+bgFrom.value+','+bgTo.value+')'; }
bgFrom.addEventListener('input', updatePrev);
bgTo.addEventListener('input', updatePrev);

var hints = {
    tag:  { placeholder:'e.g. top_sale', hint:'top_sale | special_price | new_arrival | fairly_used' },
    cat:  { placeholder:'e.g. smartphones', hint:'Category slug from Admin → Categories' },
    url:  { placeholder:'https://…', hint:'Full URL to any page' },
    shop: { placeholder:'', hint:'' },
};
var lt = document.getElementById('link_type');
var lv = document.getElementById('link_value');
var lh = document.getElementById('lv_hint');
var lw = document.getElementById('lv_wrap');
function updateLink() {
    var v = lt.value;
    lw.style.display = v === 'shop' ? 'none' : '';
    if (v !== 'shop') { lv.placeholder = hints[v].placeholder; lh.textContent = hints[v].hint; }
}
lt.addEventListener('change', updateLink);
updateLink();

document.getElementById('img-input').addEventListener('change', function() {
    var p = document.getElementById('img-preview'); p.innerHTML='';
    if (this.files[0]) {
        var r = new FileReader();
        r.onload = function(e) { p.innerHTML='<img src="'+e.target.result+'" class="img-thumbnail" style="max-height:90px;">'; };
        r.readAsDataURL(this.files[0]);
    }
});
</script>
@endpush
