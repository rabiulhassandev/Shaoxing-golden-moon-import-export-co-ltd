<?php

namespace App\Filament\Resources\Users\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class UserForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->required()
                    ->maxLength(255),

                TextInput::make('email')
                    ->label('Email address')
                    ->email()
                    ->required()
                    ->unique(ignoreRecord: true)
                    ->maxLength(255),

                TextInput::make('password')
                    ->password()
                    ->revealable()
                    // Required on create; on edit, an empty field leaves it unchanged.
                    ->required(fn (string $operation): bool => $operation === 'create')
                    ->dehydrated(fn (?string $state): bool => filled($state))
                    ->minLength(8)
                    ->maxLength(255)
                    ->helperText(fn (string $operation): string => $operation === 'create'
                        ? 'Minimum 8 characters.'
                        : 'Leave blank to keep the current password.'),

                Toggle::make('is_admin')
                    ->label('Panel access')
                    ->helperText('Only users with this enabled can sign in to the admin panel.'),
            ]);
    }
}
