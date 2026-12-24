{{--
── Festive Season Mode partial ────────────────────────────────────────────
Included in layouts/app.blade.php only when $festiveMode is true.
Contains:
1. Christmas lights strip (top of page)
2. Dismissible festive greeting banner
3. Falling snowflakes
4. Product card sparkle on hover (CSS only)
5. All festive CSS (injected inline — no extra HTTP request)
6. Minimal JS to generate snowflake DOM elements
Everything is aria-hidden / pointer-events:none so it never affects UX.
All animations respect prefers-reduced-motion.
--}}

{{-- ── 1. Christmas lights ─────────────────────────────────────────────────── --}}
<div class="festive-lights-wrap" aria-hidden="true" role="presentation">
    <ul class="festive-lights">
        @for ($i = 0; $i < 20; $i++)
            <li></li>
        @endfor
    </ul>
</div>

{{-- ── 2. Festive greeting banner ──────────────────────────────────────────── --}}
<div class="festive-banner" id="festive-banner" role="status" aria-live="polite" aria-label="Festive season greeting">
    <span class="festive-banner-inner">
        🎄&nbsp; Happy Holidays! Wishing you joy and wonderful deals this festive season &nbsp;🎁
    </span>
    <button type="button" class="festive-banner-close" id="festive-banner-close"
        aria-label="Dismiss festive banner">✕</button>
</div>

{{-- ── 3. Snowflake container (JS populates this) ──────────────────────────── --}}
<div class="snowflakes" aria-hidden="true" id="snowflakes-wrap"></div>

{{-- ── All festive CSS ─────────────────────────────────────────────────────── --}}
<style>
    /* ── Root variables ──────────────────────────────────────────── */
    :root {
        --xmas-red: #c0392b;
        --xmas-green: #1a472a;
        --xmas-gold: #f1c40f;
        --xmas-snow: #ddeeff;
    }

    /* ── Respect reduced-motion preference ──────────────────────── */
    @media (prefers-reduced-motion: reduce) {

        .festive-lights li,
        .festive-lights li::before,
        .snowflake,
        .festive-banner {
            animation: none !important;
            transition: none !important;
        }

        .snowflakes {
            display: none !important;
        }
    }

    /* ── Christmas lights strip ─────────────────────────────────── */
    .festive-lights-wrap {
        background: #1a1a1a;
        padding: 4px 0 6px;
        overflow: hidden;
        line-height: 0;
    }

    .festive-lights {
        list-style: none;
        margin: 0;
        padding: 0;
        display: flex;
        flex-wrap: nowrap;
        justify-content: space-around;
        align-items: flex-end;
    }

    .festive-lights li {
        position: relative;
        width: 14px;
        height: 20px;
        border-radius: 50% 50% 45% 45%;
        animation: lights-flash 1.5s ease-in-out infinite;
        transform-origin: top center;
    }

    /* Alternate bulb colours */
    .festive-lights li:nth-child(4n+1) {
        background: var(--xmas-red);
        animation-delay: 0s;
    }

    .festive-lights li:nth-child(4n+2) {
        background: #27ae60;
        animation-delay: 0.4s;
    }

    .festive-lights li:nth-child(4n+3) {
        background: var(--xmas-gold);
        animation-delay: 0.8s;
    }

    .festive-lights li:nth-child(4n) {
        background: #2980b9;
        animation-delay: 1.2s;
    }

    /* Wire connector on top of each bulb */
    .festive-lights li::before {
        content: '';
        position: absolute;
        top: -10px;
        left: 50%;
        transform: translateX(-50%);
        width: 2px;
        height: 10px;
        background: #555;
    }

    /* Glow pulse — opacity + box-shadow only, NOT filter.
       Using filter prevents GPU compositing. box-shadow + opacity
       achieves the same glow effect while keeping off-thread animation. */
    .festive-lights li::after {
        content: '';
        position: absolute;
        inset: -3px;
        border-radius: 50% 50% 45% 45%;
        opacity: 0;
        animation: lights-glow 1.5s ease-in-out infinite;
    }

    .festive-lights li:nth-child(4n+1)::after {
        box-shadow: 0 0 8px 4px rgba(192, 57, 43, .7);
        animation-delay: 0s;
    }

    .festive-lights li:nth-child(4n+2)::after {
        box-shadow: 0 0 8px 4px rgba(39, 174, 96, .7);
        animation-delay: 0.4s;
    }

    .festive-lights li:nth-child(4n+3)::after {
        box-shadow: 0 0 8px 4px rgba(241, 196, 15, .7);
        animation-delay: 0.8s;
    }

    .festive-lights li:nth-child(4n)::after {
        box-shadow: 0 0 8px 4px rgba(41, 128, 185, .7);
        animation-delay: 1.2s;
    }

    @keyframes lights-flash {

        0%,
        100% {
            opacity: 0.75;
        }

        50% {
            opacity: 1;
        }
    }

    @keyframes lights-glow {

        0%,
        100% {
            opacity: 0;
            transform: scale(1);
        }

        50% {
            opacity: 1;
            transform: scale(1.3);
        }
    }

    /* ── Festive greeting banner ─────────────────────────────────── */
    .festive-banner {
        background: var(--xmas-red);
        color: #fff;
        text-align: center;
        padding: 7px 40px 7px 16px;
        font-size: 13px;
        font-family: 'Raleway', sans-serif;
        position: relative;
        animation: festive-banner-in 0.5s ease;
        letter-spacing: 0.01em;
    }

    .festive-banner.hidden {
        display: none;
    }

    .festive-banner-inner {
        display: inline-block;
    }

    .festive-banner-close {
        position: absolute;
        right: 10px;
        top: 50%;
        transform: translateY(-50%);
        background: transparent;
        border: none;
        color: rgba(255, 255, 255, 0.75);
        font-size: 14px;
        line-height: 1;
        cursor: pointer;
        padding: 2px 6px;
    }

    .festive-banner-close:hover {
        color: #fff;
    }

    @keyframes festive-banner-in {
        from {
            transform: translateY(-100%);
            opacity: 0;
        }

        to {
            transform: translateY(0);
            opacity: 1;
        }
    }

    /* ── Snowflakes ──────────────────────────────────────────────── */
    .snowflakes {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        pointer-events: none;
        z-index: 9999;
        overflow: hidden;
    }


    /* Snowflakes use transform for vertical movement — keeps GPU compositing.
       Animating `top` causes repaints; translateY stays on the compositor thread. */
    .snowflake {
        position: fixed;
        /* changed from absolute so top:-2em works from viewport */
        top: -2em;
        color: var(--xmas-snow);
        font-size: 1em;
        user-select: none;
        animation: snowfall linear infinite;
        opacity: 0.85;
        will-change: transform, opacity;
    }

    @keyframes snowfall {
        0% {
            transform: translateX(0) translateY(0) rotate(0deg);
            opacity: 0.9;
        }

        50% {
            transform: translateX(var(--drift)) translateY(55vh) rotate(180deg);
        }

        100% {
            transform: translateX(0) translateY(115vh) rotate(360deg);
            opacity: 0.3;
        }
    }

    /* ── Product card sparkle on hover ──────────────────────────── */
    .product-card {
        position: relative;
        overflow: visible;
    }

    .product-card::after {
        content: '✦';
        position: absolute;
        top: 8px;
        right: 8px;
        font-size: 18px;
        color: var(--xmas-gold);
        opacity: 0;
        transform: scale(0) rotate(0deg);
        transition: opacity 0.25s ease, transform 0.35s ease;
        pointer-events: none;
        z-index: 10;
    }

    .product-card:hover::after {
        opacity: 1;
        transform: scale(1.2) rotate(20deg);
    }

    /* ── Print: hide festive decorations completely ──────────────── */
    @media print {

        .festive-lights-wrap,
        .festive-banner,
        .snowflakes {
            display: none !important;
        }
    }
