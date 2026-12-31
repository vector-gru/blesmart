<?php

namespace App\Http\Controllers\Backoffice;

use App\Http\Controllers\Controller;
use App\Models\Backoffice\BizProduct;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function index(Request $request): View
    {
        $query = BizProduct::withCount(['saleItems'])
                            ->withSum('saleItems', 'quantity');

        if ($request->filled('q')) {
            $q = $request->q;
            $query->where(function ($sq) use ($q) {
                $sq->where('name', 'like', "%{$q}%")
                   ->orWhere('category', 'like', "%{$q}%");
            });
        }

        if ($request->filled('status')) {
            match ($request->status) {
                'in_stock'    => $query->where('quantity', '>', 0)
                                       ->whereColumn('quantity', '>', 'low_stock_threshold'),
                'low_stock'   => $query->where('quantity', '>', 0)
                                       ->whereColumn('quantity', '<=', 'low_stock_threshold'),
                'out_of_stock'=> $query->where('quantity', 0),
                default       => null,
            };
        }

        $products = $query->latest()->paginate(20)->withQueryString();

        return view('backoffice.products.index', compact('products'));
    }

    public function create(): View
    {
        $this->authorizeAdmin();
        return view('backoffice.products.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $this->authorizeAdmin();

        $validated = $this->validateProduct($request);

        $product = BizProduct::create($validated);

        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('backoffice/products', 'public');
            $product->update(['image_path' => $path]);
        }

        return redirect()->route('backoffice.products.index')
                         ->with('message', "Product \"{$product->name}\" added successfully.");
    }

    public function edit(BizProduct $product): View
    {
        $this->authorizeAdmin();
        return view('backoffice.products.edit', compact('product'));
    }

    public function update(Request $request, BizProduct $product): RedirectResponse
    {
        $this->authorizeAdmin();

        $validated = $this->validateProduct($request, $product->id);

        $product->update($validated);

        if ($request->hasFile('image')) {
            // Remove old image
            if ($product->image_path) {
                Storage::disk('public')->delete($product->image_path);
            }
            $path = $request->file('image')->store('backoffice/products', 'public');
            $product->update(['image_path' => $path]);
        }

        return redirect()->route('backoffice.products.index')
                         ->with('message', "Product \"{$product->name}\" updated.");
    }

    public function destroy(BizProduct $product): RedirectResponse
    {
        $this->authorizeAdmin();

        // Guard: prevent deletion if the product has purchase or sale history
        if ($product->purchases()->exists() || $product->saleItems()->exists()) {
            return back()->with('error',
                'Cannot delete a product that has purchase or sales history. Deactivate it instead.');
        }

        if ($product->image_path) {
            Storage::disk('public')->delete($product->image_path);
        }

        $product->delete(); // soft delete

        return redirect()->route('backoffice.products.index')
                         ->with('message', "Product \"{$product->name}\" removed.");
    }

    // ── Private helpers ──────────────────────────────────────────────────────

    private function authorizeAdmin(): void
    {
        if (! auth()->user()->is_admin) {
            abort(403);
        }
    }

    private function validateProduct(Request $request, ?int $ignoreId = null): array
    {
        return $request->validate([
            'name'                => ['required', 'string', 'max:255'],
            'category'            => ['nullable', 'string', 'max:100'],
            'buying_price'        => ['required', 'numeric', 'min:0'],
            'selling_price'       => ['required', 'numeric', 'min:0'],
            'quantity'            => ['required', 'integer', 'min:0'],
            'low_stock_threshold' => ['required', 'integer', 'min:0'],
            'notes'               => ['nullable', 'string', 'max:1000'],
            'is_active'           => ['boolean'],
            'image'               => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);
    }
}
