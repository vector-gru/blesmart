<?php

namespace App\Http\Controllers\Backoffice;

use App\Http\Controllers\Controller;
use App\Models\Backoffice\BizExpense;
use App\Models\Backoffice\BizExpenseCategory;
use App\Models\Backoffice\BizProduct;
use App\Models\Backoffice\BizSale;
use App\Models\Backoffice\BizSaleItem;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class ReportController extends Controller
{
    public function index(Request $request): View
    {
        // ── Date range ───────────────────────────────────────────────────────
        $from = $request->filled('date_from')
                    ? Carbon::parse($request->date_from)->startOfDay()
                    : now()->startOfMonth();

        $to = $request->filled('date_to')
                  ? Carbon::parse($request->date_to)->endOfDay()
                  : now()->endOfDay();

        // ── Sales summary ────────────────────────────────────────────────────
        $totalSales    = BizSale::whereBetween('sold_at', [$from, $to])->sum('total_amount');
        $totalSalesQty = BizSale::whereBetween('sold_at', [$from, $to])->count();
        $avgSaleValue  = $totalSalesQty > 0 ? $totalSales / $totalSalesQty : 0;

        // Best-selling products by quantity
        $topByQty = BizSaleItem::select('biz_product_id',
                                    DB::raw('SUM(quantity) as total_qty'),
                                    DB::raw('SUM(total_price) as total_revenue'))
                               ->whereHas('sale', fn ($q) => $q->whereBetween('sold_at', [$from, $to]))
                               ->with('product:id,name,buying_price')
                               ->groupBy('biz_product_id')
                               ->orderByDesc('total_qty')
                               ->limit(10)
                               ->get();

        // Best-selling products by revenue
        $topByRevenue = BizSaleItem::select('biz_product_id',
                                        DB::raw('SUM(quantity) as total_qty'),
                                        DB::raw('SUM(total_price) as total_revenue'))
                                   ->whereHas('sale', fn ($q) => $q->whereBetween('sold_at', [$from, $to]))
                                   ->with('product:id,name,buying_price')
                                   ->groupBy('biz_product_id')
                                   ->orderByDesc('total_revenue')
                                   ->limit(10)
                                   ->get();

        // Daily sales for sparkline-style bar chart (last 30 days max)
        $dailySales = BizSale::select(
                            DB::raw('DATE(sold_at) as date'),
                            DB::raw('SUM(total_amount) as total'))
                             ->whereBetween('sold_at', [$from, $to])
                             ->groupBy('date')
                             ->orderBy('date')
                             ->get()
                             ->keyBy('date');

        // ── Expenses summary ─────────────────────────────────────────────────
        $totalExpenses = BizExpense::whereBetween('expense_date', [$from->toDateString(), $to->toDateString()])
                                   ->sum('amount');

        $expensesByCategory = BizExpenseCategory::withSum(
                                ['expenses' => fn ($q) => $q->whereBetween(
                                    'expense_date',
                                    [$from->toDateString(), $to->toDateString()]
                                )],
                                'amount'
                             )
                             ->orderByDesc('expenses_sum_amount')
                             ->get();

        // ── Stock value ──────────────────────────────────────────────────────
        $stockValue = BizProduct::active()
                                 ->selectRaw('SUM(quantity * buying_price) as buying_value, SUM(quantity * selling_price) as selling_value')
                                 ->first();

        // ── Profitability ────────────────────────────────────────────────────
        // Gross profit = sum of (unit_price - product.buying_price) × qty per sale item
        $costOfGoodsSold = BizSaleItem::join('biz_products', 'biz_sale_items.biz_product_id', '=', 'biz_products.id')
                                       ->join('biz_sales', 'biz_sale_items.biz_sale_id', '=', 'biz_sales.id')
                                       ->whereBetween('biz_sales.sold_at', [$from, $to])
                                       ->selectRaw('SUM(biz_sale_items.quantity * biz_products.buying_price) as cogs')
                                       ->value('cogs') ?? 0;

        $grossProfit = $totalSales - $costOfGoodsSold;
        $netProfit   = $grossProfit - $totalExpenses;

        return view('backoffice.reports.index', compact(
            'from', 'to',
            'totalSales', 'totalSalesQty', 'avgSaleValue',
            'topByQty', 'topByRevenue', 'dailySales',
            'totalExpenses', 'expensesByCategory',
            'stockValue', 'costOfGoodsSold', 'grossProfit', 'netProfit',
        ));
    }
}
