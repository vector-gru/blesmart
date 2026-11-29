<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ProductCategory;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class CategoryController extends Controller
{
    public function index(): View
    {
        $categories = ProductCategory::withCount('products')
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();

        return view('admin.categories.index', compact('categories'));
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'name'        => ['required', 'string', 'max:100', 'unique:product_categories'],
            'description' => ['nullable', 'string'],
            'sort_order'  => ['nullable', 'integer', 'min:0'],
        ]);

        ProductCategory::create([
            'name'        => $request->name,
            'slug'        => Str::slug($request->name),
            'description' => $request->description,
            'sort_order'  => $request->sort_order ?? 0,
        ]);

        return back()->with('message', "Category '{$request->name}' added.");
    }

    public function update(Request $request, ProductCategory $category): RedirectResponse
    {
        $request->validate([
            'name'        => ['required', 'string', 'max:100', Rule::unique('product_categories')->ignore($category->id)],
            'description' => ['nullable', 'string'],
            'sort_order'  => ['nullable', 'integer', 'min:0'],
        ]);

        $category->update([
            'name'        => $request->name,
            'description' => $request->description,
            'sort_order'  => $request->sort_order ?? $category->sort_order,
        ]);

        return back()->with('message', 'Category updated.');
    }

    public function destroy(ProductCategory $category): RedirectResponse
    {
        // Products in this category become uncategorized (FK is SET NULL)
        $category->delete();

        return back()->with('message', 'Category deleted. Products were moved to uncategorized.');
    }
}
