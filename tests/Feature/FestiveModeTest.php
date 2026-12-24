<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Tests\TestCase;

class FestiveModeTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        return User::factory()->create(['is_admin' => true]);
    }

    private function enableFestive(): void
    {
        Setting::set('festive_mode', '1');
        Cache::forget('setting.festive_mode');
    }

    private function disableFestive(): void
    {
        Setting::set('festive_mode', '0');
        Cache::forget('setting.festive_mode');
    }

    // ── Setting::festiveMode() helper ─────────────────────────────────────────

    public function test_festive_mode_defaults_to_false(): void
    {
        $this->assertFalse(Setting::festiveMode());
    }

    public function test_festive_mode_returns_true_when_enabled(): void
    {
        $this->enableFestive();
        $this->assertTrue(Setting::festiveMode());
    }

    public function test_festive_mode_returns_false_when_disabled(): void
    {
        $this->enableFestive();
        $this->disableFestive();
        $this->assertFalse(Setting::festiveMode());
    }

    // ── Admin settings page ───────────────────────────────────────────────────

    public function test_admin_settings_page_shows_festive_toggle(): void
    {
        $this->actingAs($this->admin())
             ->get(route('admin.settings.index'))
             ->assertOk()
             ->assertSee('Festive Season Mode');
    }

    public function test_admin_can_enable_festive_mode(): void
    {
        $this->actingAs($this->admin())
             ->patch(route('admin.settings.update'), [
                 'price_decimals' => '0',
                 'festive_mode'   => '1',
             ])
             ->assertRedirect()
             ->assertSessionHas('message');

        $this->assertEquals('1', Setting::get('festive_mode'));
    }

    public function test_admin_can_disable_festive_mode(): void
    {
        $this->enableFestive();

        $this->actingAs($this->admin())
             ->patch(route('admin.settings.update'), [
                 'price_decimals' => '0',
                 // festive_mode checkbox not sent = hidden input sends 0
             ])
             ->assertRedirect();

        $this->assertEquals('0', Setting::get('festive_mode'));
    }

    public function test_toggling_festive_mode_busts_cache(): void
    {
        // Prime the cache with OFF
        Cache::remember('setting.festive_mode', 3600, fn () => '0');

        $this->actingAs($this->admin())
             ->patch(route('admin.settings.update'), [
                 'price_decimals' => '0',
                 'festive_mode'   => '1',
             ]);

        // After saving, the cache key should be gone so the next read gets the new value
        $this->assertNull(Cache::get('setting.festive_mode'));
    }

    // ── Frontend rendering ────────────────────────────────────────────────────

    public function test_festive_decorations_are_visible_when_mode_is_on(): void
    {
        $this->enableFestive();

        $this->get(route('home'))
             ->assertOk()
             ->assertSee('festive-lights-wrap', false)
             ->assertSee('festive-banner',      false)
             ->assertSee('snowflakes-wrap',     false);
    }

    public function test_festive_decorations_are_absent_when_mode_is_off(): void
    {
        $this->disableFestive();

        $this->get(route('home'))
             ->assertOk()
             ->assertDontSee('festive-lights-wrap', false)
             ->assertDontSee('snowflakes-wrap',     false);
    }

    public function test_festive_decorations_appear_on_product_page(): void
    {
        $this->enableFestive();
        $product = Product::factory()->create();

        $this->get(route('product.show', $product->item_id))
             ->assertOk()
             ->assertSee('festive-banner', false);
    }

    // ── WhatsApp message ──────────────────────────────────────────────────────

    public function test_whatsapp_buy_message_includes_festive_greeting_when_mode_on(): void
    {
        $this->enableFestive();
        $product = Product::factory()->create(['item_name' => 'UniqueProductFestiveTest']);

        $html = $this->get(route('product.show', $product->item_id))->getContent();

        // rawurlencode() is used for the wa.me href — spaces become %20
        $this->assertStringContainsString('Happy%20Holidays', $html);
        $this->assertStringContainsString('Merry%20Christmas', $html);
    }

    public function test_whatsapp_buy_message_has_no_festive_greeting_when_mode_off(): void
    {
        $this->disableFestive();
        $product = Product::factory()->create(['item_name' => 'UniqueProductNormalTest']);

        $html = $this->get(route('product.show', $product->item_id))->getContent();

        // The standard (non-festive) message should not contain the Christmas emoji text
        $this->assertStringNotContainsString('Happy+Holidays', $html);
        $this->assertStringNotContainsString('Merry+Christmas', $html);
    }

    public function test_social_share_caption_has_festive_prefix_when_mode_on(): void
    {
        $this->enableFestive();
        $product = Product::factory()->create(['item_name' => 'FestiveShareProduct']);

        $html = $this->get(route('product.show', $product->item_id))->getContent();

        // The festive share caption prefix should appear in one of the encoded share URLs
        $this->assertStringContainsString('Festive+deal', $html);
    }

    public function test_social_share_caption_has_no_festive_prefix_when_mode_off(): void
    {
        $this->disableFestive();
        $product = Product::factory()->create(['item_name' => 'NormalShareProduct']);

        $html = $this->get(route('product.show', $product->item_id))->getContent();

        $this->assertStringNotContainsString('Festive+deal', $html);
    }
}
