<?php

namespace Tests\Feature;

use App\Models\Cart;
use App\Models\Product;
use App\Models\User;
use App\Models\Wishlist;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class WishlistTest extends TestCase
{
    use RefreshDatabase;

    public function test_add_to_wishlist_requires_authentication(): void
    {
        $product = Product::factory()->create();

        $this->postJson(route('wishlist.add'), ['item_id' => $product->item_id])
            ->assertUnauthorized();
    }

    public function test_authenticated_user_can_add_to_wishlist(): void
    {
        $user    = User::factory()->create();
        $product = Product::factory()->create();

        $this->actingAs($user)
            ->postJson(route('wishlist.add'), ['item_id' => $product->item_id])
            ->assertJson(['success' => true]);

        $this->assertDatabaseHas('wishlist', [
            'user_id' => $user->id,
            'item_id' => $product->item_id,
        ]);
    }

    public function test_adding_duplicate_to_wishlist_is_idempotent(): void
    {
        $user    = User::factory()->create();
        $product = Product::factory()->create();

        $this->actingAs($user)->postJson(route('wishlist.add'), ['item_id' => $product->item_id]);
        $this->actingAs($user)->postJson(route('wishlist.add'), ['item_id' => $product->item_id])
            ->assertJson(['success' => true]);

        $this->assertEquals(1, Wishlist::where('user_id', $user->id)->where('item_id', $product->item_id)->count());
    }

    public function test_user_can_remove_from_wishlist(): void
    {
        $user    = User::factory()->create();
        $product = Product::factory()->create();
        Wishlist::create(['user_id' => $user->id, 'item_id' => $product->item_id]);

        $this->actingAs($user)
            ->deleteJson(route('wishlist.remove', $product->item_id))
            ->assertJson(['success' => true]);

        $this->assertDatabaseMissing('wishlist', ['user_id' => $user->id, 'item_id' => $product->item_id]);
    }

    public function test_move_to_cart_transfers_item(): void
    {
        $user    = User::factory()->create();
        $product = Product::factory()->create();
        Wishlist::create(['user_id' => $user->id, 'item_id' => $product->item_id]);

        $this->actingAs($user)
            ->postJson(route('wishlist.move-to-cart', $product->item_id))
            ->assertJson(['success' => true]);

        $this->assertDatabaseMissing('wishlist', ['user_id' => $user->id, 'item_id' => $product->item_id]);
        $this->assertDatabaseHas('cart', ['user_id' => $user->id, 'item_id' => $product->item_id]);
    }
}
