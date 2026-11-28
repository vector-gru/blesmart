<?php

namespace Tests\Feature;

use App\Models\Cart;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CartFeatureTest extends TestCase
{
    use RefreshDatabase;

    // ── Cart index (public) ───────────────────────────────────────────────

    public function test_cart_page_loads_for_guest(): void
    {
        $this->get(route('cart.index'))->assertOk()->assertViewIs('cart.index');
    }

    public function test_cart_page_shows_empty_state_for_guest(): void
    {
        $this->get(route('cart.index'))->assertOk()->assertSee('Your cart is empty');
    }

    public function test_cart_page_loads_for_authenticated_user(): void
    {
        $this->actingAs(User::factory()->create())
            ->get(route('cart.index'))
            ->assertOk();
    }

    // ── Add to cart ───────────────────────────────────────────────────────

    public function test_add_to_cart_requires_authentication(): void
    {
        $product = Product::factory()->create();

        $this->postJson(route('cart.add'), ['item_id' => $product->item_id])
            ->assertUnauthorized();
    }

    public function test_authenticated_user_can_add_product_to_cart(): void
    {
        $user    = User::factory()->create();
        $product = Product::factory()->create();

        $this->actingAs($user)
            ->postJson(route('cart.add'), ['item_id' => $product->item_id])
            ->assertJson(['success' => true]);

        $this->assertDatabaseHas('cart', [
            'user_id' => $user->id,
            'item_id' => $product->item_id,
            'quantity' => 1,
        ]);
    }

    public function test_adding_same_product_twice_increments_quantity(): void
    {
        $user    = User::factory()->create();
        $product = Product::factory()->create();

        $this->actingAs($user)->postJson(route('cart.add'), ['item_id' => $product->item_id]);
        $this->actingAs($user)->postJson(route('cart.add'), ['item_id' => $product->item_id]);

        $this->assertDatabaseHas('cart', [
            'user_id' => $user->id,
            'item_id' => $product->item_id,
            'quantity' => 2,
        ]);
    }

    public function test_add_to_cart_validates_item_id(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->postJson(route('cart.add'), ['item_id' => 99999])
            ->assertUnprocessable();
    }

    // ── Remove from cart ──────────────────────────────────────────────────

    public function test_user_can_remove_item_from_cart(): void
    {
        $user    = User::factory()->create();
        $product = Product::factory()->create();
        Cart::create(['user_id' => $user->id, 'item_id' => $product->item_id, 'quantity' => 1]);

        $this->actingAs($user)
            ->deleteJson(route('cart.remove', $product->item_id))
            ->assertJson(['success' => true]);

        $this->assertDatabaseMissing('cart', [
            'user_id' => $user->id,
            'item_id' => $product->item_id,
        ]);
    }

    // ── Update quantity ───────────────────────────────────────────────────

    public function test_user_can_increase_cart_item_quantity(): void
    {
        $user    = User::factory()->create();
        $product = Product::factory()->create();
        Cart::create(['user_id' => $user->id, 'item_id' => $product->item_id, 'quantity' => 1]);

        $response = $this->actingAs($user)
            ->patchJson(route('cart.update', $product->item_id), ['action' => 'increase']);

        $response->assertJson(['success' => true, 'quantity' => 2]);
        $this->assertDatabaseHas('cart', ['user_id' => $user->id, 'quantity' => 2]);
    }

    public function test_decreasing_to_zero_removes_cart_item(): void
    {
        $user    = User::factory()->create();
        $product = Product::factory()->create();
        Cart::create(['user_id' => $user->id, 'item_id' => $product->item_id, 'quantity' => 1]);

        $this->actingAs($user)
            ->patchJson(route('cart.update', $product->item_id), ['action' => 'decrease'])
            ->assertJson(['success' => true, 'removed' => true]);

        $this->assertDatabaseMissing('cart', ['user_id' => $user->id, 'item_id' => $product->item_id]);
    }

    public function test_quantity_cannot_exceed_ten(): void
    {
        $user    = User::factory()->create();
        $product = Product::factory()->create();
        Cart::create(['user_id' => $user->id, 'item_id' => $product->item_id, 'quantity' => 10]);

        $this->actingAs($user)
            ->patchJson(route('cart.update', $product->item_id), ['action' => 'increase'])
            ->assertUnprocessable();
    }

    // ── Get cart data ─────────────────────────────────────────────────────

    public function test_get_cart_data_returns_json(): void
    {
        $user    = User::factory()->create();
        $product = Product::factory()->create(['item_name' => 'Test Phone', 'item_price' => 50000]);
        Cart::create(['user_id' => $user->id, 'item_id' => $product->item_id, 'quantity' => 2]);

        $this->actingAs($user)
            ->getJson(route('cart.data'))
            ->assertOk()
            ->assertJson(['success' => true])
            ->assertJsonPath('item_count', 2)
            ->assertJsonPath('cart_total', 100000);
    }

    // ── Save for later ────────────────────────────────────────────────────

    public function test_save_for_later_moves_item_to_wishlist(): void
    {
        $user    = User::factory()->create();
        $product = Product::factory()->create();
        Cart::create(['user_id' => $user->id, 'item_id' => $product->item_id, 'quantity' => 1]);

        $this->actingAs($user)
            ->postJson(route('cart.save-for-later', $product->item_id))
            ->assertJson(['success' => true]);

        $this->assertDatabaseMissing('cart', ['user_id' => $user->id, 'item_id' => $product->item_id]);
        $this->assertDatabaseHas('wishlist', ['user_id' => $user->id, 'item_id' => $product->item_id]);
    }
}
