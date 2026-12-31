<?php

namespace App\Http\Controllers\Backoffice;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class PartnerController extends Controller
{
    public function index(): View
    {
        $this->authorizeAdmin();

        $partners = User::where('is_partner', true)
                        ->where('is_admin', false) // admins have full access; list pure partners only
                        ->orderBy('first_name')
                        ->get();

        return view('backoffice.partners.index', compact('partners'));
    }

    /**
     * Create a brand-new user account with the partner role.
     */
    public function store(Request $request): RedirectResponse
    {
        $this->authorizeAdmin();
        $validated = $request->validate([
            'first_name'          => ['nullable', 'string', 'max:100'],
            'last_name'           => ['nullable', 'string', 'max:100'],
            'username'            => ['required', 'string', 'max:255', 'unique:users,username'],
            'email'               => ['required', 'email', 'max:255', 'unique:users,email'],
            'phone_number'        => ['nullable', 'regex:/^[0-9+\-\s()]{8,20}$/'],
            'password'            => ['required', 'string', 'min:8', 'confirmed'],
            'biz_can_log_sales'   => ['boolean'],
            'biz_can_log_expenses'=> ['boolean'],
        ]);

        $user = User::create([
            'first_name'   => $validated['first_name']   ?? null,
            'last_name'    => $validated['last_name']    ?? null,
            'username'     => $validated['username'],
            'email'        => $validated['email'],
            'phone_number' => $validated['phone_number'] ?? null,
            'password'     => Hash::make($validated['password']),
        ]);

        $user->forceFill([
            'is_active'            => true,
            'is_partner'           => true,
            'biz_can_log_sales'    => $request->boolean('biz_can_log_sales'),
            'biz_can_log_expenses' => $request->boolean('biz_can_log_expenses'),
        ])->save();

        return redirect()->route('backoffice.partners.index')
                         ->with('message', "Partner \"{$user->full_name}\" created successfully.");
    }

    /**
     * Update a partner's Back Office write permissions.
     */
    public function updatePermissions(Request $request, User $partner): RedirectResponse
    {
        $this->authorizeAdmin();
        // Only update users who are actually partners (not admins)
        if (! $partner->is_partner || $partner->is_admin) {
            return back()->with('error', 'Invalid partner.');
        }

        $partner->forceFill([
            'biz_can_log_sales'    => $request->boolean('biz_can_log_sales'),
            'biz_can_log_expenses' => $request->boolean('biz_can_log_expenses'),
        ])->save();

        return back()->with('message', "Permissions updated for {$partner->full_name}.");
    }

    /**
     * Revoke partner access from a user (does not delete the account).
     */
    public function revoke(User $partner): RedirectResponse
    {
        $this->authorizeAdmin();
        if ($partner->id === auth()->id()) {
            return back()->with('error', 'You cannot revoke your own access.');
        }

        $partner->forceFill([
            'is_partner'           => false,
            'biz_can_log_sales'    => false,
            'biz_can_log_expenses' => false,
        ])->save();

        return back()->with('message', "Back Office access revoked for {$partner->full_name}.");
    }

    // ── Private helpers ──────────────────────────────────────────────────────

    private function authorizeAdmin(): void
    {
        if (! auth()->user()->is_admin) {
            abort(403);
        }
    }
}
