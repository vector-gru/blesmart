<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\User;
use App\Models\VisitorLog;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Tests for the visitor logging middleware and the admin visitor-log dashboard.
 *
 * The LogVisitorMiddleware is terminable: it runs AFTER the response is sent.
 * Laravel's HTTP test helper calls kernel::terminate() inside the same
 * database transaction, so VisitorLog rows are visible to assertions.
 */
class VisitorLogTest extends TestCase
{
    use RefreshDatabase;

    // ── Middleware logging ────────────────────────────────────────────────────

    public function test_visiting_home_page_creates_log_entry(): void
    {
        $this->get(route('home'));

        $this->assertDatabaseHas('visitor_logs', ['event_type' => 'home_view']);
    }

    public function test_visiting_shop_page_logs_shop_view_event(): void
    {
        $this->get(route('shop.index'));

        $this->assertDatabaseHas('visitor_logs', ['event_type' => 'shop_view']);
    }

    public function test_visiting_product_page_logs_product_view_with_product_id(): void
    {
        $product = Product::factory()->create();

        $this->get(route('product.show', $product->item_id));

        $this->assertDatabaseHas('visitor_logs', [
            'event_type' => 'product_view',
            'product_id' => $product->item_id,
        ]);
    }

    public function test_logged_in_user_id_is_recorded(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->get(route('home'));

        $this->assertDatabaseHas('visitor_logs', [
            'event_type' => 'home_view',
            'user_id'    => $user->id,
        ]);
    }

    public function test_guest_visit_stores_null_user_id(): void
    {
        $this->get(route('home'));

        $this->assertDatabaseHas('visitor_logs', [
            'event_type' => 'home_view',
            'user_id'    => null,
        ]);
    }

    public function test_bot_user_agent_is_tagged_as_bot_device_type(): void
    {
        $this->withHeaders([
            'User-Agent' => 'Mozilla/5.0 (compatible; Googlebot/2.1; +http://www.google.com/bot.html)',
        ])->get(route('home'));

        $this->assertDatabaseHas('visitor_logs', [
            'event_type'  => 'home_view',
            'device_type' => 'bot',
        ]);
    }

    public function test_admin_routes_are_never_logged(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);

        $this->actingAs($admin)->get(route('admin.dashboard'));

