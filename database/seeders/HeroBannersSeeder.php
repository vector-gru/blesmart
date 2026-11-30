<?php

namespace Database\Seeders;

use App\Models\HeroBanner;
use Illuminate\Database\Seeder;

class HeroBannersSeeder extends Seeder
{
    public function run(): void
    {
        $banners = [
            [
                'label'       => 'Featured Products',
                'title'       => 'Top Smartphones of the Season',
                'description' => 'Explore our best-selling smartphones with premium specs and unbeatable prices in Bafoussam.',
                'cta_text'    => 'Shop Top Sale',
                'link_type'   => 'tag',
                'link_value'  => 'top_sale',
                'bg_from'     => '#e0f7fa',
                'bg_to'       => '#00bcd4',
                'theme'       => 'light',
                'sort_order'  => 1,
            ],
            [
                'label'       => 'Just Arrived',
                'title'       => 'Fresh Gadgets, Best Prices',
                'description' => 'Be the first to own the latest smartphones, tablets and accessories — newly stocked.',
                'cta_text'    => 'See New Arrivals',
                'link_type'   => 'tag',
                'link_value'  => 'new_arrival',
                'bg_from'     => '#003859',
                'bg_to'       => '#005f8e',
                'theme'       => 'dark',
                'sort_order'  => 2,
            ],
            [
                'label'       => 'Limited Offer',
                'title'       => 'Mega Deals — Up to 74% Off',
                'description' => 'Special pricing on selected smartphones and accessories for a limited time only.',
                'cta_text'    => 'View Special Prices',
                'link_type'   => 'tag',
                'link_value'  => 'special_price',
                'bg_from'     => '#fff8e1',
                'bg_to'       => '#ffb300',
                'theme'       => 'light',
                'sort_order'  => 3,
            ],
            [
                'label'       => 'Fairly Used',
                'title'       => 'Quality Devices, Honest Prices',
                'description' => 'Carefully inspected second-hand smartphones — great performance at a fraction of the cost.',
                'cta_text'    => 'Explore Fairly Used',
                'link_type'   => 'tag',
                'link_value'  => 'fairly_used',
                'bg_from'     => '#1a237e',
                'bg_to'       => '#283593',
                'theme'       => 'dark',
                'sort_order'  => 4,
            ],
        ];

        foreach ($banners as $data) {
            HeroBanner::firstOrCreate(['title' => $data['title']], $data);
        }
    }
}
