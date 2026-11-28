<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    // WhatsApp number for order notifications
    private const WHATSAPP_NUMBER = '+237678509520';

    public function process(): JsonResponse
    {
        $user      = auth()->user();
        $cartItems = Cart::where('user_id', $user->id)
            ->with('product')
            ->get();

        if ($cartItems->isEmpty()) {
            return response()->json(['error' => 'Your cart is empty.'], 422);
        }

        $currency    = $cartItems->first()->product->currency ?? 'XAF';
        $totalAmount = $cartItems->sum(fn ($i) => $i->product->item_price * $i->quantity);

        $order = DB::transaction(function () use ($user, $cartItems, $totalAmount, $currency) {
            $order = Order::create([
                'order_number' => Order::generateOrderNumber(),
                'user_id'      => $user->id,
                'total_amount' => $totalAmount,
                'currency'     => $currency,
                'status'       => 'pending',
            ]);

            foreach ($cartItems as $item) {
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
            "- {$i->product->item_name} (Qty: {$i->quantity}) - {$currency} " .
            number_format($i->product->item_price * $i->quantity, 2)
        )->join("\n");

        $message  = "New Order #{$order->order_number}\n\n";
        $message .= "Customer: {$user->username}\n";
        $message .= "Phone: {$user->phone_number}\n\n";
        $message .= "Items:\n{$itemsText}\n\n";
        $message .= "Total: {$currency} " . number_format($totalAmount, 2);

        return response()->json([
            'success'       => true,
            'order_number'  => $order->order_number,
            'message'       => $message,
            'whatsapp_number' => self::WHATSAPP_NUMBER,
            'whatsapp_url'  => 'https://wa.me/' . self::WHATSAPP_NUMBER . '?text=' . urlencode($message),
        ]);
    }
}
