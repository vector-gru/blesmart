<?php

namespace App\Http\Controllers\Backoffice;

use App\Http\Controllers\Controller;
use App\Models\Backoffice\BizProduct;
use App\Models\Backoffice\BizPurchase;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class PurchaseController extends Controller
{
    public function index(Request $request): View
    {
        $query = BizPurchase::with(['product', 'loggedBy'])->latest('purchased_at');

        if ($request->filled('product_id')) {
            $query->where('biz_product_id', $request->product_id);
        }

        $purchases = $query->paginate(20)->withQueryString();
        $products  = BizProduct::active()->orderBy('name')->get(['id', 'name']);

        return view('backoffice.purchases.index', compact('purchases', 'products'));
    }

    public function create(): View
    {
        $this->authorizeAdmin();
        $products = BizProduct::active()->orderBy('name')->get(['id', 'name', 'buying_price', 'quantity']);

        return view('backoffice.purchases.create', compact('products'));
    }

    public function store(Request $request): RedirectResponse
    {
        $this->authorizeAdmin();

        $validated = $request->validate([
            'biz_product_id' => ['required', 'exists:biz_products,id'],
            'quantity'       => ['required', 'integer', 'min:1'],
            'unit_cost'      => ['required', 'numeric', 'min:0'],
            'supplier'       => ['nullable', 'string', 'max:255'],
            'notes'          => ['nullable', 'string', 'max:1000'],
            'purchased_at'   => ['required', 'date', 'before_or_equal:today'],
        ]);

        $validated['total_cost'] = $validated['quantity'] * $validated['unit_cost'];
        $validated['logged_by']  = auth()->id();

        DB::transaction(function () use ($validated) {
            BizPurchase::create($validated);

            // Increment the product's stock on hand
            BizProduct::where('id', $validated['biz_product_id'])
                      ->increment('quantity', $validated['quantity']);
        });

        return redirect()->route('backoffice.purchases.index')
                         ->with('message', 'Stock restock logged successfully.');
    }

    // ── Private helpers ──────────────────────────────────────────────────────

    private function authorizeAdmin(): void
    {
        if (! auth()->user()->is_admin) {
            abort(403);
        }
    }
}
