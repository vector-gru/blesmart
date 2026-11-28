<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PageTest extends TestCase
{
    use RefreshDatabase;

    public function test_about_delivery_page_loads(): void
    {
        $this->get(route('about-delivery'))
            ->assertOk()
            ->assertViewIs('pages.about-delivery')
            ->assertSee('About BLe-Smart Shop');
    }

    public function test_privacy_terms_page_loads(): void
    {
        $this->get(route('privacy-terms'))
            ->assertOk()
            ->assertViewIs('pages.privacy-terms')
            ->assertSee('Privacy Policy');
    }
}
