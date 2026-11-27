<?php

namespace Tests\Feature;

use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LastLoginDisplayTest extends TestCase
{
    use RefreshDatabase;

    public function test_previous_login_time_is_shown_after_logging_in(): void
    {
        config()->set('app.timezone', 'UTC');
        config()->set('app.display_timezone', 'Asia/Kolkata');

        $admin = User::factory()->create([
            'is_admin' => true,
            'last_login_at' => Carbon::parse('2026-11-27 09:24:00', 'UTC'),
        ]);

        $this->post(route('login.attempt'), [
            'email' => $admin->email,
            'password' => 'password',
        ])->assertRedirect(route('admin.dashboard'));

        $this->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('Nov 27, 2026 02:54 PM', false);

        $this->assertNotSame(
            '2026-11-27 09:24:00',
            $admin->fresh()->last_login_at->toDateTimeString()
        );
    }
}
