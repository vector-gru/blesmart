<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Blesmart')</title>
    <link rel="icon" type="image/png" href="{{ asset('assets/blLogo3.png') }}">
    <link rel="shortcut icon" type="image/png" href="{{ asset('assets/blLogo3.png') }}">

    {{-- Vite: Bootstrap 5 CSS + Font Awesome + Owl Carousel CSS + custom styles + Bootstrap JS --}}
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    {{-- Page-level meta (Open Graph, Twitter Card, etc.) --}}
    @stack('meta')

    @stack('styles')
</head>

<body>

    {{-- ── Festive Season Mode decorations (lights, banner, snowflakes) ──── --}}
    @if($festiveMode ?? false)
        @include('partials._festive')
    @endif

    {{-- ── Top Strip (desktop ≥ lg only) ──────────────────────────────── --}}
    <header id="header">
        <div class="strip d-none d-lg-flex justify-content-between px-4 py-1 bg-light">
            <p class="font-rale font-size-12 text-black-50 m-0">
                Bafoussam, (+237) 678 50 95 20 / 650 15 41 83 / 683 70 41 82
            </p>
            <div class="font-rale font-size-14">
                @auth
                    <span class="px-3 border-right text-dark">
                        Welcome, {{ auth()->user()->username }}
                    </span>
                    @if(auth()->user()->is_admin)
                        <a href="{{ route('admin.dashboard') }}" class="px-3 border-right text-dark">
                            <i class="fas fa-cog"></i> Admin Panel
                        </a>
                    @endif
                    <form method="POST" action="{{ route('logout') }}" class="d-inline">
                        @csrf
                        <button type="submit" class="btn btn-link px-3 border-right text-dark p-0">Logout</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="px-3 border-right text-dark">Login</a>
                    <a href="{{ route('register') }}" class="px-3 border-right text-dark">Sign Up</a>
                @endauth
                <a href="{{ route('cart.index') }}" class="px-3 border-right text-dark">
                    Wishlist (<span class="wishlist-count">{{ $wishlistCount }}</span>)
                </a>
            </div>
        </div>

        {{-- ── Primary Navigation ──────────────────────────────────────── --}}
        <nav class="navbar navbar-expand-lg navbar-dark color-second-bg">

            {{-- Logo + brand as ONE navbar-brand element so they stay together
            on mobile instead of splitting across justify-content: space-between --}}
            <a class="navbar-brand d-flex align-items-center ms-2 ms-lg-4" href="{{ route('home') }}">
                <img src="{{ asset('assets/blLogo3.png') }}" style="width:38px;height:38px;object-fit:contain;"
                    alt="Blesmart logo">
                <span class="ms-1">Blesmart</span>
            </a>

            {{-- ── Mobile quick-access: Shop + Cart always visible (no hamburger needed) --}}
            <div class="d-flex align-items-center ms-auto me-2 gap-2 d-lg-none">
                {{-- Price format toggle — JS shows this only when K notation is active --}}
                <button type="button" id="price-fmt-toggle-mobile"
                        class="btn btn-sm price-fmt-btn" style="display:none;"
                        aria-label="Toggle price display format">
                    <span id="price-fmt-label-mobile">123</span>
                </button>
                <a href="{{ route('shop.index') }}"
                   class="btn btn-sm btn-outline-light px-3 py-1 fw-semibold"
                   style="font-size:13px;">
                    <i class="fas fa-store me-1"></i>Shop
                </a>
                <a href="{{ route('cart.index') }}"
                   class="btn btn-sm btn-outline-light position-relative px-2 py-1"
                   aria-label="Cart">
                    <i class="fas fa-shopping-cart"></i>
                    @if($cartCount > 0)
                        <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-warning text-dark"
                              style="font-size:9px;padding:2px 5px;">{{ $cartCount }}</span>
                    @endif
                </a>
            </div>

            <button class="navbar-toggler me-2" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
                aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarNav">

                <ul class="navbar-nav mx-auto font-rubik ps-3 ps-lg-0">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}"
                            href="{{ route('home') }}">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('shop.*') && !request()->has('cat') ? 'active' : '' }}"
                            href="{{ route('shop.index') }}">Shop</a>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle {{ request()->routeIs('shop.*') && request()->has('cat') ? 'active' : '' }}"
                            href="#" data-bs-toggle="dropdown" aria-expanded="false">
                            Category
                        </a>
                        <ul class="dropdown-menu">
                            @forelse($navCategories as $cat)
                                <li>
                                    <a class="dropdown-item {{ request('cat') === $cat->slug ? 'active' : '' }}"
                                        href="{{ route('shop.index', ['cat' => $cat->slug]) }}">
                                        {{ $cat->name }}
                                    </a>
                                </li>
                            @empty
                                <li><span class="dropdown-item text-muted">No categories yet</span></li>
                            @endforelse
                        </ul>
                    </li>
                    @auth
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('orders.my') ? 'active' : '' }}"
                                href="{{ route('orders.my') }}">My Orders</a>
                        </li>
                    @endauth
                </ul>

                {{-- Search --}}
                <form action="{{ route('shop.index') }}" method="GET" class="d-flex px-3 px-lg-0 me-lg-2 my-1">
                    <div class="input-group input-group-sm">
                        <input type="search" name="q" class="form-control" placeholder="Search products…"
                            value="{{ request()->routeIs('shop.*') ? request('q') : '' }}"
                            style="min-width:140px; max-width:200px;">
                        <button type="submit" class="btn btn-light border" title="Search">
                            <i class="fas fa-search text-dark"></i>
                        </button>
                    </div>
                </form>

                {{-- Price format toggle (desktop) — JS shows this only when K notation is active --}}
                <button type="button" id="price-fmt-toggle-desktop"
                        class="btn btn-sm price-fmt-btn me-1 my-1 my-lg-0 d-none d-lg-block"
                        style="display:none!important;"
                        aria-label="Toggle price display format">
                    <span id="price-fmt-label-desktop">123</span>
                </button>

                {{-- Notification bell (auth users) --}}
                @auth
                    <div class="dropdown me-2 my-1 my-lg-0" id="notif-dropdown-wrap">
                        <button class="btn btn-link text-white position-relative p-2 notif-bell-btn"
                            data-bs-toggle="dropdown" data-bs-auto-close="outside" aria-expanded="false"
                            aria-label="Notifications">
                            <i class="fas fa-bell fa-lg"></i>
                            @if($unreadNotificationCount > 0)
                                <span
                                    class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger notif-badge"
                                    style="font-size:9px; padding:3px 5px;">
                                    {{ $unreadNotificationCount > 99 ? '99+' : $unreadNotificationCount }}
                                </span>
                            @endif
                        </button>
                        <div class="dropdown-menu dropdown-menu-end p-0 notif-dropdown-menu shadow" style="width:340px;"
                            id="notif-menu">
                            <div
                                class="d-flex justify-content-between align-items-center px-3 py-2 border-bottom bg-light rounded-top">
                                <strong class="small">Notifications</strong>
                                <button type="button" class="btn btn-link btn-sm p-0 text-muted small"
                                    id="notif-read-all-btn">Mark all read</button>
                            </div>
                            <div id="notif-list" style="max-height:340px;overflow-y:auto;">
                                <div class="text-center py-4 text-muted small">
                                    <i class="fas fa-spinner fa-spin me-1"></i>
                                </div>
                            </div>
                            <div class="border-top bg-light px-3 py-2 text-center rounded-bottom">
                                <a href="{{ route('notifications.index') }}" class="small text-decoration-none">
                                    View all notifications →
                                </a>
                            </div>
                        </div>
                    </div>
                @endauth

                {{-- Cart --}}
                <a href="{{ route('cart.index') }}"
                    class="py-2 mx-3 my-1 mx-lg-0 my-lg-0 rounded-pill color-primary-bg d-inline-flex align-items-center">
                    <span class="font-size-16 px-2 text-white"><i class="fas fa-shopping-cart"></i></span>
                    <span class="px-3 py-2 rounded-pill text-dark bg-light cart-count">{{ $cartCount }}</span>
                </a>

                {{-- ── Mobile-only: auth links shown in hamburger menu ───── --}}
                <div class="d-lg-none border-top border-white border-opacity-25 mt-3 pt-3 px-3 pb-2">
                    @auth
                        <div class="text-white-50 small mb-2">
                            Signed in as <strong class="text-white">{{ auth()->user()->username }}</strong>
                        </div>
                        @if(auth()->user()->is_admin)
                            <a href="{{ route('admin.dashboard') }}" class="d-block text-white text-decoration-none py-1 mb-1">
                                <i class="fas fa-cog me-2"></i>Admin Panel
                            </a>
                        @endif
                        <a href="{{ route('notifications.index') }}"
                            class="d-block text-white text-decoration-none py-1 mb-1">
                            <i class="fas fa-bell me-2"></i>Notifications
                            @if($unreadNotificationCount > 0)
                                <span class="badge bg-danger ms-1 notif-mobile-badge">{{ $unreadNotificationCount }}</span>
                            @endif
                        </a>
                        <a href="{{ route('cart.index') }}" class="d-block text-white text-decoration-none py-1 mb-2">
                            <i class="fas fa-heart me-2"></i>Wishlist
                            (<span class="wishlist-count">{{ $wishlistCount }}</span>)
                        </a>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="btn btn-sm btn-outline-light w-100">
                                Logout
                            </button>
                        </form>
                    @else
                        <div class="d-flex gap-2">
                            <a href="{{ route('login') }}" class="btn btn-sm btn-light flex-fill">Login</a>
                            <a href="{{ route('register') }}" class="btn btn-sm btn-outline-light flex-fill">Sign Up</a>
                        </div>
                    @endauth
                </div>

            </div>
        </nav>
    </header>

    {{-- ── Flash messages ──────────────────────────────────────────────── --}}
    @if(session('message') || session('error'))
        <div class="container mt-2">
            @if(session('message'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('message') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif
            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif
        </div>
    @endif

    {{-- ── Main content ────────────────────────────────────────────────── --}}
    <main id="main-site">
        @yield('content')
    </main>

    {{-- ── Footer ──────────────────────────────────────────────────────── --}}
    <footer id="footer" class="bg-dark text-white py-5">
        <div class="container">
            <div class="row g-4">
                <div class="col-lg-4 col-sm-6 col-12">
                    <h4 class="font-rubik font-size-20">Blesmart</h4>
                    <p class="font-size-14 font-rale text-white-50">
                        Bafoussam, (+237) 678 50 95 20 / 650 15 41 83 / 683 70 41 82
                    </p>
                </div>
                <div class="col-lg-4 col-sm-6 col-12">
                    <h4 class="font-rubik font-size-20">Information</h4>
                    <div class="d-flex flex-column">
                        <a href="{{ route('about-delivery') }}" class="font-rale font-size-14 text-white-50 pb-1">About Us</a>
                        <a href="{{ route('about-delivery') }}#delivery" class="font-rale font-size-14 text-white-50 pb-1">Delivery Information</a>
                        <a href="{{ route('privacy-terms') }}" class="font-rale font-size-14 text-white-50 pb-1">Privacy Policy</a>
                        <a href="{{ route('privacy-terms') }}#terms" class="font-rale font-size-14 text-white-50 pb-1">Terms & Conditions</a>
                    </div>
                </div>
                <div class="col-lg-4 col-sm-6 col-12">
                    <h4 class="font-rubik font-size-20">Account</h4>
                    <div class="d-flex flex-column">
                        <a href="{{ route('login') }}" class="font-rale font-size-14 text-white-50 pb-1">My Account</a>
                        <a href="{{ route('cart.index') }}" class="font-rale font-size-14 text-white-50 pb-1">Order History</a>
                        <a href="{{ route('cart.index') }}" class="font-rale font-size-14 text-white-50 pb-1">Wish List</a>
                    </div>
                </div>
            </div>
        </div>
    </footer>
    <div class="copyright text-center bg-dark text-white py-2">
        <p class="font-rale font-size-14 mb-0">
            &copy; Copyrights {{ date('Y') }}. Design By
            <a href="#" class="color-second">B&amp;L Technologies</a>
        </p>
    </div>

    {{-- ── Toast stack ─────────────────────────────────────────────────────── --}}
    <div class="toast-stack" id="toast-stack" aria-live="polite" aria-atomic="false"></div>

    {{-- ── Back to top ──────────────────────────────────────────────────────── --}}
    <button id="back-to-top" class="back-to-top" aria-label="Back to top" title="Back to top">
        <i class="fas fa-chevron-up"></i>
    </button>

    {{-- ── Floating WhatsApp button ────────────────────────────────────────── --}}
    <a class="wa-float"
        href="https://wa.me/{{ ltrim(env('SHOP_WHATSAPP_NUMBER', '+237678509520'), '+') }}?text={{ urlencode('Hello Blesmart, I\'d like to enquire about your products.') }}"
        target="_blank" rel="noopener" title="Chat with us on WhatsApp" aria-label="WhatsApp">
        <i class="fab fa-whatsapp"></i>
        <span class="wa-label d-none d-sm-inline">Chat with us</span>
    </a>

    {{-- ── Scripts ─────────────────────────────────────────────────────── --}}
    {{-- jQuery: synchronous CDN so inline <script> blocks can use $ immediately --}}
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    {{-- Owl Carousel JS — self-hosted from vendor/ to avoid third-party CDN
         storage-access blocks (Edge / Firefox Enhanced Tracking Protection) --}}
    <script src="{{ asset('vendor/owl.carousel.min.js') }}"></script>

    {{-- Global JS config --}}
    <script>
            window.App = {
                csrfToken:              '{{ csrf_token() }}',
            cartAddUrl:             '{{ route('cart.add') }}',
            wishlistAddUrl:         '{{ route('wishlist.add') }}',
            cartDataUrl:            '{{ route('cart.data') }}',
            orderProcessUrl:        '{{ route('order.process') }}',
            isLoggedIn:             {{ auth()->check() ? 'true' : 'false' }},
            loginUrl:               '{{ route('login') }}',
            whatsappNumber:         '{{ config('services.whatsapp.number', '+237678509520') }}',
            vapidPublicKey:         '{{ config('services.webpush.vapid_public_key', '') }}',
            pushSubscribeUrl:       '{{ route('push.subscribe') }}',
            pushUnsubscribeUrl:     '{{ route('push.unsubscribe') }}',
            priceDecimals:          {{ \App\Services\PriceFormatter::settings()['decimals'] }},
            priceUseK:              {{ \App\Services\PriceFormatter::settings()['useK'] ? 'true' : 'false' }},
            pricePref:              '{{ auth()->check() ? (auth()->user()->price_pref ?? "default") : "default" }}',
            pricePrefUrl:           '{{ auth()->check() ? route("user.price-pref") : "" }}',
            @auth
                notificationsRecentUrl: '{{ route('notifications.recent') }}',
                notificationsReadAllUrl:'{{ route('notifications.read-all') }}',
                notificationsMarkUrl:   '{{ url('/notifications') }}',
            @endauth
            };

            /* ── Global price formatter (mirrors PHP PriceFormatter logic) ── */
            /* forceK: optional boolean override — false = always show full numbers */
            window.formatPrice = function (amount, currency, forceK) {
                var decimals = window.App.priceDecimals;
                var useK     = (forceK !== undefined) ? forceK : window.App.priceUseK;
                var value;
                if (useK && amount >= 1000) {
                    var k       = amount / 1000;
                    var rounded = Math.round(k * 10) / 10;
                    var kStr    = (rounded % 1 === 0) ? rounded.toFixed(0) : rounded.toFixed(1);
                    value = kStr + 'k';
                } else {
                    value = new Intl.NumberFormat('en-US', {
                        minimumFractionDigits: decimals,
                        maximumFractionDigits: decimals,
                    }).format(amount);
                }
                return currency === 'USD' ? '$' + value : value + ' FCFA';
            };

            /* ── Price format toggle ─────────────────────────────────────── */
            (function () {
                if (!window.App.priceUseK) return; // K notation is off — nothing to toggle

                var btnMobile  = document.getElementById('price-fmt-toggle-mobile');
                var btnDesktop = document.getElementById('price-fmt-toggle-desktop');
                var lblMobile  = document.getElementById('price-fmt-label-mobile');
                var lblDesktop = document.getElementById('price-fmt-label-desktop');

                // Reveal toggle buttons
                if (btnMobile)  { btnMobile.style.removeProperty('display'); }
                if (btnDesktop) { btnDesktop.style.cssText = ''; } // remove display:none!important

                // Load saved preference.
                // If the user is logged in and localStorage still holds a guest
                // preference (set before they authenticated), migrate it to their
                // account now and clear the stale key.
                var pref;
                if (window.App.isLoggedIn) {
                    var guestPref = localStorage.getItem('blesmart_price_pref');
                    if (guestPref && guestPref !== 'default' && window.App.pricePref === 'default') {
                        // Guest had a non-default preference → sync it to the account
                        pref = guestPref;
                        if (window.App.pricePrefUrl) {
                            fetch(window.App.pricePrefUrl, {
                                method: 'POST',
                                headers: {
                                    'Content-Type': 'application/json',
                                    'X-CSRF-TOKEN': window.App.csrfToken,
                                    'Accept':       'application/json',
                                },
                                body: JSON.stringify({ pref: pref }),
                            }).catch(function () {}); // best-effort on login sync
                        }
                    } else {
                        pref = window.App.pricePref || 'default';
                    }
                    localStorage.removeItem('blesmart_price_pref'); // clear stale guest key
                } else {
                    pref = localStorage.getItem('blesmart_price_pref') || 'default';
                }

                applyPref(pref, false);

                function applyPref(newPref, animate) {
                    var showK = (newPref === 'default');

                    document.querySelectorAll('.price-val[data-amount]').forEach(function (el) {
                        var amount   = parseFloat(el.dataset.amount);
                        var currency = el.dataset.currency || 'XAF';
                        var newText  = window.formatPrice(amount, currency, showK);

                        if (animate && el.textContent.trim() !== newText) {
                            el.classList.add('price-updating');
                            setTimeout(function () { el.classList.remove('price-updating'); }, 280);
                        }
                        el.textContent = newText;

                        // Desktop hover tooltip shows full price when in K mode.
                        // Guard with window.bootstrap: on initial synchronous execution
                        // the Vite ES module bundle hasn't run yet so bootstrap is not
                        // defined. app.js picks up all tooltips on DOMContentLoaded instead.
                        // For subsequent toggle-button clicks bootstrap IS available.
                        if (window.bootstrap) {
                            if (showK) {
                                var full = window.formatPrice(amount, currency, false);
                                el.setAttribute('title', full);
                                el.setAttribute('data-bs-toggle', 'tooltip');
                                if (!bootstrap.Tooltip.getInstance(el)) {
                                    new bootstrap.Tooltip(el, { trigger: 'hover focus' });
                                }
                            } else {
                                var tt = bootstrap.Tooltip.getInstance(el);
                                if (tt) tt.dispose();
                                el.removeAttribute('data-bs-toggle');
                                el.removeAttribute('title');
                            }
                        }
                    });

                    // Update button labels + aria-label (issue #3 fix)
                    var nextLabel = showK ? '123' : 'k';
                    var nextTitle = showK ? 'Show full prices' : 'Switch to K notation';
                    if (lblMobile)  lblMobile.textContent  = nextLabel;
                    if (lblDesktop) lblDesktop.textContent = nextLabel;
                    [btnMobile, btnDesktop].forEach(function (btn) {
                        if (!btn) return;
                        btn.setAttribute('title',      nextTitle);
                        btn.setAttribute('aria-label', nextTitle);
                    });
                    pref = newPref;
                }

                function handleToggle() {
                    var prevPref = pref;
                    var newPref  = (pref === 'default') ? 'full' : 'default';
                    applyPref(newPref, true);

                    // Persist preference — with error handling and UI rollback on failure
                    if (window.App.isLoggedIn && window.App.pricePrefUrl) {
                        fetch(window.App.pricePrefUrl, {
                            method:  'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': window.App.csrfToken,
                                'Accept':       'application/json',
                            },
                            body: JSON.stringify({ pref: newPref }),
                        })
                        .then(function (r) {
                            if (!r.ok) throw new Error('Server error ' + r.status);
                        })
                        .catch(function () {
                            // Revert UI on failure so it stays in sync with DB
                            applyPref(prevPref, false);
                            window.showToast('Could not save preference. Please try again.', 'error');
                        });
                    } else {
                        localStorage.setItem('blesmart_price_pref', newPref);
                    }
                }

                if (btnMobile)  btnMobile.addEventListener('click',  handleToggle);
                if (btnDesktop) btnDesktop.addEventListener('click', handleToggle);
            })();

            /* ── Global toast utility ─────────────────────────────────────── */
            window.showToast = function (message, type) {
                type = type || 'success';
            var icons  = {success: 'check-circle', error: 'times-circle', info: 'info-circle', warning: 'exclamation-triangle' };
            var colors = {success: 'bg-success',   error: 'bg-danger',    info: 'bg-info',     warning: 'bg-warning text-dark' };
            var id     = 'toast-' + Date.now();
            var html   =
            '<div id="' + id + '" class="toast align-items-center text-white ' + (colors[type] || 'bg-success') + ' border-0 mb-2" role="alert" aria-live="assertive" aria-atomic="true">' +
                '  <div class="d-flex">' +
                    '    <div class="toast-body"><i class="fas fa-' + (icons[type] || 'check-circle') + ' me-2"></i>' + message + '</div>' +
                    '    <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>' +
                    '  </div>' +
                '</div>';
            document.getElementById('toast-stack').insertAdjacentHTML('beforeend', html);
            var el    = document.getElementById(id);
            var toast = new bootstrap.Toast(el, {delay: 3500 });
            toast.show();
            el.addEventListener('hidden.bs.toast', function () {el.remove(); });
        };
            /* ── Back to top ─────────────────────────────────────────────── */
            (function () {
            var btn = document.getElementById('back-to-top');
            if (!btn) return;
            window.addEventListener('scroll', function () {
                btn.classList.toggle('visible', window.scrollY > 300);
            }, {passive: true });
            btn.addEventListener('click', function () {
                window.scrollTo({ top: 0, behavior: 'smooth' });
            });
        }());

            /* ── Sticky header: shadow + shrink + hide-on-scroll-down ───── */
            (function () {
            var hdr = document.getElementById('header');
            if (!hdr) return;
            var lastY = 0, ticking = false;

            function updateHeader() {
                var y = window.scrollY;

                // Shadow + compact mode
                hdr.classList.toggle('scrolled', y > 5);

            // Hide when scrolling DOWN past 80px; reveal on any upward scroll.
            // Hysteresis (10px down / 6px up) prevents jitter on tiny movements.
            if (y < 80) {
                hdr.classList.remove('nav-hidden');
                } else if (y > lastY + 10) {
                hdr.classList.add('nav-hidden');     // scrolling down
                } else if (y < lastY - 6) {
                hdr.classList.remove('nav-hidden');  // scrolling up
                }

            lastY   = y;
            ticking = false;
            }

            window.addEventListener('scroll', function () {
                if (!ticking) {
                requestAnimationFrame(updateHeader);
            ticking = true;
                }
            }, {passive: true });
        }());

            /* ── Mobile menu: close on click-away or swipe-up ───────────── */
            (function () {
                var nav        = document.getElementById('navbarNav');
                var toggler    = document.querySelector('.navbar-toggler');
                var header     = document.getElementById('header');
                if (!nav || !toggler) return;

                function collapseMenu() {
                    if (nav.classList.contains('show')) {
                        // Use Bootstrap's Collapse API if available, otherwise fallback
                        var bsCollapse = bootstrap.Collapse.getInstance(nav);
                        if (bsCollapse) {
                            bsCollapse.hide();
                        } else {
                            toggler.click();
                        }
                    }
                }

                // Close when clicking anywhere outside the navbar
                document.addEventListener('click', function (e) {
                    if (!nav.classList.contains('show')) return;
                    if (!header.contains(e.target)) {
                        collapseMenu();
                    }
                });

                // Close on swipe-up gesture on the open menu itself
                var swipeStartY = 0;
                nav.addEventListener('touchstart', function (e) {
                    swipeStartY = e.touches[0].clientY;
                }, { passive: true });

                nav.addEventListener('touchend', function (e) {
                    var dy = e.changedTouches[0].clientY - swipeStartY;
                    // dy < −40 means finger moved upward ≥ 40px
                    if (dy < -40) {
                        collapseMenu();
                    }
                }, { passive: true });
            }());

            /* ── Web Push subscription ───────────────────────────────────── */
            (function () {
                // Bail if browser doesn't support Push API or VAPID not configured
                if (!('serviceWorker' in navigator) || !('PushManager' in window)) return;
                var VAPID_KEY = window.App.vapidPublicKey || '';
                if (!VAPID_KEY) return;

                var SUBSCRIBE_URL   = window.App.pushSubscribeUrl;
                var UNSUBSCRIBE_URL = window.App.pushUnsubscribeUrl;
                var PROMPT_DELAY    = 4000;  // ms after page load before prompt appears
                var DISMISS_DAYS    = 7;     // days before prompt reappears after dismissal

                /* Converts VAPID public key (base64url) to Uint8Array for
                   PushManager.subscribe() */
                function urlBase64ToUint8Array(b64) {
                    var padding = '='.repeat((4 - b64.length % 4) % 4);
                    var base64  = (b64 + padding).replace(/-/g, '+').replace(/_/g, '/');
                    var raw     = window.atob(base64);
                    var arr     = new Uint8Array(raw.length);
                    for (var i = 0; i < raw.length; i++) arr[i] = raw.charCodeAt(i);
                    return arr;
                }

                /* Post the subscription to our server */
                function saveSubscription(sub) {
                    var json     = sub.toJSON();
                    var encoding = (PushManager.supportedContentEncodings
                                   && PushManager.supportedContentEncodings[0])
                                   || 'aesgcm';
                    return fetch(SUBSCRIBE_URL, {
                        method:  'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': window.App.csrfToken,
                            'Accept':       'application/json',
                        },
                        body: JSON.stringify({
                            endpoint:         json.endpoint,
                            public_key:       json.keys && json.keys.p256dh,
                            auth_token:       json.keys && json.keys.auth,
                            content_encoding: encoding,
                        }),
                    });
                }

                /* Subscribe in the browser and persist to server */
                function subscribe(reg) {
                    return reg.pushManager.subscribe({
                        userVisibleOnly:      true,
                        applicationServerKey: urlBase64ToUint8Array(VAPID_KEY),
                    }).then(saveSubscription);
                }

                function dismissedRecently() {
                    var d = localStorage.getItem('push_dismissed_at');
                    return d ? (Date.now() - parseInt(d)) < DISMISS_DAYS * 86400000 : false;
                }

                function alreadySubscribed() {
                    return localStorage.getItem('push_subscribed') === '1';
                }

                /* Show the soft permission-request banner */
                function showPrompt(reg) {
                    if (dismissedRecently() || alreadySubscribed()) return;
                    if (Notification.permission !== 'default') return;

                    var banner = document.createElement('div');
                    banner.id = 'push-prompt';
                    banner.setAttribute('role', 'dialog');
                    banner.setAttribute('aria-label', 'Enable notifications');
                    banner.innerHTML =
                        '<div class="push-prompt-inner">' +
                            '<span class="push-prompt-icon"><i class="fas fa-bell"></i></span>' +
                            '<span class="push-prompt-text">' +
                                'Get notified instantly when new products arrive!' +
                            '</span>' +
                            '<div class="push-prompt-actions">' +
                                '<button id="push-allow-btn"   class="push-btn-allow">Turn on</button>' +
                                '<button id="push-dismiss-btn" class="push-btn-dismiss">Not now</button>' +
                            '</div>' +
                        '</div>';
                    document.body.appendChild(banner);

                    document.getElementById('push-allow-btn').addEventListener('click', function () {
                        banner.remove();
                        subscribe(reg)
                            .then(function () {
                                localStorage.setItem('push_subscribed', '1');
                                window.showToast(
                                    '<i class="fas fa-bell me-1"></i> You\'ll be notified when new products arrive!',
                                    'success'
                                );
                            })
                            .catch(function () {
                                // User denied in browser dialog, or error — stay silent
                            });
                    });

                    document.getElementById('push-dismiss-btn').addEventListener('click', function () {
                        localStorage.setItem('push_dismissed_at', Date.now().toString());
                        banner.remove();
                    });
                }

                /* Register the service worker, then handle permission state */
                navigator.serviceWorker.register('/sw.js', { scope: '/' })
                    .then(function (reg) {

                        if (Notification.permission === 'granted') {
                            /* Already allowed — silently ensure we have a live subscription */
                            reg.pushManager.getSubscription().then(function (sub) {
                                if (!sub) {
                                    subscribe(reg)
                                        .then(function () {
                                            localStorage.setItem('push_subscribed', '1');
                                        })
                                        .catch(function () {});
                                } else {
                                    localStorage.setItem('push_subscribed', '1');
                                }
                            });
                        } else if (Notification.permission === 'default') {
                            /* Show prompt after a delay so it doesn't interrupt page load */
                            setTimeout(function () {
                                showPrompt(reg);
                            }, PROMPT_DELAY);
                        }
                        // 'denied' → never prompt

                    })
                    .catch(function () {
                        /* SW registration failed (e.g. private/incognito) — not critical */
                    });
            }());

            /* ── Scroll reveal (IntersectionObserver) ────────────────────── */
            (function () {
            if (!window.IntersectionObserver) return; // graceful degradation

            var observer = new IntersectionObserver(function (entries) {
                entries.forEach(function (entry) {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('in-view');
                        observer.unobserve(entry.target);
                    }
                });
            }, {threshold: 0.08, rootMargin: '0px 0px -40px 0px' });

            // Sections — entire section blocks slide up as the user scrolls
            document.querySelectorAll(
            'section, .auth-container, .sub-total, .order-confirmed-icon'
            ).forEach(function (el) {
                // Don't apply to elements inside the sticky header
                if (document.getElementById('header') &&
            document.getElementById('header').contains(el)) return;
            el.classList.add('reveal');
            observer.observe(el);
            });

            // Individual shop/cart grid items — stagger parent marks them
            document.querySelectorAll('.row.g-3').forEach(function (parent) {
                parent.classList.add('reveal-stagger');
            parent.querySelectorAll('.col-6, .col-md-3, .col-md-4').forEach(function (col) {
                col.classList.add('reveal');
            observer.observe(col);
                });
            });
        }());

            /* ── Cart badge pulse (watches for text changes) ─────────────── */
            (function () {
                document.querySelectorAll('.cart-count').forEach(function (el) {
                    new MutationObserver(function () {
                        el.classList.remove('pulse');
                        void el.offsetWidth; // force reflow so animation restarts
                        el.classList.add('pulse');
                    }).observe(el, { childList: true, characterData: true, subtree: true });
                });
        }());
    </script>

    @stack('scripts')

    {{-- ── Notification bell dropdown ─────────────────────────────────────── --}}
    @auth
        <script>
        (function () {
            var wrap      = document.getElementById('notif-dropdown-wrap');
            var list      = document.getElementById('notif-list');
            var readAllBtn= document.getElementById('notif-read-all-btn');
            var badge     = document.querySelector('.notif-badge');
            if (!wrap || !window.App.notificationsRecentUrl) return;

            var loaded = false;

            // ── Load notifications when dropdown opens ───────────────────────
            wrap.addEventListener('show.bs.dropdown', function () {
                if (loaded) return;
                fetch(window.App.notificationsRecentUrl, {
                    headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': window.App.csrfToken }
                })
                .then(function (r) { return r.json(); })
                .then(function (items) {
                    loaded = true;
                    if (!items.length) {
                        list.innerHTML = '<div class="text-center py-4 text-muted small">No notifications yet</div>';
                        return;
                    }
                    list.innerHTML = items.map(function (n) {
                        return '<a href="' + n.url + '" class="notif-item d-flex gap-3 align-items-start px-3 py-2 text-decoration-none' +
                            (n.read ? '' : ' notif-item-unread') + '" data-id="' + n.id + '" data-read="' + n.read + '">' +
                            '<div class="notif-icon-wrap flex-shrink-0" style="background:' + n.color + '1a;color:' + n.color + ';">' +
                                '<i class="' + n.icon + '"></i>' +
                            '</div>' +
                            '<div class="flex-grow-1 overflow-hidden">' +
                                '<div class="fw-semibold font-size-13 text-truncate text-dark">' + n.title + '</div>' +
                                '<div class="text-muted font-size-12 text-truncate">' + n.body + '</div>' +
                                '<div class="text-muted font-size-11">' + n.time + '</div>' +
                            '</div>' +
                            '</a>';
                    }).join('<hr class="my-0 mx-3">');

                    // Mark as read on click
                    list.querySelectorAll('.notif-item[data-read="false"]').forEach(function (el) {
                        el.addEventListener('click', function () {
                            fetch(window.App.notificationsMarkUrl + '/' + el.dataset.id + '/read', {
                                method: 'POST',
                                headers: { 'X-CSRF-TOKEN': window.App.csrfToken }
                            });
                            el.classList.remove('notif-item-unread');
                            el.dataset.read = 'true';
                            decrementBadge();
                        });
                    });
                })
                .catch(function () {
                    list.innerHTML = '<div class="text-center py-3 text-muted small">Could not load notifications</div>';
                });
            });

            // ── Mark all read ────────────────────────────────────────────────
            if (readAllBtn) {
                readAllBtn.addEventListener('click', function () {
                    fetch(window.App.notificationsReadAllUrl, {
                        method: 'POST',
                        headers: { 'X-CSRF-TOKEN': window.App.csrfToken }
                    });
                    list.querySelectorAll('.notif-item-unread').forEach(function (el) {
                        el.classList.remove('notif-item-unread');
                    });
                    clearBadge();
                });
            }

            function decrementBadge() {
                if (!badge) return;
                var n = parseInt(badge.textContent) - 1;
                if (n <= 0) clearBadge(); else badge.textContent = n;
            }
            function clearBadge() {
                if (badge) badge.remove();
                badge = null;
                // Also clear mobile menu badge
                document.querySelectorAll('.notif-mobile-badge').forEach(function (el) { el.remove(); });
            }
        })();
        </script>
    @endauth
</body>

</html>