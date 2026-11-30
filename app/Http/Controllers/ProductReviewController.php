<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\ProductReview;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ProductReviewController extends Controller
{
    /**
     * Store or update the authenticated user's comment for a product.
     *
     * Re-submitting resets is_approved to false so the admin reviews
     * any edited content before it goes public again.
     */
    public function store(Request $request, Product $product): RedirectResponse
    {
        abort_if(! $product->is_active, 404);

        $request->validate([
            'comment' => ['required', 'string', 'min:5', 'max:2000'],
        ]);

        ProductReview::updateOrCreate(
            ['item_id' => $product->item_id, 'user_id' => auth()->id()],
            ['comment' => $request->input('comment'), 'is_approved' => false]
        );

        return back()->with('review_submitted', 'Your comment has been submitted and is awaiting approval.');
    }
}
