<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ShopController extends Controller
{
    // Maps URL-safe category keys → DB boolean columns
    private const CATEGORIES = [
        'top_sale'      => 'is_top_sale',
        'special_price' => 'is_special_price',
        'new_arrival'   => 'is_new_arrival',
        'fairly_used'   => 'is_fairly_used',
    ];

    public const CATEGORY_LABELS = [
        'top_sale'      => 'Top Sale',
        'special_price' => 'Special Price',
        'new_arrival'   => 'New Arrivals',
        'fairly_used'   => 'Fairly Used',
    ];

    public function index(Request $request): View
    {
        $query = Product::active()->with('images');

        // Full-text search across name, brand and description
        if ($request->filled('q')) {
            $q = $request->q;
            $query->where(function ($sq) use ($q) {
                $sq->where('item_name', 'like', "%{$q}%")
                   ->orWhere('item_brand', 'like', "%{$q}%")
                   ->orWhere('item_description', 'like', "%{$q}%");
            });
        }

        // Category filter
        $category = $request->get('category');
        if ($category && isset(self::CATEGORIES[$category])) {
            $query->where(self::CATEGORIES[$category], true);
        }

        // Brand filter
        if ($request->filled('brand')) {
            $query->where('item_brand', $request->brand);
        }

        // Sort
        match ($request->get('sort', 'newest')) {
            'price_asc'  => $query->orderBy('item_price', 'asc'),
            'price_desc' => $query->orderBy('item_price', 'desc'),
            default      => $query->latest('item_register'),
        };

        $products = $query->paginate(16)->withQueryString();

        $brands = Product::active()
            ->distinct()
            ->orderBy('item_brand')
            ->pluck('item_brand');

        return view('shop.index', compact('products', 'brands'));
    }
}
