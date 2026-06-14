<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\AdminSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

/**
 * Class AdminSeederTest
 *
 * Verifies that the AdminSeeder seeds the admin user and they can authenticate.
 *
 * @package Tests\Feature
 */
class AdminSeederTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test that AdminSeeder seeds the default admin user with the correct role.
     *
     * @return void
     */
    public function test_admin_seeder_creates_admin_user(): void
    {
        // Run the seeder
        $this->seed(AdminSeeder::class);

        // Assert the user exists in database
        $this->assertDatabaseHas('users', [
            'email' => 'admin@alumni.kuet.ac.bd',
            'role' => User::ROLE_ADMIN,
            'status' => User::STATUS_ACTIVE,
            'is_verified' => true,
        ]);

        // Retrieve the admin user and test password matching
        $admin = User::where('email', 'admin@alumni.kuet.ac.bd')->first();
        $this->assertNotNull($admin);
        $this->assertTrue(Hash::check('admin123', $admin->password));
    }

    /**
     * Test that the seeded admin user can successfully log in and get redirected to the admin dashboard.
     *
     * @return void
     */
    public function test_seeded_admin_can_authenticate_and_access_admin_dashboard(): void
    {
        $this->seed(AdminSeeder::class);

        // Perform login request
        $response = $this->post('/login', [
            'email' => 'admin@alumni.kuet.ac.bd',
            'password' => 'admin123',
        ]);

        // Assert successful login redirection to the admin dashboard router
        $response->assertRedirect('/dashboard');
        
        // Follow redirect to dashboard and assert redirection to admin-specific panel
        $followRedirect = $this->actingAs(User::where('email', 'admin@alumni.kuet.ac.bd')->first())->get('/dashboard');
        $followRedirect->assertRedirect(route('admin.dashboard', absolute: false));
    }
}
