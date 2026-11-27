<?php

namespace Tests\Feature;

use App\Models\Setting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ThemeToggleSettingTest extends TestCase
{
    use RefreshDatabase;

    public function test_theme_toggle_is_hidden_on_frontend_by_default(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertDontSee('aria-label="Toggle theme"', false);
    }

    public function test_theme_toggle_shows_on_frontend_when_enabled(): void
    {
        Setting::set('show_theme_toggle', '1');

        $this->get('/')
            ->assertOk()
            ->assertSee('aria-label="Toggle theme"', false);
    }

    public function test_settings_page_shows_the_toggle_switch(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);

        $this->actingAs($admin)
            ->get(route('admin.settings.index'))
            ->assertOk()
            ->assertSee('name="settings[show_theme_toggle]"', false)
            ->assertSee('peer-checked:bg-indigo-600', false);
    }

    public function test_admin_can_turn_theme_toggle_on_and_off(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);

        $this->actingAs($admin)
            ->put(route('admin.settings.update'), ['settings' => ['show_theme_toggle' => '1']])
            ->assertRedirect(route('admin.settings.index'));
        $this->assertSame('1', Setting::get('show_theme_toggle'));

        $this->actingAs($admin)
            ->put(route('admin.settings.update'), ['settings' => ['site_title' => 'Test']])
            ->assertRedirect(route('admin.settings.index'));
        $this->assertSame('0', Setting::get('show_theme_toggle'));
    }
}
