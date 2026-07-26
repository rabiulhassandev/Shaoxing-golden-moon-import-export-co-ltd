<?php

namespace App\Filament\Resources\Fabrics;

use App\Filament\Resources\Fabrics\Pages\CreateFabric;
use App\Filament\Resources\Fabrics\Pages\EditFabric;
use App\Filament\Resources\Fabrics\Pages\ListFabrics;
use App\Filament\Resources\Fabrics\Pages\ViewFabric;
use App\Filament\Resources\Fabrics\RelationManagers\ImagesRelationManager;
use App\Filament\Resources\Fabrics\Schemas\FabricForm;
use App\Filament\Resources\Fabrics\Schemas\FabricInfolist;
use App\Filament\Resources\Fabrics\Tables\FabricsTable;
use App\Models\Fabric;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use UnitEnum;

class FabricResource extends Resource
{
    protected static ?string $model = Fabric::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedSwatch;

    protected static string|UnitEnum|null $navigationGroup = 'Catalog';

    protected static ?int $navigationSort = 1;

    protected static ?string $recordTitleAttribute = 'name';

    public static function form(Schema $schema): Schema
    {
        return FabricForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return FabricInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return FabricsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            ImagesRelationManager::class,
        ];
    }

    public static function getNavigationBadge(): ?string
    {
        return (string) static::getModel()::query()->count();
    }

    /**
     * @return list<string>
     */
    public static function getGloballySearchableAttributes(): array
    {
        return ['name', 'composition', 'short_description'];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListFabrics::route('/'),
            'create' => CreateFabric::route('/create'),
            'view' => ViewFabric::route('/{record}'),
            'edit' => EditFabric::route('/{record}/edit'),
        ];
    }

    public static function getRecordRouteBindingEloquentQuery(): Builder
    {
        return parent::getRecordRouteBindingEloquentQuery()
            ->withoutGlobalScopes([
                SoftDeletingScope::class,
            ]);
    }
}
