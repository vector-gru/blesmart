@extends('layouts.backoffice')
@section('title', 'Capital & Investments')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="mb-0">Capital & Investments</h2>
        <small class="text-muted">Track who has invested, how much, and what for.</small>
    </div>
    @if(auth()->user()->is_admin)
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#logCapitalModal">
            <i class="fas fa-plus me-1"></i> Log Investment
        </button>
    @endif
</div>

{{-- ── Grand Total ──────────────────────────────────────────────────────── --}}
<div class="card border-0 shadow-sm mb-4" style="background: linear-gradient(135deg, #1a3a5c 0%, #2a5298 100%);">
    <div class="card-body py-4 text-white text-center">
        <div class="small opacity-75 mb-1 text-uppercase tracking-wide">Total Capital Invested</div>
        <div class="display-6 fw-bold">{{ \App\Services\BizFormatter::money($grandTotal) }}</div>
        <div class="small opacity-75 mt-1">
            {{ $contributors->count() }} {{ Str::plural('contributor', $contributors->count()) }}
            &middot; {{ $entries->total() }} {{ Str::plural('entry', $entries->total()) }}
        </div>
    </div>
</div>

{{-- ── Per-Contributor Breakdown ───────────────────────────────────────── --}}
@if($contributors->isNotEmpty())
<div class="card border-0 shadow-sm mb-4">
    <div class="card-header bg-transparent">
        <strong><i class="fas fa-users me-2 text-primary"></i>By Contributor</strong>
    </div>
    <div class="card-body p-0">
        @foreach($contributors as $c)
            @php
                $pct = $grandTotal > 0 ? round(($c->total_contributed / $grandTotal) * 100, 1) : 0;
            @endphp
            <div class="px-4 py-3 border-bottom">
                <div class="d-flex justify-content-between align-items-center mb-1">
                    <div>
                        <span class="fw-semibold">{{ $c->contributor_name }}</span>
                        @if($c->user_id)
                            <span class="badge bg-primary-subtle text-primary ms-2 small">Partner</span>
                        @endif
                        <span class="text-muted small ms-2">
                            {{ $c->entry_count }} {{ Str::plural('entry', $c->entry_count) }}
                            &middot; last on {{ \Carbon\Carbon::parse($c->last_contribution)->format('d M Y') }}
                        </span>
                    </div>
                    <div class="text-end">
                        <span class="fw-bold text-primary">{{ \App\Services\BizFormatter::money($c->total_contributed) }}</span>
                        <span class="text-muted small ms-2">({{ $pct }}%)</span>
                    </div>
                </div>
                <div class="progress" style="height:5px">
                    <div class="progress-bar bg-primary" style="width:{{ $pct }}%"></div>
                </div>
            </div>
        @endforeach
    </div>
</div>
@endif

{{-- ── Filter ───────────────────────────────────────────────────────────── --}}
<form method="GET" action="{{ route('backoffice.capital.index') }}" class="row g-2 mb-3">
    <div class="col-md-3">
        <select name="contributor_name" class="form-select">
            <option value="">All Contributors</option>
            @foreach($contributorNames as $name)
                <option value="{{ $name }}" {{ request('contributor_name') === $name ? 'selected' : '' }}>
                    {{ $name }}
                </option>
            @endforeach
        </select>
    </div>
    <div class="col-md-3">
        <input type="date" name="date_from" class="form-control" value="{{ request('date_from') }}">
    </div>
    <div class="col-md-3">
        <input type="date" name="date_to" class="form-control" value="{{ request('date_to') }}">
    </div>
    <div class="col-md-3 d-flex gap-2">
        <button type="submit" class="btn btn-outline-primary flex-fill">Filter</button>
        @if(request()->hasAny(['contributor_name', 'date_from', 'date_to']))
            <a href="{{ route('backoffice.capital.index') }}" class="btn btn-outline-secondary">Clear</a>
        @endif
    </div>
</form>

