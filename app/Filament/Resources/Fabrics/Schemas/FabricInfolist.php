<?php

namespace App\Filament\Resources\Fabrics\Schemas;

use App\Models\Fabric;
use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class FabricInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('name'),
                TextEntry::make('slug'),
                TextEntry::make('category.name')
                    ->label('Category'),
                TextEntry::make('pattern.name')
                    ->label('Pattern')
                    ->placeholder('-'),
                TextEntry::make('weight_class')
                    ->badge(),
                TextEntry::make('composition'),
                TextEntry::make('weight_gsm')
                    ->numeric(),
                TextEntry::make('width_cm')
                    ->numeric(),
                TextEntry::make('moq_meters')
                    ->numeric(),
                TextEntry::make('lead_time_min_days')
                    ->numeric(),
                TextEntry::make('lead_time_max_days')
                    ->numeric(),
                TextEntry::make('short_description'),
                TextEntry::make('description')
                    ->columnSpanFull(),
                IconEntry::make('is_featured')
                    ->boolean(),
                IconEntry::make('is_active')
                    ->boolean(),
                TextEntry::make('sort_order')
                    ->numeric(),
                TextEntry::make('created_at')
                    ->dateTime()
                    ->placeholder('-'),
                TextEntry::make('updated_at')
                    ->dateTime()
                    ->placeholder('-'),
                TextEntry::make('deleted_at')
                    ->dateTime()
                    ->visible(fn (Fabric $record): bool => $record->trashed()),
            ]);
    }
}
