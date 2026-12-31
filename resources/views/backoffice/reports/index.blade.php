@extends('layouts.backoffice')
@section('title', 'Reports')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="mb-0">Reports & Analytics</h2>
</div>

{{-- ── Date Range Filter ─────────────────────────────────────────────── --}}
<form method="GET" action="{{ route('backoffice.reports.index') }}" class="row g-2 mb-4">
    <div class="col-md-3">
        <label class="form-label small fw-semibold">From</label>
        <input type="date" name="date_from" class="form-control"
               value="{{ $from->toDateString() }}">
    </div>
    <div class="col-md-3">
        <label class="form-label small fw-semibold">To</label>
        <input type="date" name="date_to" class="form-control"
               value="{{ $to->toDateString() }}">
    </div>
    <div class="col-md-2 d-flex align-items-end">
        <button type="submit" class="btn btn-outline-primary w-100">Apply</button>
    </div>
    <div class="col-md-4 d-flex align-items-end gap-2">
        <a href="{{ route('backoffice.reports.index') }}?date_from={{ now()->startOfMonth()->toDateString() }}&date_to={{ now()->toDateString() }}"
           class="btn btn-sm btn-outline-secondary">This Month</a>
        <a href="{{ route('backoffice.reports.index') }}?date_from={{ now()->startOfYear()->toDateString() }}&date_to={{ now()->toDateString() }}"
           class="btn btn-sm btn-outline-secondary">This Year</a>
    </div>
</form>