{{-- ── Entry List ───────────────────────────────────────────────────────── --}}
<div class="card border-0 shadow-sm">
    <div class="card-header bg-transparent">
        <strong><i class="fas fa-list me-2 text-secondary"></i>All Entries</strong>
    </div>
    <div class="card-body table-responsive p-0">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Date</th>
                    <th>Contributor</th>
                    <th>Amount</th>
                    <th>Purpose</th>
                    <th>Notes</th>
                    <th>Logged By</th>
                    @if(auth()->user()->is_admin)<th></th>@endif
                </tr>
            </thead>
            <tbody>
                @forelse($entries as $entry)
                    <tr>
                        <td class="text-muted small">{{ $entry->contributed_at->format('d M Y') }}</td>
                        <td>
                            <span class="fw-semibold">{{ $entry->contributor_name }}</span>
                            @if($entry->user_id)
                                <span class="badge bg-primary-subtle text-primary ms-1 small">Partner</span>
                            @endif
                        </td>
                        <td class="fw-bold text-primary">{{ \App\Services\BizFormatter::money($entry->amount) }}</td>
                        <td>
                            @if($entry->purpose)
                                <span class="badge bg-secondary-subtle text-secondary">{{ $entry->purpose }}</span>
                            @else
                                <span class="text-muted small">—</span>
                            @endif
                        </td>
                        <td class="text-muted small">{{ Str::limit($entry->notes, 50) ?: '—' }}</td>
                        <td class="small text-muted">{{ $entry->loggedBy->full_name }}</td>
                        @if(auth()->user()->is_admin)
                        <td>
                            <form method="POST" action="{{ route('backoffice.capital.destroy', $entry) }}"
                                  onsubmit="return confirm('Delete this capital entry?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </td>
                        @endif
                    </tr>
                @empty
                    <tr>
                        <td colspan="{{ auth()->user()->is_admin ? 7 : 6 }}"
                            class="text-center text-muted py-4">
                            No capital entries yet.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@if($entries->hasPages())
    <div class="d-flex justify-content-center mt-3">{{ $entries->links() }}</div>
@endif

{{-- ── Log Investment Modal (admin only) ───────────────────────────────── --}}
@if(auth()->user()->is_admin)
<div class="modal fade" id="logCapitalModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Log Investment</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" action="{{ route('backoffice.capital.store') }}">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">
                            Contributor Name <span class="text-danger">*</span>
                        </label>

                        {{-- If selecting a known partner, auto-fill the name --}}
                        <select id="partnerSelect" class="form-select mb-2">
                            <option value="">— Pick a partner/admin or type a name below —</option>
                            @foreach($partners as $p)
                                <option value="{{ $p->first_name ? trim($p->first_name . ' ' . $p->last_name) : $p->username }}"
                                        data-user-id="{{ $p->id }}">
                                    {{ $p->first_name ? trim($p->first_name . ' ' . $p->last_name) : $p->username }}
                                </option>
                            @endforeach
                        </select>

                        <input type="text" name="contributor_name" id="contributorNameInput"
                               class="form-control @error('contributor_name') is-invalid @enderror"
                               value="{{ old('contributor_name') }}"
                               placeholder="Or type any name (external investor, etc.)" required>
                        <div class="form-text">Type freely or pick from the list above to auto-fill.</div>
                        @error('contributor_name')<div class="invalid-feedback">{{ $message }}</div>@enderror

                        {{-- Hidden field linked to system user (auto-filled when partner is chosen) --}}
                        <input type="hidden" name="user_id" id="contributorUserId"
                               value="{{ old('user_id') }}">
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">
                            Amount (FCFA) <span class="text-danger">*</span>
                        </label>
                        <input type="number" name="amount"
                               class="form-control @error('amount') is-invalid @enderror"
                               value="{{ old('amount') }}" min="1" step="1" required>
                        @error('amount')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">
                            Date <span class="text-danger">*</span>
                        </label>
                        <input type="date" name="contributed_at"
                               class="form-control @error('contributed_at') is-invalid @enderror"
                               value="{{ old('contributed_at', today()->toDateString()) }}"
                               max="{{ today()->toDateString() }}" required>
                        @error('contributed_at')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Purpose</label>
                        <input type="text" name="purpose"
                               class="form-control @error('purpose') is-invalid @enderror"
                               value="{{ old('purpose') }}"
                               placeholder="e.g. Initial capital, Stock top-up, Renovation…">
                        @error('purpose')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Notes</label>
                        <textarea name="notes" class="form-control" rows="2"
                                  placeholder="Any extra details…">{{ old('notes') }}</textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary btn-sm"
                            data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary btn-sm">
                        <i class="fas fa-save me-1"></i> Save Entry
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endif
@endsection

@push('scripts')
@if(auth()->user()->is_admin)
<script>
(function () {
    const partnerSelect    = document.getElementById('partnerSelect');
    const nameInput        = document.getElementById('contributorNameInput');
    const userIdInput      = document.getElementById('contributorUserId');

    // When a partner is selected from the list, auto-fill the name input
    // and store their user ID. The user can still override the name.
    partnerSelect.addEventListener('change', function () {
        const opt = this.options[this.selectedIndex];
        if (opt.value) {
            nameInput.value   = opt.value;
            userIdInput.value = opt.dataset.userId || '';
        } else {
            userIdInput.value = '';
        }
    });

    // If the user edits the name manually after picking a partner,
    // clear the user_id link since it no longer matches reliably.
    nameInput.addEventListener('input', function () {
        partnerSelect.value = '';
        userIdInput.value   = '';
    });
})();
</script>
@endif
@endpush
