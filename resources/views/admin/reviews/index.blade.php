@extends('layouts.admin')

@section('title', 'Product Reviews')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>
        Product Reviews
        @if($pendingCount > 0)
            <span class="badge bg-warning text-dark ms-2">{{ $pendingCount }} pending</span>
        @endif
    </h2>
</div>

{{-- Status filter tabs --}}
<ul class="nav nav-tabs mb-4">
    <li class="nav-item">
        <a class="nav-link {{ $status === 'pending' ? 'active' : '' }}"
           href="{{ route('admin.reviews.index', ['status' => 'pending']) }}">
            Pending
            @if($pendingCount > 0)
                <span class="badge bg-warning text-dark ms-1">{{ $pendingCount }}</span>
            @endif
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link {{ $status === 'approved' ? 'active' : '' }}"
           href="{{ route('admin.reviews.index', ['status' => 'approved']) }}">
            Approved
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link {{ $status === 'all' ? 'active' : '' }}"
           href="{{ route('admin.reviews.index', ['status' => 'all']) }}">
            All
        </a>
    </li>
</ul>

@if($reviews->isEmpty())
    <div class="text-center py-5 text-muted">
        <i class="fas fa-comment-slash fa-3x mb-3"></i>
        <p class="mb-0">No {{ $status === 'all' ? '' : $status }} reviews.</p>
    </div>
@else
    <div class="card">
        <div class="card-body p-0">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th style="width:20%">Product</th>
                        <th style="width:14%">Customer</th>
                        <th>Comment</th>
                        <th style="width:12%">Submitted</th>
                        <th style="width:10%">Status</th>
                        <th style="width:14%" class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($reviews as $review)
                        <tr id="review-row-{{ $review->id }}">
                            <td class="align-middle">
                                <a href="{{ route('product.show', $review->item_id) }}" target="_blank"
                                   class="text-decoration-none text-dark">
                                    {{ Str::limit($review->product?->item_name ?? '—', 35) }}
                                    <i class="fas fa-external-link-alt fa-xs text-muted ms-1"></i>
                                </a>
                            </td>
                            <td class="align-middle">
                                {{ $review->user?->username ?? '—' }}
                            </td>
                            <td class="align-middle">
                                <span title="{{ $review->comment }}">
                                    {{ Str::limit($review->comment, 90) }}
                                </span>
                            </td>
                            <td class="align-middle text-muted small">
                                {{ $review->created_at->format('d M Y') }}
                            </td>
                            <td class="align-middle">
                                @if($review->is_approved)
                                    <span class="badge bg-success" id="status-badge-{{ $review->id }}">Approved</span>
                                @else
                                    <span class="badge bg-warning text-dark" id="status-badge-{{ $review->id }}">Pending</span>
                                @endif
                            </td>
                            <td class="align-middle text-end">
                                <div class="d-flex gap-2 justify-content-end">
                                    @if(! $review->is_approved)
                                        <button type="button"
                                                class="btn btn-sm btn-success approve-btn"
                                                data-url="{{ route('admin.reviews.approve', $review) }}"
                                                data-id="{{ $review->id }}">
                                            <i class="fas fa-check me-1"></i> Approve
                                        </button>
                                    @endif
                                    <form method="POST"
                                          action="{{ route('admin.reviews.destroy', $review) }}"
                                          onsubmit="return confirm('Delete this review?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-3">
        {{ $reviews->links() }}
    </div>
@endif

@endsection

@push('scripts')
<script>
document.querySelectorAll('.approve-btn').forEach(function (btn) {
    btn.addEventListener('click', function () {
        var url = btn.dataset.url;
        var id  = btn.dataset.id;
        btn.disabled = true;
        btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i>';

        fetch(url, {
            method:  'PATCH',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                'Accept':       'application/json',
            },
        })
        .then(function (r) { return r.json(); })
        .then(function () {
            var badge = document.getElementById('status-badge-' + id);
            if (badge) {
                badge.className  = 'badge bg-success';
                badge.textContent = 'Approved';
            }
            btn.remove();
        })
        .catch(function () {
            btn.disabled = false;
            btn.innerHTML = '<i class="fas fa-check me-1"></i> Approve';
            alert('Could not approve review. Please try again.');
        });
    });
});
</script>
@endpush
