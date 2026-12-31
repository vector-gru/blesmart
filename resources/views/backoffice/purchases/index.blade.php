@extends('layouts.backoffice')
@section('title', 'Restocks')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2 class="mb-0">Restocks (Stock In)</h2>
    <a href="{{ route('backoffice.purchases.create') }}" class="btn btn-primary">
        <i class="fas fa-plus me-1"></i> Log Restock
    </a>
</div>

<form method="GET" action="{{ route('backoffice.purchases.index') }}" class="row g-2 mb-3">
    <div class="col-md-5">
        <select name="product_id" class="form-select">
            <option value="">All Products</option>
            @foreach($products as $p)
                <option value="{{ $p->id }}" {{ request('product_id') == $p->id ? 'selected' : '' }}>
                    {{ $p->name }}
                </option>
            @endforeach
        </select>
    </div>
    <div class="col-md-3 d-flex gap-2">
        <button type="submit" class="btn btn-outline-primary flex-fill">Filter</button>
        @if(request('product_id'))
            <a href="{{ route('backoffice.purchases.index') }}" class="btn btn-outline-secondary">Clear</a>
        @endif
    </div>
</form>

<div class="card border-0 shadow-sm">
    <div class="card-body table-responsive p-0">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Date</th>
                    <th>Product</th>
                    <th>Qty</th>
                    <th>Unit Cost</th>
                    <th>Total Cost</th>
                    <th>Supplier</th>
                    <th>Logged By</th>
                    <th>Notes</th>
                </tr>
            </thead>
            <tbody>
                @forelse($purchases as $purchase)
                    <tr>
                        <td class="text-muted small">{{ $purchase->purchased_at->format('d M Y') }}</td>
                        <td class="fw-semibold">{{ $purchase->product->name }}</td>
                        <td><span class="badge bg-primary-subtle text-primary">+{{ $purchase->quantity }}</span></td>
                        <td class="small">{{ \App\Services\BizFormatter::money($purchase->unit_cost) }}</td>
                        <td class="fw-semibold text-danger">{{ \App\Services\BizFormatter::money($purchase->total_cost) }}</td>
                        <td class="text-muted small">{{ $purchase->supplier ?? '—' }}</td>
                        <td class="small">{{ $purchase->loggedBy->full_name }}</td>
                        <td class="text-muted small">{{ Str::limit($purchase->notes, 40) ?: '—' }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="text-center text-muted py-4">No restock records yet.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@if($purchases->hasPages())
    <div class="d-flex justify-content-center mt-3">{{ $purchases->links() }}</div>
@endif
@endsection
