<?php

namespace Database\Seeders;

use App\Models\PromoBanner;
use Illuminate\Database\Seeder;

class PromoBannersSeeder extends Seeder
{
    public function run(): void
    {
        $banners = [
            [
                'title'      => 'MEGA DEALS — UP TO 74% OFF',
                'subtitle'   => 'Shop our best-priced smartphones and gadgets',
                'cta_text'   => 'Shop Top Sale',
                'link_type'  => 'tag',
                'link_value' => 'top_sale',
                'bg_from'    => '#003859',
                'bg_to'      => '#00A5C4',
                'sort_order' => 1,
            ],
            [
                'title'      => 'JUST ARRIVED',
                'subtitle'   => 'Discover the latest smartphones, tablets & accessories',
                'cta_text'   => 'See New Arrivals',
                'link_type'  => 'tag',
                'link_value' => 'new_arrival',
                'bg_from'    => '#c0392b',
                'bg_to'      => '#e67e22',
                'sort_order' => 2,
            ],
            [
                'title'      => 'FREE DELIVERY IN BAFOUSSAM',
                'subtitle'   => 'Order before 2 PM and receive it today',
                'cta_text'   => 'Shop Everything',
                'link_type'  => 'shop',
                'link_value' => null,
                'bg_from'    => '#1a9e5c',
                'bg_to'      => '#00A5C4',
                'sort_order' => 3,
            ],
        ];

        foreach ($banners as $data) {
            PromoBanner::firstOrCreate(['title' => $data['title']], $data);
        }
    }
}
