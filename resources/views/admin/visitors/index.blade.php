@extends('layouts.admin')

@section('title', 'Visitor Logs')

@php
    /**
     * Helper: generate a sort URL preserving all current filters.
     * Toggles direction when clicking the same column again.
     */
    $sortUrl = function(string $column, string $currentSort, string $currentDir): string {
        $dir = ($currentSort === $column && $currentDir === 'desc') ? 'asc' : 'desc';
        return request()->fullUrlWithQuery(['sort' => $column, 'dir' => $dir, 'page' => 1]);
    };

    $sortIcon = function(string $column, string $currentSort, string $currentDir): string {
        if ($currentSort !== $column) return '<i class="fas fa-sort text-muted ms-1 opacity-50"></i>';
        return $currentDir === 'asc'
            ? '<i class="fas fa-sort-up ms-1 text-primary"></i>'
            : '<i class="fas fa-sort-down ms-1 text-primary"></i>';
    };
@endphp

@section('content')

{{-- ── Header ──────────────────────────────────────────────────────────── --}}
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="mb-0">Visitor Logs</h2>
        <small class="text-muted">Track who visits your store — both guests and logged-in users</small>
    </div>
    <a href="{{ route('admin.visitors.export', request()->query()) }}"
       class="btn btn-outline-secondary btn-sm">
        <i class="fas fa-file-csv me-1"></i> Export CSV
    </a>
</div>

{{-- ── Stats cards ─────────────────────────────────────────────────────── --}}
<div class="row g-3 mb-4">
    <div class="col-sm-6 col-xl" style="min-width:160px;">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="text-muted small mb-1"><i class="fas fa-eye me-1"></i> Total Visits</div>
                <h3 class="mb-0 fw-bold">{{ number_format($stats['total']) }}</h3>
                <div class="text-muted" style="font-size:11px;">selected period (excl. bots)</div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl" style="min-width:160px;">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="text-muted small mb-1"><i class="fas fa-fingerprint me-1"></i> Unique IPs</div>
                <h3 class="mb-0 fw-bold">{{ number_format($stats['unique_ips']) }}</h3>
                <div class="text-muted" style="font-size:11px;">distinct IP addresses</div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl" style="min-width:160px;">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="text-muted small mb-1"><i class="fas fa-user-check me-1"></i> Logged In</div>
                <h3 class="mb-0 fw-bold">{{ number_format($stats['logged_in']) }}</h3>
                <div class="text-muted" style="font-size:11px;">authenticated users</div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl" style="min-width:160px;">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="text-muted small mb-1"><i class="fas fa-box-open me-1"></i> Product Views</div>
                <h3 class="mb-0 fw-bold">{{ number_format($stats['product_views']) }}</h3>
                <div class="text-muted" style="font-size:11px;">product page loads</div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl" style="min-width:160px;">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="text-muted small mb-1"><i class="fas fa-calendar-day me-1"></i> Today</div>
                <h3 class="mb-0 fw-bold">{{ number_format($stats['today']) }}</h3>
                <div class="text-muted" style="font-size:11px;">visits so far today</div>
            </div>
        </div>
    </div>
</div>

