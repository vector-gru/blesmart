<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\ProductRating;
use App\Models\ProductReview;
use App\Models\Setting;
use Illuminate\Support\Facades\Cache;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function show(Product $product): View
    {
        // Ensure the product is active
        abort_if(! $product->is_active, 404);

        $product->load(['images', 'sizes']);

        $relatedProducts = Product::active()
            ->where('item_id', '!=', $product->item_id)
            ->with('images')
            ->latest('item_register')
            ->limit(8)
            ->get();

        // Current user's rating for this product (null for guests)
        $userRating = auth()->check()
            ? ProductRating::where('item_id', $product->item_id)
                           ->where('user_id', auth()->id())
                           ->value('rating')
            : null;

        // Approved public reviews (most recent 20) + the current user's own review if any
        $reviews = ProductReview::with('user')
            ->where('item_id', $product->item_id)
            ->approved()
            ->latest()
            ->take(20)
            ->get();

        $userReview = auth()->check()
            ? ProductReview::where('item_id', $product->item_id)
                           ->where('user_id', auth()->id())
                           ->first()
            : null;

        // WhatsApp "Buy on WhatsApp" number — digits only for wa.me URL.
        // Cached for 1 hour so the settings table isn't queried on every product page load.
        $waNumber = preg_replace('/\D/', '', Cache::remember(
            'setting.whatsapp_number',
            3600,
            fn () => Setting::get('whatsapp_number', '+237678509520')
        ));

        return view('products.show', compact('product', 'relatedProducts', 'userRating', 'reviews', 'userReview', 'waNumber'));
    }
}
