<?php

namespace Database\Factories;

use App\Models\Testimonial;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Testimonial>
 */
class TestimonialFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'quote' => fake()->sentence(24),
            'author_name' => fake()->name(),
            'author_title' => fake()->jobTitle(),
            'company' => fake()->company(),
            'is_active' => true,
            'sort_order' => 0,
        ];
    }
}
