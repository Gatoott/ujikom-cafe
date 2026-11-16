<?php

namespace App\Filament\Resources\StokMasuks;

use App\Filament\Resources\StokMasuks\Pages\CreateStokMasuk;
use App\Filament\Resources\StokMasuks\Pages\EditStokMasuk;
use App\Filament\Resources\StokMasuks\Pages\ListStokMasuks;
use App\Filament\Resources\StokMasuks\Schemas\StokMasukForm;
use App\Filament\Resources\StokMasuks\Tables\StokMasuksTable;
use App\Models\StokMasuk;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;

class StokMasukResource extends Resource
{
    protected static ?string $model = StokMasuk::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedArchiveBoxArrowDown;

    protected static ?string $recordTitleAttribute = 'bahan_id';

    protected static ?string $pluralLabel = 'Stok Masuk';

    public static function canEdit(Model $record): bool
    {
        return false;
    }

    public static function canDelete(Model $record): bool
    {
        return false;
    }

    public static function form(Schema $schema): Schema
    {
        return StokMasukForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return StokMasuksTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListStokMasuks::route('/'),
            'create' => CreateStokMasuk::route('/create'),
            'edit' => EditStokMasuk::route('/{record}/edit'),
        ];
    }
}
