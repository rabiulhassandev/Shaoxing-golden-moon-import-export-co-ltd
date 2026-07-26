<?php

namespace App\Filament\Widgets;

use App\Enums\InquiryStatus;
use App\Enums\InquiryType;
use App\Filament\Resources\Inquiries\InquiryResource;
use App\Models\Inquiry;
use Filament\Actions\Action;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;
use Illuminate\Database\Eloquent\Builder;

class LatestInquiries extends TableWidget
{
    protected static ?string $heading = 'Recent Inquiries';

    protected static ?int $sort = 3;

    protected int|string|array $columnSpan = 'full';

    public function table(Table $table): Table
    {
        return $table
            ->query(fn (): Builder => Inquiry::query()->with(['fabricInterest', 'handler']))
            ->defaultSort('created_at', 'desc')
            ->paginated([5, 10, 25])
            ->defaultPaginationPageOption(10)
            ->columns([
                TextColumn::make('reference')
                    ->label('Inquiry ID')
                    ->searchable(),

                TextColumn::make('full_name')
                    ->label('Client')
                    ->description(fn (Inquiry $record): string => $record->company_name)
                    ->searchable(),

                TextColumn::make('created_at')
                    ->label('Date')
                    ->dateTime('j M Y')
                    ->sortable(),

                TextColumn::make('fabricInterest.name')
                    ->label('Fabric Type')
                    ->placeholder('Custom'),

                TextColumn::make('type')
                    ->label('Type')
                    ->badge()
                    ->formatStateUsing(fn (InquiryType $state): string => $state->label()),

                TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->formatStateUsing(fn (InquiryStatus $state): string => $state->label())
                    ->color(fn (InquiryStatus $state): string => $state->color()),

                TextColumn::make('handler.name')
                    ->label('Owner')
                    ->placeholder('Unassigned'),
            ])
            ->recordActions([
                Action::make('open')
                    ->label('Open')
                    ->icon('heroicon-m-arrow-top-right-on-square')
                    ->url(fn (Inquiry $record): string => InquiryResource::getUrl('view', ['record' => $record])),
            ]);
    }
}
