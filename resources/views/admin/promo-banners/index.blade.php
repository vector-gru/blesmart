@extends('layouts.admin')

@section('title', 'Promo Banners')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Promo Banners</h2>
    <a href="{{ route('admin.promo-banners.create') }}" class="btn btn-primary">
        <i class="fas fa-plus me-1"></i> Add Banner
    </a>
</div>

<div class="card">
    <div class="card-body p-0">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th style="width:60px;">Preview</th>
                    <th>Title / Subtitle</th>
                    <th>Link</th>
                    <th class="text-center">Sort</th>
                    <th class="text-center">Active</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($banners as $banner)
                <tr>
                    {{-- Gradient colour preview --}}
                    <td>
                        <div style="width:52px;height:36px;border-radius:6px;
                                    background:linear-gradient(135deg,{{ $banner->bg_from }},{{ $banner->bg_to }});"></div>
                    </td>
                    <td>
                        <div class="fw-semibold">{{ $banner->title }}</div>
                        @if($banner->subtitle)
                            <small class="text-muted">{{ Str::limit($banner->subtitle, 60) }}</small>
                        @endif
                    </td>
                    <td>
                        <span class="badge bg-secondary text-capitalize">{{ $banner->link_type }}</span>
                        @if($banner->link_value)
                            <code class="ms-1 small">{{ $banner->link_value }}</code>
                        @endif
                    </td>
                    <td class="text-center">{{ $banner->sort_order }}</td>
                    <td class="text-center">
                        <button type="button"
                                class="btn btn-sm {{ $banner->is_active ? 'btn-success' : 'btn-secondary' }} toggle-active-btn"
                                data-id="{{ $banner->id }}"
                                data-url="{{ route('admin.promo-banners.toggle', $banner) }}"
                                data-csrf="{{ csrf_token() }}">
                            {{ $banner->is_active ? 'Active' : 'Inactive' }}
                        </button>
                    </td>
                    <td>
                        <a href="{{ route('admin.promo-banners.edit', $banner) }}"
                           class="btn btn-sm btn-primary me-1">
                            <i class="fas fa-edit"></i>
                        </a>
                        <form method="POST" action="{{ route('admin.promo-banners.destroy', $banner) }}"
                              class="d-inline" onsubmit="return confirm('Delete this banner?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger">
                                <i class="fas fa-trash"></i>
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center text-muted py-4">
                        No banners yet.
                        <a href="{{ route('admin.promo-banners.create') }}">Add one</a>.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-3 text-muted small">
    <i class="fas fa-info-circle me-1"></i>
    Banners are shown in sort-order on the home page between Special Price and New Arrivals.
</div>
@endsection

@push('scripts')
<script>
document.querySelectorAll('.toggle-active-btn').forEach(function (btn) {
    btn.addEventListener('click', function () {
        fetch(this.dataset.url, {
            method: 'PATCH',
            headers: { 'X-CSRF-TOKEN': this.dataset.csrf, 'Accept': 'application/json' }
        })
        .then(function (r) { return r.json(); })
        .then(function (data) {
            btn.textContent = data.is_active ? 'Active' : 'Inactive';
            btn.className = 'btn btn-sm toggle-active-btn ' +
                (data.is_active ? 'btn-success' : 'btn-secondary');
        });
    });
});
</script>
@endpush
