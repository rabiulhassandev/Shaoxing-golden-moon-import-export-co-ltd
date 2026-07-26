<?php

namespace Database\Factories;

use App\Enums\InquiryStatus;
use App\Enums\InquiryType;
use App\Models\Category;
use App\Models\Inquiry;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Inquiry>
 */
class InquiryFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $createdAt = fake()->dateTimeBetween('-6 months', 'now');

        return [
            'reference' => 'INQ-'.$createdAt->format('Y').'-'.fake()->unique()->numerify('######'),
            'type' => fake()->randomElement(InquiryType::cases()),
            'full_name' => fake()->name(),
            'company_name' => fake()->company(),
            'email' => fake()->unique()->companyEmail(),
            'country_region' => fake()->country(),
            'fabric_interest_id' => Category::factory(),
            'is_custom_order' => false,
            'estimated_volume_meters' => fake()->randomElement([500, 1000, 2500, 5000, 10000]),
            'message' => fake()->paragraph(),
            'status' => fake()->randomElement(InquiryStatus::cases()),
            'consented_at' => $createdAt,
            'ip_address' => fake()->ipv4(),
            'user_agent' => fake()->userAgent(),
            'created_at' => $createdAt,
            'updated_at' => $createdAt,
        ];
    }

    public function pending(): static
    {
        return $this->state(fn (): array => ['status' => InquiryStatus::Pending]);
    }

    public function sampleRequest(): static
    {
        return $this->state(fn (): array => ['type' => InquiryType::SampleRequest]);
    }

    public function customOrder(): static
    {
        return $this->state(fn (): array => [
            'is_custom_order' => true,
            'fabric_interest_id' => null,
        ]);
    }
}
