<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        return User::factory()->create(['is_admin' => true]);
    }

    private function regularUser(): User
    {
        return User::factory()->create(['is_admin' => false]);
    }

    // ── Middleware ────────────────────────────────────────────────────────

    public function test_guest_is_redirected_from_admin(): void
    {
        $this->get(route('admin.dashboard'))->assertRedirect(route('login'));
    }

    public function test_non_admin_is_redirected_from_admin(): void
    {
        $this->actingAs($this->regularUser())
            ->get(route('admin.dashboard'))
            ->assertRedirect(route('login'));
    }

    public function test_admin_can_access_dashboard(): void
    {
        $this->actingAs($this->admin())
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertViewIs('admin.dashboard');
    }

    // ── Products ──────────────────────────────────────────────────────────

    public function test_admin_can_view_product_list(): void
    {
        $product = Product::factory()->create(['item_name' => 'Admin Test Phone']);

        $this->actingAs($this->admin())
            ->get(route('admin.products.index'))
            ->assertOk()
            ->assertSee('Admin Test Phone');
    }

    public function test_admin_can_create_product(): void
    {
        $this->actingAs($this->admin())
            ->post(route('admin.products.store'), [
                'item_name'        => 'New Samsung Phone',
                'item_brand'       => 'Samsung',
                'item_price'       => '250000',
                'currency'         => 'XAF',
                'item_description' => 'A great smartphone for daily use.',
                'stock_quantity'   => '10',
            ])
            ->assertRedirect(route('admin.products.index'));

        $this->assertDatabaseHas('product', ['item_name' => 'New Samsung Phone']);
    }

    public function test_create_product_validates_required_fields(): void
    {
        $this->actingAs($this->admin())
            ->post(route('admin.products.store'), [])
            ->assertSessionHasErrors(['item_name', 'item_brand', 'item_price', 'item_description']);
    }

    public function test_admin_can_view_edit_product_form(): void
    {
        $product = Product::factory()->create();

        $this->actingAs($this->admin())
            ->get(route('admin.products.edit', $product))
            ->assertOk()
            ->assertViewIs('admin.products.edit');
    }

    public function test_admin_can_update_product(): void
    {
        $product = Product::factory()->create();

        $this->actingAs($this->admin())
            ->put(route('admin.products.update', $product), [
                'item_name'        => 'Updated Name',
                'item_brand'       => $product->item_brand,
                'item_price'       => $product->item_price,
                'currency'         => $product->currency,
                'item_description' => $product->item_description,
                'stock_quantity'   => $product->stock_quantity,
            ])
            ->assertRedirect(route('admin.products.index'));

        $this->assertDatabaseHas('product', ['item_id' => $product->item_id, 'item_name' => 'Updated Name']);
    }

    public function test_admin_can_delete_product(): void
    {
        $product = Product::factory()->create();

        $this->actingAs($this->admin())
            ->delete(route('admin.products.destroy', $product))
            ->assertRedirect(route('admin.products.index'));

        $this->assertDatabaseMissing('product', ['item_id' => $product->item_id]);
    }

    // ── Orders ────────────────────────────────────────────────────────────

    public function test_admin_can_view_orders(): void
    {
        $this->actingAs($this->admin())
            ->get(route('admin.orders.index'))
            ->assertOk()
            ->assertViewIs('admin.orders.index');
    }

    public function test_admin_can_update_order_status(): void
    {
        $user    = User::factory()->create();
        $product = Product::factory()->create(['item_price' => 50000]);
        $order   = Order::create([
            'order_number' => 'BL-20250101-TEST',
            'user_id'      => $user->id,
            'total_amount' => 50000,
            'currency'     => 'XAF',
            'status'       => 'pending',
        ]);
        OrderItem::create([
            'order_id' => $order->id,
            'item_id'  => $product->item_id,
            'quantity' => 1,
            'price'    => 50000,
        ]);

        $this->actingAs($this->admin())
            ->patch(route('admin.orders.update-status', $order), ['status' => 'completed'])
            ->assertRedirect();

        $this->assertDatabaseHas('orders', ['id' => $order->id, 'status' => 'completed']);
    }

    // ── Users ─────────────────────────────────────────────────────────────

    public function test_admin_can_view_users(): void
    {
        $this->actingAs($this->admin())
            ->get(route('admin.users.index'))
            ->assertOk()
            ->assertViewIs('admin.users.index');
    }

    public function test_admin_can_toggle_user_status(): void
    {
        $admin = $this->admin();
        $user  = User::factory()->create(['is_active' => true]);

        $this->actingAs($admin)
            ->patch(route('admin.users.update-status', $user))
            ->assertRedirect();

        $this->assertDatabaseHas('users', ['id' => $user->id, 'is_active' => false]);
    }

    public function test_admin_cannot_deactivate_self(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin)
            ->patch(route('admin.users.update-status', $admin))
            ->assertRedirect()
            ->assertSessionHas('error');

        // Status unchanged
        $this->assertDatabaseHas('users', ['id' => $admin->id, 'is_active' => true]);
    }

    public function test_admin_can_delete_user(): void
    {
        $admin = $this->admin();
        $user  = User::factory()->create();

        $this->actingAs($admin)
            ->delete(route('admin.users.destroy', $user))
            ->assertRedirect();

        $this->assertDatabaseMissing('users', ['id' => $user->id]);
    }

    public function test_admin_cannot_delete_self(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin)
            ->delete(route('admin.users.destroy', $admin))
            ->assertRedirect()
            ->assertSessionHas('error');

        $this->assertDatabaseHas('users', ['id' => $admin->id]);
    }
}
