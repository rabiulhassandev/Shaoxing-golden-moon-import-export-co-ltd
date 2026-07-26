<?php

namespace Database\Seeders;

use App\Enums\InquiryStatus;
use App\Enums\InquiryType;
use App\Models\Category;
use App\Models\Fabric;
use App\Models\Inquiry;
use Illuminate\Database\Seeder;

class InquirySeeder extends Seeder
{
    /**
     * Demo inquiries spread across the last six months so the admin dashboard
     * chart has a realistic upward curve rather than a flat line.
     */
    public function run(): void
    {
        // References are generated from a per-year sequence, so re-running this
        // seeder over existing demo inquiries would collide. Treat it as done.
        if (Inquiry::query()->exists()) {
            $this->command?->info('Inquiries already present — skipping demo inquiries.');

            return;
        }

        $categories = Category::query()->pluck('id')->all();
        $fabricIds = Fabric::query()->pluck('id')->all();

        if ($categories === [] || $fabricIds === []) {
            return;
        }

        // Rising monthly volume, oldest month first.
        $monthlyCounts = [6, 8, 11, 14, 18, 23];
        $sequence = 0;

        foreach ($monthlyCounts as $monthsAgo => $count) {
            $month = now()->subMonths(count($monthlyCounts) - 1 - $monthsAgo);

            for ($i = 0; $i < $count; $i++) {
                $sequence++;

                $createdAt = $month->copy()
                    ->startOfMonth()
                    ->addDays(random_int(0, max(0, $month->daysInMonth - 1)))
                    ->addHours(random_int(8, 18))
                    ->addMinutes(random_int(0, 59));

                $isCustom = random_int(1, 10) === 1;

                $inquiry = Inquiry::query()->create([
                    'reference' => sprintf('INQ-%d-%06d', $createdAt->year, $sequence),
                    'type' => fake()->randomElement(InquiryType::cases()),
                    'full_name' => fake()->name(),
                    'company_name' => fake()->company(),
                    'email' => fake()->unique()->companyEmail(),
                    'country_region' => fake()->randomElement([
                        'United Kingdom', 'Germany', 'United States', 'France', 'Italy',
                        'Spain', 'Netherlands', 'Canada', 'Australia', 'United Arab Emirates',
                        'Japan', 'South Korea', 'Turkey', 'Brazil', 'India',
                    ]),
                    'fabric_interest_id' => $isCustom ? null : fake()->randomElement($categories),
                    'is_custom_order' => $isCustom,
                    'estimated_volume_meters' => fake()->randomElement([500, 1000, 2000, 5000, 10000, 20000, 40000]),
                    'message' => fake()->paragraph(),
                    'status' => $this->statusFor($createdAt->diffInDays(now())),
                    'consented_at' => $createdAt,
                    'ip_address' => fake()->ipv4(),
                    'user_agent' => fake()->userAgent(),
                    'created_at' => $createdAt,
                    'updated_at' => $createdAt,
                ]);

                $inquiry->fabrics()->attach(
                    fake()->randomElements($fabricIds, random_int(1, 3)),
                    ['quantity_meters' => fake()->randomElement([500, 1000, 2500])]
                );
            }
        }
    }

    /**
     * Older inquiries are more likely to be resolved.
     */
    private function statusFor(int $ageInDays): InquiryStatus
    {
        return match (true) {
            $ageInDays < 7 => InquiryStatus::Pending,
            $ageInDays < 30 => fake()->randomElement([InquiryStatus::Pending, InquiryStatus::InProgress]),
            $ageInDays < 90 => fake()->randomElement([InquiryStatus::InProgress, InquiryStatus::Shipped]),
            default => fake()->randomElement([InquiryStatus::Shipped, InquiryStatus::Closed]),
        };
    }
}
