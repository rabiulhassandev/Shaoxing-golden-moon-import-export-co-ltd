<?php

namespace Database\Factories;

use App\Models\ProcessStep;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ProcessStep>
 */
class ProcessStepFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'title' => fake()->words(3, true),
            'body' => fake()->sentence(18),
            'icon' => fake()->randomElement([
                'magnifying-glass', 'clipboard-document-check', 'scissors', 'beaker', 'truck',
            ]),
            'is_active' => true,
            'sort_order' => 0,
        ];
    }
}
