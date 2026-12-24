@extends('layouts.admin')

@section('title', 'Settings')

@section('content')

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Settings</h2>
    </div>

    <form method="POST" action="{{ route('admin.settings.update') }}">
        @csrf @method('PATCH')

        {{-- ── Festive Season Mode ────────────────────────────────────────── --}}
        <div class="card mb-4 border-0 shadow-sm" id="festive-card"
             style="{{ $festiveMode ? 'border-left: 4px solid #c0392b !important;' : '' }}">
            <div class="card-header d-flex align-items-center gap-2">
                <span style="font-size:1.3rem;">🎄</span>
                <h6 class="mb-0">Festive Season Mode</h6>
                @if($festiveMode)
                    <span class="badge bg-danger ms-1">ACTIVE</span>
                @endif
            </div>
            <div class="card-body">
                <div class="form-check form-switch mb-2">
                    <input type="hidden"  name="festive_mode" value="0">
                    <input class="form-check-input" type="checkbox" role="switch"
                           name="festive_mode" id="festive_mode" value="1"
                           {{ $festiveMode ? 'checked' : '' }}>
                    <label class="form-check-label fw-semibold" for="festive_mode">
                        Enable Festive Season Mode 🎁
                    </label>
                </div>
                <small class="text-muted d-block">
                    When enabled, the storefront displays falling snowflakes, Christmas
                    lights, a festive greeting banner, and product card sparkle effects.
                    WhatsApp and social share messages also include a seasonal greeting.
                    Turn it on for Christmas &amp; New Year and off after the season.
                </small>

                {{-- Live preview badge --}}
                <div class="mt-3 p-3 rounded" id="festive-preview-box"
                     style="background: {{ $festiveMode ? 'linear-gradient(135deg,#1a472a 0%,#2d6a4f 100%)' : '#f8f9fa' }}; transition: background 0.4s;">
                    <span id="festive-preview-text" style="color: {{ $festiveMode ? '#fff' : '#6c757d' }}; font-size:13px;">
                        {!! $festiveMode
                            ? '🎄 Festive mode is <strong>ON</strong> — your visitors are seeing the holiday experience right now!'
                            : 'Festive mode is <strong>OFF</strong> — the storefront looks normal.' !!}
                    </span>
                </div>
            </div>
        </div>

        {{-- ── WhatsApp ────────────────────────────────────────────────── --}}
        <div class="card mb-4">
            <div class="card-header">
                <h6 class="mb-0"><i class="fab fa-whatsapp me-2 text-success"></i>WhatsApp Contact Number</h6>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <label class="form-label fw-semibold" for="whatsapp_number">
                        Primary WhatsApp number
                    </label>
                    <div class="input-group" style="max-width:280px;">
                        <span class="input-group-text"><i class="fab fa-whatsapp text-success"></i></span>
                        <input type="text" class="form-control @error('whatsapp_number') is-invalid @enderror"
                               id="whatsapp_number" name="whatsapp_number"
                               value="{{ old('whatsapp_number', $waNumber) }}"
                               placeholder="+237678509520" maxlength="20">
                        @error('whatsapp_number')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <small class="text-muted d-block mt-1">
                        Include country code (e.g. <code>+237678509520</code>).
                        Used for the floating chat button and "Buy on WhatsApp" on product pages.
                    </small>
                </div>
            </div>
        </div>

        {{-- ── Price Display ──────────────────────────────────────────────── --}}
        <div class="card mb-4">
            <div class="card-header">
                <h6 class="mb-0"><i class="fas fa-tags me-2"></i>Price Display Format</h6>
            </div>
            <div class="card-body">

                {{-- Decimal places --}}
                <div class="mb-4">
                    <label class="form-label fw-semibold">Decimal places</label>
                    <div class="d-flex flex-column gap-2">
                        @foreach(['0' => 'None — 60,000 FCFA', '1' => 'One — 60,000.5 FCFA', '2' => 'Two — 60,000.50 FCFA'] as $val => $label)
                            <div class="form-check">
                                <input class="form-check-input sp-decimal-radio" type="radio" name="price_decimals"
                                    id="dec_{{ $val }}" value="{{ $val }}" {{ $priceDecimals === (string) $val ? 'checked' : '' }}>
                                <label class="form-check-label" for="dec_{{ $val }}">{{ $label }}</label>
                            </div>
                        @endforeach
                    </div>
                </div>

                {{-- K notation --}}
                <div class="mb-4">
                    <label class="form-label fw-semibold">K notation</label>
                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" role="switch" name="price_use_k" id="price_use_k"
                            value="1" {{ $priceUseK ? 'checked' : '' }}>
                        <label class="form-check-label" for="price_use_k">
                            Show thousands as <strong>k</strong>
                            <span class="text-muted">(e.g. 50,000 → 50k, 1,500 → 1.5k)</span>
                        </label>
                    </div>
                    <small class="text-muted d-block mt-1">
                        When enabled, prices below 1,000 are shown normally. The decimal
                        places setting is ignored for K-notation values.
                    </small>
                </div>

                {{-- Live preview --}}
                <div class="border rounded p-3 bg-light">
                    <div class="small text-muted mb-2">Preview</div>
                    <div class="d-flex flex-wrap gap-4">
                        @foreach([185000 => 'XAF', 60000 => 'XAF', 1500 => 'XAF', 999 => 'XAF', 100 => 'USD'] as $amount => $cur)
                            <div>
                                <div class="text-muted" style="font-size:11px;">
                                    {{ number_format($amount) }} {{ $cur === 'USD' ? '$' : 'FCFA' }}
                                </div>
                                <strong class="price-preview" data-amount="{{ $amount }}" data-currency="{{ $cur }}">
                                    {{ \App\Services\PriceFormatter::format($amount, $cur) }}
                                </strong>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>

        <button type="submit" class="btn btn-primary px-4">
            <i class="fas fa-save me-1"></i> Save Settings
        </button>
    </form>

