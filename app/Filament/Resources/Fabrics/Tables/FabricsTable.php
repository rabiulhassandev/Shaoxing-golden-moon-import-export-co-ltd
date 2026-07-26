<?php

namespace App\Filament\Resources\Fabrics\Tables;

use App\Enums\WeightClass;
use App\Models\Fabric;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ForceDeleteBulkAction;
use Filament\Actions\RestoreBulkAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Filters\TrashedFilter;
use Filament\Tables\Table;

class FabricsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('primaryImage.path')
                    ->label('')
                    ->disk('public')
                    ->height(44)
                    ->width(44),

                TextColumn::make('name')
                    ->searchable()
                    ->sortable()
                    ->description(fn (Fabric $record): string => $record->composition),

                TextColumn::make('category.name')
                    ->label('Category')
                    ->badge()
                    ->sortable(),

                TextColumn::make('pattern.name')
                    ->label('Pattern')
                    ->placeholder('—')
                    ->toggleable(),

                TextColumn::make('weight_gsm')
                    ->label('Weight')
                    ->numeric()
                    ->suffix(' gsm')
                    ->sortable()
                    ->description(fn (Fabric $record): string => $record->weight_class->label()),

                TextColumn::make('moq_meters')
                    ->label('MOQ')
                    ->numeric()
                    ->suffix(' m')
                    ->sortable()
                    ->toggleable(),

                TextColumn::make('lead_time_min_days')
                    ->label('Lead time')
                    ->formatStateUsing(fn (Fabric $record): string => $record->leadTime())
                    ->sortable()
                    ->toggleable(),

                IconColumn::make('is_featured')
                    ->label('Featured')
                    ->boolean()
                    ->sortable(),

                IconColumn::make('is_active')
                    ->label('Active')
                    ->boolean()
                    ->sortable(),

                TextColumn::make('images_count')
                    ->label('Images')
                    ->counts('images')
                    ->badge()
                    ->color(fn (int $state): string => $state === 0 ? 'danger' : 'gray')
                    ->toggleable(),

                TextColumn::make('sort_order')
                    ->label('Order')
                    ->numeric()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('updated_at')
                    ->dateTime('j M Y H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->defaultSort('sort_order')
            ->filters([
                SelectFilter::make('category')
                    ->relationship('category', 'name')
                    ->multiple()
                    ->preload(),

                SelectFilter::make('pattern')
                    ->relationship('pattern', 'name')
                    ->multiple()
                    ->preload(),

                SelectFilter::make('weight_class')
                    ->label('Weight class')
                    ->options(WeightClass::class)
                    ->multiple(),

                TernaryFilter::make('is_active')->label('Active'),
                TernaryFilter::make('is_featured')->label('Featured'),
                TrashedFilter::make(),
            ])
            ->recordActions([
                ViewAction::make(),
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                    ForceDeleteBulkAction::make(),
                    RestoreBulkAction::make(),
                ]),
            ]);
    }
}
