<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Http\JsonResponse;
use Illuminate\View\View;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    public function myOrders(): View
    {
        $orders = Order::where('user_id', auth()->id())
            ->with('items.product')
            ->latest()
            ->paginate(10);

        return view('orders.my-orders', compact('orders'));
    }

    public function confirmed(string $orderNumber): View|\Illuminate\Http\RedirectResponse
    {
        $order = Order::where('order_number', $orderNumber)
            ->where('user_id', auth()->id())
            ->with('items.product')
            ->first();

        if (! $order) {
            return redirect()->route('home');
        }

        return view('orders.confirmed', compact('order'));
    }

    public function process(): JsonResponse
    {
        $user      = auth()->user();
        $cartItems = Cart::where('user_id', $user->id)->with('product')->get();

        if ($cartItems->isEmpty()) {
            return response()->json(['error' => 'Your cart is empty.'], 422);
        }

        $currency    = $cartItems->first()?->product?->currency ?? 'XAF';
        $totalAmount = Cart::totalFor($user->id);

        try {
            $order = DB::transaction(function () use ($user, $cartItems, $totalAmount, $currency) {

                $order = Order::create([
                    'order_number' => Order::generateOrderNumber(),
                    'user_id'      => $user->id,
                    'total_amount' => $totalAmount,
                    'currency'     => $currency,
                    'status'       => 'pending',
                ]);

                foreach ($cartItems as $item) {
                    // Lock the row and verify stock inside the transaction
                    $product = Product::lockForUpdate()->find($item->item_id);

                    if (! $product || $product->is_out_of_stock) {
                        throw new \Exception(
                            ($product?->item_name ?? 'A product') .
                            ' is currently out of stock. Please remove it from your cart to continue.'
                        );
                    }

                    if ($product->stock_quantity < $item->quantity) {
                        throw new \Exception(
                            $product->item_name .
                            " only has {$product->stock_quantity} unit(s) in stock."
                        );
                    }

                    $product->decrement('stock_quantity', $item->quantity);

                    OrderItem::create([
                        'order_id' => $order->id,
                        'item_id'  => $item->item_id,
                        'quantity' => $item->quantity,
                        'price'    => $item->product->item_price,
                    ]);
                }

                Cart::where('user_id', $user->id)->delete();

                return $order;
            });

            // Build WhatsApp message
            $itemsText = $cartItems->map(fn ($i) =>
                '- ' . ($i->product?->item_name ?? '(item)') . " (Qty: {$i->quantity}) - " .
                \App\Services\PriceFormatter::format(($i->product?->item_price ?? 0) * $i->quantity, $currency)
            )->join("\n");

            $message  = "New Order #{$order->order_number}\n\n";
            $message .= "Customer: {$user->username}\n";
            $message .= "Phone: {$user->phone_number}\n\n";
            $message .= "Items:\n{$itemsText}\n\n";
            $message .= "Total: " . \App\Services\PriceFormatter::format($totalAmount, $currency);

            $phone = config('services.whatsapp.number');

            return response()->json([
                'success'         => true,
                'order_number'    => $order->order_number,
                'message'         => $message,
                'whatsapp_number' => $phone,
                'whatsapp_url'    => 'https://wa.me/' . $phone . '?text=' . urlencode($message),
            ]);

        } catch (UniqueConstraintViolationException) {
            return response()->json(
                ['error' => 'An order was placed simultaneously. Please try again.'],
                409
            );
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 422);
        }
    }
}