@endsection

@push('scripts')
    <script>
        // ── Festive mode live preview ─────────────────────────────────────────
        (function () {
            var toggle  = document.getElementById('festive_mode');
            var box     = document.getElementById('festive-preview-box');
            var text    = document.getElementById('festive-preview-text');
            if (!toggle || !box || !text) return;

            toggle.addEventListener('change', function () {
                if (this.checked) {
                    box.style.background = 'linear-gradient(135deg,#1a472a 0%,#2d6a4f 100%)';
                    text.style.color = '#fff';
                    text.innerHTML = '🎄 Festive mode is <strong>ON</strong> — your visitors are seeing the holiday experience right now!';
                } else {
                    box.style.background = '#f8f9fa';
                    text.style.color = '#6c757d';
                    text.innerHTML = 'Festive mode is <strong>OFF</strong> — the storefront looks normal.';
                }
            });
        })();

        // ── Price display live preview ────────────────────────────────────────
        (function () {
            function formatPreview(amount, currency, decimals, useK) {
                var value;
                if (useK && amount >= 1000) {
                    var k = amount / 1000;
                    var rounded = Math.round(k * 10) / 10;
                    var kStr = (rounded % 1 === 0) ? rounded.toFixed(0) : rounded.toFixed(1);
                    value = kStr + 'k';
                } else {
                    value = new Intl.NumberFormat('en-US', {
                        minimumFractionDigits: decimals,
                        maximumFractionDigits: decimals,
                    }).format(amount);
                }
                return currency === 'USD' ? '$' + value : value + ' FCFA';
            }

            function updatePreviews() {
                var decimals = parseInt(
                    document.querySelector('.sp-decimal-radio:checked')?.value ?? '2'
                );
                var useK = document.getElementById('price_use_k').checked;

                document.querySelectorAll('.price-preview').forEach(function (el) {
                    el.textContent = formatPreview(
                        parseFloat(el.dataset.amount),
                        el.dataset.currency,
                        decimals,
                        useK
                    );
                });
            }

            document.querySelectorAll('.sp-decimal-radio').forEach(function (r) {
                r.addEventListener('change', updatePreviews);
            });
            document.getElementById('price_use_k').addEventListener('change', updatePreviews);
        })();
    </script>
@endpush