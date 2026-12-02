<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Seeder;

class SettingsSeeder extends Seeder
{
    public function run(): void
    {
        // Price display: 0 decimal places (60,000 FCFA not 60,000.00 FCFA)
        Setting::updateOrCreate(['key' => 'price_decimals'], ['value' => '0']);
        // K notation off by default — admin can enable via settings panel
        Setting::updateOrCreate(['key' => 'price_use_k'],    ['value' => '0']);
    }
}
