<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $productCount = Product::count();
        $userCount    = User::count();
        $orderCount   = Order::count();

        $recentOrders = Order::with('user')
            ->latest()
            ->limit(5)
            ->get();

        $recentProducts = Product::with('images')
            ->latest('item_register')
            ->limit(5)
            ->get();

        return view('admin.dashboard', compact(
            'productCount',
            'userCount',
            'orderCount',
            'recentOrders',
            'recentProducts',
        ));
    }
}
