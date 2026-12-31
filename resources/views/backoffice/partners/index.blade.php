@extends('layouts.backoffice')
@section('title', 'Partners')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="mb-0">Partners</h2>
            <small class="text-muted">Manage who can access the Back Office and what they can do.</small>
        </div>
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addPartnerModal">
            <i class="fas fa-user-plus me-1"></i> Add Partner
        </button>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body table-responsive p-0">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Name</th>
                        <th>Username</th>
                        <th>Email</th>
                        <th class="text-center">Can Log Sales</th>
                        <th class="text-center">Can Log Expenses</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($partners as $partner)
                        <tr>
                            <td class="fw-semibold">{{ $partner->full_name }}</td>
                            <td class="text-muted small">{{ $partner->username }}</td>
                            <td class="text-muted small">{{ $partner->email }}</td>
                            <td class="text-center">
                                <form method="POST" action="{{ route('backoffice.partners.permissions', $partner) }}">
                                    @csrf @method('PATCH')
                                    <input type="hidden" name="biz_can_log_sales"
                                        value="{{ $partner->biz_can_log_sales ? '0' : '1' }}">
                                    <input type="hidden" name="biz_can_log_expenses"
                                        value="{{ $partner->biz_can_log_expenses ? '1' : '0' }}">
                                    <button type="submit"
                                        class="btn btn-sm btn-{{ $partner->biz_can_log_sales ? 'success' : 'outline-secondary' }}"
                                        title="Toggle sales permission">
                                        <i class="fas fa-{{ $partner->biz_can_log_sales ? 'check' : 'times' }}"></i>
                                    </button>
                                </form>
                            </td>
                            <td class="text-center">
                                <form method="POST" action="{{ route('backoffice.partners.permissions', $partner) }}">
                                    @csrf @method('PATCH')
                                    <input type="hidden" name="biz_can_log_sales"
                                        value="{{ $partner->biz_can_log_sales ? '1' : '0' }}">
                                    <input type="hidden" name="biz_can_log_expenses"
                                        value="{{ $partner->biz_can_log_expenses ? '0' : '1' }}">
                                    <button type="submit"
                                        class="btn btn-sm btn-{{ $partner->biz_can_log_expenses ? 'success' : 'outline-secondary' }}"
                                        title="Toggle expenses permission">
                                        <i class="fas fa-{{ $partner->biz_can_log_expenses ? 'check' : 'times' }}"></i>
                                    </button>
                                </form>
                            </td>
                            <td>
                                <form method="POST" action="{{ route('backoffice.partners.revoke', $partner) }}"
                                    onsubmit="return confirm('Revoke Back Office access for {{ addslashes($partner->full_name) }}?')">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger" title="Revoke access">
                                        <i class="fas fa-user-slash me-1"></i> Revoke
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted py-4">
                                No partners yet. Add one to give them Back Office access.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- ── Add Partner Modal ───────────────────────────────────────────── --}}
    <div class="modal fade" id="addPartnerModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Add Partner</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form method="POST" action="{{ route('backoffice.partners.store') }}">
                    @csrf
                    <div class="modal-body">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">First Name</label>
                                <input type="text" name="first_name" class="form-control" value="{{ old('first_name') }}">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Last Name</label>
                                <input type="text" name="last_name" class="form-control" value="{{ old('last_name') }}">
                            </div>
                            <div class="col-12">
                                <label class="form-label fw-semibold">Username <span class="text-danger">*</span></label>
                                <input type="text" name="username"
                                    class="form-control @error('username') is-invalid @enderror"
                                    value="{{ old('username') }}" required>
                                @error('username')
                                <div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-12">
                                <label class="form-label fw-semibold">Email <span class="text-danger">*</span></label>
                                <input type="email" name="email" class="form-control @error('email') is-invalid @enderror"
                                    value="{{ old('email') }}" required>
                                @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-12">
                                <label class="form-label fw-semibold">Phone Number</label>
                                <input type="text" name="phone_number" class="form-control"
                                    value="{{ old('phone_number') }}">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Password <span class="text-danger">*</span></label>
                                <input type="password" name="password"
                                    class="form-control @error('password') is-invalid @enderror" required minlength="8">
                                @error('password')
                                <div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Confirm Password <span
                                        class="text-danger">*</span></label>
                                <input type="password" name="password_confirmation" class="form-control" required>
                            </div>
                            <div class="col-12">
                                <div class="form-text mb-2">Permissions (can be changed later)</div>
                                <div class="form-check form-check-inline">
                                    <input type="checkbox" name="biz_can_log_sales" class="form-check-input"
                                        id="canLogSales" value="1" {{ old('biz_can_log_sales') ? 'checked' : '' }}>
                                    <label class="form-check-label" for="canLogSales">Can Log Sales</label>
                                </div>
                                <div class="form-check form-check-inline">
                                    <input type="checkbox" name="biz_can_log_expenses" class="form-check-input"
                                        id="canLogExpenses" value="1" {{ old('biz_can_log_expenses') ? 'checked' : '' }}>
                                    <label class="form-check-label" for="canLogExpenses">Can Log Expenses</label>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-outline-secondary btn-sm"
                            data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary btn-sm">Create Partner</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection