<?php

namespace Tests\Unit\Models;

use App\Models\Cart;
use App\Models\Product;
use Tests\TestCase;

class CartModelTest extends TestCase
{
    public function test_line_total_multiplies_quantity_by_price(): void
    {
        $product = new Product(['item_price' => 50000]);
        $cart    = new Cart(['quantity' => 3]);
        $cart->setRelation('product', $product);

        $this->assertEquals(150000.0, $cart->line_total);
    }

    public function test_line_total_returns_zero_when_product_is_null(): void
    {
        $cart = new Cart(['quantity' => 2]);
        $cart->setRelation('product', null);

        $this->assertEquals(0.0, $cart->line_total);
    }

    public function test_quantity_casts_to_integer(): void
    {
        $cart = new Cart(['quantity' => '5']);

        $this->assertIsInt($cart->quantity);
        $this->assertEquals(5, $cart->quantity);
    }
}
