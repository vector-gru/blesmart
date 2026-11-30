<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\ProductReview;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProductReviewTest extends TestCase
{
    use RefreshDatabase;

    // ── Authentication guard ─────────────────────────────────────────────────

    public function test_guest_cannot_submit_review(): void
    {
        $product = Product::factory()->create(['is_active' => true]);

        $this->post(route('product.review.store', $product->item_id), ['comment' => 'Great product!'])
             ->assertRedirect(route('login'));
    }

    // ── Happy path ───────────────────────────────────────────────────────────

    public function test_authenticated_user_can_submit_review(): void
    {
        $user    = User::factory()->create();
        $product = Product::factory()->create(['is_active' => true]);

        $this->actingAs($user)
             ->post(route('product.review.store', $product->item_id), ['comment' => 'Great product!'])
             ->assertRedirect();

        $this->assertDatabaseHas('product_reviews', [
            'item_id'     => $product->item_id,
            'user_id'     => $user->id,
            'comment'     => 'Great product!',
            'is_approved' => false,
        ]);
    }

    public function test_new_review_is_pending_by_default(): void
    {
        $user    = User::factory()->create();
        $product = Product::factory()->create(['is_active' => true]);

        $this->actingAs($user)
             ->post(route('product.review.store', $product->item_id), ['comment' => 'Looks good.']);

        $this->assertDatabaseHas('product_reviews', [
            'item_id'     => $product->item_id,
            'is_approved' => false,
        ]);
    }

    // ── Validation ───────────────────────────────────────────────────────────

    public function test_comment_is_required(): void
    {
        $user    = User::factory()->create();
        $product = Product::factory()->create(['is_active' => true]);

        $this->actingAs($user)
             ->post(route('product.review.store', $product->item_id), ['comment' => ''])
             ->assertSessionHasErrors('comment');
    }

    public function test_comment_must_be_at_least_5_characters(): void
    {
        $user    = User::factory()->create();
        $product = Product::factory()->create(['is_active' => true]);

        $this->actingAs($user)
             ->post(route('product.review.store', $product->item_id), ['comment' => 'Ok'])
             ->assertSessionHasErrors('comment');
    }

    // ── Update existing review ───────────────────────────────────────────────

    public function test_user_can_edit_their_own_review(): void
    {
        $user    = User::factory()->create();
        $product = Product::factory()->create(['is_active' => true]);

        $this->actingAs($user)
             ->post(route('product.review.store', $product->item_id), ['comment' => 'First version.']);
        $this->actingAs($user)
             ->post(route('product.review.store', $product->item_id), ['comment' => 'Updated version.']);

        $this->assertDatabaseCount('product_reviews', 1);
        $this->assertDatabaseHas('product_reviews', [
            'comment' => 'Updated version.',
        ]);
    }

    public function test_editing_a_review_resets_approval(): void
    {
        $user    = User::factory()->create();
        $product = Product::factory()->create(['is_active' => true]);
        $admin   = User::factory()->create(['is_admin' => true]);

        // Submit and manually approve
        $this->actingAs($user)
             ->post(route('product.review.store', $product->item_id), ['comment' => 'Original.']);

        $review = ProductReview::first();
        $this->actingAs($admin)
             ->patchJson(route('admin.reviews.approve', $review))
             ->assertOk();

        $this->assertDatabaseHas('product_reviews', ['is_approved' => true]);

        // Edit — should revert to pending
        $this->actingAs($user)
             ->post(route('product.review.store', $product->item_id), ['comment' => 'Edited version.']);

        $this->assertDatabaseHas('product_reviews', [
            'comment'     => 'Edited version.',
            'is_approved' => false,
        ]);
    }

    // ── Admin approval ───────────────────────────────────────────────────────

    public function test_admin_can_approve_review(): void
    {
        $admin   = User::factory()->create(['is_admin' => true]);
        $user    = User::factory()->create();
        $product = Product::factory()->create(['is_active' => true]);

        $review = ProductReview::create([
            'item_id' => $product->item_id,
            'user_id' => $user->id,
            'comment' => 'Very happy with this purchase.',
        ]); // is_approved defaults to false

        $this->actingAs($admin)
             ->patchJson(route('admin.reviews.approve', $review))
             ->assertOk()
             ->assertJson(['is_approved' => true]);

        $this->assertDatabaseHas('product_reviews', [
            'id'          => $review->id,
            'is_approved' => true,
        ]);
    }

    public function test_admin_can_delete_review(): void
    {
        $admin   = User::factory()->create(['is_admin' => true]);
        $user    = User::factory()->create();
        $product = Product::factory()->create(['is_active' => true]);

        $review = ProductReview::create([
            'item_id' => $product->item_id,
            'user_id' => $user->id,
            'comment' => 'Spam content.',
        ]); // is_approved defaults to false

        $this->actingAs($admin)
             ->delete(route('admin.reviews.destroy', $review))
             ->assertRedirect();

        $this->assertDatabaseMissing('product_reviews', ['id' => $review->id]);
    }

    public function test_non_admin_cannot_access_reviews_panel(): void
    {
        $user = User::factory()->create(['is_admin' => false]);

        $this->actingAs($user)
             ->get(route('admin.reviews.index'))
             ->assertRedirect();
    }

    // ── Public visibility ────────────────────────────────────────────────────

    public function test_product_page_shows_approved_reviews(): void
    {
        $user    = User::factory()->create();
        $product = Product::factory()->create(['is_active' => true]);

        $review = ProductReview::create([
            'item_id' => $product->item_id,
            'user_id' => $user->id,
            'comment' => 'Absolutely love this!',
        ]);
        $review->is_approved = true;
        $review->save();

        $this->get(route('product.show', $product->item_id))
             ->assertOk()
             ->assertSee('Absolutely love this!');
    }

    public function test_product_page_does_not_show_pending_reviews_to_other_users(): void
    {
        [$author, $visitor] = User::factory()->count(2)->create();
        $product = Product::factory()->create(['is_active' => true]);

        $review = ProductReview::create([
            'item_id' => $product->item_id,
            'user_id' => $author->id,
            'comment' => 'Secret pending review.',
        ]); // is_approved stays false

        // Another logged-in user should NOT see the pending review
        $this->actingAs($visitor)
             ->get(route('product.show', $product->item_id))
             ->assertOk()
             ->assertDontSee('Secret pending review.');
    }

    public function test_author_sees_their_own_pending_review(): void
    {
        $user    = User::factory()->create();
        $product = Product::factory()->create(['is_active' => true]);

        $this->actingAs($user)
             ->post(route('product.review.store', $product->item_id), ['comment' => 'My pending comment.']);

        // The author sees their own review immediately (no "pending" language shown to them)
        $this->actingAs($user)
             ->get(route('product.show', $product->item_id))
             ->assertOk()
             ->assertSee('My pending comment.')
             ->assertDontSee('pending approval')
             ->assertDontSee('awaiting');
    }
}
