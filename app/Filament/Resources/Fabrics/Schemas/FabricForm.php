<?php

namespace App\Filament\Resources\Fabrics\Schemas;

use App\Enums\WeightClass;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class FabricForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Identity')
                    ->columns(2)
                    ->schema([
                        TextInput::make('name')
                            ->required()
                            ->maxLength(255)
                            ->live(onBlur: true)
                            ->afterStateUpdated(function (?string $state, callable $set, string $operation): void {
                                if ($operation === 'create' && filled($state)) {
                                    $set('slug', Str::slug($state));
                                }
                            }),

                        TextInput::make('slug')
                            ->required()
                            ->maxLength(255)
                            ->unique(ignoreRecord: true)
                            ->helperText('Used in the public URL. Changing it breaks existing links.'),

                        Select::make('category_id')
                            ->label('Category')
                            ->relationship('category', 'name')
                            ->searchable()
                            ->preload()
                            ->required(),

                        Select::make('pattern_id')
                            ->label('Pattern')
                            ->relationship('pattern', 'name')
                            ->searchable()
                            ->preload()
                            ->helperText('Optional.'),
                    ]),

                Section::make('Technical specification')
                    ->description('These values appear in the spec table on the public fabric page.')
                    ->columns(3)
                    ->schema([
                        TextInput::make('composition')
                            ->required()
                            ->maxLength(255)
                            ->placeholder('60% Silk, 40% Polyester')
                            ->columnSpan(3),

                        TextInput::make('weight_gsm')
                            ->label('Weight (gsm)')
                            ->required()
                            ->numeric()
                            ->minValue(1)
                            ->maxValue(2000),

                        Select::make('weight_class')
                            ->label('Weight class')
                            ->options(WeightClass::class)
                            ->required()
                            ->helperText('Drives the catalog weight filter.'),

                        TextInput::make('width_cm')
                            ->label('Width (cm)')
                            ->required()
                            ->numeric()
                            ->minValue(1)
                            ->maxValue(1000),

                        TextInput::make('moq_meters')
                            ->label('MOQ (meters)')
                            ->required()
                            ->numeric()
                            ->minValue(1),

                        TextInput::make('lead_time_min_days')
                            ->label('Lead time from (days)')
                            ->required()
                            ->numeric()
                            ->minValue(1),

                        TextInput::make('lead_time_max_days')
                            ->label('Lead time to (days)')
                            ->required()
                            ->numeric()
                            ->minValue(1)
                            ->gte('lead_time_min_days')
                            ->helperText('Set equal to the minimum for a fixed lead time.'),
                    ]),

                Section::make('Copy')
                    ->schema([
                        TextInput::make('short_description')
                            ->label('Short description')
                            ->required()
                            ->maxLength(255)
                            ->helperText('One line, shown on the catalog card and quick view.'),

                        Textarea::make('description')
                            ->required()
                            ->rows(6)
                            ->helperText('The longer "About this fabric" copy.'),
                    ]),

                Section::make('Visibility')
                    ->columns(3)
                    ->schema([
                        Toggle::make('is_active')
                            ->label('Active')
                            ->default(true)
                            ->helperText('Inactive fabrics 404 and leave the catalog.'),

                        Toggle::make('is_featured')
                            ->label('Featured')
                            ->helperText('Shows in the homepage showroom (first four).'),

                        TextInput::make('sort_order')
                            ->label('Sort order')
                            ->required()
                            ->numeric()
                            ->default(0),
                    ]),
            ]);
    }
}