{{-- ── Filter card ──────────────────────────────────────────────────────── --}}
<div class="card shadow-sm mb-4">
    <div class="card-header d-flex align-items-center gap-2 py-2">
        <i class="fas fa-filter text-muted"></i>
        <span class="fw-semibold">Filters &amp; Search</span>
        @if(request()->except(['page']))
            <a href="{{ route('admin.visitors.index') }}" class="btn btn-link btn-sm text-danger ms-auto py-0">
                <i class="fas fa-times me-1"></i>Clear all
            </a>
        @endif
    </div>
    <div class="card-body">
        <form method="GET" action="{{ route('admin.visitors.index') }}" id="filter-form">
            {{-- Preserve sort state --}}
            <input type="hidden" name="sort" value="{{ $sortBy }}">
            <input type="hidden" name="dir"  value="{{ $sortDir }}">

            <div class="row g-2 align-items-end">

                {{-- Date range --}}
                <div class="col-sm-6 col-md-3 col-xl-2">
                    <label class="form-label form-label-sm mb-1">From</label>
                    <input type="date" name="date_from" class="form-control form-control-sm"
                           value="{{ $dateFrom }}" max="{{ now()->toDateString() }}">
                </div>
                <div class="col-sm-6 col-md-3 col-xl-2">
                    <label class="form-label form-label-sm mb-1">To</label>
                    <input type="date" name="date_to" class="form-control form-control-sm"
                           value="{{ $dateTo }}" max="{{ now()->toDateString() }}">
                </div>

                {{-- User type --}}
                <div class="col-sm-6 col-md-2 col-xl-1">
                    <label class="form-label form-label-sm mb-1">User</label>
                    <select name="user_type" class="form-select form-select-sm">
                        <option value="">All</option>
                        <option value="logged_in" @selected(request('user_type') === 'logged_in')>Logged in</option>
                        <option value="guest"     @selected(request('user_type') === 'guest')>Guest</option>
                    </select>
                </div>

                {{-- Device --}}
                <div class="col-sm-6 col-md-2 col-xl-1">
                    <label class="form-label form-label-sm mb-1">Device</label>
                    <select name="device_type" class="form-select form-select-sm">
                        <option value="all">All</option>
                        <option value="desktop" @selected(request('device_type') === 'desktop')>Desktop</option>
                        <option value="mobile"  @selected(request('device_type') === 'mobile')>Mobile</option>
                        <option value="tablet"  @selected(request('device_type') === 'tablet')>Tablet</option>
                        <option value="bot"     @selected(request('device_type') === 'bot')>Bot</option>
                    </select>
                </div>

                {{-- Event type --}}
                <div class="col-sm-6 col-md-2 col-xl-2">
                    <label class="form-label form-label-sm mb-1">Event</label>
                    <select name="event_type" class="form-select form-select-sm">
                        <option value="all">All events</option>
                        <option value="home_view"    @selected(request('event_type') === 'home_view')>Home</option>
                        <option value="shop_view"    @selected(request('event_type') === 'shop_view')>Shop</option>
                        <option value="product_view" @selected(request('event_type') === 'product_view')>Product</option>
                        <option value="cart_view"    @selected(request('event_type') === 'cart_view')>Cart</option>
                        <option value="page_view"    @selected(request('event_type') === 'page_view')>Other page</option>
                    </select>
                </div>

                {{-- IP search --}}
                <div class="col-sm-6 col-md-3 col-xl-2">
                    <label class="form-label form-label-sm mb-1">IP Address</label>
                    <input type="text" name="ip" class="form-control form-control-sm"
                           value="{{ request('ip') }}" placeholder="e.g. 192.168.">
                </div>

                {{-- Browser --}}
                <div class="col-sm-6 col-md-2 col-xl-1">
                    <label class="form-label form-label-sm mb-1">Browser</label>
                    <input type="text" name="browser" class="form-control form-control-sm"
                           value="{{ request('browser') }}" placeholder="Chrome…">
                </div>

                {{-- OS --}}
                <div class="col-sm-6 col-md-2 col-xl-1">
                    <label class="form-label form-label-sm mb-1">OS</label>
                    <input type="text" name="os" class="form-control form-control-sm"
                           value="{{ request('os') }}" placeholder="Windows…">
                </div>

                {{-- Path --}}
                <div class="col-sm-6 col-md-3 col-xl-2">
                    <label class="form-label form-label-sm mb-1">Path contains</label>
                    <input type="text" name="path" class="form-control form-control-sm"
                           value="{{ request('path') }}" placeholder="/product/…">
                </div>

                {{-- Include bots + actions --}}
                <div class="col-sm-6 col-md-3 col-xl-2 d-flex flex-column gap-1">
                    <div class="form-check">
                        <input type="checkbox" name="include_bots" value="1" id="include_bots"
                               class="form-check-input"
                               @checked(request('include_bots') === '1')>
                        <label for="include_bots" class="form-check-label form-label-sm">Include bots</label>
                    </div>
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary btn-sm">
                            <i class="fas fa-search me-1"></i>Apply
                        </button>
                        <a href="{{ route('admin.visitors.index') }}" class="btn btn-outline-secondary btn-sm">Reset</a>
                    </div>
                </div>

            </div>
        </form>
    </div>
