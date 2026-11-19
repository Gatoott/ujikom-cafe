<?php

namespace App\Filament\Clusters\Laporan\Resources\Margins;

use App\Filament\Clusters\Laporan\LaporanCluster;
use App\Filament\Clusters\Laporan\Resources\Margins\Pages\CreateMargin;
use App\Filament\Clusters\Laporan\Resources\Margins\Pages\EditMargin;
use App\Filament\Clusters\Laporan\Resources\Margins\Pages\ListMargins;
use App\Filament\Clusters\Laporan\Resources\Margins\Schemas\MarginForm;
use App\Filament\Clusters\Laporan\Resources\Margins\Tables\MarginsTable;
use App\Models\Menu;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;

class MarginResource extends Resource
{
    protected static ?string $model = Menu::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?int $navigationSort = 3;
    protected static ?string $pluralLabel = 'HPP & Margin';

    protected static ?string $cluster = LaporanCluster::class;

    protected static ?string $recordTitleAttribute = 'nama_menu';

    public static function canCreate(): bool
    {
        return false;
    }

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
        return MarginForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return MarginsTable::configure($table);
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
            'index' => ListMargins::route('/'),
            'create' => CreateMargin::route('/create'),
            'edit' => EditMargin::route('/{record}/edit'),
        ];
    }
}
