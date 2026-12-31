@extends('layouts.backoffice')
@section('title', 'Akawo — Daily Collection')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="mb-0">Akawo</h2>
            <small class="text-muted">Daily collection tracker</small>
        </div>
        @if(auth()->user()->is_admin)
            <div class="d-flex gap-2">
                <button class="btn btn-outline-secondary btn-sm" data-bs-toggle="modal" data-bs-target="#institutionsModal">
                    <i class="fas fa-university me-1"></i> Institutions
                </button>
                <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#logEntryModal">
                    <i class="fas fa-plus me-1"></i> Log Entry
                </button>
            </div>
        @endif
    </div>

    {{-- ── Summary Cards ─────────────────────────────────────────────────── --}}
    <div class="row g-3 mb-4">
        <div class="col-sm-6 col-xl-4">
            <div class="card border-0 shadow-sm text-center p-3">
                <div class="text-muted small mb-1">Grand Total (All Time)</div>
                <div class="fw-bold fs-5 text-info">{{ \App\Services\BizFormatter::money($grandTotal) }}</div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-4">
            <div class="card border-0 shadow-sm text-center p-3">
                <div class="text-muted small mb-1">This Month</div>
                <div class="fw-bold fs-5 text-primary">{{ \App\Services\BizFormatter::money($monthTotal) }}</div>
            </div>
        </div>
        <div class="col-sm-12 col-xl-4">
            <div class="card border-0 shadow-sm p-3">
                <div class="text-muted small mb-2">By Institution</div>
                @forelse($institutions as $inst)
                    <div class="d-flex justify-content-between align-items-center small">
                        <span class="{{ !$inst->is_active ? 'text-muted' : '' }}">
                            {{ $inst->name }}
                            @if(!$inst->is_active)<span
                            class="badge bg-secondary-subtle text-secondary ms-1">inactive</span>@endif
                        </span>
                        <strong>{{ \App\Services\BizFormatter::money($inst->entries_sum_amount ?? 0) }}</strong>
                    </div>
                @empty
                    <div class="text-muted small">No institutions yet.</div>
                @endforelse
            </div>
        </div>
    </div>

    {{-- ── Filter ───────────────────────────────────────────────────────── --}}
    <form method="GET" action="{{ route('backoffice.akawo.index') }}" class="row g-2 mb-3">
        <div class="col-md-3">
            <select name="institution_id" class="form-select">
                <option value="">All Institutions</option>
                @foreach($institutions as $inst)
                    <option value="{{ $inst->id }}" {{ request('institution_id') == $inst->id ? 'selected' : '' }}>
                        {{ $inst->name }}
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
            @if(request()->hasAny(['institution_id', 'date_from', 'date_to']))
                <a href="{{ route('backoffice.akawo.index') }}" class="btn btn-outline-secondary">Clear</a>
            @endif
        </div>
    </form>

    {{-- ── Entries Table ────────────────────────────────────────────────── --}}
    <div class="card border-0 shadow-sm">
        <div class="card-body table-responsive p-0">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Date</th>
                        <th>Institution</th>
                        <th>Agent</th>
                        <th>Amount</th>
                        <th>Logged By</th>
                        <th>Notes</th>
                        @if(auth()->user()->is_admin)
                        <th></th>@endif
                    </tr>
                </thead>
                <tbody>
                    @forelse($entries as $entry)
                        <tr>
                            <td class="text-muted small">{{ $entry->entry_date->format('d M Y') }}</td>
                            <td class="fw-semibold">{{ $entry->institution->name }}</td>
                            <td class="text-muted small">{{ $entry->institution->agent_name ?? '—' }}</td>
                            <td class="fw-bold text-info">{{ \App\Services\BizFormatter::money($entry->amount) }}</td>
                            <td class="small">{{ $entry->loggedBy->full_name }}</td>
                            <td class="text-muted small">{{ Str::limit($entry->notes, 40) ?: '—' }}</td>
                            @if(auth()->user()->is_admin)
                                <td>
                                    <form method="POST" action="{{ route('backoffice.akawo.destroy', $entry) }}"
                                        onsubmit="return confirm('Delete this entry?')">
                                        @csrf @method('DELETE')
                                        <button class="btn btn-sm btn-outline-danger"><i class="fas fa-trash"></i></button>
                                    </form>
                                </td>
                            @endif
                        </tr>
                    @empty
                        <tr>
                            <td colspan="{{ auth()->user()->is_admin ? 7 : 6 }}" class="text-center text-muted py-4">
                                No akawo entries found.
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

    {{-- ── Log Entry Modal ─────────────────────────────────────────────── --}}
    @if(auth()->user()->is_admin)
        <div class="modal fade" id="logEntryModal" tabindex="-1">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Log Akawo Entry</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <form method="POST" action="{{ route('backoffice.akawo.store') }}">
                        @csrf
                        <div class="modal-body">
                            <div class="mb-3">
                                <label class="form-label fw-semibold">Institution</label>
                                <select name="biz_akawo_institution_id" class="form-select" required>
                                    <option value="">— Select institution —</option>
                                    @foreach($institutions->where('is_active', true) as $inst)
                                        <option value="{{ $inst->id }}">{{ $inst->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-semibold">Amount (FCFA)</label>
                                <input type="number" name="amount" class="form-control" min="1" step="1" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-semibold">Date</label>
                                <input type="date" name="entry_date" class="form-control" value="{{ today()->toDateString() }}"
                                    max="{{ today()->toDateString() }}" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-semibold">Notes</label>
                                <input type="text" name="notes" class="form-control" placeholder="Optional…">
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-outline-secondary btn-sm"
                                data-bs-dismiss="modal">Cancel</button>
                            <button type="submit" class="btn btn-primary btn-sm">Save Entry</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        {{-- ── Institutions Modal ───────────────────────────────────────────── --}}
        <div class="modal fade" id="institutionsModal" tabindex="-1">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Manage Institutions</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <table class="table table-sm align-middle mb-4">
                            <thead>
                                <tr>
                                    <th>Name</th>
                                    <th>Agent</th>
                                    <th>Total</th>
                                    <th>Status</th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($institutions as $inst)
                                    <tr>
                                        <td class="fw-semibold">{{ $inst->name }}</td>
                                        <td class="text-muted small">{{ $inst->agent_name ?? '—' }}</td>
                                        <td class="small">{{ \App\Services\BizFormatter::money($inst->entries_sum_amount ?? 0) }}
                                        </td>
                                        <td>
                                            <form method="POST" action="{{ route('backoffice.akawo.institutions.toggle', $inst) }}">
                                                @csrf @method('PATCH')
                                                <button class="btn btn-sm btn-{{ $inst->is_active ? 'success' : 'secondary' }}">
                                                    {{ $inst->is_active ? 'Active' : 'Inactive' }}
                                                </button>
                                            </form>
                                        </td>
                                        <td>
                                            <button class="btn btn-sm btn-outline-primary edit-inst-btn" data-id="{{ $inst->id }}"
                                                data-name="{{ $inst->name }}" data-agent="{{ $inst->agent_name }}"
                                                data-notes="{{ $inst->notes }}">
                                                <i class="fas fa-edit"></i>
                                            </button>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>

                        <hr>
                        <h6>Add New Institution</h6>
                        <form method="POST" action="{{ route('backoffice.akawo.institutions.store') }}">
                            @csrf
                            <div class="row g-2">
                                <div class="col-md-5">
                                    <input type="text" name="name" class="form-control form-control-sm"
                                        placeholder="Institution name" required>
                                </div>
                                <div class="col-md-4">
                                    <input type="text" name="agent_name" class="form-control form-control-sm"
                                        placeholder="Agent name (optional)">
                                </div>
                                <div class="col-md-3">
                                    <button class="btn btn-sm btn-primary w-100">Add</button>
                                </div>
                            </div>
                        </form>

                        {{-- Edit form (hidden until Edit is clicked) --}}
                        <div id="editInstForm" class="mt-3 d-none">
                            <hr>
                            <h6>Edit Institution</h6>
                            <form method="POST" id="editInstFormTag" action="">
                                @csrf @method('PATCH')
                                <div class="row g-2">
                                    <div class="col-md-5">
                                        <input type="text" name="name" id="editInstName" class="form-control form-control-sm"
                                            required>
                                    </div>
                                    <div class="col-md-4">
                                        <input type="text" name="agent_name" id="editInstAgent"
                                            class="form-control form-control-sm" placeholder="Agent name">
                                    </div>
                                    <div class="col-md-3">
                                        <button class="btn btn-sm btn-success w-100">Update</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif
@endsection

@push('scripts')
    <script>
        { { --Base URL rendered server - side so it survives any future prefix change-- } }
        const institutionUpdateBase = "{{ rtrim(route('backoffice.akawo.institutions.update', ['institution' => '__ID__']), '') }}";

        document.querySelectorAll('.edit-inst-btn').forEach(btn => {
            btn.addEventListener('click', function () {
                document.getElementById('editInstName').value = this.dataset.name;
                document.getElementById('editInstAgent').value = this.dataset.agent || '';
                document.getElementById('editInstFormTag').action =
                    institutionUpdateBase.replace('__ID__', this.dataset.id);
                document.getElementById('editInstForm').classList.remove('d-none');
            });
        });
    </script>
@endpush