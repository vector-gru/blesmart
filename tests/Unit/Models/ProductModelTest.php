<?php

namespace Tests\Unit\Models;

use App\Models\Product;
use Tests\TestCase;

class ProductModelTest extends TestCase
{
    // ── Price formatting ─────────────────────────────────────────────────

    public function test_formats_xaf_price_correctly(): void
    {
        $product = new Product(['item_price' => 50000, 'currency' => 'XAF']);

        $this->assertEquals('50,000.00 FCFA', $product->formatted_price);
    }

    public function test_formats_usd_price_with_dollar_sign(): void
    {
        $product = new Product(['item_price' => 100, 'currency' => 'USD']);

        $this->assertEquals('$100.00', $product->formatted_price);
    }

    public function test_formatted_old_price_returns_null_when_no_old_price(): void
    {
        $product = new Product(['item_price' => 50000, 'old_price' => null, 'currency' => 'XAF']);

        $this->assertNull($product->formatted_old_price);
    }

    public function test_formatted_old_price_returns_formatted_string(): void
    {
        $product = new Product(['item_price' => 50000, 'old_price' => 70000, 'currency' => 'XAF']);

        $this->assertEquals('70,000.00 FCFA', $product->formatted_old_price);
    }

    // ── Savings ──────────────────────────────────────────────────────────

    public function test_savings_amount_returns_difference_when_discounted(): void
    {
        $product = new Product(['item_price' => 50000, 'old_price' => 70000]);

        $this->assertEquals(20000.0, $product->savings_amount);
    }

    public function test_savings_amount_returns_zero_when_no_old_price(): void
    {
        $product = new Product(['item_price' => 50000, 'old_price' => null]);

        $this->assertEquals(0, $product->savings_amount);
    }

    public function test_savings_amount_returns_zero_when_old_price_equals_price(): void
    {
        $product = new Product(['item_price' => 50000, 'old_price' => 50000]);

        $this->assertEquals(0, $product->savings_amount);
    }

    public function test_savings_percentage_calculates_correctly(): void
    {
        $product = new Product(['item_price' => 50000, 'old_price' => 100000]);

        $this->assertEquals(50, $product->savings_percentage);
    }

    public function test_savings_percentage_returns_zero_without_discount(): void
    {
        $product = new Product(['item_price' => 50000, 'old_price' => null]);

        $this->assertEquals(0, $product->savings_percentage);
    }

    // ── Stock ────────────────────────────────────────────────────────────

    public function test_in_stock_returns_true_when_quantity_positive(): void
    {
        $product = new Product(['stock_quantity' => 5]);

        $this->assertTrue($product->is_in_stock);
    }

    public function test_in_stock_returns_false_when_quantity_zero(): void
    {
        $product = new Product(['stock_quantity' => 0]);

        $this->assertFalse($product->is_in_stock);
    }

    // ── Boolean casts ────────────────────────────────────────────────────

    public function test_category_flags_cast_to_boolean(): void
    {
        $product = new Product([
            'is_top_sale'      => 1,
            'is_special_price' => 0,
            'is_new_arrival'   => true,
            'is_fairly_used'   => false,
        ]);

        $this->assertTrue($product->is_top_sale);
        $this->assertFalse($product->is_special_price);
        $this->assertTrue($product->is_new_arrival);
        $this->assertFalse($product->is_fairly_used);
    }
}
