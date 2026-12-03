<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Order;
use App\Models\Product;
use App\Models\Wishlist;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class CartController extends Controller
{
    public function index(): View
    {
        $cartItems     = collect();
        $wishlistItems = collect();
        $orders        = collect();

        if (auth()->check()) {
            $cartItems = Cart::where('user_id', auth()->id())
                ->with(['product.images'])
                ->get();

            $wishlistItems = Wishlist::where('user_id', auth()->id())
                ->with(['product.images'])
                ->get();

            $orders = Order::where('user_id', auth()->id())
                ->with('items.product')
                ->latest()
                ->get();
        }

        $newArrivalProducts = Product::newArrival()->with('images')->latest('item_register')->get();
        $fairlyUsedProducts = Product::fairlyUsed()->with('images')->latest('item_register')->get();

        $cartTotal   = auth()->check() ? Cart::totalFor(auth()->id()) : 0.0;
        // IDs of cart items whose product is currently out of stock — used to
        // warn the user and disable checkout until they are removed.
        $oosItemIds  = $cartItems->filter(fn ($item) => ! $item->product?->is_in_stock)
                                 ->pluck('item_id')
                                 ->toArray();

        return view('cart.index', compact(
            'cartItems',
            'wishlistItems',
            'orders',
            'newArrivalProducts',
            'fairlyUsedProducts',
            'cartTotal',
            'oosItemIds',
        ));
    }

    public function add(Request $request): JsonResponse
    {
        $request->validate(['item_id' => ['required', 'integer', 'exists:product,item_id']]);

        $userId  = auth()->id();
        $itemId  = (int) $request->item_id;
        $product = Product::findOrFail($itemId);

        // Block out-of-stock additions — return a WhatsApp contact URL so the
        // frontend can offer a direct "notify me / contact admin" action
        if (! $product->is_in_stock) {
            $waNum  = ltrim(config('services.whatsapp.number', '+237678509520'), '+');
            $waMsg  = urlencode("Hi Blesmart, I'm interested in \"{$product->item_name}\" but it shows as out of stock. Can you help?");
            return response()->json([
                'success'       => false,
                'out_of_stock'  => true,
                'message'       => "\"{$product->item_name}\" is currently out of stock.",
                'whatsapp_url'  => "https://wa.me/{$waNum}?text={$waMsg}",
            ], 422);
        }

        // Prevent mixing currencies in one cart
        $existingCurrency = Cart::where('user_id', $userId)
            ->join('product', 'cart.item_id', '=', 'product.item_id')
            ->value('product.currency');

        if ($existingCurrency && $existingCurrency !== $product->currency) {
            return response()->json([
                'success' => false,
                'message' => "Cannot mix {$existingCurrency} and {$product->currency} items in the same cart.",
            ], 422);
        }

        $existing = Cart::where('user_id', $userId)->where('item_id', $itemId)->first();

        if ($existing) {
            if ($existing->quantity >= 10) {
                return response()->json(['success' => true, 'message' => 'Maximum quantity reached.']);
            }
            $existing->increment('quantity');

            return response()->json(['success' => true, 'message' => 'Quantity updated.']);
        }

        Cart::create(['user_id' => $userId, 'item_id' => $itemId, 'quantity' => 1]);

        return response()->json(['success' => true, 'message' => 'Added to cart.']);
    }

    public function remove(int $itemId): JsonResponse
    {
        Cart::where('user_id', auth()->id())->where('item_id', $itemId)->delete();

        return response()->json(['success' => true, 'message' => 'Removed from cart.']);
    }

    public function updateQuantity(Request $request, int $itemId): JsonResponse
    {
        $request->validate(['action' => ['required', 'in:increase,decrease']]);

        $cartItem = Cart::where('user_id', auth()->id())
            ->where('item_id', $itemId)
            ->firstOrFail();

        if ($request->action === 'increase') {
            if ($cartItem->quantity >= 10) {
                return response()->json(['success' => false, 'message' => 'Maximum quantity is 10.'], 422);
            }
            $cartItem->increment('quantity');
        } else {
            if ($cartItem->quantity <= 1) {
                $cartItem->delete();

                return response()->json([
                    'success'              => true,
                    'removed'             => true,
                    'quantity'            => 0,
                    'cart_total_quantity' => Cart::where('user_id', auth()->id())->sum('quantity'),
                    'message'             => 'Item removed from cart.',
                ]);
            }
            $cartItem->decrement('quantity');
        }

        $cartItem->refresh();
        $product   = $cartItem->product;
        $itemTotal = $product->item_price * $cartItem->quantity;
        $cartTotal = Cart::totalFor(auth()->id());

        return response()->json([
            'success'              => true,
            'quantity'             => $cartItem->quantity,
            'item_total'           => $itemTotal,
            'cart_total'           => $cartTotal,
            'cart_total_quantity'  => Cart::where('user_id', auth()->id())->sum('quantity'),
            'currency'             => $product->currency,
            'savings_amount'       => $product->savings_amount * $cartItem->quantity,
        ]);
    }

    public function getData(): JsonResponse
    {
        $cartItems = Cart::where('user_id', auth()->id())
            ->with(['product.images'])
            ->latest()
            ->get();

        $totalAmount = $cartItems->sum(fn ($i) => $i->product->item_price * $i->quantity);
        $itemCount   = $cartItems->sum('quantity');
        $currency    = $cartItems->first()?->product->currency ?? 'XAF';

        return response()->json([
            'success'    => true,
            'cart_items' => $cartItems,
            'cart_total' => $totalAmount,
            'item_count' => $itemCount,
            'currency'   => $currency,
        ]);
    }

    public function saveForLater(int $itemId): JsonResponse
    {
        $userId = auth()->id();

        DB::transaction(function () use ($userId, $itemId) {
            $cartItem = Cart::where('user_id', $userId)->where('item_id', $itemId)->firstOrFail();

            Wishlist::firstOrCreate(['user_id' => $userId, 'item_id' => $itemId]);
            $cartItem->delete();
        });

        return response()->json(['success' => true, 'message' => 'Saved for later.']);
    }
}
