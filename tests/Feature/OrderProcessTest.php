<?php

namespace Tests\Feature;

use App\Models\Cart;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OrderProcessTest extends TestCase
{
    use RefreshDatabase;

    public function test_process_order_requires_authentication(): void
    {
        $this->postJson(route('order.process'))->assertUnauthorized();
    }

    public function test_process_order_returns_422_when_cart_is_empty(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->postJson(route('order.process'))
            ->assertUnprocessable()
            ->assertJsonPath('error', 'Your cart is empty.');
    }

    public function test_process_order_creates_order_and_clears_cart(): void
    {
        $user    = User::factory()->create(['phone_number' => '+237678000000']);
        $product = Product::factory()->create(['item_price' => 50000, 'currency' => 'XAF']);
        Cart::create(['user_id' => $user->id, 'item_id' => $product->item_id, 'quantity' => 2]);

        $response = $this->actingAs($user)
            ->postJson(route('order.process'));

        $response->assertOk()
            ->assertJsonStructure(['success', 'order_number', 'whatsapp_url', 'message']);

        $this->assertTrue($response->json('success'));
        $this->assertStringStartsWith('BL-', $response->json('order_number'));
        $this->assertStringContainsString('wa.me', $response->json('whatsapp_url'));

        // Order exists in DB
        $this->assertDatabaseHas('orders', [
            'user_id'      => $user->id,
            'total_amount' => '100000.00',
            'status'       => 'pending',
        ]);

        // Cart is cleared
        $this->assertDatabaseMissing('cart', ['user_id' => $user->id]);
    }

    public function test_order_number_matches_pattern(): void
    {
        $user    = User::factory()->create();
        $product = Product::factory()->create(['item_price' => 10000, 'currency' => 'XAF']);
        Cart::create(['user_id' => $user->id, 'item_id' => $product->item_id, 'quantity' => 1]);

        $response = $this->actingAs($user)->postJson(route('order.process'));

        $this->assertMatchesRegularExpression(
            '/^BL-\d{8}-[A-Z0-9]{4}$/',
            $response->json('order_number')
        );
    }

    public function test_order_items_are_recorded(): void
    {
        $user    = User::factory()->create();
        $product = Product::factory()->create(['item_price' => 50000]);
        Cart::create(['user_id' => $user->id, 'item_id' => $product->item_id, 'quantity' => 3]);

        $this->actingAs($user)->postJson(route('order.process'));

        $order = Order::where('user_id', $user->id)->first();

        $this->assertDatabaseHas('order_items', [
            'order_id' => $order->id,
            'item_id'  => $product->item_id,
            'quantity' => 3,
            'price'    => '50000.00',
        ]);
    }
}