</style>

{{-- ── Festive JS ───────────────────────────────────────────────────────────── --}}
<script>
    (function () {
        'use strict';

        /* ── Banner dismiss ─────────────────────────────────────────────── */
        var banner = document.getElementById('festive-banner');
        var closeBtn = document.getElementById('festive-banner-close');
        if (banner && closeBtn) {
            // Remember dismissal for the session
            if (localStorage.getItem('festive_banner_dismissed')) {
                banner.classList.add('hidden');
            }
            closeBtn.addEventListener('click', function () {
                banner.classList.add('hidden');
                localStorage.setItem('festive_banner_dismissed', '1');
            });
        }

        /* ── Snowflakes ──────────────────────────────────────────────────── */
        // Respect reduced-motion preference
        if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;

        var wrap = document.getElementById('snowflakes-wrap');
        if (!wrap) return;

        var SYMBOLS = ['❄', '❅', '❆', '✻', '✼'];
        var COUNT = 28; // number of simultaneous flakes

        for (var i = 0; i < COUNT; i++) {
            var el = document.createElement('span');
            el.className = 'snowflake';
            el.textContent = SYMBOLS[Math.floor(Math.random() * SYMBOLS.length)];

            // Random horizontal start position
            el.style.left = Math.random() * 100 + 'vw';
            // Random size (0.7 – 1.6em)
            var size = (0.7 + Math.random() * 0.9).toFixed(2);
            el.style.fontSize = size + 'em';
            // Random horizontal drift (–60px to +60px)
            var drift = (Math.random() * 120 - 60).toFixed(0) + 'px';
            el.style.setProperty('--drift', drift);
            // Random duration (8 – 20s) and delay (0 – 15s)
            var dur = (8 + Math.random() * 12).toFixed(1);
            var delay = (Math.random() * 15).toFixed(1);
            el.style.animationDuration = dur + 's';
            el.style.animationDelay = '-' + delay + 's'; // negative = already in progress on load
            // Slight opacity variation
            el.style.opacity = (0.5 + Math.random() * 0.5).toFixed(2);

            wrap.appendChild(el);
        }
    }());
</script>