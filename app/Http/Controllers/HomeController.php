<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $topSaleProducts     = Product::topSale()->with('images')->latest('item_register')->get();
        $specialPriceProducts = Product::specialPrice()->with('images')->latest('item_register')->get();
        $newArrivalProducts  = Product::newArrival()->with('images')->latest('item_register')->get();
        $fairlyUsedProducts  = Product::fairlyUsed()->with('images')->latest('item_register')->get();

        return view('home.index', compact(
            'topSaleProducts',
            'specialPriceProducts',
            'newArrivalProducts',
            'fairlyUsedProducts',
        ));
    }
}
