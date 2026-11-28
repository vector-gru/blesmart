<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProductPageTest extends TestCase
{
    use RefreshDatabase;

    public function test_product_page_loads_for_active_product(): void
    {
        $product = Product::factory()->create(['item_name' => 'Galaxy S22']);

        $this->get(route('product.show', $product->item_id))
            ->assertOk()
            ->assertViewIs('products.show')
            ->assertSee('Galaxy S22');
    }

    public function test_product_page_returns_404_for_inactive_product(): void
    {
        $product = Product::factory()->inactive()->create();

        $this->get(route('product.show', $product->item_id))->assertNotFound();
    }

    public function test_product_page_returns_404_for_nonexistent_product(): void
    {
        $this->get(route('product.show', 99999))->assertNotFound();
    }

    public function test_product_page_shows_stock_status(): void
    {
        $inStock    = Product::factory()->create(['stock_quantity' => 5]);
        $outOfStock = Product::factory()->outOfStock()->create();

        $this->get(route('product.show', $inStock->item_id))->assertSee('In Stock');
        $this->get(route('product.show', $outOfStock->item_id))->assertSee('Out of Stock');
    }

    public function test_product_page_shows_add_to_cart_button_for_authenticated_user(): void
    {
        $user    = User::factory()->create();
        $product = Product::factory()->create();

        $this->actingAs($user)
            ->get(route('product.show', $product->item_id))
            ->assertSee('add-to-cart-btn', false);
    }

    public function test_product_page_redirects_guest_cart_buttons_to_login(): void
    {
        $product = Product::factory()->create();

        $this->get(route('product.show', $product->item_id))
            ->assertSee(route('login'));
    }
}
