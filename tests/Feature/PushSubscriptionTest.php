<?php

namespace Tests\Feature;

use App\Jobs\ProcessPushBatchJob;
use App\Jobs\SendNewProductPushJob;
use App\Models\Product;
use App\Models\PushSubscription;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Queue;
use Tests\TestCase;

class PushSubscriptionTest extends TestCase
{
    use RefreshDatabase;

    // ── Subscribe endpoint ────────────────────────────────────────────────────

    public function test_anonymous_visitor_can_subscribe(): void
    {
        $response = $this->postJson(route('push.subscribe'), [
            'endpoint'   => 'https://fcm.googleapis.com/fcm/send/fake-endpoint-anon',
            'public_key' => 'BNcRdreALRFXTkOOUHK1EtK2wtaz5Ry4YfYCA_0QTpQtUbV',
            'auth_token' => 'tBHItJI5svbpez7KI4CCXg',
        ]);

        $response->assertCreated();

        $this->assertDatabaseHas('push_subscriptions', [
            'endpoint'       => 'https://fcm.googleapis.com/fcm/send/fake-endpoint-anon',
            'user_id'        => null,
        ]);
    }

    public function test_authenticated_user_subscription_records_user_id(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->postJson(route('push.subscribe'), [
            'endpoint'   => 'https://fcm.googleapis.com/fcm/send/fake-endpoint-auth',
            'public_key' => 'BNcRdreALRFXTkOOUHK1EtK2wtaz5Ry4YfYCA_0QTpQtUbV',
            'auth_token' => 'tBHItJI5svbpez7KI4CCXg',
        ]);

        $this->assertDatabaseHas('push_subscriptions', [
            'endpoint' => 'https://fcm.googleapis.com/fcm/send/fake-endpoint-auth',
            'user_id'  => $user->id,
        ]);
    }

    public function test_subscribing_same_endpoint_twice_creates_one_record(): void
    {
        $payload = [
            'endpoint'   => 'https://fcm.googleapis.com/fcm/send/duplicate-endpoint',
            'public_key' => 'BNcRdreALRFXTkOOUHK1EtK2wtaz5Ry4YfYCA_0QTpQtUbV',
            'auth_token' => 'tBHItJI5svbpez7KI4CCXg',
        ];

        $this->postJson(route('push.subscribe'), $payload)->assertCreated();
        $this->postJson(route('push.subscribe'), $payload)->assertCreated();

        $this->assertDatabaseCount('push_subscriptions', 1);
    }

    public function test_subscribe_validates_required_fields(): void
    {
        $this->postJson(route('push.subscribe'), [])
             ->assertUnprocessable()
             ->assertJsonValidationErrors(['endpoint', 'public_key', 'auth_token']);
    }

    public function test_subscribe_validates_content_encoding_enum(): void
    {
        $this->postJson(route('push.subscribe'), [
            'endpoint'         => 'https://fcm.googleapis.com/fcm/send/x',
            'public_key'       => 'BNcRdreALRFXTkOOUHK1EtK2wtaz5Ry4YfYCA_0QTpQtUbV',
            'auth_token'       => 'tBHItJI5svbpez7KI4CCXg',
            'content_encoding' => 'invalid_encoding',
        ])->assertUnprocessable()
          ->assertJsonValidationErrors(['content_encoding']);
    }

    public function test_subscription_defaults_content_encoding_to_aes128gcm(): void
    {
        $this->postJson(route('push.subscribe'), [
            'endpoint'   => 'https://fcm.googleapis.com/fcm/send/encoding-test',
            'public_key' => 'BNcRdreALRFXTkOOUHK1EtK2wtaz5Ry4YfYCA_0QTpQtUbV',
            'auth_token' => 'tBHItJI5svbpez7KI4CCXg',
        ]);

        $this->assertDatabaseHas('push_subscriptions', [
            'endpoint'         => 'https://fcm.googleapis.com/fcm/send/encoding-test',
            'content_encoding' => 'aes128gcm',
        ]);
    }

    // ── Unsubscribe endpoint ──────────────────────────────────────────────────

    public function test_unsubscribe_deletes_subscription_by_endpoint(): void
    {
        $endpoint = 'https://fcm.googleapis.com/fcm/send/to-be-deleted';

        PushSubscription::create([
            'endpoint'      => $endpoint,
            'endpoint_hash' => PushSubscription::hashEndpoint($endpoint),
            'public_key'    => 'key',
            'auth_token'    => 'token',
        ]);

        $this->postJson(route('push.unsubscribe'), ['endpoint' => $endpoint])
             ->assertOk();

        $this->assertDatabaseMissing('push_subscriptions', ['endpoint' => $endpoint]);
    }

    public function test_unsubscribe_with_unknown_endpoint_returns_success(): void
    {
        $this->postJson(route('push.unsubscribe'), [
            'endpoint' => 'https://fcm.googleapis.com/fcm/send/nonexistent',
        ])->assertOk();
    }

    // ── Dispatcher job ────────────────────────────────────────────────────────

    public function test_dispatcher_job_skips_when_vapid_not_configured(): void
    {
        Queue::fake();
        config(['services.webpush.vapid_public_key'  => '']);
        config(['services.webpush.vapid_private_key' => '']);

        (new SendNewProductPushJob('Title', 'Body', 'https://example.com'))->handle();

        Queue::assertNothingPushed();
    }

    public function test_dispatcher_job_skips_when_no_subscribers(): void
    {
        Queue::fake();
        config(['services.webpush.vapid_public_key'  => 'fake-public-key']);
        config(['services.webpush.vapid_private_key' => 'fake-private-key']);

        // No PushSubscription rows in DB

        (new SendNewProductPushJob('Title', 'Body', 'https://example.com'))->handle();

        Queue::assertNothingPushed();
    }

    public function test_dispatcher_job_queues_one_batch_per_200_subscribers(): void
    {
        Queue::fake();
        config(['services.webpush.vapid_public_key'  => 'fake-public-key']);
        config(['services.webpush.vapid_private_key' => 'fake-private-key']);

        // Create 350 subscriptions → should produce 2 batches (200 + 150)
        for ($i = 1; $i <= 350; $i++) {
            PushSubscription::create([
                'endpoint'      => "https://fcm.googleapis.com/fcm/send/sub-{$i}",
                'endpoint_hash' => PushSubscription::hashEndpoint("sub-{$i}"),
                'public_key'    => 'key',
                'auth_token'    => 'token',
            ]);
        }

        (new SendNewProductPushJob('New Arrival', 'Check it out!', 'https://example.com'))->handle();

        Queue::assertPushed(ProcessPushBatchJob::class, 2);
    }

    public function test_dispatcher_job_is_dispatched_when_product_created(): void
    {
        Queue::fake();

        $admin = User::factory()->create(['is_admin' => true]);

        $this->actingAs($admin)
             ->post(route('admin.products.store'), [
                 'item_name'        => 'Push Test Phone',
                 'item_brand'       => 'TestBrand',
                 'item_price'       => '100000',
                 'currency'         => 'XAF',
                 'item_description' => 'Testing push dispatch.',
                 'stock_quantity'   => '5',
             ]);

        Queue::assertPushed(SendNewProductPushJob::class);
    }
}
