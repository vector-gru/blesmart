<?php

namespace App\Http\Controllers\Backoffice;

use App\Http\Controllers\Controller;
use App\Models\Backoffice\BizCapitalEntry;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class CapitalController extends Controller
{
    public function index(Request $request): View
    {
        // ── Per-contributor summary ──────────────────────────────────────────
        $contributors = BizCapitalEntry::select(
                            'contributor_name',
                            'user_id',
                            DB::raw('SUM(amount)  AS total_contributed'),
                            DB::raw('COUNT(*)     AS entry_count'),
                            DB::raw('MAX(contributed_at) AS last_contribution')
                        )
                        ->groupBy('contributor_name', 'user_id')
                        ->orderByDesc('total_contributed')
                        ->get();

        $grandTotal = $contributors->sum('total_contributed');

        // ── Filtered entry list ──────────────────────────────────────────────
        $query = BizCapitalEntry::with(['contributor', 'loggedBy'])
                                 ->latest('contributed_at');

        if ($request->filled('contributor_name')) {
            $query->where('contributor_name', $request->contributor_name);
        }
        if ($request->filled('date_from')) {
            $query->whereDate('contributed_at', '>=', $request->date_from);
        }
        if ($request->filled('date_to')) {
            $query->whereDate('contributed_at', '<=', $request->date_to);
        }

        $entries = $query->paginate(20)->withQueryString();

        // For the contributor filter dropdown
        $contributorNames = BizCapitalEntry::distinct()
                                            ->orderBy('contributor_name')
                                            ->pluck('contributor_name');

        // Partners available to link when logging a new entry (admin only)
        $partners = User::where(function ($q) {
                        $q->where('is_partner', true)->orWhere('is_admin', true);
                    })
                    ->where('is_active', true)
                    ->orderBy('first_name')
                    ->get(['id', 'first_name', 'last_name', 'username']);

        return view('backoffice.capital.index', compact(
            'contributors',
            'grandTotal',
            'entries',
            'contributorNames',
            'partners',
        ));
    }

    public function store(Request $request): RedirectResponse
    {
        $this->authorizeAdmin();

        $validated = $request->validate([
            'contributor_name' => ['required', 'string', 'max:150'],
            'user_id'          => ['nullable', 'exists:users,id'],
            'amount'           => ['required', 'numeric', 'min:1'],
            'contributed_at'   => ['required', 'date', 'before_or_equal:today'],
            'purpose'          => ['nullable', 'string', 'max:255'],
            'notes'            => ['nullable', 'string', 'max:1000'],
        ]);

        $validated['logged_by'] = auth()->id();

        BizCapitalEntry::create($validated);

        return redirect()->route('backoffice.capital.index')
                         ->with('message', "Capital entry for \"{$validated['contributor_name']}\" logged.");
    }

    public function destroy(BizCapitalEntry $entry): RedirectResponse
    {
        $this->authorizeAdmin();
        $entry->delete();

        return back()->with('message', 'Capital entry deleted.');
    }

    // ── Private helpers ──────────────────────────────────────────────────────

    private function authorizeAdmin(): void
    {
        if (! auth()->user()->is_admin) {
            abort(403);
        }
    }
}
