@extends('layouts.backoffice')
@section('title', 'Expenses')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <h2 class="mb-0">Expenses</h2>
        <small class="text-muted">This month: <strong>{{ \App\Services\BizFormatter::money($monthlyTotal) }}</strong></small>
    </div>
    <div class="d-flex gap-2">
        @if(auth()->user()->is_admin)
            <button class="btn btn-outline-secondary btn-sm" data-bs-toggle="modal" data-bs-target="#categoryModal">
                <i class="fas fa-tags me-1"></i> Categories
            </button>
        @endif
        @if(auth()->user()->canLogExpenses())
            <a href="{{ route('backoffice.expenses.create') }}" class="btn btn-primary">
                <i class="fas fa-plus me-1"></i> Log Expense
            </a>
        @endif
    </div>
</div>

<form method="GET" action="{{ route('backoffice.expenses.index') }}" class="row g-2 mb-3">
    <div class="col-md-3">
        <select name="category_id" class="form-select">
            <option value="">All Categories</option>
            @foreach($categories as $cat)
                <option value="{{ $cat->id }}" {{ request('category_id') == $cat->id ? 'selected' : '' }}>
                    {{ $cat->name }}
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
        @if(request()->hasAny(['category_id', 'date_from', 'date_to']))
            <a href="{{ route('backoffice.expenses.index') }}" class="btn btn-outline-secondary">Clear</a>
        @endif
    </div>
</form>

@if(request()->hasAny(['category_id', 'date_from', 'date_to']))
    <div class="text-muted small mb-3">
        Filtered total: <strong class="text-danger">{{ \App\Services\BizFormatter::money($totalShown) }}</strong>
    </div>
@endif

<div class="card border-0 shadow-sm">
    <div class="card-body table-responsive p-0">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Date</th>
                    <th>Category</th>
                    <th>Description</th>
                    <th>Amount</th>
                    <th>Logged By</th>
                    <th>Notes</th>
                    @if(auth()->user()->is_admin)<th></th>@endif
                </tr>
            </thead>
            <tbody>
                @forelse($expenses as $expense)
                    <tr>
                        <td class="text-muted small">{{ $expense->expense_date->format('d M Y') }}</td>
                        <td>
                            @if($expense->category)
                                <span class="badge bg-{{ $expense->category->color }}">{{ $expense->category->name }}</span>
                            @else
                                <span class="badge bg-secondary">Uncategorised</span>
                            @endif
                        </td>
                        <td class="fw-semibold">{{ $expense->description }}</td>
                        <td class="fw-bold text-danger">{{ \App\Services\BizFormatter::money($expense->amount) }}</td>
                        <td class="small">{{ $expense->loggedBy->full_name }}</td>
                        <td class="text-muted small">{{ Str::limit($expense->notes, 40) ?: '—' }}</td>
                        @if(auth()->user()->is_admin)
                        <td>
                            <form method="POST" action="{{ route('backoffice.expenses.destroy', $expense) }}"
                                  onsubmit="return confirm('Delete this expense entry?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger"><i class="fas fa-trash"></i></button>
                            </form>
                        </td>
                        @endif
                    </tr>
                @empty
                    <tr>
                        <td colspan="{{ auth()->user()->is_admin ? 7 : 6 }}" class="text-center text-muted py-4">
                            No expenses found.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@if($expenses->hasPages())
    <div class="d-flex justify-content-center mt-3">{{ $expenses->links() }}</div>
@endif

{{-- ── Categories Modal (admin only) ──────────────────────────────── --}}
@if(auth()->user()->is_admin)
<div class="modal fade" id="categoryModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Expense Categories</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <ul class="list-group mb-3">
                    @foreach($categories as $cat)
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            <span><span class="badge bg-{{ $cat->color }} me-2">●</span>{{ $cat->name }}</span>
                            <form method="POST" action="{{ route('backoffice.expenses.categories.destroy', $cat) }}"
                                  onsubmit="return confirm('Delete this category?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger"><i class="fas fa-times"></i></button>
                            </form>
                        </li>
                    @endforeach
                </ul>
                <form method="POST" action="{{ route('backoffice.expenses.categories.store') }}">
                    @csrf
                    <div class="row g-2">
                        <div class="col-7">
                            <input type="text" name="name" class="form-control form-control-sm"
                                   placeholder="Category name" required>
                        </div>
                        <div class="col-3">
                            <select name="color" class="form-select form-select-sm">
                                <option value="primary">Blue</option>
                                <option value="success">Green</option>
                                <option value="danger">Red</option>
                                <option value="warning">Yellow</option>
                                <option value="info">Cyan</option>
                                <option value="secondary">Grey</option>
                                <option value="dark">Dark</option>
                            </select>
                        </div>
                        <div class="col-2">
                            <button class="btn btn-sm btn-primary w-100">Add</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endif
@endsection
