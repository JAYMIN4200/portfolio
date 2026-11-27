<?php

namespace Tests\Feature;

use App\Models\Setting;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FooterDisplayTest extends TestCase
{
    use RefreshDatabase;

    public function test_footer_shows_dynamic_year_and_hides_empty_footer_text(): void
    {
        config()->set('app.display_timezone', 'Asia/Kolkata');
        Setting::set('footer_text', '');

        $year = now('Asia/Kolkata')->year;

        $this->get('/')
            ->assertOk()
            ->assertSee('&copy; '.$year, false)
            ->assertDontSee('All rights reserved.', false);
    }

    public function test_footer_shows_configured_footer_text(): void
    {
        Setting::set('footer_text', 'Built with Laravel.');

        $this->get('/')
            ->assertOk()
            ->assertSee('Built with Laravel.', false);
    }
}
