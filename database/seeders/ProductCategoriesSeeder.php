<?php

namespace Database\Seeders;

use App\Models\ProductCategory;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ProductCategoriesSeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['name' => 'Smartphones',       'sort_order' => 1],
            ['name' => 'Tablets',           'sort_order' => 2],
            ['name' => 'Laptops',           'sort_order' => 3],
            ['name' => 'Smart Watches',     'sort_order' => 4],
            ['name' => 'Bluetooth Speakers','sort_order' => 5],
            ['name' => 'Phone Accessories', 'sort_order' => 6],
            ['name' => 'Other',             'sort_order' => 99],
        ];

        foreach ($categories as $data) {
            ProductCategory::firstOrCreate(
                ['slug' => Str::slug($data['name'])],
                array_merge($data, ['slug' => Str::slug($data['name'])])
            );
        }
    }
}
