@extends('layouts.backoffice')
@section('title', 'Log Sale')

@push('styles')
    {{-- Tom Select — Bootstrap 5 theme (loaded only on this page) --}}
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/tom-select@2.3.1/dist/css/tom-select.bootstrap5.min.css">
    <style>
        /*
         * Override Tom Select's default min-width inside a table cell so it
         * doesn't push the column wider than the Product header.
         * dropdownParent:'body' is used so the dropdown itself renders outside
         * the table-responsive overflow context.
         */
        .ts-wrapper {
            min-width: 0;
        }

        .ts-control {
            font-size: 0.85rem;
        }
    </style>
@endpush

@section('content')
    <div class="d-flex align-items-center gap-2 mb-4">
        <a href="{{ route('backoffice.sales.index') }}" class="btn btn-sm btn-outline-secondary">
            <i class="fas fa-arrow-left"></i>
        </a>
        <h2 class="mb-0">Log Sale</h2>
    </div>

    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                <li>{{ $error }}</li>@endforeach
            </ul>
        </div>
    @endif

    <div class="row">
        <div class="col-lg-10">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <form method="POST" action="{{ route('backoffice.sales.store') }}" id="saleForm">
                        @csrf

                        {{-- ── Sale Items ──────────────────────────────────── --}}
                        <div class="mb-4">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <h5 class="mb-0">Items</h5>
                                <button type="button" class="btn btn-sm btn-outline-primary" id="addItemBtn">
                                    <i class="fas fa-plus me-1"></i> Add Item
                                </button>
                            </div>

                            {{--
                            overflow:visible on the wrapper lets Tom Select's dropdown
                            escape the table boundaries when dropdownParent is NOT 'body'.
                            We also use dropdownParent:'body' in JS as the definitive fix.
                            --}}
                            <div class="table-responsive" style="overflow:visible">
                                <table class="table table-bordered align-middle" id="itemsTable">
                                    <thead class="table-light">
                                        <tr>
                                            <th>Product</th>
                                            <th style="width:110px">Qty</th>
                                            <th style="width:160px">Unit Price (FCFA)</th>
                                            <th style="width:150px">Line Total</th>
                                            <th style="width:40px"></th>
                                        </tr>
                                    </thead>
                                    <tbody id="itemsBody">
                                        {{-- Rows are injected by JS --}}
                                    </tbody>
                                </table>
                            </div>

                            <div class="text-end">
                                <span class="text-muted me-2">Grand Total:</span>
                                <span class="fw-bold fs-5 text-success" id="grandTotal">0 FCFA</span>
                            </div>
                        </div>

                        <hr>

                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">
                                    Date & Time of Sale <span class="text-danger">*</span>
                                </label>
                                <input type="datetime-local" name="sold_at"
                                    class="form-control @error('sold_at') is-invalid @enderror"
                                    value="{{ old('sold_at', now()->format('Y-m-d\TH:i')) }}"
                                    max="{{ now()->format('Y-m-d\TH:i') }}" required>
                                @error('sold_at')
                                <div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>

                            <div class="col-12">
                                <label class="form-label fw-semibold">Notes</label>
                                <textarea name="notes" class="form-control" rows="2"
                                    placeholder="Customer name, payment method, remarks…">{{ old('notes') }}</textarea>
                            </div>
                        </div>

                        <div class="d-flex gap-2 mt-4">
                            <button type="submit" class="btn btn-success" id="submitBtn" disabled>
                                <i class="fas fa-check me-1"></i> Save Sale
                            </button>
                            <a href="{{ route('backoffice.sales.index') }}" class="btn btn-outline-secondary">Cancel</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    {{-- Product data embedded server-side — no extra HTTP request needed --}}
    <script id="productsData" type="application/json">@json($products)</script>
