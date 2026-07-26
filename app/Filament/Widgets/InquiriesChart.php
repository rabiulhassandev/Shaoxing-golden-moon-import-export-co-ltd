<?php

namespace App\Filament\Widgets;

use App\Enums\InquiryType;
use App\Models\Inquiry;
use Filament\Widgets\ChartWidget;
use Illuminate\Support\Carbon;

class InquiriesChart extends ChartWidget
{
    protected ?string $heading = 'Monthly Inquiry Trends';

    protected ?string $description = 'Inquiry volume over the trailing twelve months.';

    protected static ?int $sort = 2;

    protected ?string $pollingInterval = null;

    protected int|string|array $columnSpan = 'full';

    protected function getData(): array
    {
        $months = collect(range(11, 0))->map(fn (int $ago) => now()->subMonths($ago));

        return [
            'datasets' => [
                [
                    'label' => 'All inquiries',
                    'data' => $months->map(fn ($month): int => $this->countFor($month))->all(),
                    'borderColor' => '#b8944f',
                    'backgroundColor' => 'rgba(184, 148, 79, 0.15)',
                    'fill' => true,
                    'tension' => 0.3,
                ],
                [
                    'label' => 'Sample requests',
                    'data' => $months->map(fn ($month): int => $this->countFor($month, InquiryType::SampleRequest))->all(),
                    'borderColor' => '#122039',
                    'backgroundColor' => 'rgba(18, 32, 57, 0.1)',
                    'fill' => true,
                    'tension' => 0.3,
                ],
            ],
            'labels' => $months->map(fn ($month): string => $month->format('M Y'))->all(),
        ];
    }

    private function countFor(Carbon $month, ?InquiryType $type = null): int
    {
        return Inquiry::query()
            ->when($type, fn ($query) => $query->where('type', $type))
            ->whereBetween('created_at', [
                $month->copy()->startOfMonth(),
                $month->copy()->endOfMonth(),
            ])
            ->count();
    }

    protected function getType(): string
    {
        return 'line';
    }

    /**
     * @return array<string, mixed>
     */
    protected function getOptions(): array
    {
        return [
            'scales' => [
                'y' => [
                    'beginAtZero' => true,
                    'ticks' => ['precision' => 0],
                ],
            ],
        ];
    }
}
