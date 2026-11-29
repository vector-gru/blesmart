@extends('layouts.admin')
@section('title', 'Hero Banners')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Hero Banners <small class="text-muted fs-6">(top of home page)</small></h2>
    <a href="{{ route('admin.hero-banners.create') }}" class="btn btn-primary">
        <i class="fas fa-plus me-1"></i> Add Banner
    </a>
</div>

<div class="card">
    <div class="card-body p-0">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th style="width:70px;">Preview</th>
                    <th>Label / Title</th>
                    <th>Link</th>
                    <th class="text-center">Theme</th>
                    <th class="text-center">Sort</th>
                    <th class="text-center">Active</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($banners as $banner)
                <tr>
                    <td>
                        <div style="width:60px;height:38px;border-radius:6px;
                                    background:linear-gradient(135deg,{{ $banner->bg_from }},{{ $banner->bg_to }});"></div>
                    </td>
                    <td>
                        @if($banner->label)
                            <div class="text-muted small text-uppercase" style="font-size:11px;letter-spacing:1px;">
                                {{ $banner->label }}
                            </div>
                        @endif
                        <div class="fw-semibold">{{ Str::limit($banner->title, 55) }}</div>
                    </td>
                    <td>
                        <span class="badge bg-secondary text-capitalize">{{ $banner->link_type }}</span>
                        @if($banner->link_value)
                            <code class="ms-1 small">{{ $banner->link_value }}</code>
                        @endif
                    </td>
                    <td class="text-center">
                        <span class="badge {{ $banner->theme === 'dark' ? 'bg-dark' : 'bg-light text-dark border' }}">
                            {{ ucfirst($banner->theme) }}
                        </span>
                    </td>
                    <td class="text-center">{{ $banner->sort_order }}</td>
                    <td class="text-center">
                        <button type="button"
                                class="btn btn-sm {{ $banner->is_active ? 'btn-success' : 'btn-secondary' }} toggle-btn"
                                data-id="{{ $banner->id }}"
                                data-url="{{ route('admin.hero-banners.toggle', $banner) }}"
                                data-csrf="{{ csrf_token() }}">
                            {{ $banner->is_active ? 'Active' : 'Inactive' }}
                        </button>
                    </td>
                    <td>
                        <a href="{{ route('admin.hero-banners.edit', $banner) }}" class="btn btn-sm btn-primary me-1">
                            <i class="fas fa-edit"></i>
                        </a>
                        <form method="POST" action="{{ route('admin.hero-banners.destroy', $banner) }}"
                              class="d-inline" onsubmit="return confirm('Delete this banner?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger"><i class="fas fa-trash"></i></button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="7" class="text-center text-muted py-4">No hero banners yet. <a href="{{ route('admin.hero-banners.create') }}">Add one</a>.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
<p class="mt-2 text-muted small"><i class="fas fa-info-circle me-1"></i>These appear as the full-width carousel at the top of the home page.</p>
@endsection
@push('scripts')
<script>
document.querySelectorAll('.toggle-btn').forEach(function(btn) {
    btn.addEventListener('click', function() {
        fetch(this.dataset.url, { method:'PATCH', headers:{'X-CSRF-TOKEN':this.dataset.csrf,'Accept':'application/json'} })
        .then(r => r.json())
        .then(data => {
            btn.textContent = data.is_active ? 'Active' : 'Inactive';
            btn.className = 'btn btn-sm toggle-btn ' + (data.is_active ? 'btn-success' : 'btn-secondary');
        });
    });
});
</script>
@endpush
