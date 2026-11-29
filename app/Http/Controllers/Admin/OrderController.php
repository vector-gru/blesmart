<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class OrderController extends Controller
{
    private const WHATSAPP_NUMBER = '+237678509520';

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
            'whatsappNumber' => env('SHOP_WHATSAPP_NUMBER', self::WHATSAPP_NUMBER),
        ]);
    }

    public function updateStatus(Request $request, Order $order): RedirectResponse
    {
        $request->validate([
            'status' => ['required', 'in:pending,processing,completed,cancelled'],
        ]);

        $order->update(['status' => $request->status]);

        return back()->with('message', 'Order status updated successfully.');
    }
}
