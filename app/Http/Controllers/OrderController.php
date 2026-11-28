<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    // WhatsApp number for order notifications (set SHOP_WHATSAPP_NUMBER in .env)
    private function whatsappNumber(): string
    {
        return env('SHOP_WHATSAPP_NUMBER', '+237678509520');
    }

    public function process(): JsonResponse
    {
        $user      = auth()->user();
        $cartItems = Cart::where('user_id', $user->id)
            ->with('product')
            ->get();

        if ($cartItems->isEmpty()) {
            return response()->json(['error' => 'Your cart is empty.'], 422);
        }

        $currency    = $cartItems->first()?->product?->currency ?? 'XAF';
        $totalAmount = $cartItems->sum(fn ($i) => ($i->product?->item_price ?? 0) * $i->quantity);

        $order = DB::transaction(function () use ($user, $cartItems, $totalAmount, $currency) {
            $order = Order::create([
                'order_number' => Order::generateOrderNumber(),
                'user_id'      => $user->id,
                'total_amount' => $totalAmount,
                'currency'     => $currency,
                'status'       => 'pending',
            ]);

            foreach ($cartItems as $item) {
                // Verify and decrement stock inside the transaction
                $product = Product::lockForUpdate()->find($item->item_id);

                if (! $product || $product->stock_quantity < $item->quantity) {
                    throw new \Exception(
                        ($product?->item_name ?? 'A product') .
                        " only has {$product?->stock_quantity} unit(s) in stock."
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
            '- ' . ($i->product?->item_name ?? '(item)') . " (Qty: {$i->quantity}) - {$currency} " .
            number_format(($i->product?->item_price ?? 0) * $i->quantity, 2)
        )->join("\n");

        $message  = "New Order #{$order->order_number}\n\n";
        $message .= "Customer: {$user->username}\n";
        $message .= "Phone: {$user->phone_number}\n\n";
        $message .= "Items:\n{$itemsText}\n\n";
        $message .= "Total: {$currency} " . number_format($totalAmount, 2);

        $whatsappNumber = $this->whatsappNumber();

        return response()->json([
            'success'          => true,
            'order_number'     => $order->order_number,
            'message'          => $message,
            'whatsapp_number'  => $whatsappNumber,
            'whatsapp_url'     => 'https://wa.me/' . $whatsappNumber . '?text=' . urlencode($message),
        ]);
    }
}
