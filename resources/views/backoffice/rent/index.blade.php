@extends('layouts.backoffice')
@section('title', 'Rent Tracker')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="mb-0">Rent Tracker</h2>
    @if(auth()->user()->is_admin)
        <button class="btn btn-outline-secondary btn-sm" data-bs-toggle="modal" data-bs-target="#configModal">
            <i class="fas fa-cog me-1"></i> Configure
        </button>
    @endif
</div>

@if(!$config)
    <div class="alert alert-info">
        <i class="fas fa-info-circle me-2"></i>
        Rent has not been configured yet.
        @if(auth()->user()->is_admin)
            Click <strong>Configure</strong> to set up the monthly amount and start date.
        @endif
    </div>
@else

    {{-- ── Summary Cards ──────────────────────────────────────────── --}}
    @php
        $paidCount     = $payments->count();
        $totalMonths   = $months->count();
        $unpaidCount   = $totalMonths - $paidCount;
        $totalPaid     = $payments->sum('amount_paid');
        $owing         = max(0, $unpaidCount) * $config->monthly_amount;
        $currentKey    = now()->year . '-' . now()->month;
        $currentPaid   = $payments->has($currentKey);
    @endphp

    <div class="row g-3 mb-4">
        <div class="col-sm-6 col-xl-3">
            <div class="card border-0 shadow-sm text-center p-3">
                <div class="text-muted small mb-1">Monthly Rent</div>
                <div class="fw-bold fs-5">{{ \App\Services\BizFormatter::money($config->monthly_amount) }}</div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="card border-0 shadow-sm text-center p-3">
                <div class="text-muted small mb-1">Months Paid</div>
                <div class="fw-bold fs-5 text-success">{{ $paidCount }}</div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="card border-0 shadow-sm text-center p-3 {{ $unpaidCount > 0 ? 'border-danger' : '' }}">
                <div class="text-muted small mb-1">Months Unpaid</div>
                <div class="fw-bold fs-5 {{ $unpaidCount > 0 ? 'text-danger' : 'text-muted' }}">{{ $unpaidCount }}</div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="card border-0 shadow-sm text-center p-3 {{ !$currentPaid ? 'border-warning' : '' }}">
                <div class="text-muted small mb-1">This Month</div>
                <div class="fw-bold fs-5 {{ $currentPaid ? 'text-success' : 'text-warning' }}">
                    {{ $currentPaid ? 'PAID' : 'NOT PAID' }}
                </div>
            </div>
        </div>
    </div>

    {{-- ── Payment Grid ────────────────────────────────────────────── --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-transparent">
            <strong>Payment Grid</strong>
            <span class="ms-2 small text-muted">From {{ $config->start_date->format('F Y') }}
                {{ $config->total_months ? '— ' . $config->total_months . ' months lease' : '(open-ended)' }}
            </span>
        </div>
        <div class="card-body">
            <div class="d-flex flex-wrap gap-2">
                @foreach($months as $slot)
                    @php $isCurrentMonth = $slot->year == now()->year && $slot->month == now()->month; @endphp
                    <div class="biz-rent-cell {{ $slot->isPaid ? 'paid' : ($isCurrentMonth ? 'current' : 'unpaid') }}"
                         title="{{ $slot->label }}{{ $slot->isPaid ? ': ' . \App\Services\BizFormatter::money($slot->payment->amount_paid) . ' paid on ' . $slot->payment->paid_at->format('d M Y') : '' }}">
                        <div class="biz-rent-cell-label">{{ $slot->label }}</div>
                        @if($slot->isPaid)
                            <i class="fas fa-check biz-rent-cell-icon"></i>
                        @else
                            @if(auth()->user()->is_admin)
                                <button type="button" class="btn btn-link p-0 biz-rent-pay-btn"
                                        data-year="{{ $slot->year }}"
                                        data-month="{{ $slot->month }}"
                                        data-label="{{ $slot->label }}"
                                        data-amount="{{ $config->monthly_amount }}"
                                        data-bs-toggle="modal" data-bs-target="#payModal">
                                    <i class="fas fa-plus biz-rent-cell-icon"></i>
                                </button>
                            @else
                                <i class="fas fa-times biz-rent-cell-icon"></i>
                            @endif
                        @endif
                    </div>
                @endforeach
            </div>

            <div class="mt-3 d-flex gap-3 small text-muted">
                <span><span class="biz-rent-legend paid"></span> Paid</span>
                <span><span class="biz-rent-legend current"></span> Current month unpaid</span>
                <span><span class="biz-rent-legend unpaid"></span> Unpaid</span>
            </div>
        </div>
    </div>

    {{-- ── Payment List ────────────────────────────────────────────── --}}
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-transparent"><strong>Payment History</strong></div>
        <div class="card-body table-responsive p-0">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Month</th>
                        <th>Amount Paid</th>
                        <th>Paid On</th>
                        <th>Logged By</th>
                        <th>Notes</th>
                        @if(auth()->user()->is_admin)<th></th>@endif
                    </tr>
                </thead>
                <tbody>
                    @forelse($payments->sortByDesc(fn($p) => $p->year * 100 + $p->month) as $payment)
                        <tr>
                            <td class="fw-semibold">{{ $payment->month_label }}</td>
                            <td class="text-success fw-bold">{{ \App\Services\BizFormatter::money($payment->amount_paid) }}</td>
                            <td class="text-muted small">{{ $payment->paid_at->format('d M Y') }}</td>
                            <td class="small">{{ $payment->loggedBy->full_name }}</td>
                            <td class="text-muted small">{{ Str::limit($payment->notes, 40) ?: '—' }}</td>
                            @if(auth()->user()->is_admin)
                            <td>
                                <form method="POST" action="{{ route('backoffice.rent.payment.destroy', $payment) }}"
                                      onsubmit="return confirm('Remove this payment record?')">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger"><i class="fas fa-trash"></i></button>
                                </form>
                            </td>
                            @endif
                        </tr>
                    @empty
                        <tr><td colspan="{{ auth()->user()->is_admin ? 6 : 5 }}" class="text-center text-muted py-3">No payments recorded yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endif

{{-- ── Log Payment Modal ───────────────────────────────────────────── --}}
@if(auth()->user()->is_admin && $config)
<div class="modal fade" id="payModal" tabindex="-1">
    <div class="modal-dialog modal-sm">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Log Rent Payment</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" action="{{ route('backoffice.rent.payment.store') }}">
                @csrf
                <input type="hidden" name="year"  id="payYear">
                <input type="hidden" name="month" id="payMonth">
                <div class="modal-body">
                    <p class="text-muted small mb-3" id="payLabel"></p>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Amount (FCFA)</label>
                        <input type="number" name="amount_paid" id="payAmount"
                               class="form-control" min="1" step="1" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Date Paid</label>
                        <input type="date" name="paid_at" class="form-control"
                               value="{{ today()->toDateString() }}"
                               max="{{ today()->toDateString() }}" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Notes</label>
                        <input type="text" name="notes" class="form-control" placeholder="Optional…">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary btn-sm" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-success btn-sm">Mark as Paid</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endif

{{-- ── Configure Modal ─────────────────────────────────────────────── --}}
@if(auth()->user()->is_admin)
<div class="modal fade" id="configModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Rent Configuration</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" action="{{ route('backoffice.rent.configure') }}">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Monthly Rent (FCFA)</label>
                        <input type="number" name="monthly_amount" class="form-control"
                               value="{{ $config?->monthly_amount ?? '' }}" min="1" step="1" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Lease Start Date</label>
                        <input type="date" name="start_date" class="form-control"
                               value="{{ $config?->start_date?->toDateString() ?? '' }}" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Total Months (leave blank for open-ended)</label>
                        <input type="number" name="total_months" class="form-control"
                               value="{{ $config?->total_months ?? '' }}" min="1">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Notes</label>
                        <textarea name="notes" class="form-control" rows="2">{{ $config?->notes ?? '' }}</textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary btn-sm" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary btn-sm">Save Configuration</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endif
@endsection

@push('scripts')
<script>
    document.querySelectorAll('.biz-rent-pay-btn').forEach(btn => {
        btn.addEventListener('click', function () {
            document.getElementById('payYear').value   = this.dataset.year;
            document.getElementById('payMonth').value  = this.dataset.month;
            document.getElementById('payLabel').textContent = 'Month: ' + this.dataset.label;
            document.getElementById('payAmount').value = Math.round(parseFloat(this.dataset.amount));
        });
    });
</script>
@endpush
