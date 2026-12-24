<?php

namespace App\Providers;

use App\Models\Cart;
use App\Models\ProductCategory;
use App\Models\Wishlist;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void {}

    public function boot(): void
    {
        // Use Bootstrap 5 pagination links throughout the app
        Paginator::useBootstrapFive();

        // Register on '*' so partials (@include) also receive the variables.
        // A layouts-only scope was tried but broke product card partials because
        // Blade captures child sections before the layout composer fires.
        //
        // To avoid running 2 DB queries per partial render, results are cached
        // in the app container for the lifetime of the current request.
        // The container is freshly booted for every HTTP request (via public/index.php)
        // and for every test method (Laravel TestCase calls createApplication() in setUp).
        View::composer('*', function ($view) {
            $cacheKey = '_blesmart.view_cart_data';

            if (! app()->bound($cacheKey)) {
                $cartCount       = 0;
                $cartItemIds     = [];
                $wishlistCount   = 0;
                $wishlistItemIds = [];

                if (Auth::check()) {
                    $cartItems       = Cart::where('user_id', Auth::id())->get(['item_id', 'quantity']);
                    $cartCount       = $cartItems->sum('quantity');
                    $cartItemIds     = $cartItems->pluck('item_id')->toArray();

                    $wishlistItems   = Wishlist::where('user_id', Auth::id())->get(['item_id']);
                    $wishlistCount   = $wishlistItems->count();
                    $wishlistItemIds = $wishlistItems->pluck('item_id')->toArray();
                }

                app()->instance(
                    $cacheKey,
                    compact('cartCount', 'cartItemIds', 'wishlistCount', 'wishlistItemIds')
                );
            }

            // Cache nav categories for the lifetime of this request (same pattern as cart data)
            $catCacheKey = '_blesmart.view_nav_categories';
            if (! app()->bound($catCacheKey)) {
                app()->instance($catCacheKey, ProductCategory::ordered()->get(['id', 'name', 'slug']));
            }
            $navCategories = app($catCacheKey);

            // Unread notification count — user-scoped, cached per request
            $unreadNotificationCount = 0;
            if (Auth::check()) {
                $notifCacheKey = '_blesmart.view_notif_' . Auth::id();
                if (! app()->bound($notifCacheKey)) {
                    app()->instance($notifCacheKey, Auth::user()->unreadNotifications()->count());
                }
                $unreadNotificationCount = app($notifCacheKey);
            }

            // Festive mode — per-request cached (same pattern as cart/nav data)
            // so Cache::remember is called only once per request, not once per partial.
            $festiveCacheKey = '_blesmart.view_festive_mode';
            if (! app()->bound($festiveCacheKey)) {
                app()->instance($festiveCacheKey, \App\Models\Setting::festiveMode());
            }

            $view->with(array_merge(
                app($cacheKey),
                compact('navCategories', 'unreadNotificationCount'),
                ['festiveMode' => app($festiveCacheKey)],
            ));
        });
    }
}
