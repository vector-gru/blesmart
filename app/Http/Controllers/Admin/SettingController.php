<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use App\Services\PriceFormatter;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SettingController extends Controller
{
    public function index(): View
    {
        return view('admin.settings.index', [
            'priceDecimals' => Setting::get('price_decimals', '2'),
            'priceUseK' => filter_var(Setting::get('price_use_k', '0'), FILTER_VALIDATE_BOOLEAN),
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $request->validate([
            'price_decimals' => ['required', 'in:0,1,2'],
            'price_use_k' => ['nullable', 'boolean'],
        ]);

        Setting::set('price_decimals', $request->input('price_decimals'));
        Setting::set('price_use_k', $request->boolean('price_use_k') ? '1' : '0');

        // Bust the per-request cache so the next page load uses new settings
        PriceFormatter::flush();

        return back()->with('message', 'Price display settings saved.');
    }
}
