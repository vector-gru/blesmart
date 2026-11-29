<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Blesmart')</title>

    {{-- Vite: Bootstrap 5 CSS + Font Awesome + Owl Carousel CSS + custom styles + Bootstrap JS --}}
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    @stack('styles')
</head>

<body>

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
            <a class="navbar-brand d-flex align-items-center ms-2 ms-lg-4"
               href="{{ route('home') }}">
                <img src="{{ asset('assets/blLogo3.png') }}"
                     style="width:38px;height:38px;object-fit:contain;"
                     alt="Blesmart logo">
                <span class="ms-1">Blesmart</span>
            </a>

            <button class="navbar-toggler me-2" type="button"
                    data-bs-toggle="collapse" data-bs-target="#navbarNav"
                    aria-controls="navbarNav" aria-expanded="false"
                    aria-label="Toggle navigation">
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
                <form action="{{ route('shop.index') }}" method="GET"
                      class="d-flex px-3 px-lg-0 me-lg-2 my-1">
                    <div class="input-group input-group-sm">
                        <input type="search" name="q" class="form-control"
                               placeholder="Search products…"
                               value="{{ request()->routeIs('shop.*') ? request('q') : '' }}"
                               style="min-width:140px; max-width:200px;">
                        <button type="submit" class="btn btn-light border" title="Search">
                            <i class="fas fa-search text-dark"></i>
                        </button>
                    </div>
                </form>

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
                            <a href="{{ route('admin.dashboard') }}"
                               class="d-block text-white text-decoration-none py-1 mb-1">
                                <i class="fas fa-cog me-2"></i>Admin Panel
                            </a>
                        @endif
                        <a href="{{ route('cart.index') }}"
                           class="d-block text-white text-decoration-none py-1 mb-2">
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
                            <a href="{{ route('login') }}"
                               class="btn btn-sm btn-light flex-fill">Login</a>
                            <a href="{{ route('register') }}"
                               class="btn btn-sm btn-outline-light flex-fill">Sign Up</a>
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
            <div class="row">
                <div class="col-lg-3 col-12">
                    <h4 class="font-rubik font-size-20">Blesmart</h4>
                    <p class="font-size-14 font-rale text-white-50">
                        Bafoussam, (+237) 678 50 95 20 / 650 15 41 83 / 683 70 41 82
                    </p>
                </div>
                <div class="col-lg-4 col-12">
                    <h4 class="font-rubik font-size-20">Newsletter</h4>
                    <form class="row g-2">
                        <div class="col-8">
                            <input type="email" class="form-control" placeholder="Email *">
                        </div>
                        <div class="col-4">
                            <button type="submit" class="btn btn-primary w-100">Subscribe</button>
                        </div>
                    </form>
                </div>
                <div class="col-lg-2 col-12">
                    <h4 class="font-rubik font-size-20">Information</h4>
                    <div class="d-flex flex-column">
                        <a href="{{ route('about-delivery') }}" class="font-rale font-size-14 text-white-50 pb-1">About
                            Us</a>
                        <a href="{{ route('about-delivery') }}#delivery"
                            class="font-rale font-size-14 text-white-50 pb-1">Delivery Information</a>
                        <a href="{{ route('privacy-terms') }}" class="font-rale font-size-14 text-white-50 pb-1">Privacy
                            Policy</a>
                        <a href="{{ route('privacy-terms') }}#terms"
                            class="font-rale font-size-14 text-white-50 pb-1">Terms & Conditions</a>
                    </div>
                </div>
                <div class="col-lg-2 col-12">
                    <h4 class="font-rubik font-size-20">Account</h4>
                    <div class="d-flex flex-column">
                        <a href="{{ route('login') }}" class="font-rale font-size-14 text-white-50 pb-1">My Account</a>
                        <a href="{{ route('cart.index') }}" class="font-rale font-size-14 text-white-50 pb-1">Order
                            History</a>
                        <a href="{{ route('cart.index') }}" class="font-rale font-size-14 text-white-50 pb-1">Wish
                            List</a>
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
    {{-- jQuery must be a synchronous CDN script so inline
    <script> blocks
         can reference $ immediately at HTML parse time.                     --}}
        <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    {{-- Owl Carousel JS (jQuery plugin) --}}
    <script src="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/owl.carousel.min.js"></script>
    {{-- Isotope (jQuery plugin, used by the Special Price brand filter) --}}
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery.isotope/3.0.6/isotope.pkgd.min.js"></script>

    {{-- Global JS config --}}
    <script>
            window.App = {
                csrfToken:        '{{ csrf_token() }}',
            cartAddUrl:       '{{ route('cart.add') }}',
            wishlistAddUrl:   '{{ route('wishlist.add') }}',
            cartDataUrl:      '{{ route('cart.data') }}',
            orderProcessUrl:  '{{ route('order.process') }}',
            isLoggedIn:       {{ auth()->check() ? 'true' : 'false' }},
            loginUrl:         '{{ route('login') }}',
            whatsappNumber:   '{{ env('SHOP_WHATSAPP_NUMBER', '+237678509520') }}',
        };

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
            }, { passive: true });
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
            }, { threshold: 0.08, rootMargin: '0px 0px -40px 0px' });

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
</body>

</html>