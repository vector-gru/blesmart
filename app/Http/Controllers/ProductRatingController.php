<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\ProductRating;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ProductRatingController extends Controller
{
    /**
     * Store or update the authenticated user's rating for a product.
     *
     * Returns the new denormalised average and real rating count so the
     * front-end can update the display without a page reload.
     */
    public function store(Request $request, Product $product): JsonResponse
    {
        abort_if(! $product->is_active, 404);

        $request->validate([
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
        ]);

        ProductRating::updateOrCreate(
            ['item_id' => $product->item_id, 'user_id' => auth()->id()],
            ['rating'  => $request->integer('rating')]
        );

        // Recompute the cached columns on the product row
        $product->recomputeRating();
        $product->refresh();

        return response()->json([
            'average' => $product->rating_average,
            'count'   => $product->rating_count,
        ]);
    }
}
