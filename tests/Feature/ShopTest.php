<?php

namespace Tests\Feature;

use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ShopTest extends TestCase
{
    use RefreshDatabase;

    public function test_shop_page_loads(): void
    {
        $this->get(route('shop.index'))->assertOk()->assertViewIs('shop.index');
    }

    public function test_shop_page_shows_all_active_products(): void
    {
        Product::factory()->create(['item_name' => 'Galaxy S22']);
        Product::factory()->inactive()->create(['item_name' => 'Hidden Phone']);

        $this->get(route('shop.index'))
            ->assertSee('Galaxy S22')
            ->assertDontSee('Hidden Phone');
    }

    public function test_shop_search_returns_matching_products(): void
    {
        Product::factory()->create(['item_name' => 'Samsung Galaxy']);
        Product::factory()->create(['item_name' => 'Apple iPhone']);

        $this->get(route('shop.index', ['q' => 'Samsung']))
            ->assertSee('Samsung Galaxy')
            ->assertDontSee('Apple iPhone');
    }

    public function test_shop_search_matches_brand(): void
    {
        Product::factory()->create(['item_name' => 'Galaxy S22', 'item_brand' => 'Samsung']);
        Product::factory()->create(['item_name' => 'iPhone 13', 'item_brand' => 'Apple']);

        $this->get(route('shop.index', ['q' => 'Apple']))
            ->assertSee('iPhone 13')
            ->assertDontSee('Galaxy S22');
    }

    public function test_shop_filters_by_category(): void
    {
        Product::factory()->topSale()->create(['item_name' => 'Top Sale Phone']);
        Product::factory()->create(['item_name' => 'Regular Phone']);

        $this->get(route('shop.index', ['tag' => 'top_sale']))
            ->assertSee('Top Sale Phone')
            ->assertDontSee('Regular Phone');
    }

    public function test_shop_shows_no_results_message_when_empty(): void
    {
        $this->get(route('shop.index', ['q' => 'xyznonexistent']))
            ->assertOk()
            ->assertSee('No products found');
    }

    public function test_shop_shows_product_count(): void
    {
        Product::factory()->count(3)->create();

        $this->get(route('shop.index'))->assertSee('3')->assertSee('products found');
    }

    // ── My Orders ─────────────────────────────────────────────────────────────

    public function test_my_orders_requires_authentication(): void
    {
        $this->get(route('orders.my'))->assertRedirect(route('login'));
    }

    public function test_my_orders_page_loads_for_authenticated_user(): void
    {
        $user = \App\Models\User::factory()->create();

        $this->actingAs($user)
            ->get(route('orders.my'))
            ->assertOk()
            ->assertViewIs('orders.my-orders');
    }

    public function test_my_orders_shows_empty_state_when_no_orders(): void
    {
        $user = \App\Models\User::factory()->create();

        $this->actingAs($user)
            ->get(route('orders.my'))
            ->assertSee('No orders yet');
    }
}
