<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Notifications\OrderStatusNotification;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class OrderController extends Controller
{
    public function index(Request $request): View
    {
        $query = Order::with(['user', 'items.product'])->latest();

        if ($request->filled('q')) {
            $q           = $request->q;
            $userMatches = \App\Models\User::where('username', 'like', "%{$q}%")->pluck('id');
            $query->where(function ($sq) use ($q, $userMatches) {
                $sq->where('order_number', 'like', "%{$q}%")
                   ->orWhereIn('user_id', $userMatches);
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $orders = $query->paginate(20)->withQueryString();

        return view('admin.orders.index', [
            'orders'         => $orders,
            'whatsappNumber' => config('services.whatsapp.number'),
        ]);
    }

    public function updateStatus(Request $request, Order $order): RedirectResponse
    {
        $request->validate([
            'status' => ['required', 'in:pending,processing,completed,cancelled'],
        ]);

        $previousStatus = $order->status;
        $newStatus      = $request->status;

        $order->update(['status' => $newStatus]);

        // Update social-proof stats when an order is completed for the first time.
        // Guard against admin setting 'completed' twice on the same order.
        if ($previousStatus !== 'completed' && $newStatus === 'completed') {
            $order->load('items');
            foreach ($order->items as $item) {
                DB::table('product')
                  ->where('item_id', $item->item_id)
                  ->update([
                      'total_sold'        => DB::raw('total_sold + ' . (int) $item->quantity),
                      'last_purchased_at' => now(),
                  ]);
            }
        }

        // Notify the order owner about meaningful status changes (not 'pending',
        // which is the default starting state set by the customer themselves).
        if ($newStatus !== 'pending' && $previousStatus !== $newStatus && $order->user) {
            $order->user->notify(new OrderStatusNotification($order, $newStatus));
        }

        return back()->with('message', 'Order status updated successfully.');
    }
}
