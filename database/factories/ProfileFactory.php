<?php

namespace Database\Factories;

use App\Models\Profile;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Profile>
 */
class ProfileFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            // Create user association by default if not specified
            'user_id' => User::factory(),

            // Simulated profile picture filename
            'profile_photo' => 'profile-photos/' . $this->faker->uuid . '.jpg',

            // Contact and phone numbers
            'phone' => $this->faker->phoneNumber,

            // Department values (e.g. CSE, EEE, ME, CE)
            'department' => $this->faker->randomElement(['CSE', 'EEE', 'ME', 'CE', 'ECE', 'BECM']),

            // Batch and year details (e.g., '2k18', '2k19')
            'batch' => '2k' . $this->faker->numberBetween(10, 22),
            'graduation_year' => $this->faker->numberBetween(2014, 2026),

            // Career profile variables
            'company' => $this->faker->company,
            'designation' => $this->faker->jobTitle,

            // Biography paragraphs and comma-separated skills
            'bio' => $this->faker->paragraph,
            'skills' => implode(', ', $this->faker->words(5)),

            // Social media resource URLs
            'linkedin_url' => 'https://linkedin.com/in/' . $this->faker->slug,
            'github_url' => 'https://github.com/' . $this->faker->username,

            // Home address text
            'address' => $this->faker->address,
        ];
    }
}