</div>

{{-- ── Logs table ───────────────────────────────────────────────────────── --}}
<div class="card shadow-sm mb-4">
    <div class="card-header d-flex justify-content-between align-items-center py-2">
        <span class="fw-semibold">
            <i class="fas fa-list me-1"></i>
            Logs
            <span class="badge bg-secondary ms-1">{{ number_format($logs->total()) }}</span>
        </span>
        @if($logs->total() > 0)
            <small class="text-muted">
                Showing {{ $logs->firstItem() }}–{{ $logs->lastItem() }} of {{ number_format($logs->total()) }}
            </small>
        @endif
    </div>

    <div class="table-responsive">
        <table class="table table-hover table-sm align-middle mb-0" style="font-size:13px;">
            <thead class="table-light">
                <tr>
                    <th style="white-space:nowrap;">
                        <a href="{{ $sortUrl('created_at', $sortBy, $sortDir) }}" class="text-dark text-decoration-none">
                            Date &amp; Time {!! $sortIcon('created_at', $sortBy, $sortDir) !!}
                        </a>
                    </th>
                    <th style="white-space:nowrap;">
                        <a href="{{ $sortUrl('ip_address', $sortBy, $sortDir) }}" class="text-dark text-decoration-none">
                            IP Address {!! $sortIcon('ip_address', $sortBy, $sortDir) !!}
                        </a>
                    </th>
                    <th>User</th>
                    <th style="white-space:nowrap;">
                        <a href="{{ $sortUrl('device_type', $sortBy, $sortDir) }}" class="text-dark text-decoration-none">
                            Device {!! $sortIcon('device_type', $sortBy, $sortDir) !!}
                        </a>
                    </th>
                    <th style="white-space:nowrap;">
                        <a href="{{ $sortUrl('browser', $sortBy, $sortDir) }}" class="text-dark text-decoration-none">
                            Browser {!! $sortIcon('browser', $sortBy, $sortDir) !!}
                        </a>
                    </th>
                    <th style="white-space:nowrap;">
                        <a href="{{ $sortUrl('os', $sortBy, $sortDir) }}" class="text-dark text-decoration-none">
                            OS {!! $sortIcon('os', $sortBy, $sortDir) !!}
                        </a>
                    </th>
                    <th style="white-space:nowrap;">
                        <a href="{{ $sortUrl('event_type', $sortBy, $sortDir) }}" class="text-dark text-decoration-none">
                            Event {!! $sortIcon('event_type', $sortBy, $sortDir) !!}
                        </a>
                    </th>
                    <th>Page / Product</th>
                    <th>Referer</th>
                </tr>
            </thead>
            <tbody>
                @forelse($logs as $log)
                    <tr>
                        {{-- Date --}}
                        <td style="white-space:nowrap;">
                            <span>{{ $log->created_at->format('d M Y') }}</span><br>
                            <small class="text-muted">{{ $log->created_at->format('H:i:s') }}</small>
                        </td>

                        {{-- IP --}}
                        <td>
                            <a href="{{ route('admin.visitors.index', array_merge(request()->query(), ['ip' => $log->ip_address, 'page' => 1])) }}"
                               class="text-decoration-none font-monospace text-secondary"
                               title="Filter by this IP">
                                {{ $log->ip_address }}
                            </a>
                        </td>

                        {{-- User --}}
                        <td>
                            @if($log->user)
                                <a href="{{ route('admin.users.index', ['search' => $log->user->username]) }}"
                                   class="text-decoration-none fw-semibold">
                                    <i class="fas fa-user-circle me-1 text-primary"></i>{{ $log->user->username }}
                                </a>
                            @else
                                <span class="text-muted"><i class="fas fa-user-slash me-1"></i>Guest</span>
                            @endif
                        </td>

                        {{-- Device --}}
                        <td style="white-space:nowrap;">
                            <i class="fas {{ $log->device_icon }} text-{{ $log->device_badge_color }} me-1"></i>
                            <span class="text-capitalize">{{ $log->device_type }}</span>
                        </td>

                        {{-- Browser --}}
                        <td style="white-space:nowrap;">
                            {{ $log->browser }}
                            @if($log->browser_version)
                                <small class="text-muted">{{ $log->browser_version }}</small>
                            @endif
                        </td>

                        {{-- OS --}}
                        <td style="white-space:nowrap; max-width:140px;" class="text-truncate" title="{{ $log->os }}">
                            {{ $log->os }}
                        </td>

                        {{-- Event --}}
                        <td>
                            <span class="badge bg-{{ $log->event_badge_color }}">{{ $log->event_label }}</span>
                        </td>

                        {{-- Page / Product --}}
                        <td style="max-width:220px;">
                            @if($log->product)
                                <a href="{{ route('product.show', $log->product) }}" target="_blank"
                                   class="d-block text-truncate text-decoration-none text-dark fw-semibold"
                                   title="{{ $log->product->item_name }}">
                                    <i class="fas fa-external-link-alt me-1 text-muted" style="font-size:10px;"></i>{{ $log->product->item_name }}
                                </a>
                                <small class="text-muted font-monospace">{{ $log->path }}</small>
                            @else
                                <a href="{{ route('admin.visitors.index', array_merge(request()->query(), ['path' => $log->path, 'page' => 1])) }}"
                                   class="d-block text-truncate text-decoration-none text-muted font-monospace"
                                   title="{{ $log->url }}">{{ $log->path ?: '/' }}</a>
                            @endif
                        </td>

                        {{-- Referer --}}
                        <td style="max-width:180px;">
                            @if($log->referer)
                                <span class="d-block text-truncate text-muted" style="font-size:11px;" title="{{ $log->referer }}">
                                    {{ $log->referer }}
                                </span>
                            @else
                                <span class="text-muted">—</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="9" class="text-center text-muted py-5">
                            <i class="fas fa-binoculars fa-2x mb-2 d-block opacity-25"></i>
                            No visitor logs match the selected filters.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($logs->hasPages())
        <div class="card-footer">
            {{ $logs->links() }}
        </div>
    @endif
