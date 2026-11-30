<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use App\Models\ProductReview;
use App\Models\User;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $productCount     = Product::count();
        $userCount        = User::count();
        $orderCount       = Order::count();
        $pendingCount     = Order::where('status', 'pending')->count();
        $totalRevenue     = Order::whereIn('status', ['completed', 'processing'])->sum('total_amount');
        $pendingReviewCount = ProductReview::pending()->count();

        $lowStockProducts = Product::active()
            ->where('stock_quantity', '<=', 5)
            ->orderBy('stock_quantity')
            ->limit(8)
            ->get();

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
            'pendingCount',
            'totalRevenue',
            'pendingReviewCount',
            'lowStockProducts',
            'recentOrders',
            'recentProducts',
        ));
    }
}
