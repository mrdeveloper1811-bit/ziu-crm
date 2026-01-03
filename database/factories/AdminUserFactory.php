<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\AdminUser>
 */
class AdminUserFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => $this->faker->name(),
            'email' => $this->faker->unique()->safeEmail(),
            'contact_no' => $this->faker->numerify('##########'),
            'password' => 'password',  // Will be hashed by the model's setPasswordAttribute
            'role' => $this->faker->randomElement(['super_admin', 'admin', 'telecaller']),
            'created_at' => now(),
            'updated_at' => now(),
        ];
    }
}
