<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Create a default admin account for local development.
        // Change these credentials before running in production.
        User::firstOrCreate(
            ['username' => 'admin'],
            [
                'email'        => 'admin@blesmart.local',
                'password'     => Hash::make('password'),
                'first_name'   => 'Admin',
                'last_name'    => 'User',
                'phone_number' => '+237678509520',
            ]
        )->forceFill(['is_admin' => true, 'is_active' => true])->save();

        // Site pages (privacy, terms, about us, delivery info)
        $this->call(SitePagesSeeder::class);

        // Product categories
        $this->call(\Database\Seeders\ProductCategoriesSeeder::class);

        // Promo banners
        $this->call(\Database\Seeders\PromoBannersSeeder::class);

        // Hero banners
        $this->call(\Database\Seeders\HeroBannersSeeder::class);

        // Site settings (price display defaults)
        $this->call(\Database\Seeders\SettingsSeeder::class);
    }
}
