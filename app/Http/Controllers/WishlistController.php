<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Wishlist;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class WishlistController extends Controller
{
    public function add(Request $request): JsonResponse
    {
        $request->validate(['item_id' => ['required', 'integer', 'exists:product,item_id']]);

        Wishlist::firstOrCreate([
            'user_id' => auth()->id(),
            'item_id' => (int) $request->item_id,
        ]);

        return response()->json(['success' => true, 'message' => 'Added to wishlist.']);
    }

    public function remove(int $itemId): JsonResponse
    {
        Wishlist::where('user_id', auth()->id())->where('item_id', $itemId)->delete();

        return response()->json(['success' => true, 'message' => 'Removed from wishlist.']);
    }

    public function moveToCart(int $itemId): JsonResponse
    {
        $userId = auth()->id();

        DB::transaction(function () use ($userId, $itemId) {
            $wishlistItem = Wishlist::where('user_id', $userId)
                ->where('item_id', $itemId)
                ->firstOrFail();

            $cartItem = Cart::where('user_id', $userId)->where('item_id', $itemId)->first();

            if ($cartItem) {
                if ($cartItem->quantity < 10) {
                    $cartItem->increment('quantity');
                }
            } else {
                Cart::create(['user_id' => $userId, 'item_id' => $itemId, 'quantity' => 1]);
            }

            $wishlistItem->delete();
        });

        return response()->json(['success' => true, 'message' => 'Moved to cart.']);
    }
}
