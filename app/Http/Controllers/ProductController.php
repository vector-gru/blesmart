<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function show(Product $product): View
    {
        // Ensure the product is active
        abort_if(! $product->is_active, 404);

        $product->load(['images', 'sizes']);

        $relatedProducts = Product::active()
            ->where('item_id', '!=', $product->item_id)
            ->with('images')
            ->latest('item_register')
            ->limit(8)
            ->get();

        return view('products.show', compact('product', 'relatedProducts'));
    }
}
