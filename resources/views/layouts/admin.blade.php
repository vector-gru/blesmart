<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin Panel') — Blesmart</title>
    {{-- Vite: Bootstrap 5 CSS + Font Awesome + custom styles + Bootstrap JS --}}
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
</head>

<body>
    <div class="container-fluid">
        <div class="row">

            {{-- Sidebar --}}
            <div class="col-md-3 col-lg-2 px-0 admin-sidebar">
                <div class="p-3">
                    <h4 class="text-center mb-4">Admin Panel</h4>
                    <ul class="nav flex-column">
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}"
                                href="{{ route('admin.dashboard') }}">
                                <i class="fas fa-home me-2"></i> Dashboard
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('admin.products.*') ? 'active' : '' }}"
                                href="{{ route('admin.products.index') }}">
                                <i class="fas fa-box me-2"></i> Products
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('admin.orders.*') ? 'active' : '' }}"
                                href="{{ route('admin.orders.index') }}">
                                <i class="fas fa-shopping-cart me-2"></i> Orders
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }}"
                                href="{{ route('admin.users.index') }}">
                                <i class="fas fa-users me-2"></i> Users
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('admin.categories.*') ? 'active' : '' }}"
                                href="{{ route('admin.categories.index') }}">
                                <i class="fas fa-tags me-2"></i> Categories
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('admin.promo-banners.*') ? 'active' : '' }}"
                                href="{{ route('admin.promo-banners.index') }}">
                                <i class="fas fa-images me-2"></i> Promo Banners
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('admin.hero-banners.*') ? 'active' : '' }}"
                                href="{{ route('admin.hero-banners.index') }}">
                                <i class="fas fa-photo-video me-2"></i> Hero Banners
                            </a>
                        </li>
                        <li class="nav-item mt-4">
                            <a class="nav-link" href="{{ route('home') }}">
                                <i class="fas fa-external-link-alt me-2"></i> View Store
                            </a>
                        </li>
                        <li class="nav-item mt-1">
                            <a class="nav-link {{ request()->routeIs('admin.reviews.*') ? 'active' : '' }}"
                                href="{{ route('admin.reviews.index') }}">
                                <i class="fas fa-comments me-2"></i> Reviews
                                @php $pendingReviews = \App\Models\ProductReview::pending()->count(); @endphp
                                @if($pendingReviews > 0)
                                    <span class="badge bg-warning text-dark ms-1">{{ $pendingReviews }}</span>
                                @endif
                            </a>
                        </li>
                        <li class="nav-item mt-1">
                            <a class="nav-link {{ request()->routeIs('admin.pages.*') ? 'active' : '' }}"
                                href="{{ route('admin.pages.index') }}">
                                <i class="fas fa-file-alt me-2"></i> Pages
                            </a>
                        </li>
                        <li class="nav-item mt-1">
                            <a class="nav-link {{ request()->routeIs('admin.profile') ? 'active' : '' }}"
                                href="{{ route('admin.profile') }}">
                                <i class="fas fa-user-cog me-2"></i> My Profile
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

            {{-- Main content --}}
            <div class="col-md-9 col-lg-10 p-4">

                @if(session('message'))
                    <div class="alert alert-success alert-dismissible fade show">
                        {{ session('message') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif
                @if(session('error'))
                    <div class="alert alert-danger alert-dismissible fade show">
                        {{ session('error') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                @yield('content')
            </div>
        </div>
    </div>

    {{-- Bootstrap JS is provided by the Vite bundle (window.bootstrap). --}}
    @stack('scripts')
</body>

</html>