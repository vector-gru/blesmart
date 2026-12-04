<?php

namespace Database\Factories;

use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;

class ProductFactory extends Factory
{
    protected $model = Product::class;

    public function definition(): array
    {
        return [
            'item_brand'       => $this->faker->company(),
            'item_name'        => $this->faker->words(3, true),
            'item_price'       => $this->faker->randomFloat(2, 5000, 500000),
            'old_price'        => null,
            'currency'         => 'XAF',
            'item_description' => $this->faker->paragraph(),
            'stock_quantity'   => $this->faker->numberBetween(1, 100),
            'is_top_sale'      => false,
            'is_special_price' => false,
            'is_new_arrival'   => false,
            'is_fairly_used'   => false,
            'is_active'        => true,
            'rating_average'      => 0,
            'rating_count'        => 0,
            'admin_rating_score'  => 0,
            'admin_rating_weight' => 0,
            'total_sold'          => 0,
            'last_purchased_at'   => null,
            'is_out_of_stock'     => false,
            'is_custom_cleared'   => false,
            // Policy / trust badges — all visible by default
            'policy_replacement'  => true,
            'policy_delivery'     => true,
            'policy_quality'      => true,
        ];
    }

    // ── States ───────────────────────────────────────────────────────────

    public function topSale(): static
    {
        return $this->state(['is_top_sale' => true]);
    }

    public function specialPrice(): static
    {
        return $this->state(['is_special_price' => true]);
    }

    public function newArrival(): static
    {
        return $this->state(['is_new_arrival' => true]);
    }

    public function fairlyUsed(): static
    {
        return $this->state(['is_fairly_used' => true]);
    }

    public function inactive(): static
    {
        return $this->state(['is_active' => false]);
    }

    public function outOfStock(): static
    {
        return $this->state(['stock_quantity' => 0]);
    }

    public function withDiscount(): static
    {
        return $this->state(['item_price' => 50000, 'old_price' => 70000]);
    }

    public function usd(): static
    {
        return $this->state(['currency' => 'USD', 'item_price' => 100.00]);
    }
}
