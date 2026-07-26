<?php

namespace App\Filament\Resources\Inquiries\Schemas;

use App\Enums\InquiryStatus;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class InquiryForm
{
    /**
     * Only the handling workflow is editable. The buyer's own submission is
     * left read-only on the view page so the record stays a faithful account
     * of what they actually sent.
     */
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Handling')
                    ->description('The submitted details are read-only. Use the view page to read the full inquiry.')
                    ->columns(2)
                    ->schema([
                        Select::make('status')
                            ->label('Status')
                            ->options(InquiryStatus::options())
                            ->required()
                            ->native(false),

                        Select::make('handled_by')
                            ->label('Handled by')
                            ->relationship('handler', 'name')
                            ->searchable()
                            ->preload()
                            ->placeholder('Unassigned'),

                        DateTimePicker::make('handled_at')
                            ->label('First actioned at')
                            ->seconds(false)
                            ->helperText('Set automatically when the status first moves off Pending.'),
                    ]),
            ]);
    }
}
