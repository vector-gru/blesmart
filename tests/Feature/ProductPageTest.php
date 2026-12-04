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

    // ── Policy / trust badges ─────────────────────────────────────────────────

    public function test_product_page_shows_all_three_policy_badges_by_default(): void
    {
        $product = Product::factory()->create();

        $this->get(route('product.show', $product->item_id))
             ->assertSee('fa-retweet',      false)   // replacement
             ->assertSee('fa-truck',        false)   // delivery
             ->assertSee('fa-check-double', false);  // quality
    }

    public function test_replacement_badge_is_hidden_when_policy_disabled(): void
    {
        $product = Product::factory()->create(['policy_replacement' => false]);

        $this->get(route('product.show', $product->item_id))
             ->assertDontSee('fa-retweet',   false)
             ->assertSee('fa-truck',         false)
             ->assertSee('fa-check-double',  false);
    }

    public function test_delivery_badge_is_hidden_when_policy_disabled(): void
    {
        $product = Product::factory()->create(['policy_delivery' => false]);

        $this->get(route('product.show', $product->item_id))
             ->assertSee('fa-retweet',      false)
             ->assertDontSee('fa-truck',    false)
             ->assertSee('fa-check-double', false);
    }

    public function test_quality_badge_is_hidden_when_policy_disabled(): void
    {
        $product = Product::factory()->create(['policy_quality' => false]);

        $this->get(route('product.show', $product->item_id))
             ->assertSee('fa-retweet',           false)
             ->assertSee('fa-truck',             false)
             ->assertDontSee('fa-check-double',  false);
    }

    public function test_all_badges_hidden_when_all_policies_disabled(): void
    {
        $product = Product::factory()->create([
            'policy_replacement' => false,
            'policy_delivery'    => false,
            'policy_quality'     => false,
        ]);

        $this->get(route('product.show', $product->item_id))
             ->assertDontSee('fa-retweet',      false)
             ->assertDontSee('fa-truck',        false)
             ->assertDontSee('fa-check-double', false);
    }

    // ── Buy on WhatsApp button ────────────────────────────────────────────────

    public function test_buy_on_whatsapp_button_is_visible_to_guests(): void
    {
        $product = Product::factory()->create();

        $this->get(route('product.show', $product->item_id))
             ->assertSee('Buy on WhatsApp')
             ->assertSee('wa.me/', false);
    }

    public function test_buy_on_whatsapp_button_is_visible_to_authenticated_users(): void
    {
        $user    = User::factory()->create();
        $product = Product::factory()->create();

        $this->actingAs($user)
             ->get(route('product.show', $product->item_id))
             ->assertSee('Buy on WhatsApp')
             ->assertSee('wa.me/', false);
    }

    public function test_buy_on_whatsapp_link_contains_product_name_in_message(): void
    {
        $product = Product::factory()->create(['item_name' => 'UniqueProductXYZ123']);

        $response = $this->get(route('product.show', $product->item_id));
        $html     = $response->getContent();

        // The WhatsApp URL encodes the message; the product name must appear
        // in a URL-encoded form somewhere in the href
        $this->assertStringContainsString('UniqueProductXYZ123', urldecode($html));
    }
}
