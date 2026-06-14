<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

/**
 * Class AdminSeeder
 *
 * Seeds the default administrator user into the database.
 *
 * @package Database\Seeders
 */
class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run(): void
    {
        // Define admin credentials from environment or fall back to defaults
        $name = env('ADMIN_NAME', 'KUET Alumni Admin');
        $email = env('ADMIN_EMAIL', 'admin@alumni.kuet.ac.bd');
        $password = env('ADMIN_PASSWORD', 'admin123');

        // Create the default administrator account
        User::updateOrCreate(
            ['email' => $email],
            [
                'name' => $name,
                'password' => Hash::make($password),
                'role' => User::ROLE_ADMIN,
                'status' => User::STATUS_ACTIVE,
                'is_verified' => true,
            ]
        );
    }
}
