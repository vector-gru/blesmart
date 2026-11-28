<?php

namespace App\Providers;

use App\Models\Cart;
use App\Models\Wishlist;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void {}

    public function boot(): void
    {
        // Share cart/wishlist counts and item ID arrays with every view so
        // the header badges and product card buttons work without each
        // controller needing to pass them manually.
        View::composer('*', function ($view) {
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

            $view->with(compact('cartCount', 'cartItemIds', 'wishlistCount', 'wishlistItemIds'));
        });
    }
}
