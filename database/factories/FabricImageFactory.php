<?php

namespace Database\Factories;

use App\Models\Fabric;
use App\Models\FabricImage;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<FabricImage>
 */
class FabricImageFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'fabric_id' => Fabric::factory(),
            'path' => 'fabrics/placeholder-'.fake()->numberBetween(1, 8).'.jpg',
            'alt' => fake()->sentence(4),
            'is_primary' => false,
            'sort_order' => 0,
        ];
    }

    public function primary(): static
    {
        return $this->state(fn (): array => ['is_primary' => true, 'sort_order' => 0]);
    }
}
