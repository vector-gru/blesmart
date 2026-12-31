<?php

namespace App\Http\Controllers\Backoffice;

use App\Http\Controllers\Controller;
use App\Models\Backoffice\BizAkawoEntry;
use App\Models\Backoffice\BizCapitalEntry;
use App\Models\Backoffice\BizExpense;
use App\Models\Backoffice\BizProduct;
use App\Models\Backoffice\BizSale;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $now   = now();
        $today = $now->toDateString();

        // ── Stock overview ───────────────────────────────────────────────────
        $totalProducts  = BizProduct::active()->count();
        $outOfStock     = BizProduct::active()->where('quantity', 0)->count();
        $lowStock       = BizProduct::active()
                            ->where('quantity', '>', 0)
                            ->whereColumn('quantity', '<=', 'low_stock_threshold')
                            ->count();

        // ── Sales ────────────────────────────────────────────────────────────
        $salesToday  = BizSale::whereDate('sold_at', $today)->sum('total_amount');
        $salesMonth  = BizSale::whereYear('sold_at', $now->year)
                               ->whereMonth('sold_at', $now->month)
                               ->sum('total_amount');

        // ── Expenses ─────────────────────────────────────────────────────────
        $expensesMonth = BizExpense::whereYear('expense_date', $now->year)
                                   ->whereMonth('expense_date', $now->month)
                                   ->sum('amount');

        // ── Akawo ────────────────────────────────────────────────────────────
        $akawoTotal = BizAkawoEntry::sum('amount');

        // ── Capital ──────────────────────────────────────────────────────────
        $capitalTotal = BizCapitalEntry::sum('amount');

        // ── Recent activity ──────────────────────────────────────────────────
        $recentSales   = BizSale::with(['loggedBy', 'items'])
                                 ->latest('sold_at')
                                 ->limit(6)
                                 ->get();

        $criticalStock = BizProduct::active()
                                    ->where('quantity', '<=', DB::raw('low_stock_threshold'))
                                    ->orderBy('quantity')
                                    ->limit(8)
                                    ->get();

        $recentAkawo   = BizAkawoEntry::with('institution')
                                       ->latest('entry_date')
                                       ->limit(5)
                                       ->get();

        return view('backoffice.dashboard', compact(
            'totalProducts',
            'outOfStock',
            'lowStock',
            'salesToday',
            'salesMonth',
            'expensesMonth',
            'akawoTotal',
            'capitalTotal',
            'recentSales',
            'criticalStock',
            'recentAkawo',
        ));
    }
}
