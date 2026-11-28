<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class RegisterController extends Controller
{
    public function show(): View
    {
        return view('auth.register');
    }

    public function register(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'first_name'   => ['nullable', 'string', 'max:100'],
            'last_name'    => ['nullable', 'string', 'max:100'],
            'username'     => ['required', 'string', 'max:255', 'unique:users'],
            'email'        => ['required', 'email', 'max:255', 'unique:users'],
            'phone_number' => ['required', 'regex:/^[0-9+\-\s()]{8,20}$/'],
            'password'     => ['required', 'string', 'min:8', 'confirmed'],
        ], [
            'phone_number.regex' => 'Invalid phone number format.',
            'password.confirmed' => 'Passwords do not match.',
        ]);

        $user = User::create($validated);
        // is_active is not mass-assignable; activate new accounts explicitly
        $user->forceFill(['is_active' => true])->save();

        event(new Registered($user));

        Auth::login($user);

        return redirect()->route('home');
    }
}
