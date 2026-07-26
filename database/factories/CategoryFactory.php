<?php

namespace Database\Factories;

use App\Models\Category;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Category>
 */
class CategoryFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $name = fake()->unique()->randomElement([
            'Silk', 'Cotton', 'Polyester', 'Linen', 'Blend', 'Technical Textiles',
            'Wool', 'Viscose', 'Denim', 'Jersey',
        ]);

        return [
            'name' => $name,
            'slug' => Str::slug($name),
            'description' => fake()->sentence(12),
            'is_browsable' => true,
            'is_active' => true,
            'sort_order' => 0,
        ];
    }

    /**
     * Selectable on the inquiry form but not shown as a catalog filter.
     */
    public function inquiryOnly(): static
    {
        return $this->state(fn (): array => ['is_browsable' => false]);
    }
}
