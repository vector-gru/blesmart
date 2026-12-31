<?php

namespace App\Http\Controllers\Backoffice;

use App\Http\Controllers\Controller;
use App\Models\Backoffice\BizRentConfig;
use App\Models\Backoffice\BizRentPayment;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class RentController extends Controller
{
    public function index(): View
    {
        $config   = BizRentConfig::current();
        $payments = collect();
        $months   = collect(); // list of month objects for the grid

        if ($config) {
            $payments = BizRentPayment::with('loggedBy')
                                       ->orderBy('year')
                                       ->orderBy('month')
                                       ->get()
                                       ->keyBy(fn ($p) => "{$p->year}-{$p->month}");

            $months = $this->buildMonthGrid($config, $payments);
        }

        return view('backoffice.rent.index', compact('config', 'payments', 'months'));
    }

    public function configure(Request $request): RedirectResponse
    {
        $this->authorizeAdmin();

        $validated = $request->validate([
            'monthly_amount' => ['required', 'numeric', 'min:1'],
            'start_date'     => ['required', 'date'],
            'total_months'   => ['nullable', 'integer', 'min:1'],
            'notes'          => ['nullable', 'string', 'max:1000'],
        ]);

        // Single-row upsert
        BizRentConfig::updateOrCreate(['id' => 1], $validated);

        return redirect()->route('backoffice.rent.index')
                         ->with('message', 'Rent configuration saved.');
    }

    public function storePayment(Request $request): RedirectResponse
    {
        $this->authorizeAdmin();

        $validated = $request->validate([
            'year'        => ['required', 'integer', 'min:2000'],
            'month'       => ['required', 'integer', 'min:1', 'max:12'],
            'amount_paid' => ['required', 'numeric', 'min:1'],
            'paid_at'     => ['required', 'date', 'before_or_equal:today'],
            'notes'       => ['nullable', 'string', 'max:500'],
        ]);

        $validated['logged_by'] = auth()->id();

        BizRentPayment::updateOrCreate(
            ['year' => $validated['year'], 'month' => $validated['month']],
            $validated
        );

        $label = Carbon::createFromDate($validated['year'], $validated['month'], 1)->format('F Y');

        return redirect()->route('backoffice.rent.index')
                         ->with('message', "{$label} rent marked as paid.");
    }

    public function destroyPayment(BizRentPayment $payment): RedirectResponse
    {
        $this->authorizeAdmin();
        $payment->delete();

        return back()->with('message', 'Payment record removed.');
    }

    // ── Private helpers ──────────────────────────────────────────────────────

    /**
     * Build an ordered collection of month-slot objects for the grid view.
     * Each slot: { year, month, label, key, isPaid, payment }
     */
    private function buildMonthGrid(BizRentConfig $config, $payments): \Illuminate\Support\Collection
    {
        $start   = Carbon::parse($config->start_date)->startOfMonth();
        $end     = $config->total_months
                    ? $start->copy()->addMonths($config->total_months - 1)
                    : now()->startOfMonth();

        $cursor  = $start->copy();
        $months  = collect();

        while ($cursor->lte($end)) {
            $key = "{$cursor->year}-{$cursor->month}";
            $months->push((object) [
                'year'    => $cursor->year,
                'month'   => $cursor->month,
                'label'   => $cursor->format('M Y'),
                'key'     => $key,
                'isPaid'  => $payments->has($key),
                'payment' => $payments->get($key),
            ]);
            $cursor->addMonth();
        }

        return $months;
    }

    private function authorizeAdmin(): void
    {
        if (! auth()->user()->is_admin) {
            abort(403);
        }
    }
}
