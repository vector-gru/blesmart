<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class LoginController extends Controller
{
    public function show(): View
    {
        return view('auth.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'username' => ['required', 'string'],
            'password' => ['required', 'string'],
        ]);

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            if (! Auth::user()->is_active) {
                Auth::logout();
                return back()
                    ->withInput($request->only('username'))
                    ->withErrors(['username' => 'Your account has been deactivated. Please contact support.']);
            }

            $request->session()->regenerate();

            // Partners (non-admin) land in the Back Office, not the shop front.
            if (auth()->user()->is_partner && ! auth()->user()->is_admin) {
                return redirect()->intended(route('backoffice.dashboard'));
            }

            return redirect()->intended(route('home'));
        }

        return back()
            ->withInput($request->only('username'))
            ->withErrors(['username' => 'These credentials do not match our records.']);
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home');
    }
}
