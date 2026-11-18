<?php

namespace App\Filament\Clusters\Laporan\Resources\Penjualans;

use App\Filament\Clusters\Laporan\LaporanCluster;
use App\Filament\Clusters\Laporan\Resources\Penjualans\Pages\CreatePenjualan;
use App\Filament\Clusters\Laporan\Resources\Penjualans\Pages\EditPenjualan;
use App\Filament\Clusters\Laporan\Resources\Penjualans\Pages\ListPenjualans;
use App\Filament\Clusters\Laporan\Resources\Penjualans\Schemas\PenjualanForm;
use App\Filament\Clusters\Laporan\Resources\Penjualans\Tables\PenjualansTable;
use App\Models\DetailPesanan; 
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;

class PenjualanResource extends Resource
{
    protected static ?string $model = DetailPesanan::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $cluster = LaporanCluster::class;

    protected static ?string $recordTitleAttribute = 'nama_menu';

    protected static ?string $pluralLabel = 'Penjualan per Menu';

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
        return PenjualanForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return PenjualansTable::configure($table);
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
            'index' => ListPenjualans::route('/'),
            'create' => CreatePenjualan::route('/create'),
            'edit' => EditPenjualan::route('/{record}/edit'),
        ];
    }
}
