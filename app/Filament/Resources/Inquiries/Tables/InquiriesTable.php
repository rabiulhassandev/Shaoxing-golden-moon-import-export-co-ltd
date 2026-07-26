<?php

namespace App\Filament\Resources\Inquiries\Tables;

use App\Enums\InquiryStatus;
use App\Enums\InquiryType;
use App\Models\Inquiry;
use Filament\Actions\Action;
use Filament\Actions\BulkAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;

class InquiriesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->modifyQueryUsing(fn (Builder $query) => $query->with(['fabricInterest', 'handler']))
            ->columns([
                TextColumn::make('reference')
                    ->label('Reference')
                    ->searchable()
                    ->sortable()
                    ->copyable(),

                TextColumn::make('created_at')
                    ->label('Received')
                    ->dateTime('j M Y')
                    ->description(fn (Inquiry $record): string => $record->created_at->format('H:i'))
                    ->sortable(),

                TextColumn::make('full_name')
                    ->label('Contact')
                    ->searchable()
                    ->description(fn (Inquiry $record): string => $record->company_name),

                TextColumn::make('email')
                    ->label('Email')
                    ->searchable()
                    ->copyable()
                    ->toggleable(),

                TextColumn::make('country_region')
                    ->label('Country')
                    ->searchable()
                    ->toggleable(),

                TextColumn::make('type')
                    ->label('Type')
                    ->badge()
                    ->formatStateUsing(fn (InquiryType $state): string => $state->label()),

                TextColumn::make('fabricInterest.name')
                    ->label('Interest')
                    ->placeholder('Custom')
                    ->toggleable(),

                TextColumn::make('estimated_volume_meters')
                    ->label('Volume')
                    ->numeric()
                    ->suffix(' m')
                    ->placeholder('—')
                    ->sortable()
                    ->toggleable(),

                TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->formatStateUsing(fn (InquiryStatus $state): string => $state->label())
                    ->color(fn (InquiryStatus $state): string => $state->color())
                    ->sortable(),

                TextColumn::make('handler.name')
                    ->label('Owner')
                    ->placeholder('Unassigned')
                    ->toggleable(),

                IconColumn::make('is_custom_order')
                    ->label('Custom')
                    ->boolean()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->defaultSort('created_at', 'desc')
            ->filters([
                SelectFilter::make('status')
                    ->options(InquiryStatus::options())
                    ->multiple(),

                SelectFilter::make('type')
                    ->options(InquiryType::options())
                    ->multiple(),

                SelectFilter::make('fabric_interest_id')
                    ->label('Fabric interest')
                    ->relationship('fabricInterest', 'name')
                    ->multiple()
                    ->preload(),

                TernaryFilter::make('is_custom_order')->label('Custom order'),

                Filter::make('unassigned')
                    ->label('Unassigned only')
                    ->query(fn (Builder $query) => $query->whereNull('handled_by'))
                    ->toggle(),

                Filter::make('open')
                    ->label('Open only')
                    ->query(fn (Builder $query) => $query->whereIn('status', [
                        InquiryStatus::Pending,
                        InquiryStatus::InProgress,
                    ]))
                    ->toggle(),
            ])
            ->recordActions([
                ViewAction::make(),

                Action::make('claim')
                    ->label('Claim')
                    ->icon('heroicon-m-hand-raised')
                    ->color('warning')
                    ->visible(fn (Inquiry $record): bool => $record->handled_by === null)
                    ->action(function (Inquiry $record): void {
                        $record->update([
                            'handled_by' => auth()->id(),
                            'handled_at' => $record->handled_at ?? now(),
                            'status' => $record->status === InquiryStatus::Pending
                                ? InquiryStatus::InProgress
                                : $record->status,
                        ]);
                    })
                    ->successNotificationTitle('Inquiry assigned to you'),

                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    BulkAction::make('markInProgress')
                        ->label('Mark in progress')
                        ->icon('heroicon-m-arrow-path')
                        ->requiresConfirmation()
                        ->action(fn (Collection $records) => static::transitionAll($records, InquiryStatus::InProgress))
                        ->deselectRecordsAfterCompletion(),

                    BulkAction::make('markShipped')
                        ->label('Mark shipped')
                        ->icon('heroicon-m-truck')
                        ->requiresConfirmation()
                        ->action(fn (Collection $records) => static::transitionAll($records, InquiryStatus::Shipped))
                        ->deselectRecordsAfterCompletion(),

                    BulkAction::make('markClosed')
                        ->label('Mark closed')
                        ->icon('heroicon-m-check')
                        ->requiresConfirmation()
                        ->action(fn (Collection $records) => static::transitionAll($records, InquiryStatus::Closed))
                        ->deselectRecordsAfterCompletion(),

                    DeleteBulkAction::make(),
                ]),
            ]);
    }

    /**
     * @param  Collection<int, Inquiry>  $records
     */
    private static function transitionAll(Collection $records, InquiryStatus $status): void
    {
        $records->each(fn (Inquiry $record) => $record->update([
            'status' => $status,
            'handled_at' => $record->handled_at ?? now(),
        ]));
    }
}
