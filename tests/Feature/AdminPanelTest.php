<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Class AdminPanelTest
 *
 * Feature tests for the Admin Control Panel home page and route boundaries.
 *
 * @package Tests\Feature
 */
class AdminPanelTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test guest redirection checks for /admin.
     *
     * @return void
     */
    public function test_guests_cannot_access_admin_home(): void
    {
        $this->get('/admin')->assertRedirect(route('login'));
    }

    /**
     * Test student or alumni role validation controls.
     *
     * @return void
     */
    public function test_non_admins_blocked_from_admin_home(): void
    {
        $student = User::factory()->create(['role' => User::ROLE_STUDENT]);
        $alumni = User::factory()->create(['role' => User::ROLE_ALUMNI, 'is_verified' => true]);

        $this->actingAs($student)->get('/admin')->assertStatus(403);
        $this->actingAs($alumni)->get('/admin')->assertStatus(403);
    }

    /**
     * Test admin can access admin home control panel and view all navigation links.
     *
     * @return void
     */
    public function test_admin_can_access_admin_home_and_sees_navigation_cards(): void
    {
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);

        $response = $this->actingAs($admin)->get('/admin');
        $response->assertOk();

        // Verify page text
        $response->assertSee('Admin Control Panel');
        $response->assertSee('Administrator Control Panel');

        // Verify the 8 cards
        $response->assertSee('Dashboard');
        $response->assertSee('User Management');
        $response->assertSee('Alumni Verification');
        $response->assertSee('Jobs');
        $response->assertSee('Events');
        $response->assertSee('Knowledge Hub');
        $response->assertSee('Community Discussions');
        $response->assertSee('Notifications');

        // Verify exact routes
        $response->assertSee(route('dashboard'));
        $response->assertSee(route('alumni.index'));
        $response->assertSee(route('admin.verifications.index'));
        $response->assertSee(route('jobs.index'));
        $response->assertSee(route('events.index'));
        $response->assertSee(route('admin.knowledge.index'));
        $response->assertSee(route('admin.discussions.index'));
        $response->assertSee(route('notifications.index'));
    }
}
