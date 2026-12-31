<?php

namespace App\Http\Controllers\Backoffice;

use App\Http\Controllers\Controller;
use App\Models\Backoffice\BizProduct;
use App\Models\Backoffice\BizSale;
use App\Models\Backoffice\BizSaleItem;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class SaleController extends Controller
{
    public function index(Request $request): View
    {
        $query = BizSale::with(['loggedBy', 'items.product'])->latest('sold_at');

        if ($request->filled('date_from')) {
            $query->whereDate('sold_at', '>=', $request->date_from);
        }
        if ($request->filled('date_to')) {
            $query->whereDate('sold_at', '<=', $request->date_to);
        }

        $sales      = $query->paginate(20)->withQueryString();
        $totalShown = $sales->sum('total_amount');

        return view('backoffice.sales.index', compact('sales', 'totalShown'));
    }

    public function show(BizSale $sale): View
    {
        $sale->load(['items.product', 'loggedBy']);
        return view('backoffice.sales.show', compact('sale'));
    }

    public function create(): View
    {
        $this->authorizeCanLog();
        $products = BizProduct::active()
                               ->where('quantity', '>', 0)
                               ->orderBy('name')
                               ->get(['id', 'name', 'selling_price', 'quantity']);

        return view('backoffice.sales.create', compact('products'));
    }

    public function store(Request $request): RedirectResponse
    {
        $this->authorizeCanLog();

        $request->validate([
            'items'              => ['required', 'array', 'min:1'],
            'items.*.product_id' => ['required', 'exists:biz_products,id'],
            'items.*.quantity'   => ['required', 'integer', 'min:1'],
            'items.*.unit_price' => ['required', 'numeric', 'min:0'],
            'notes'              => ['nullable', 'string', 'max:1000'],
            'sold_at'            => ['required', 'date', 'before_or_equal:now'],
        ]);

        DB::transaction(function () use ($request) {
            $totalAmount = 0;

            // Validate stock availability for every item before writing anything
            foreach ($request->items as $index => $item) {
                $product = BizProduct::lockForUpdate()->findOrFail($item['product_id']);

                if ($product->quantity < $item['quantity']) {
                    throw ValidationException::withMessages([
                        "items.{$index}.quantity" =>
                            "Only {$product->quantity} unit(s) of \"{$product->name}\" in stock.",
                    ]);
                }
            }

            $sale = BizSale::create([
                'reference'    => BizSale::generateReference(),
                'logged_by'    => auth()->id(),
                'total_amount' => 0, // updated below
                'notes'        => $request->notes,
                'sold_at'      => $request->sold_at,
            ]);

            foreach ($request->items as $item) {
                $lineTotal = $item['quantity'] * $item['unit_price'];
                $totalAmount += $lineTotal;

                BizSaleItem::create([
                    'biz_sale_id'    => $sale->id,
                    'biz_product_id' => $item['product_id'],
                    'quantity'       => $item['quantity'],
                    'unit_price'     => $item['unit_price'],
                    'total_price'    => $lineTotal,
                ]);

                // Decrement stock
                BizProduct::where('id', $item['product_id'])
                          ->decrement('quantity', $item['quantity']);
            }

            $sale->update(['total_amount' => $totalAmount]);
        });

        return redirect()->route('backoffice.sales.index')
                         ->with('message', 'Sale logged successfully.');
    }

    // ── Private helpers ──────────────────────────────────────────────────────

    private function authorizeCanLog(): void
    {
        if (! auth()->user()->canLogSales()) {
            abort(403, 'You do not have permission to log sales.');
        }
    }
}
