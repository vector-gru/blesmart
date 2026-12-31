@extends('layouts.backoffice')
@section('title', 'Dashboard')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="mb-0">Dashboard</h2>
            <small class="text-muted">{{ now()->format('l, d M Y') }}</small>
        </div>
        @if(auth()->user()->is_admin)
            <a href="{{ route('backoffice.sales.create') }}" class="btn btn-primary">
                <i class="fas fa-plus me-1"></i> Log Sale
            </a>
        @endif
    </div>

    {{-- ── Stat Cards ──────────────────────────────────────────────────────── --}}
    <div class="row g-3 mb-4">
        <div class="col-sm-6 col-xl-4">
            <div class="card biz-stat-card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <div class="biz-stat-label">Today's Sales</div>
                            <div class="biz-stat-value text-success">{{ \App\Services\BizFormatter::money($salesToday) }}
                            </div>
                        </div>
                        <span class="biz-stat-icon bg-success-subtle text-success">
                            <i class="fas fa-cash-register"></i>
                        </span>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-4">
            <div class="card biz-stat-card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <div class="biz-stat-label">This Month's Sales</div>
                            <div class="biz-stat-value text-primary">{{ \App\Services\BizFormatter::money($salesMonth) }}
                            </div>
                        </div>
                        <span class="biz-stat-icon bg-primary-subtle text-primary">
                            <i class="fas fa-chart-line"></i>
                        </span>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-4">
            <div class="card biz-stat-card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <div class="biz-stat-label">This Month's Expenses</div>
                            <div class="biz-stat-value text-danger">{{ \App\Services\BizFormatter::money($expensesMonth) }}
                            </div>
                        </div>
                        <span class="biz-stat-icon bg-danger-subtle text-danger">
                            <i class="fas fa-receipt"></i>
                        </span>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-4">
            <div class="card biz-stat-card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <div class="biz-stat-label">Akawo Balance (All Time)</div>
                            <div class="biz-stat-value text-info">{{ \App\Services\BizFormatter::money($akawoTotal) }}</div>
                        </div>
                        <span class="biz-stat-icon bg-info-subtle text-info">
                            <i class="fas fa-piggy-bank"></i>
                        </span>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-4">
            <div class="card biz-stat-card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <div class="biz-stat-label">Total Capital Invested</div>
                            <div class="biz-stat-value text-primary">{{ \App\Services\BizFormatter::money($capitalTotal) }}
                            </div>
                        </div>
                        <span class="biz-stat-icon bg-primary-subtle text-primary">
                            <i class="fas fa-hand-holding-usd"></i>
                        </span>
                    </div>
                    <a href="{{ route('backoffice.capital.index') }}" class="stretched-link"></a>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-4">
            <div class="card biz-stat-card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <div class="biz-stat-label">Total Products</div>
                            <div class="biz-stat-value">{{ $totalProducts }}</div>
                        </div>
                        <span class="biz-stat-icon bg-secondary-subtle text-secondary">
                            <i class="fas fa-boxes"></i>
                        </span>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-4">
            <div
                class="card biz-stat-card border-0 shadow-sm h-100 {{ ($outOfStock + $lowStock) > 0 ? 'border-warning' : '' }}">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <div class="biz-stat-label">Stock Alerts</div>
                            <div class="biz-stat-value {{ ($outOfStock + $lowStock) > 0 ? 'text-warning' : 'text-muted' }}">
                                {{ $outOfStock }} out &middot; {{ $lowStock }} low
                            </div>
                        </div>
                        <span class="biz-stat-icon bg-warning-subtle text-warning">
                            <i class="fas fa-exclamation-triangle"></i>
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        {{-- ── Recent Sales ──────────────────────────────────────────────── --}}
        <div class="col-lg-7">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-transparent d-flex justify-content-between align-items-center">
                    <strong><i class="fas fa-cash-register me-2 text-success"></i>Recent Sales</strong>
                    <a href="{{ route('backoffice.sales.index') }}" class="btn btn-sm btn-outline-secondary">View All</a>
                </div>
                <div class="card-body p-0">
                    @forelse($recentSales as $sale)
                        <div class="d-flex align-items-center px-3 py-2 border-bottom">
                            <div class="flex-grow-1">
                                <div class="fw-semibold small">{{ $sale->reference }}</div>
                                <div class="text-muted" style="font-size:12px">
                                    {{ $sale->sold_at->format('d M Y, H:i') }} &middot;
                                    {{ $sale->items->count() }} item(s) &middot;
                                    by {{ $sale->loggedBy->full_name }}
                                </div>
                            </div>
                            <div class="text-end">
                                <span
                                    class="fw-bold text-success small">{{ \App\Services\BizFormatter::money($sale->total_amount) }}</span>
                            </div>
                        </div>
                    @empty
                        <div class="text-center text-muted py-4 small">No sales recorded yet.</div>
                    @endforelse
                </div>
            </div>
        </div>

        {{-- ── Stock Alerts ──────────────────────────────────────────────── --}}
        <div class="col-lg-5">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-transparent d-flex justify-content-between align-items-center">
                    <strong><i class="fas fa-exclamation-triangle me-2 text-warning"></i>Stock Alerts</strong>
                    <a href="{{ route('backoffice.products.index') }}?status=low_stock"
                        class="btn btn-sm btn-outline-secondary">All Products</a>
                </div>
                <div class="card-body p-0">
                    @forelse($criticalStock as $product)
                        <div class="d-flex align-items-center px-3 py-2 border-bottom">
                            <div class="flex-grow-1">
                                <div class="fw-semibold small">{{ $product->name }}</div>
                                <div class="text-muted" style="font-size:12px">{{ $product->category ?? 'Uncategorised' }}</div>
                            </div>
                            <span class="badge bg-{{ $product->stock_badge_class }}">
                                {{ $product->quantity }} left
                            </span>
                        </div>
                    @empty
                        <div class="text-center text-muted py-4 small">
                            <i class="fas fa-check-circle text-success"></i> All products are well-stocked.
                        </div>
                    @endforelse
                </div>
            </div>
        </div>

        {{-- ── Recent Akawo ──────────────────────────────────────────────── --}}
        <div class="col-12">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-transparent d-flex justify-content-between align-items-center">
                    <strong><i class="fas fa-piggy-bank me-2 text-info"></i>Recent Akawo Entries</strong>
                    <a href="{{ route('backoffice.akawo.index') }}" class="btn btn-sm btn-outline-secondary">View All</a>
                </div>
                <div class="card-body p-0">
                    @forelse($recentAkawo as $entry)
                        <div class="d-flex align-items-center px-3 py-2 border-bottom">
                            <div class="flex-grow-1">
                                <div class="fw-semibold small">{{ $entry->institution->name }}</div>
                                <div class="text-muted" style="font-size:12px">
                                    {{ $entry->entry_date->format('d M Y') }}
                                    @if($entry->notes) &middot; {{ Str::limit($entry->notes, 60) }} @endif
                                </div>
                            </div>
                            <span class="fw-bold text-info small">{{ \App\Services\BizFormatter::money($entry->amount) }}</span>
                        </div>
                    @empty
                        <div class="text-center text-muted py-4 small">No akawo entries yet.</div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
@endsection