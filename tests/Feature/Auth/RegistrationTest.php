<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RegistrationTest extends TestCase
{
    use RefreshDatabase;

    public function test_registration_screen_can_be_rendered(): void
    {
        $response = $this->get('/register');

        $response->assertStatus(200);
    }

    public function test_new_users_can_register(): void
    {
        $response = $this->post('/register', [
            'name' => 'Test User',
            'email' => 'test@example.com',
            'password' => 'password',
            'password_confirmation' => 'password',
            'role' => 'student',
        ]);

        $this->assertAuthenticated();
        $response->assertRedirect(route('dashboard', absolute: false));

        $user = User::where('email', 'test@example.com')->first();
        $this->assertNotNull($user);
        $this->assertEquals(User::ROLE_STUDENT, $user->role);
    }

    public function test_alumni_can_register_as_unverified(): void
    {
        $response = $this->post('/register', [
            'name' => 'Alumni User',
            'email' => 'alumni@example.com',
            'password' => 'password',
            'password_confirmation' => 'password',
            'role' => 'alumni',
        ]);

        $this->assertAuthenticated();
        $response->assertRedirect(route('dashboard', absolute: false));

        $user = User::where('email', 'alumni@example.com')->first();
        $this->assertNotNull($user);
        $this->assertEquals(User::ROLE_ALUMNI, $user->role);
        $this->assertFalse($user->is_verified);

        // Visiting dashboard while unverified alumni redirects to pending verification
        $dashboardResponse = $this->actingAs($user)->get(route('dashboard'));
        $dashboardResponse->assertRedirect(route('verification.pending'));
    }
}
