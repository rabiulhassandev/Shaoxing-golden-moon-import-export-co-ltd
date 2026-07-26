<?php

namespace Database\Factories;

use App\Models\Certification;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Certification>
 */
class CertificationFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * Inactive by default so an unverified certification claim is never published.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->unique()->randomElement([
                'OEKO-TEX Standard 100',
                'Global Recycled Standard',
                'ISO 9001:2015',
                'ISO 14001:2015',
                'BSCI',
            ]),
            'standard_number' => null,
            'description' => fake()->sentence(12),
            'logo_path' => null,
            'is_active' => false,
            'sort_order' => 0,
        ];
    }

    /**
     * Only use once the certificate has actually been verified.
     */
    public function verified(string $standardNumber): static
    {
        return $this->state(fn (): array => [
            'is_active' => true,
            'standard_number' => $standardNumber,
        ]);
    }
}