        // The admin/ prefix must NOT create any log entry
        $this->assertDatabaseCount('visitor_logs', 0);
    }

    public function test_post_requests_are_not_logged(): void
    {
        // POST to the login page (a no-login-required write action)
        $this->post(route('login.submit'), [
            'username' => 'nobody',
            'password' => 'wrongpass',
        ]);

        $this->assertDatabaseCount('visitor_logs', 0);
    }

    public function test_ip_address_is_stored(): void
    {
        $this->get(route('home'));

        $log = VisitorLog::first();
        $this->assertNotNull($log);
        $this->assertNotEmpty($log->ip_address);
    }

    public function test_browser_and_os_are_parsed_and_stored(): void
    {
        $this->withHeaders([
            'User-Agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/120.0.0.0 Safari/537.36',
        ])->get(route('home'));

        $this->assertDatabaseHas('visitor_logs', [
            'browser' => 'Chrome',
            'os'      => 'Windows 10/11',
        ]);
    }

    public function test_referer_header_is_stored_when_present(): void
    {
        $this->withHeaders([
            'Referer' => 'https://www.google.com/',
        ])->get(route('home'));

        $this->assertDatabaseHas('visitor_logs', [
            'event_type' => 'home_view',
            'referer'    => 'https://www.google.com/',
        ]);
    }

    public function test_path_and_event_type_are_recorded_for_misc_page(): void
    {
        $this->get(route('about-delivery'));

        $this->assertDatabaseHas('visitor_logs', [
            'event_type' => 'page_view',
            'path'       => 'about-delivery',
        ]);
    }

    // ── Admin dashboard ───────────────────────────────────────────────────────

    public function test_visitor_logs_admin_route_requires_authentication(): void
    {
        $this->get(route('admin.visitors.index'))
             ->assertRedirect(route('login'));
    }

    public function test_non_admin_cannot_access_visitor_logs(): void
    {
        $user = User::factory()->create(['is_admin' => false]);

        $this->actingAs($user)
             ->get(route('admin.visitors.index'))
             ->assertRedirect(route('login'));
    }

    public function test_admin_can_view_visitor_logs_index(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);

        // Seed a log row directly (not via the middleware)
        VisitorLog::create([
            'ip_address'  => '41.202.219.1',
            'browser'     => 'Chrome',
            'browser_version' => '120',
            'os'          => 'Windows 10/11',
            'device_type' => 'desktop',
            'event_type'  => 'home_view',
            'path'        => '',
            'url'         => 'http://localhost',
        ]);

        $this->actingAs($admin)
             ->get(route('admin.visitors.index'))
             ->assertOk()
             ->assertViewIs('admin.visitors.index')
             ->assertSee('41.202.219.1');
    }

    public function test_admin_can_filter_logs_by_event_type(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);

        VisitorLog::create(['ip_address' => '1.1.1.1', 'event_type' => 'home_view',    'device_type' => 'desktop', 'path' => '']);
        VisitorLog::create(['ip_address' => '2.2.2.2', 'event_type' => 'product_view', 'device_type' => 'desktop', 'path' => 'product/5']);

        $response = $this->actingAs($admin)
             ->get(route('admin.visitors.index', ['event_type' => 'product_view']));

        $response->assertOk()
                 ->assertSee('2.2.2.2')
                 ->assertDontSee('1.1.1.1');
    }

    public function test_admin_can_filter_logs_by_guest_vs_logged_in(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);
        $user  = User::factory()->create();

        VisitorLog::create(['ip_address' => '3.3.3.3', 'event_type' => 'home_view', 'device_type' => 'desktop', 'path' => '',       'user_id' => null]);
        VisitorLog::create(['ip_address' => '4.4.4.4', 'event_type' => 'home_view', 'device_type' => 'desktop', 'path' => '',       'user_id' => $user->id]);

        $guestResponse = $this->actingAs($admin)
             ->get(route('admin.visitors.index', ['user_type' => 'guest']));

        $guestResponse->assertSee('3.3.3.3')->assertDontSee('4.4.4.4');

        $loggedInResponse = $this->actingAs($admin)
             ->get(route('admin.visitors.index', ['user_type' => 'logged_in']));

        $loggedInResponse->assertSee('4.4.4.4')->assertDontSee('3.3.3.3');
    }

    public function test_admin_can_export_visitor_logs_as_csv(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);

        $this->actingAs($admin)
             ->get(route('admin.visitors.export'))
             ->assertOk()
             ->assertHeader('content-type', 'text/csv; charset=UTF-8');
    }

    public function test_csv_export_contains_header_row(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);

        $csv = $this->actingAs($admin)
                    ->get(route('admin.visitors.export'))
                    ->streamedContent();

        $this->assertStringContainsString('IP Address', $csv);
        $this->assertStringContainsString('Browser',    $csv);
        $this->assertStringContainsString('Event Type', $csv);
    }

    public function test_csv_export_contains_log_data(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);

        VisitorLog::create([
            'ip_address'  => '5.5.5.5',
            'browser'     => 'Firefox',
            'os'          => 'Linux',
            'device_type' => 'desktop',
            'event_type'  => 'shop_view',
            'path'        => 'shop',
        ]);

        $csv = $this->actingAs($admin)
                    ->get(route('admin.visitors.export'))
                    ->streamedContent();

        $this->assertStringContainsString('5.5.5.5',   $csv);
        $this->assertStringContainsString('Firefox',   $csv);
        $this->assertStringContainsString('shop_view', $csv);
    }
}
