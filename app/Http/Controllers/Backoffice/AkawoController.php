<?php

namespace App\Http\Controllers\Backoffice;

use App\Http\Controllers\Controller;
use App\Models\Backoffice\BizAkawoEntry;
use App\Models\Backoffice\BizAkawoInstitution;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AkawoController extends Controller
{
    public function index(Request $request): View
    {
        $query = BizAkawoEntry::with(['institution', 'loggedBy'])->latest('entry_date');

        if ($request->filled('institution_id')) {
            $query->where('biz_akawo_institution_id', $request->institution_id);
        }
        if ($request->filled('date_from')) {
            $query->whereDate('entry_date', '>=', $request->date_from);
        }
        if ($request->filled('date_to')) {
            $query->whereDate('entry_date', '<=', $request->date_to);
        }

        $entries      = $query->paginate(20)->withQueryString();
        $institutions = BizAkawoInstitution::withSum('entries', 'amount')
                                            ->orderBy('name')
                                            ->get();
        $grandTotal   = BizAkawoEntry::sum('amount');
        $monthTotal   = BizAkawoEntry::whereYear('entry_date', now()->year)
                                      ->whereMonth('entry_date', now()->month)
                                      ->sum('amount');

        return view('backoffice.akawo.index', compact(
            'entries', 'institutions', 'grandTotal', 'monthTotal'
        ));
    }

    public function store(Request $request): RedirectResponse
    {
        $this->authorizeAdmin();

        $validated = $request->validate([
            'biz_akawo_institution_id' => ['required', 'exists:biz_akawo_institutions,id'],
            'amount'                   => ['required', 'numeric', 'min:1'],
            'entry_date'               => ['required', 'date', 'before_or_equal:today'],
            'notes'                    => ['nullable', 'string', 'max:500'],
        ]);

        $validated['logged_by'] = auth()->id();

        BizAkawoEntry::create($validated);

        return redirect()->route('backoffice.akawo.index')
                         ->with('message', 'Daily collection entry logged.');
    }

    public function destroy(BizAkawoEntry $entry): RedirectResponse
    {
        $this->authorizeAdmin();
        $entry->delete();

        return back()->with('message', 'Entry deleted.');
    }

    // ── Institutions ─────────────────────────────────────────────────────────

    public function storeInstitution(Request $request): RedirectResponse
    {
        $this->authorizeAdmin();

        $validated = $request->validate([
            'name'       => ['required', 'string', 'max:150', 'unique:biz_akawo_institutions,name'],
            'agent_name' => ['nullable', 'string', 'max:150'],
            'notes'      => ['nullable', 'string', 'max:500'],
        ]);

        BizAkawoInstitution::create($validated);

        return back()->with('message', "Institution \"{$validated['name']}\" added.");
    }

    public function updateInstitution(Request $request, BizAkawoInstitution $institution): RedirectResponse
    {
        $this->authorizeAdmin();

        $validated = $request->validate([
            'name'       => ['required', 'string', 'max:150'],
            'agent_name' => ['nullable', 'string', 'max:150'],
            'notes'      => ['nullable', 'string', 'max:500'],
        ]);

        $institution->update($validated);

        return back()->with('message', 'Institution updated.');
    }

    public function toggleInstitution(BizAkawoInstitution $institution): RedirectResponse
    {
        $this->authorizeAdmin();
        $institution->update(['is_active' => ! $institution->is_active]);

        return back()->with('message', 'Institution status updated.');
    }

    // ── Private helpers ──────────────────────────────────────────────────────

    private function authorizeAdmin(): void
    {
        if (! auth()->user()->is_admin) {
            abort(403);
        }
    }
}
