<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class UserPrefController extends Controller
{
    /**
     * Save the authenticated user's price display preference.
     *
     * 'default' — respect whatever the admin configured (K or standard)
     * 'full'    — always show full numbers regardless of admin K setting
     */
    public function pricePref(Request $request): JsonResponse
    {
        $request->validate(['pref' => ['required', 'in:default,full']]);

        auth()->user()->update(['price_pref' => $request->input('pref')]);

        return response()->json(['ok' => true]);
    }
}
