<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Back Office') — Blesmart</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
</head>

<body>
    <div class="container-fluid">
        <div class="row">

            {{-- ── Back Office Sidebar ──────────────────────────────────── --}}
            <div class="col-md-3 col-lg-2 px-0 biz-sidebar">
                <div class="p-3">
                    <div class="text-center mb-4">
                        <div class="biz-sidebar-brand">Back Office</div>
                        <small class="text-muted-light">Blesmart Electronics</small>
                    </div>

                    <ul class="nav flex-column">
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('backoffice.dashboard') ? 'active' : '' }}"
                                href="{{ route('backoffice.dashboard') }}">
                                <i class="fas fa-tachometer-alt me-2"></i> Dashboard
                            </a>
                        </li>
                        <li class="nav-item mt-1">
                            <a class="nav-link {{ request()->routeIs('backoffice.products.*') ? 'active' : '' }}"
                                href="{{ route('backoffice.products.index') }}">
                                <i class="fas fa-boxes me-2"></i> Products & Stock
                            </a>
                        </li>
                        @if(auth()->user()->is_admin)
                            <li class="nav-item mt-1">
                                <a class="nav-link {{ request()->routeIs('backoffice.purchases.*') ? 'active' : '' }}"
                                    href="{{ route('backoffice.purchases.index') }}">
                                    <i class="fas fa-truck-loading me-2"></i> Restocks
                                </a>
                            </li>
                        @endif
                        <li class="nav-item mt-1">
                            <a class="nav-link {{ request()->routeIs('backoffice.sales.*') ? 'active' : '' }}"
                                href="{{ route('backoffice.sales.index') }}">
                                <i class="fas fa-cash-register me-2"></i> Sales
                            </a>
                        </li>
                        <li class="nav-item mt-1">
                            <a class="nav-link {{ request()->routeIs('backoffice.expenses.*') ? 'active' : '' }}"
                                href="{{ route('backoffice.expenses.index') }}">
                                <i class="fas fa-receipt me-2"></i> Expenses
                            </a>
                        </li>
                        <li class="nav-item mt-1">
                            <a class="nav-link {{ request()->routeIs('backoffice.capital.*') ? 'active' : '' }}"
                                href="{{ route('backoffice.capital.index') }}">
                                <i class="fas fa-hand-holding-usd me-2"></i> Capital
                            </a>
                        </li>
                        <li class="nav-item mt-1">
                            <a class="nav-link {{ request()->routeIs('backoffice.rent.*') ? 'active' : '' }}"
                                href="{{ route('backoffice.rent.index') }}">
                                <i class="fas fa-building me-2"></i> Rent Tracker
                            </a>
                        </li>
                        <li class="nav-item mt-1">
                            <a class="nav-link {{ request()->routeIs('backoffice.akawo.*') ? 'active' : '' }}"
                                href="{{ route('backoffice.akawo.index') }}">
                                <i class="fas fa-piggy-bank me-2"></i> Akawo
                            </a>
                        </li>
                        <li class="nav-item mt-1">
                            <a class="nav-link {{ request()->routeIs('backoffice.reports.*') ? 'active' : '' }}"
                                href="{{ route('backoffice.reports.index') }}">
                                <i class="fas fa-chart-bar me-2"></i> Reports
                            </a>
                        </li>

                        {{-- Admin-only links --}}
                        @if(auth()->user()->is_admin)
                            <li class="nav-item mt-1">
                                <a class="nav-link {{ request()->routeIs('backoffice.partners.*') ? 'active' : '' }}"
                                    href="{{ route('backoffice.partners.index') }}">
                                    <i class="fas fa-user-tie me-2"></i> Partners
                                </a>
                            </li>
                        @endif

                        {{-- Divider --}}
                        <li>
                            <hr class="biz-sidebar-divider">
                        </li>

                        @if(auth()->user()->is_admin)
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('admin.dashboard') }}">
                                    <i class="fas fa-arrow-left me-2"></i> Admin Panel
                                </a>
                            </li>
                        @endif
                        <li class="nav-item mt-1">
                            <a class="nav-link" href="{{ route('home') }}" target="_blank" rel="noopener">
                                <i class="fas fa-external-link-alt me-2"></i> View Store
                            </a>
                        </li>
                        <li class="nav-item mt-2">
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit"
                                    class="nav-link btn btn-link text-danger border-0 w-100 text-start">
                                    <i class="fas fa-sign-out-alt me-2"></i> Logout
                                </button>
                            </form>
                        </li>
                    </ul>
                </div>
            </div>

            {{-- ── Main Content ─────────────────────────────────────────── --}}
            <div class="col-md-9 col-lg-10 p-4">

                @if(session('message'))
                    <div class="alert alert-success alert-dismissible fade show">
                        <i class="fas fa-check-circle me-2"></i>{{ session('message') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                @if(session('error'))
                    <div class="alert alert-danger alert-dismissible fade show">
                        <i class="fas fa-exclamation-circle me-2"></i>{{ session('error') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                @yield('content')
            </div>
        </div>
    </div>
    @stack('scripts')
</body>

</html>