</div>

{{-- ── Summary breakdowns ───────────────────────────────────────────────── --}}
<div class="row g-3 mb-4">

    {{-- Top pages --}}
    <div class="col-lg-4">
        <div class="card shadow-sm h-100">
            <div class="card-header py-2 fw-semibold">
                <i class="fas fa-chart-bar me-1 text-primary"></i> Top Pages
            </div>
            <div class="card-body p-0">
                @forelse($topPages as $page)
                    @php $pct = $stats['total'] > 0 ? round($page->visits / $stats['total'] * 100) : 0; @endphp
                    <div class="px-3 py-2 border-bottom">
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <a href="{{ route('admin.visitors.index', array_merge(request()->only(['date_from','date_to']), ['path' => $page->path])) }}"
                               class="text-decoration-none text-dark font-monospace text-truncate"
                               style="max-width:200px; font-size:12px;" title="{{ $page->path }}">
                                /{{ $page->path }}
                            </a>
                            <span class="badge bg-primary ms-2">{{ number_format($page->visits) }}</span>
                        </div>
                        <div class="progress" style="height:4px;">
                            <div class="progress-bar" style="width:{{ $pct }}%"></div>
                        </div>
                    </div>
                @empty
                    <p class="text-muted text-center py-4 mb-0">No data.</p>
                @endforelse
            </div>
        </div>
    </div>

    {{-- Browser breakdown --}}
    <div class="col-lg-4">
        <div class="card shadow-sm h-100">
            <div class="card-header py-2 fw-semibold">
                <i class="fas fa-globe me-1 text-success"></i> Browser Breakdown
            </div>
            <div class="card-body p-0">
                @forelse($browserBreakdown as $row)
                    @php $pct = $stats['total'] > 0 ? round($row->cnt / $stats['total'] * 100) : 0; @endphp
                    <div class="px-3 py-2 border-bottom">
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <span style="font-size:13px;">{{ $row->browser ?: 'Unknown' }}</span>
                            <div>
                                <span class="text-muted small me-1">{{ $pct }}%</span>
                                <span class="badge bg-success">{{ number_format($row->cnt) }}</span>
                            </div>
                        </div>
                        <div class="progress" style="height:4px;">
                            <div class="progress-bar bg-success" style="width:{{ $pct }}%"></div>
                        </div>
                    </div>
                @empty
                    <p class="text-muted text-center py-4 mb-0">No data.</p>
                @endforelse
            </div>
        </div>
    </div>

    {{-- Device breakdown --}}
    <div class="col-lg-4">
        <div class="card shadow-sm h-100">
            <div class="card-header py-2 fw-semibold">
                <i class="fas fa-mobile-alt me-1 text-warning"></i> Device Breakdown
            </div>
            <div class="card-body p-0">
                @forelse($deviceBreakdown as $row)
                    @php
                        $pct = $stats['total'] > 0 ? round($row->cnt / $stats['total'] * 100) : 0;
                        $icon = match($row->device_type) {
                            'desktop' => 'fa-desktop',
                            'mobile'  => 'fa-mobile-alt',
                            'tablet'  => 'fa-tablet-alt',
                            default   => 'fa-question',
                        };
                        $color = match($row->device_type) {
                            'desktop' => 'primary',
                            'mobile'  => 'success',
                            'tablet'  => 'info',
                            default   => 'secondary',
                        };
                    @endphp
                    <div class="px-3 py-2 border-bottom">
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <span style="font-size:13px;">
                                <i class="fas {{ $icon }} me-1 text-{{ $color }}"></i>
                                {{ ucfirst($row->device_type) }}
                            </span>
                            <div>
                                <span class="text-muted small me-1">{{ $pct }}%</span>
                                <span class="badge bg-{{ $color }}">{{ number_format($row->cnt) }}</span>
                            </div>
                        </div>
                        <div class="progress" style="height:4px;">
                            <div class="progress-bar bg-{{ $color }}" style="width:{{ $pct }}%"></div>
                        </div>
                    </div>
                @empty
                    <p class="text-muted text-center py-4 mb-0">No data.</p>
                @endforelse
            </div>
        </div>
    </div>

