<?php

use App\Models\Fabric;
use App\Models\Inquiry;
use Database\Seeders\InquirySeeder;
use Illuminate\Support\Carbon;

test('demo inquiries seed across six months with a small catalog', function (string $date) {
    $this->travelTo(Carbon::parse($date));

    $fabric = Fabric::factory()->create();

    $this->seed(InquirySeeder::class);

    $inquiries = Inquiry::query()->with('fabrics')->orderBy('id')->get();
    $monthlyCounts = $inquiries
        ->groupBy(fn (Inquiry $inquiry): string => $inquiry->created_at->format('Y-m'))
        ->map->count()
        ->all();

    expect($monthlyCounts)->toBe([
        '2026-08' => 6,
        '2026-09' => 8,
        '2026-10' => 11,
        '2026-11' => 14,
        '2026-12' => 18,
        '2027-01' => 23,
    ])->and($inquiries->pluck('email')->unique())->toHaveCount(80)
        ->and($inquiries->where('created_at', '>', now()))->toBeEmpty()
        ->and($inquiries->pluck('reference'))->toContain('INQ-2027-000001', 'INQ-2027-000023')
        ->and(Inquiry::nextReference())->toBe('INQ-2027-000024');

    expect($inquiries->every(fn (Inquiry $inquiry): bool => str_ends_with($inquiry->email, '@example.com')
        && $inquiry->fabrics->modelKeys() === [$fabric->getKey()]))->toBeTrue();

    $this->seed(InquirySeeder::class);

    expect(Inquiry::query()->orderBy('id')->pluck('reference')->all())->toBe($inquiries->pluck('reference')->all());
    $this->assertDatabaseCount('fabric_inquiry', 80);
})->with([
    'first day of the month' => ['2027-01-01 07:00:00'],
    'last day of the month' => ['2027-01-31 07:00:00'],
]);
