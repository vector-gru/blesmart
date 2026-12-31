@extends('layouts.backoffice')
@section('title', 'Sales')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2 class="mb-0">Sales</h2>
    @if(auth()->user()->canLogSales())
        <a href="{{ route('backoffice.sales.create') }}" class="btn btn-primary">
            <i class="fas fa-plus me-1"></i> Log Sale
        </a>
    @endif
</div>

<form method="GET" action="{{ route('backoffice.sales.index') }}" class="row g-2 mb-3">
    <div class="col-md-3">
        <input type="date" name="date_from" class="form-control" value="{{ request('date_from') }}" placeholder="From">
    </div>
    <div class="col-md-3">
        <input type="date" name="date_to" class="form-control" value="{{ request('date_to') }}" placeholder="To">
    </div>
    <div class="col-md-3 d-flex gap-2">
        <button type="submit" class="btn btn-outline-primary flex-fill">Filter</button>
        @if(request()->hasAny(['date_from', 'date_to']))
            <a href="{{ route('backoffice.sales.index') }}" class="btn btn-outline-secondary">Clear</a>
        @endif
    </div>
    @if(request()->hasAny(['date_from', 'date_to']))
    <div class="col-md-3 d-flex align-items-center">
        <span class="text-muted small">Total shown: <strong>{{ \App\Services\BizFormatter::money($totalShown) }}</strong></span>
    </div>
    @endif
</form>

<div class="card border-0 shadow-sm">
    <div class="card-body table-responsive p-0">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Reference</th>
                    <th>Date & Time</th>
                    <th>Items</th>
                    <th>Total</th>
                    <th>Logged By</th>
                    <th>Notes</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @forelse($sales as $sale)
                    <tr>
                        <td><code class="text-primary">{{ $sale->reference }}</code></td>
                        <td class="text-muted small">{{ $sale->sold_at->format('d M Y, H:i') }}</td>
                        <td><span class="badge bg-secondary-subtle text-secondary">{{ $sale->items->count() }}</span></td>
                        <td class="fw-bold text-success">{{ \App\Services\BizFormatter::money($sale->total_amount) }}</td>
                        <td class="small">{{ $sale->loggedBy->full_name }}</td>
                        <td class="text-muted small">{{ Str::limit($sale->notes, 40) ?: '—' }}</td>
                        <td>
                            <a href="{{ route('backoffice.sales.show', $sale) }}"
                               class="btn btn-sm btn-outline-primary">
                                <i class="fas fa-eye"></i>
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted py-4">No sales found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@if($sales->hasPages())
    <div class="d-flex justify-content-center mt-3">{{ $sales->links() }}</div>
@endif
@endsection