</div>

{{-- ── Top viewed products ──────────────────────────────────────────────── --}}
@if($topProducts->isNotEmpty())
<div class="card shadow-sm mb-4">
    <div class="card-header py-2 fw-semibold">
        <i class="fas fa-fire text-danger me-1"></i> Most Viewed Products
        <small class="text-muted fw-normal ms-1">({{ $dateFrom }} – {{ $dateTo }})</small>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-sm align-middle mb-0" style="font-size:13px;">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>Product</th>
                        <th class="text-end">Page Views</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($topProducts as $i => $row)
                        <tr>
                            <td class="text-muted">{{ $i + 1 }}</td>
                            <td>
                                @php
                                    $img = $row['product']->primaryImage;
                                @endphp
                                <div class="d-flex align-items-center gap-2">
                                    <img src="{{ $img?->url ?? asset('assets/products/1.png') }}"
                                         class="rounded" style="width:36px;height:36px;object-fit:cover;"
                                         alt="{{ $row['product']->item_name }}">
                                    <span class="fw-semibold">{{ $row['product']->item_name }}</span>
                                </div>
                            </td>
                            <td class="text-end">
                                <span class="badge bg-danger fs-6">{{ number_format($row['views']) }}</span>
                            </td>
                            <td class="text-end">
                                <a href="{{ route('product.show', $row['product']) }}" target="_blank"
                                   class="btn btn-sm btn-outline-secondary" title="View on store">
                                    <i class="fas fa-external-link-alt"></i>
                                </a>
                                <a href="{{ route('admin.products.edit', $row['product']) }}"
                                   class="btn btn-sm btn-outline-primary" title="Edit product">
                                    <i class="fas fa-edit"></i>
                                </a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endif

{{-- ── Privacy note ─────────────────────────────────────────────────────── --}}
<div class="alert alert-light border d-flex align-items-start gap-2 py-2 mb-0" style="font-size:12px;">
    <i class="fas fa-info-circle text-muted mt-1 flex-shrink-0"></i>
    <span class="text-muted">
        Visitor logs contain IP addresses and device information for internal analytics purposes only.
        Ensure your site's Privacy &amp; Cookie Policy reflects this data collection.
        Data is not shared with third parties.
    </span>
</div>

@endsection
