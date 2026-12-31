@extends('layouts.backoffice')
@section('title', 'Log Restock')

@push('styles')
    {{-- Tom Select — Bootstrap 5 theme (loaded only on this page) --}}
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/tom-select@2.3.1/dist/css/tom-select.bootstrap5.min.css">
@endpush

@section('content')
    <div class="d-flex align-items-center gap-2 mb-4">
        <a href="{{ route('backoffice.purchases.index') }}" class="btn btn-sm btn-outline-secondary">
            <i class="fas fa-arrow-left"></i>
        </a>
        <h2 class="mb-0">Log Restock</h2>
    </div>

    <div class="row">
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <form method="POST" action="{{ route('backoffice.purchases.store') }}">
                        @csrf
                        <div class="row g-3">
                            <div class="col-12">
                                <label class="form-label fw-semibold">Product <span class="text-danger">*</span></label>
                                <select name="biz_product_id" id="productSelect"
                                    class="@error('biz_product_id') is-invalid @enderror" required>
                                    <option value="">— Select product —</option>
                                    @foreach($products as $p)
                                        <option value="{{ $p->id }}" data-buying="{{ $p->buying_price }}"
                                            data-qty="{{ $p->quantity }}" {{ old('biz_product_id') == $p->id ? 'selected' : '' }}>
                                            {{ $p->name }} ({{ $p->quantity }} in stock)
                                        </option>
                                    @endforeach
                                </select>
                                @error('biz_product_id')
                                <div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Quantity Received <span
                                        class="text-danger">*</span></label>
                                <input type="number" name="quantity" id="qtyInput"
                                    class="form-control @error('quantity') is-invalid @enderror"
                                    value="{{ old('quantity') }}" min="1" required>
                                @error('quantity')
                                <div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Unit Cost (FCFA) <span
                                        class="text-danger">*</span></label>
                                <input type="number" name="unit_cost" id="unitCostInput"
                                    class="form-control @error('unit_cost') is-invalid @enderror"
                                    value="{{ old('unit_cost') }}" min="0" step="1" required>
                                @error('unit_cost')
                                <div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>

                            <div class="col-12">
                                <label class="form-label fw-semibold">Total Cost</label>
                                <div id="totalCostDisplay" class="form-control-plaintext fw-bold text-danger fs-5">
                                    0 FCFA
                                </div>
                            </div>

                            <div class="col-12">
                                <label class="form-label fw-semibold">Supplier</label>
                                <input type="text" name="supplier"
                                    class="form-control @error('supplier') is-invalid @enderror"
                                    value="{{ old('supplier') }}" placeholder="Supplier name (optional)">
                                @error('supplier')
                                <div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>

                            <div class="col-12">
                                <label class="form-label fw-semibold">Purchase Date <span
                                        class="text-danger">*</span></label>
                                <input type="date" name="purchased_at"
                                    class="form-control @error('purchased_at') is-invalid @enderror"
                                    value="{{ old('purchased_at', today()->toDateString()) }}"
                                    max="{{ today()->toDateString() }}" required>
                                @error('purchased_at')
                                <div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>

                            <div class="col-12">
                                <label class="form-label fw-semibold">Notes</label>
                                <textarea name="notes" class="form-control" rows="2"
                                    placeholder="Optional notes…">{{ old('notes') }}</textarea>
                            </div>
                        </div>

                        <div class="d-flex gap-2 mt-4">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save me-1"></i> Log Restock
                            </button>
                            <a href="{{ route('backoffice.purchases.index') }}" class="btn btn-outline-secondary">Cancel</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/tom-select@2.3.1/dist/js/tom-select.complete.min.js"></script>
    <script>
        (function () {
            const qtyInput = document.getElementById('qtyInput');
            const unitCostInput = document.getElementById('unitCostInput');
            const totalDisplay = document.getElementById('totalCostDisplay');

            function updateTotal() {
                const qty = parseFloat(qtyInput.value) || 0;
                const cost = parseFloat(unitCostInput.value) || 0;
                totalDisplay.textContent = new Intl.NumberFormat('fr-CM').format(qty * cost) + ' FCFA';
            }

            qtyInput.addEventListener('input', updateTotal);
            unitCostInput.addEventListener('input', updateTotal);

            // ── Tom Select — searchable product picker ────────────────────────────
            const ts = new TomSelect('#productSelect', {
                placeholder: 'Search for a product…',
                allowEmptyOption: true,
                maxOptions: null,       // show all matching results
                selectOnTab: true,      // confirm selection with Tab key
                closeAfterSelect: true,
            });

            // Auto-fill unit cost when a product is chosen
            ts.on('change', function (value) {
                if (!value) return;
                const opt = document.querySelector(`#productSelect option[value="${value}"]`);
                const buying = opt?.dataset.buying;
                if (buying && !unitCostInput.value) {
                    unitCostInput.value = Math.round(parseFloat(buying));
                    updateTotal();
                }
            });
        })();
    </script>
@endpush