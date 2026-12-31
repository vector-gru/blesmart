<?php

namespace App\Http\Controllers\Backoffice;

use App\Http\Controllers\Controller;
use App\Models\Backoffice\BizExpense;
use App\Models\Backoffice\BizExpenseCategory;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ExpenseController extends Controller
{
    public function index(Request $request): View
    {
        $query = BizExpense::with(['category', 'loggedBy'])->latest('expense_date');

        if ($request->filled('category_id')) {
            $query->where('biz_expense_category_id', $request->category_id);
        }
        if ($request->filled('date_from')) {
            $query->whereDate('expense_date', '>=', $request->date_from);
        }
        if ($request->filled('date_to')) {
            $query->whereDate('expense_date', '<=', $request->date_to);
        }

        $expenses       = $query->paginate(20)->withQueryString();
        $totalShown     = $expenses->sum('amount');
        $categories     = BizExpenseCategory::orderBy('name')->get();
        $monthlyTotal   = BizExpense::whereYear('expense_date', now()->year)
                                    ->whereMonth('expense_date', now()->month)
                                    ->sum('amount');

        return view('backoffice.expenses.index', compact(
            'expenses', 'totalShown', 'categories', 'monthlyTotal'
        ));
    }

    public function create(): View
    {
        $this->authorizeCanLog();
        $categories = BizExpenseCategory::orderBy('name')->get();

        return view('backoffice.expenses.create', compact('categories'));
    }

    public function store(Request $request): RedirectResponse
    {
        $this->authorizeCanLog();

        $validated = $request->validate([
            'biz_expense_category_id' => ['nullable', 'exists:biz_expense_categories,id'],
            'description'             => ['required', 'string', 'max:255'],
            'amount'                  => ['required', 'numeric', 'min:1'],
            'expense_date'            => ['required', 'date', 'before_or_equal:today'],
            'notes'                   => ['nullable', 'string', 'max:1000'],
        ]);

        $validated['logged_by'] = auth()->id();

        BizExpense::create($validated);

        return redirect()->route('backoffice.expenses.index')
                         ->with('message', 'Expense logged successfully.');
    }

    public function destroy(BizExpense $expense): RedirectResponse
    {
        $this->authorizeAdmin();
        $expense->delete();

        return back()->with('message', 'Expense entry deleted.');
    }

    // ── Expense categories (admin only) ──────────────────────────────────────

    public function storeCategory(Request $request): RedirectResponse
    {
        $this->authorizeAdmin();

        $validated = $request->validate([
            'name'  => ['required', 'string', 'max:100', 'unique:biz_expense_categories,name'],
            'color' => ['required', 'string', 'in:primary,secondary,success,danger,warning,info,dark'],
        ]);

        BizExpenseCategory::create($validated);

        return back()->with('message', "Category \"{$validated['name']}\" added.");
    }

    public function destroyCategory(BizExpenseCategory $category): RedirectResponse
    {
        $this->authorizeAdmin();

        if ($category->expenses()->exists()) {
            return back()->with('error', 'Cannot delete a category that has expense entries.');
        }

        $category->delete();

        return back()->with('message', "Category \"{$category->name}\" deleted.");
    }

    // ── Private helpers ──────────────────────────────────────────────────────

    private function authorizeCanLog(): void
    {
        if (! auth()->user()->canLogExpenses()) {
            abort(403, 'You do not have permission to log expenses.');
        }
    }

    private function authorizeAdmin(): void
    {
        if (! auth()->user()->is_admin) {
            abort(403);
        }
    }
}
