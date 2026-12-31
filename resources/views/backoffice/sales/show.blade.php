@extends('layouts.backoffice')
@section('title', 'Sale ' . $sale->reference)

@section('content')
<div class="d-flex align-items-center gap-2 mb-4">
    <a href="{{ route('backoffice.sales.index') }}" class="btn btn-sm btn-outline-secondary">
        <i class="fas fa-arrow-left"></i>
    </a>
    <h2 class="mb-0">Sale Detail</h2>
    <code class="fs-5 text-primary ms-2">{{ $sale->reference }}</code>
</div>

<div class="row g-4">
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-transparent">
                <strong>Items Sold</strong>
            </div>
            <div class="card-body table-responsive p-0">
                <table class="table align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Product</th>
                            <th>Category</th>
                            <th>Qty</th>
                            <th>Unit Price</th>
                            <th>Line Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($sale->items as $item)
                            <tr>
                                <td class="fw-semibold">{{ $item->product->name }}</td>
                                <td><span class="badge bg-secondary-subtle text-secondary">{{ $item->product->category ?? '—' }}</span></td>
                                <td>{{ $item->quantity }}</td>
                                <td class="text-muted small">{{ \App\Services\BizFormatter::money($item->unit_price) }}</td>
                                <td class="fw-semibold text-success">{{ \App\Services\BizFormatter::money($item->total_price) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                    <tfoot class="table-light">
                        <tr>
                            <td colspan="4" class="text-end fw-bold">Grand Total</td>
                            <td class="fw-bold text-success fs-5">{{ \App\Services\BizFormatter::money($sale->total_amount) }}</td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-transparent"><strong>Sale Info</strong></div>
            <div class="card-body">
                <dl class="row mb-0">
                    <dt class="col-sm-5 text-muted">Reference</dt>
                    <dd class="col-sm-7"><code>{{ $sale->reference }}</code></dd>

                    <dt class="col-sm-5 text-muted">Date & Time</dt>
                    <dd class="col-sm-7">{{ $sale->sold_at->format('d M Y, H:i') }}</dd>

                    <dt class="col-sm-5 text-muted">Logged By</dt>
                    <dd class="col-sm-7">{{ $sale->loggedBy->full_name }}</dd>

                    <dt class="col-sm-5 text-muted">Total</dt>
                    <dd class="col-sm-7 fw-bold text-success">{{ \App\Services\BizFormatter::money($sale->total_amount) }}</dd>

                    @if($sale->notes)
                    <dt class="col-sm-5 text-muted">Notes</dt>
                    <dd class="col-sm-7">{{ $sale->notes }}</dd>
                    @endif
                </dl>
            </div>
        </div>
    </div>
</div>
@endsection
