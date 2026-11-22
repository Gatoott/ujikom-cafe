<?php

namespace App\Filament\Resources\Reseps;

use App\Filament\Resources\Menus\RelationManagers\ResepsRelationManager;
use App\Filament\Resources\Reseps\Pages\CreateResep;
use App\Filament\Resources\Reseps\Pages\EditResep;
use App\Filament\Resources\Reseps\Pages\ListReseps;
use App\Filament\Resources\Reseps\Pages\ViewResep;
use App\Filament\Resources\Reseps\Schemas\ResepForm;
use App\Filament\Resources\Reseps\Schemas\ResepInfolist;
use App\Filament\Resources\Reseps\Tables\ResepsTable;
use App\Models\Menu;
use App\Models\Resep;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class ResepResource extends Resource
{
    protected static ?string $model = Menu::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedDocumentText;

    protected static ?string $recordTitleAttribute = 'nama_menu';

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()->whereHas('reseps');
    }

    public static function canDelete(Model $record): bool
    {
        return false;
    }

    protected static ?string $pluralLabel = 'Resep';

    public static function form(Schema $schema): Schema
    {
        return ResepForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return ResepInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return ResepsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            ResepsRelationManager::class
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListReseps::route('/'),
            'create' => CreateResep::route('/create'),
            'view' => ViewResep::route('/{record}'),
            'edit' => EditResep::route('/{record}/edit'),
        ];
    }
}
