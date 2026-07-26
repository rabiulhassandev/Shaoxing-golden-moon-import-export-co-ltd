<?php

namespace App\Filament\Resources\Fabrics\RelationManagers;

use App\Models\FabricImage;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class ImagesRelationManager extends RelationManager
{
    protected static string $relationship = 'images';

    protected static ?string $title = 'Images';

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                FileUpload::make('path')
                    ->label('Image')
                    ->image()
                    ->disk('public')
                    ->directory('fabrics')
                    ->imageEditor()
                    ->required()
                    ->maxSize(4096)
                    ->helperText('Square or 4:3 works best. Max 4 MB.'),

                TextInput::make('alt')
                    ->label('Alt text')
                    ->maxLength(255)
                    ->helperText('Describes the image for screen readers and when it fails to load.'),

                Toggle::make('is_primary')
                    ->label('Primary image')
                    ->helperText('Used on catalog cards and as the gallery default. Only one per fabric.'),

                TextInput::make('sort_order')
                    ->label('Sort order')
                    ->numeric()
                    ->default(0)
                    ->required(),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('alt')
            ->columns([
                ImageColumn::make('path')
                    ->label('Image')
                    ->disk('public')
                    ->height(64)
                    ->width(64),

                TextColumn::make('alt')
                    ->label('Alt text')
                    ->placeholder('— none —')
                    ->wrap(),

                IconColumn::make('is_primary')
                    ->label('Primary')
                    ->boolean(),

                TextColumn::make('sort_order')
                    ->label('Order')
                    ->numeric()
                    ->sortable(),
            ])
            ->defaultSort('sort_order')
            ->reorderable('sort_order')
            ->headerActions([
                CreateAction::make()
                    ->label('Add image')
                    ->after(fn (FabricImage $record) => $this->demoteOtherPrimaries($record)),
            ])
            ->recordActions([
                EditAction::make()
                    ->after(fn (FabricImage $record) => $this->demoteOtherPrimaries($record)),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }

    /**
     * Keeps "primary" single per fabric, since the public gallery and catalog
     * cards both read a single primary image.
     */
    private function demoteOtherPrimaries(FabricImage $record): void
    {
        if (! $record->is_primary) {
            return;
        }

        FabricImage::query()
            ->where('fabric_id', $record->fabric_id)
            ->whereKeyNot($record->getKey())
            ->update(['is_primary' => false]);
    }
}
