<?php

namespace Tests\Feature;

use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HomeTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_page_loads_for_guest(): void
    {
        $this->get('/')->assertOk()->assertViewIs('home.index');
    }

    public function test_home_page_contains_product_sections(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('Top Sale')
            ->assertSee('Special Price')
            ->assertSee('New Arrivals');
    }

    public function test_home_page_shows_top_sale_products(): void
    {
        $product = Product::factory()->topSale()->create(['item_name' => 'Galaxy S22']);

        $this->get('/')->assertOk()->assertSee('Galaxy S22');
    }

    public function test_home_page_shows_empty_message_when_no_products(): void
    {
        $this->get('/')->assertOk()->assertSee('No products found');
    }

    public function test_home_page_loads_when_authenticated(): void
    {
        $user = \App\Models\User::factory()->create();

        $this->actingAs($user)->get('/')->assertOk();
    }
}
