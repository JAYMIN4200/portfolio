<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Visit;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class VisitTrackingTest extends TestCase
{
    use RefreshDatabase;

    public function test_same_ip_is_tracked_only_once_per_day(): void
    {
        $this->withServerVariables(['REMOTE_ADDR' => '203.0.113.10']);

        $this->get('/')->assertOk();
        $this->get('/')->assertOk();

        $this->assertSame(1, Visit::count());
    }

    public function test_dashboard_counts_each_ip_once_per_day(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);
        $today = now()->toDateString();
        $yesterday = now()->subDay()->toDateString();

        foreach ([['203.0.113.10', $today], ['203.0.113.11', $today], ['203.0.113.10', $yesterday]] as [$ip, $date]) {
            Visit::create([
                'ip_hash' => hash('sha256', $ip),
                'visit_date' => $date,
                'path' => '/',
            ]);
        }

        $this->actingAs($admin)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertViewHas('totalVisits', 3)
            ->assertViewHas('todayVisits', 2)
            ->assertViewHas('uniqueVisitors', 2);
    }
}
