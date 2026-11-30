<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\ProductReview;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class ProductReviewController extends Controller
{
    /**
     * Store or update the authenticated user's comment for a product.
     *
     * Re-submitting resets is_approved to false so the admin reviews
     * any edited content before it goes public to other users.
     * The author always sees their own comment immediately regardless.
     */
    public function store(Request $request, Product $product): RedirectResponse
    {
        abort_if(! $product->is_active, 404);

        $request->validate([
            'comment' => ['required', 'string', 'min:5', 'max:2000'],
        ]);

        $review = ProductReview::updateOrCreate(
            ['item_id' => $product->item_id, 'user_id' => auth()->id()],
            ['comment' => $request->input('comment')]
        );
        // Always reset to pending on (re)submit — explicit assignment because
        // is_approved is intentionally not in $fillable
        $review->is_approved = false;
        $review->save();

        // Bust the cached pending-count so the admin badge updates promptly
        Cache::forget('admin.pending_reviews_badge');

        return back()->with('review_submitted', 'Thank you! Your review has been posted.');
    }
}
