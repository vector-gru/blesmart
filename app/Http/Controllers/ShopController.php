<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\ProductCategory;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ShopController extends Controller
{
    // Marketing-tag filter keys (home-page promotional sections)
    private const TAG_COLUMNS = [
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
        $query = Product::active()->with(['images', 'category']);

        // Full-text search — escape LIKE special chars before interpolating
        if ($request->filled('q')) {
            $q = str_replace(['\\', '%', '_'], ['\\\\', '\\%', '\\_'], $request->q);
            $query->where(function ($sq) use ($q) {
                $sq->where('item_name', 'like', "%{$q}%")
                   ->orWhere('item_brand', 'like', "%{$q}%")
                   ->orWhere('item_description', 'like', "%{$q}%");
            });
        }

        // ── Product category filter (from DB) — ?cat=smartphones ──────────
        $activeCat = null;
        if ($request->filled('cat')) {
            $activeCat = ProductCategory::where('slug', $request->cat)->first();
            if ($activeCat) {
                $query->where('category_id', $activeCat->id);
            }
        }

        // ── Marketing-tag filter — ?tag=top_sale ──────────────────────────
        if ($request->filled('tag') && isset(self::TAG_COLUMNS[$request->tag])) {
            $query->where(self::TAG_COLUMNS[$request->tag], true);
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

        $products   = $query->paginate(16)->withQueryString();
        $brands     = Product::active()->distinct()->orderBy('item_brand')->pluck('item_brand');
        $categories = ProductCategory::ordered()->get();   // for the filter pills

        return view('shop.index', compact('products', 'brands', 'categories', 'activeCat'));
    }
}