@endsection

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/tom-select@2.3.1/dist/js/tom-select.complete.min.js"></script>
    <script>
        (function () {
            const productsRaw = JSON.parse(document.getElementById('productsData').textContent);
            const tbody = document.getElementById('itemsBody');
            const grandTotalEl = document.getElementById('grandTotal');
            const submitBtn = document.getElementById('submitBtn');
            let rowIndex = 0;

            function fmt(n) {
                return new Intl.NumberFormat('fr-CM').format(Math.round(n)) + ' FCFA';
            }

            function updateGrandTotal() {
                let total = 0;
                tbody.querySelectorAll('.line-total-val').forEach(el => {
                    total += parseFloat(el.dataset.val) || 0;
                });
                grandTotalEl.textContent = fmt(total);
                submitBtn.disabled = tbody.children.length === 0 || total === 0;
            }

            function addRow() {
                const i = rowIndex++;
                const row = document.createElement('tr');
                row.dataset.index = i;

                // Build a plain <select> — Tom Select will wrap it in its own UI below
                const selEl = document.createElement('select');
                selEl.name = `items[${i}][product_id]`;
                selEl.required = true;
                selEl.className = 'product-select';

                // Blank placeholder option
                const blank = document.createElement('option');
                blank.value = '';
                blank.textContent = '— Search product —';
                selEl.appendChild(blank);

                productsRaw.forEach(p => {
                    const opt = document.createElement('option');
                    opt.value = p.id;
                    opt.dataset.price = p.selling_price;
                    opt.dataset.stock = p.quantity;
                    opt.textContent = `${p.name} (${p.quantity} in stock)`;
                    selEl.appendChild(opt);
                });

                // Build the rest of the row
                const tdProduct = document.createElement('td');
                tdProduct.appendChild(selEl);

                row.innerHTML = `
                <td class="qty-cell">
                    <input type="number" name="items[${i}][quantity]"
                           class="form-control form-control-sm qty-input" min="1" value="1" required>
                </td>
                <td>
                    <input type="number" name="items[${i}][unit_price]"
                           class="form-control form-control-sm price-input" min="0" step="1" required>
                </td>
                <td>
                    <span class="fw-semibold line-total-val" data-val="0">0 FCFA</span>
                </td>
                <td>
                    <button type="button" class="btn btn-sm btn-outline-danger remove-row">
                        <i class="fas fa-times"></i>
                    </button>
                </td>`;

                // Prepend the product cell (built separately to keep the <select> reference clean)
                row.insertBefore(tdProduct, row.firstChild);
                tbody.appendChild(row);

                const qty = row.querySelector('.qty-input');
                const price = row.querySelector('.price-input');
                const total = row.querySelector('.line-total-val');

                function recalc() {
                    const q = parseFloat(qty.value) || 0;
                    const p = parseFloat(price.value) || 0;
                    const v = q * p;
                    total.textContent = fmt(v);
                    total.dataset.val = v;
                    updateGrandTotal();
                }

                qty.addEventListener('input', recalc);
                price.addEventListener('input', recalc);

                // ── Tom Select — must be initialised AFTER the row is in the DOM ──
                const ts = new TomSelect(selEl, {
                    placeholder: 'Search product…',
                    allowEmptyOption: true,
                    maxOptions: null,
                    selectOnTab: true,
                    closeAfterSelect: true,
                    // Render dropdown relative to <body> so it escapes
                    // the table-responsive overflow context entirely
                    dropdownParent: 'body',
                });

                ts.on('change', function (value) {
                    if (!value) return;
                    const opt = selEl.querySelector(`option[value="${value}"]`);
                    const stock = parseInt(opt?.dataset.stock) || 0;
                    price.value = Math.round(parseFloat(opt?.dataset.price || 0));
                    qty.max = stock;
                    if (parseInt(qty.value) > stock) qty.value = stock;
                    recalc();
                });

                row.querySelector('.remove-row').addEventListener('click', function () {
                    ts.destroy(); // clean up the Tom Select instance before removing the row
                    row.remove();
                    updateGrandTotal();
                });

                updateGrandTotal();

                // Focus the Tom Select input on the new row for immediate typing
                ts.focus();
            }

            document.getElementById('addItemBtn').addEventListener('click', addRow);

            // Start with one empty row
            addRow();
        })();
    </script>
@endpush