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
        // Share cart and wishlist counts with every view so the header
        // can display the correct badge numbers without each controller
        // having to pass them manually.
        View::composer('*', function ($view) {
            $cartCount     = 0;
            $wishlistCount = 0;

            if (Auth::check()) {
                $cartCount     = Cart::where('user_id', Auth::id())->sum('quantity');
                $wishlistCount = Wishlist::where('user_id', Auth::id())->count();
            }

            $view->with(compact('cartCount', 'wishlistCount'));
        });
    }
}
