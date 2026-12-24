<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use App\Services\PriceFormatter;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\View\View;

class SettingController extends Controller
{
    public function index(): View
    {
        return view('admin.settings.index', [
            'priceDecimals' => Setting::get('price_decimals', '2'),
            'priceUseK'     => filter_var(Setting::get('price_use_k', '0'), FILTER_VALIDATE_BOOLEAN),
            'waNumber'      => Setting::get('whatsapp_number', '+237678509520'),
            'festiveMode'   => Setting::festiveMode(),
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $request->validate([
            'price_decimals'   => ['required', 'in:0,1,2'],
            'price_use_k'      => ['nullable', 'boolean'],
            'whatsapp_number'  => ['nullable', 'string', 'max:20', 'regex:/^\+?[\d\s\-().]{7,20}$/'],
            'festive_mode'     => ['nullable', 'boolean'],
        ]);

        Setting::set('price_decimals', $request->input('price_decimals'));
        Setting::set('price_use_k', $request->boolean('price_use_k') ? '1' : '0');

        if ($request->filled('whatsapp_number')) {
            Setting::set('whatsapp_number', $request->input('whatsapp_number'));
            Cache::forget('setting.whatsapp_number');
        }

        $newFestive = $request->boolean('festive_mode') ? '1' : '0';
        Setting::set('festive_mode', $newFestive);
        Cache::forget('setting.festive_mode');

        PriceFormatter::flush();

        return back()->with('message', 'Settings saved.');
    }
}
