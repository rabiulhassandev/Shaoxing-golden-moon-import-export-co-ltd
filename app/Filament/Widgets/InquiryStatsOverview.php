<?php

namespace App\Filament\Widgets;

use App\Enums\InquiryStatus;
use App\Enums\InquiryType;
use App\Models\Inquiry;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class InquiryStatsOverview extends StatsOverviewWidget
{
    protected static ?int $sort = 1;

    protected ?string $pollingInterval = null;

    protected function getStats(): array
    {
        return [
            $this->totalInquiries(),
            $this->activeProjects(),
            $this->newClientsThisMonth(),
            $this->sampleRequests(),
        ];
    }

    private function totalInquiries(): Stat
    {
        $total = Inquiry::query()->count();
        $thisMonth = Inquiry::query()->whereBetween('created_at', [
            now()->startOfMonth(), now(),
        ])->count();

        return Stat::make('Total Inquiries', number_format($total))
            ->description($thisMonth.' this month')
            ->descriptionIcon('heroicon-m-inbox-arrow-down')
            ->chart($this->last6MonthCounts())
            ->color('primary');
    }

    private function activeProjects(): Stat
    {
        $active = Inquiry::query()->where('status', InquiryStatus::InProgress)->count();
        $pending = Inquiry::query()->where('status', InquiryStatus::Pending)->count();

        return Stat::make('Active Sourcing Projects', number_format($active))
            ->description($pending.' still awaiting a first response')
            ->descriptionIcon('heroicon-m-arrow-path')
            ->color($pending > 0 ? 'warning' : 'success');
    }

    private function newClientsThisMonth(): Stat
    {
        $companies = Inquiry::query()
            ->whereBetween('created_at', [now()->startOfMonth(), now()])
            ->distinct()
            ->count('company_name');

        return Stat::make('New Clients This Month', number_format($companies))
            ->description('Distinct companies enquiring')
            ->descriptionIcon('heroicon-m-building-office-2')
            ->color('primary');
    }

    private function sampleRequests(): Stat
    {
        $samples = Inquiry::query()->where('type', InquiryType::SampleRequest);

        $pending = (clone $samples)->where('status', InquiryStatus::Pending)->count();
        $shipped = (clone $samples)->where('status', InquiryStatus::Shipped)->count();

        return Stat::make('Sample Requests', "{$pending} / {$shipped}")
            ->description('Pending / shipped')
            ->descriptionIcon('heroicon-m-paper-airplane')
            ->color($pending > 0 ? 'warning' : 'success');
    }

    /**
     * Sparkline of inquiry volume over the trailing six months.
     *
     * @return list<int>
     */
    private function last6MonthCounts(): array
    {
        return collect(range(5, 0))
            ->map(function (int $monthsAgo): int {
                $month = now()->subMonths($monthsAgo);

                return Inquiry::query()
                    ->whereBetween('created_at', [
                        $month->copy()->startOfMonth(),
                        $month->copy()->endOfMonth(),
                    ])
                    ->count();
            })
            ->all();
    }
}
