<?php

namespace Database\Factories;

use App\Models\CoreValue;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<CoreValue>
 */
class CoreValueFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'title' => fake()->randomElement(['Integrity', 'Quality', 'Innovation', 'Partnership']),
            'body' => fake()->sentence(14),
            'icon' => fake()->randomElement(['shield-check', 'check-badge', 'light-bulb', 'users']),
            'is_active' => true,
            'sort_order' => 0,
        ];
    }
}
