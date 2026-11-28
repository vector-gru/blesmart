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
        // Scope to layouts only — using '*' fires on every @include / partial
        // and would run 2 DB queries per sub-view for authenticated users.
        View::composer('layouts.*', function ($view) {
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
