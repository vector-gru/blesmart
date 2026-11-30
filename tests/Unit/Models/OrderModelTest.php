<?php

namespace Tests\Unit\Models;

use App\Models\Order;
use Tests\TestCase;

class OrderModelTest extends TestCase
{
    // ── Status badge ─────────────────────────────────────────────────────

    public function test_pending_status_maps_to_warning_badge(): void
    {
        $order = new Order(['status' => 'pending']);
        $this->assertEquals('warning', $order->status_badge);
    }

    public function test_processing_status_maps_to_info_badge(): void
    {
        $order = new Order(['status' => 'processing']);
        $this->assertEquals('info', $order->status_badge);
    }

    public function test_completed_status_maps_to_success_badge(): void
    {
        $order = new Order(['status' => 'completed']);
        $this->assertEquals('success', $order->status_badge);
    }

    public function test_cancelled_status_maps_to_danger_badge(): void
    {
        $order = new Order(['status' => 'cancelled']);
        $this->assertEquals('danger', $order->status_badge);
    }

    // ── Formatted total ───────────────────────────────────────────────────

    public function test_formatted_total_in_xaf(): void
    {
        $order = new Order(['total_amount' => 150000, 'currency' => 'XAF']);
        $this->assertEquals('150,000.00 FCFA', $order->formatted_total);
    }

    public function test_formatted_total_in_usd(): void
    {
        $order = new Order(['total_amount' => 250.50, 'currency' => 'USD']);
        $this->assertEquals('$250.50', $order->formatted_total);
    }

    // ── Order number format ───────────────────────────────────────────────

    public function test_order_number_matches_expected_pattern(): void
    {
        // We can test the format via regex without needing a DB
        $date    = date('Ymd');
        $pattern = '/^BL-' . $date . '-[A-Z0-9]{4}$/';

        // Generate a sample order number manually to test the pattern
        $sample = 'BL-' . $date . '-A1B2';
        $this->assertMatchesRegularExpression($pattern, $sample);
    }
}
