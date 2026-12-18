<?php

namespace Database\Seeders;

use App\Enums\InquiryStatus;
use App\Enums\InquiryType;
use App\Models\Category;
use App\Models\Fabric;
use App\Models\Inquiry;
use Illuminate\Database\Seeder;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;

class InquirySeeder extends Seeder
{
    /**
     * Demo inquiries spread across the last six months so the admin dashboard
     * chart has a realistic upward curve rather than a flat line.
     */
    public function run(): void
    {
        DB::transaction(function (): void {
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
            $sequencesByYear = [];
            $now = now();

            foreach ($monthlyCounts as $monthIndex => $count) {
                $month = $now->copy()->startOfMonth()->subMonths(count($monthlyCounts) - 1 - $monthIndex);
                $lastDay = $month->copy()->endOfMonth()->min($now)->day;

                for ($i = 0; $i < $count; $i++) {
                    $createdAt = $month->copy()
                        ->addDays(random_int(0, $lastDay - 1))
                        ->addHours(random_int(8, 18))
                        ->addMinutes(random_int(0, 59))
                        ->min($now);

                    $year = $createdAt->year;
                    $sequence = ($sequencesByYear[$year] ?? 0) + 1;
                    $sequencesByYear[$year] = $sequence;
                    $isCustom = random_int(1, 10) === 1;

                    $inquiry = Inquiry::query()->create([
                        'reference' => sprintf('INQ-%d-%06d', $year, $sequence),
                        'type' => Arr::random(InquiryType::cases()),
                        'full_name' => $this->randomName(),
                        'company_name' => $this->randomCompany(),
                        'email' => "inquiry{$year}-{$sequence}@example.com",
                        'country_region' => Arr::random([
                            'United Kingdom', 'Germany', 'United States', 'France', 'Italy',
                            'Spain', 'Netherlands', 'Canada', 'Australia', 'United Arab Emirates',
                            'Japan', 'South Korea', 'Turkey', 'Brazil', 'India',
                        ]),
                        'fabric_interest_id' => $isCustom ? null : Arr::random($categories),
                        'is_custom_order' => $isCustom,
                        'estimated_volume_meters' => Arr::random([500, 1000, 2000, 5000, 10000, 20000, 40000]),
                        'message' => $this->randomMessage(),
                        'status' => $this->statusFor((int) $createdAt->diffInDays($now)),
                        'consented_at' => $createdAt,
                        'ip_address' => '192.0.2.'.random_int(1, 254),
                        'user_agent' => $this->randomUserAgent(),
                        'created_at' => $createdAt,
                        'updated_at' => $createdAt,
                    ]);

                    $inquiry->fabrics()->attach(
                        Arr::random($fabricIds, random_int(1, min(3, count($fabricIds)))),
                        ['quantity_meters' => Arr::random([500, 1000, 2500])]
                    );
                }
            }
        });
    }

    /**
     * Older inquiries are more likely to be resolved.
     */
    private function statusFor(int $ageInDays): InquiryStatus
    {
        return match (true) {
            $ageInDays < 7 => InquiryStatus::Pending,
            $ageInDays < 30 => Arr::random([InquiryStatus::Pending, InquiryStatus::InProgress]),
            $ageInDays < 90 => Arr::random([InquiryStatus::InProgress, InquiryStatus::Shipped]),
            default => Arr::random([InquiryStatus::Shipped, InquiryStatus::Closed]),
        };
    }

    private function randomName(): string
    {
        $firstNames = [
            'James', 'John', 'Robert', 'Michael', 'William',
            'David', 'Daniel', 'Thomas', 'Oliver', 'George',
            'Emma', 'Olivia', 'Sophia', 'Isabella', 'Charlotte',
            'Amelia', 'Mia', 'Grace', 'Emily', 'Hannah',
        ];

        $lastNames = [
            'Smith', 'Johnson', 'Brown', 'Williams', 'Jones',
            'Miller', 'Davis', 'Wilson', 'Taylor', 'Anderson',
            'Thomas', 'Martin', 'Clark', 'Walker', 'Hall',
        ];

        return Arr::random($firstNames).' '.Arr::random($lastNames);
    }

    private function randomCompany(): string
    {
        $prefixes = [
            'Global', 'Prime', 'Royal', 'Elite', 'Modern',
            'United', 'Pacific', 'Eastern', 'Northern', 'Classic',
        ];

        $suffixes = [
            'Textiles', 'Fabrics', 'Fashion Group', 'Trading Co.',
            'Garments Ltd.', 'Industries', 'Apparel', 'Solutions',
            'Manufacturing', 'International',
        ];

        return Arr::random($prefixes).' '.Arr::random($suffixes);
    }

    private function randomMessage(): string
    {
        return Arr::random([
            'We are interested in sourcing high-quality fabrics for our upcoming collection. Please share your product catalog and pricing details.',
            'We would like to discuss a bulk order for our manufacturing business. Kindly provide your available options and minimum order quantities.',
            'Our company is looking for a reliable fabric supplier. Please send us more information about your products and delivery terms.',
            'We are planning our next production cycle and would appreciate a quotation for the selected fabrics.',
            'Please provide additional details regarding fabric specifications, available colors, pricing, and shipping arrangements.',
            'We are interested in establishing a long-term business relationship. Please share your wholesale pricing and product information.',
            'We need fabrics for an upcoming fashion collection. Kindly let us know your available materials and customization options.',
        ]);
    }

    private function randomUserAgent(): string
    {
        return Arr::random([
            'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/120.0.0.0 Safari/537.36',
            'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.0 Safari/605.1.15',
            'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/119.0.0.0 Safari/537.36',
            'Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:120.0) Gecko/20100101 Firefox/120.0',
            'Mozilla/5.0 (iPhone; CPU iPhone OS 17_0 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.0 Mobile/15E148 Safari/604.1',
        ]);
    }
}