{{-- ── P&L Summary ───────────────────────────────────────────────────── --}}
<div class="row g-3 mb-4">
    <div class="col-sm-6 col-xl-3">
        <div class="card border-0 shadow-sm text-center p-3">
            <div class="text-muted small mb-1">Total Sales</div>
            <div class="fw-bold fs-5 text-success">{{ \App\Services\BizFormatter::money($totalSales) }}</div>
            <div class="text-muted" style="font-size:11px">{{ $totalSalesQty }} transaction(s)</div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="card border-0 shadow-sm text-center p-3">
            <div class="text-muted small mb-1">Cost of Goods Sold</div>
            <div class="fw-bold fs-5 text-warning">{{ \App\Services\BizFormatter::money($costOfGoodsSold) }}</div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="card border-0 shadow-sm text-center p-3">
            <div class="text-muted small mb-1">Gross Profit</div>
            <div class="fw-bold fs-5 {{ $grossProfit >= 0 ? 'text-success' : 'text-danger' }}">
                {{ \App\Services\BizFormatter::money($grossProfit) }}
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="card border-0 shadow-sm text-center p-3 {{ $netProfit < 0 ? 'border-danger' : '' }}">
            <div class="text-muted small mb-1">Net Profit (after expenses)</div>
            <div class="fw-bold fs-5 {{ $netProfit >= 0 ? 'text-success' : 'text-danger' }}">
                {{ \App\Services\BizFormatter::money($netProfit) }}
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    {{-- ── Top Products by Qty ──────────────────────────────────────── --}}
    <div class="col-lg-6">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-transparent">
                <strong><i class="fas fa-trophy me-2 text-warning"></i>Best Sellers (by Quantity)</strong>
            </div>
            <div class="card-body">
                @forelse($topByQty as $i => $item)
                    @php $maxQty = $topByQty->first()->total_qty; @endphp
                    <div class="mb-2">
                        <div class="d-flex justify-content-between small mb-1">
                            <span class="fw-semibold">{{ $loop->iteration }}. {{ $item->product?->name ?? 'Deleted product' }}</span>
                            <span class="text-muted">{{ $item->total_qty }} units</span>
                        </div>
                        <div class="progress" style="height:6px">
                            <div class="progress-bar bg-primary"
                                 style="width:{{ $maxQty > 0 ? round(($item->total_qty / $maxQty) * 100) : 0 }}%"></div>
                        </div>
                    </div>
                @empty
                    <div class="text-muted text-center py-3 small">No sales data in this period.</div>
                @endforelse
            </div>
        </div>
    </div>

    {{-- ── Top Products by Revenue ──────────────────────────────────── --}}
    <div class="col-lg-6">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-transparent">
                <strong><i class="fas fa-coins me-2 text-success"></i>Best Sellers (by Revenue)</strong>
            </div>
            <div class="card-body">
                @forelse($topByRevenue as $item)
                    @php $maxRev = $topByRevenue->first()->total_revenue; @endphp
                    <div class="mb-2">
                        <div class="d-flex justify-content-between small mb-1">
                            <span class="fw-semibold">{{ $loop->iteration }}. {{ $item->product?->name ?? 'Deleted product' }}</span>
                            <span class="text-muted">{{ \App\Services\BizFormatter::money($item->total_revenue) }}</span>
                        </div>
                        <div class="progress" style="height:6px">
                            <div class="progress-bar bg-success"
                                 style="width:{{ $maxRev > 0 ? round(($item->total_revenue / $maxRev) * 100) : 0 }}%"></div>
                        </div>
                    </div>
                @empty
                    <div class="text-muted text-center py-3 small">No sales data in this period.</div>
                @endforelse
            </div>
        </div>
    </div>

    {{-- ── Daily Sales Chart ────────────────────────────────────────── --}}
    <div class="col-12">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-transparent">
                <strong><i class="fas fa-chart-bar me-2 text-primary"></i>Daily Sales</strong>
            </div>
            <div class="card-body">
                @if($dailySales->isEmpty())
                    <div class="text-muted text-center py-3 small">No sales data in this period.</div>
                @else
                    @php $maxDaily = $dailySales->max('total'); @endphp
                    <div class="d-flex align-items-end gap-1" style="height:120px; overflow-x:auto">
                        @foreach($dailySales as $day)
                            @php $h = $maxDaily > 0 ? max(4, round(($day->total / $maxDaily) * 110)) : 4; @endphp
                            <div class="d-flex flex-column align-items-center flex-shrink-0" style="min-width:30px"
                                 title="{{ $day->date }}: {{ \App\Services\BizFormatter::money($day->total) }}">
                                <div class="bg-primary rounded-top w-100" style="height:{{ $h }}px"></div>
                                <div class="text-muted mt-1" style="font-size:9px; writing-mode:vertical-rl">
                                    {{ \Carbon\Carbon::parse($day->date)->format('d M') }}
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </div>

    {{-- ── Expenses by Category ─────────────────────────────────────── --}}
    <div class="col-lg-6">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-transparent">
                <strong><i class="fas fa-receipt me-2 text-danger"></i>Expenses by Category</strong>
                <span class="text-muted small ms-2">Total: {{ \App\Services\BizFormatter::money($totalExpenses) }}</span>
            </div>
            <div class="card-body">
                @forelse($expensesByCategory->where('expenses_sum_amount', '>', 0) as $cat)
                    @php $pct = $totalExpenses > 0 ? round(($cat->expenses_sum_amount / $totalExpenses) * 100) : 0; @endphp
                    <div class="mb-2">
                        <div class="d-flex justify-content-between small mb-1">
                            <span>
                                <span class="badge bg-{{ $cat->color }} me-1">●</span>
                                {{ $cat->name }}
                            </span>
                            <span class="text-muted">
                                {{ \App\Services\BizFormatter::money($cat->expenses_sum_amount) }}
                                <small>({{ $pct }}%)</small>
                            </span>
                        </div>
                        <div class="progress" style="height:6px">
                            <div class="progress-bar bg-{{ $cat->color }}" style="width:{{ $pct }}%"></div>
                        </div>
                    </div>
                @empty
                    <div class="text-muted text-center py-3 small">No expenses in this period.</div>
                @endforelse
            </div>
        </div>
    </div>

    {{-- ── Stock Value ──────────────────────────────────────────────── --}}
    <div class="col-lg-6">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-transparent">
                <strong><i class="fas fa-boxes me-2 text-secondary"></i>Current Stock Value</strong>
            </div>
            <div class="card-body">
                <div class="row text-center">
                    <div class="col-6">
                        <div class="text-muted small mb-1">At Buying Price</div>
                        <div class="fw-bold fs-5 text-warning">
                            {{ \App\Services\BizFormatter::money($stockValue->buying_value ?? 0) }}
                        </div>
                        <div class="text-muted" style="font-size:11px">What you paid for it</div>
                    </div>
                    <div class="col-6">
                        <div class="text-muted small mb-1">At Selling Price</div>
                        <div class="fw-bold fs-5 text-success">
                            {{ \App\Services\BizFormatter::money($stockValue->selling_value ?? 0) }}
                        </div>
                        <div class="text-muted" style="font-size:11px">Potential revenue</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
