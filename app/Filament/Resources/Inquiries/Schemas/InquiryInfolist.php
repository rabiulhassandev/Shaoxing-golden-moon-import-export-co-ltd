<?php

namespace App\Filament\Resources\Inquiries\Schemas;

use App\Enums\InquiryStatus;
use App\Enums\InquiryType;
use App\Models\Inquiry;
use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\RepeatableEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class InquiryInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Inquiry')
                    ->columns(3)
                    ->schema([
                        TextEntry::make('reference')
                            ->label('Reference')
                            ->copyable(),

                        TextEntry::make('type')
                            ->badge()
                            ->formatStateUsing(fn (InquiryType $state): string => $state->label()),

                        TextEntry::make('status')
                            ->badge()
                            ->formatStateUsing(fn (InquiryStatus $state): string => $state->label())
                            ->color(fn (InquiryStatus $state): string => $state->color()),

                        TextEntry::make('created_at')
                            ->label('Received')
                            ->dateTime('j M Y, H:i'),

                        TextEntry::make('handler.name')
                            ->label('Handled by')
                            ->placeholder('Unassigned'),

                        TextEntry::make('handled_at')
                            ->label('First actioned')
                            ->dateTime('j M Y, H:i')
                            ->placeholder('Not yet actioned'),
                    ]),

                Section::make('Contact')
                    ->columns(2)
                    ->schema([
                        TextEntry::make('full_name')->label('Full name'),
                        TextEntry::make('company_name')->label('Company'),

                        TextEntry::make('email')
                            ->label('Email')
                            ->copyable()
                            ->url(fn (Inquiry $record): string => "mailto:{$record->email}"),

                        TextEntry::make('country_region')->label('Country / region'),
                    ]),

                Section::make('Requirement')
                    ->columns(3)
                    ->schema([
                        TextEntry::make('fabricInterest.name')
                            ->label('Fabric interest')
                            ->placeholder('None selected'),

                        IconEntry::make('is_custom_order')
                            ->label('Custom order')
                            ->boolean(),

                        TextEntry::make('estimated_volume_meters')
                            ->label('Estimated volume')
                            ->numeric()
                            ->suffix(' meters')
                            ->placeholder('Not given'),

                        TextEntry::make('message')
                            ->label('Message')
                            ->columnSpanFull(),
                    ]),

                Section::make('Fabrics requested')
                    ->visible(fn (Inquiry $record): bool => $record->fabrics->isNotEmpty())
                    ->schema([
                        RepeatableEntry::make('fabrics')
                            ->hiddenLabel()
                            ->columns(3)
                            ->schema([
                                TextEntry::make('name')->label('Fabric'),
                                TextEntry::make('composition')->label('Composition'),
                                TextEntry::make('pivot.quantity_meters')
                                    ->label('Quantity')
                                    ->numeric()
                                    ->suffix(' meters')
                                    ->placeholder('Not specified'),
                            ]),
                    ]),

                Section::make('Audit trail')
                    ->columns(2)
                    ->collapsed()
                    ->schema([
                        TextEntry::make('consented_at')
                            ->label('Privacy consent given')
                            ->dateTime('j M Y, H:i')
                            ->placeholder('No record'),

                        TextEntry::make('ip_address')
                            ->label('IP address')
                            ->placeholder('Not recorded'),

                        TextEntry::make('user_agent')
                            ->label('User agent')
                            ->placeholder('Not recorded')
                            ->columnSpanFull(),
                    ]),
            ]);
    }
}
