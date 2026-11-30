<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\ProductRating;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProductRatingTest extends TestCase
{
    use RefreshDatabase;

    // ── Authentication guard ─────────────────────────────────────────────────

    public function test_guest_cannot_rate_product(): void
    {
        $product = Product::factory()->create(['is_active' => true]);

        $this->postJson(route('product.rate', $product->item_id), ['rating' => 4])
             ->assertUnauthorized();
    }

    // ── Happy path ───────────────────────────────────────────────────────────

    public function test_authenticated_user_can_rate_product(): void
    {
        $user    = User::factory()->create();
        $product = Product::factory()->create(['is_active' => true]);

        $this->actingAs($user)
             ->postJson(route('product.rate', $product->item_id), ['rating' => 4])
             ->assertOk()
             ->assertJsonStructure(['average', 'count']);

        $this->assertDatabaseHas('product_ratings', [
            'item_id' => $product->item_id,
            'user_id' => $user->id,
            'rating'  => 4,
        ]);
    }

    public function test_average_and_count_are_returned_in_response(): void
    {
        $user    = User::factory()->create();
        $product = Product::factory()->create(['is_active' => true]);

        $response = $this->actingAs($user)
             ->postJson(route('product.rate', $product->item_id), ['rating' => 5]);

        $response->assertOk()
                 ->assertJson(['average' => 5.0, 'count' => 1]);
    }

    // ── Validation ───────────────────────────────────────────────────────────

    public function test_rating_above_five_is_rejected(): void
    {
        $user    = User::factory()->create();
        $product = Product::factory()->create(['is_active' => true]);

        $this->actingAs($user)
             ->postJson(route('product.rate', $product->item_id), ['rating' => 6])
             ->assertUnprocessable();
    }

    public function test_rating_below_one_is_rejected(): void
    {
        $user    = User::factory()->create();
        $product = Product::factory()->create(['is_active' => true]);

        $this->actingAs($user)
             ->postJson(route('product.rate', $product->item_id), ['rating' => 0])
             ->assertUnprocessable();
    }

    public function test_rating_must_be_an_integer(): void
    {
        $user    = User::factory()->create();
        $product = Product::factory()->create(['is_active' => true]);

        $this->actingAs($user)
             ->postJson(route('product.rate', $product->item_id), ['rating' => 3.5])
             ->assertUnprocessable();
    }

    // ── Update existing rating ───────────────────────────────────────────────

    public function test_user_can_update_their_existing_rating(): void
    {
        $user    = User::factory()->create();
        $product = Product::factory()->create(['is_active' => true]);

        $this->actingAs($user)
             ->postJson(route('product.rate', $product->item_id), ['rating' => 2]);
        $this->actingAs($user)
             ->postJson(route('product.rate', $product->item_id), ['rating' => 5]);

        // Only one row — no duplicate
        $this->assertDatabaseCount('product_ratings', 1);
        $this->assertDatabaseHas('product_ratings', [
            'item_id' => $product->item_id,
            'user_id' => $user->id,
            'rating'  => 5,
        ]);
    }

    // ── Average computation ──────────────────────────────────────────────────

    public function test_average_is_computed_correctly_across_multiple_users(): void
    {
        [$u1, $u2] = User::factory()->count(2)->create();
        $product   = Product::factory()->create([
            'is_active'           => true,
            'admin_rating_weight' => 0,
        ]);

        $this->actingAs($u1)->postJson(route('product.rate', $product->item_id), ['rating' => 4]);
        $this->actingAs($u2)->postJson(route('product.rate', $product->item_id), ['rating' => 2]);

        $product->refresh();

        $this->assertEquals(3.0, $product->rating_average);
        $this->assertEquals(2, $product->rating_count);
    }

    public function test_denormalised_columns_are_persisted(): void
    {
        $user    = User::factory()->create();
        $product = Product::factory()->create(['is_active' => true]);

        $this->actingAs($user)
             ->postJson(route('product.rate', $product->item_id), ['rating' => 3]);

        $this->assertDatabaseHas('product', [
            'item_id'      => $product->item_id,
            'rating_count' => 1,
        ]);

        $fresh = Product::find($product->item_id);
        $this->assertEquals(3.0, $fresh->rating_average);
    }

    // ── Admin rating boost ───────────────────────────────────────────────────

    public function test_admin_rating_boost_is_factored_into_average(): void
    {
        $user    = User::factory()->create();
        $product = Product::factory()->create([
            'is_active'           => true,
            // 10 phantom 5.0-star votes — should push average toward 5
            'admin_rating_score'  => 5.0,
            'admin_rating_weight' => 10,
        ]);

        // One real 1-star vote
        $this->actingAs($user)
             ->postJson(route('product.rate', $product->item_id), ['rating' => 1]);

        $product->refresh();

        // (1×1 + 5.0×10) / (1+10) = 51/11 ≈ 4.64
        $this->assertEqualsWithDelta(4.64, $product->rating_average, 0.01);
        $this->assertEquals(1, $product->rating_count); // only real votes counted
    }

    public function test_no_boost_gives_pure_user_average(): void
    {
        $user    = User::factory()->create();
        $product = Product::factory()->create([
            'is_active'           => true,
            'admin_rating_score'  => 5.0,
            'admin_rating_weight' => 0, // weight = 0 means boost is off
        ]);

        $this->actingAs($user)
             ->postJson(route('product.rate', $product->item_id), ['rating' => 3]);

        $product->refresh();
        $this->assertEquals(3.0, $product->rating_average);
    }
}
