<?php

namespace App\Filament\Clusters\Laporan\Resources\Pesanans;

use App\Filament\Clusters\Laporan\LaporanCluster;
use App\Filament\Clusters\Laporan\Resources\Pesanans\Pages\CreatePesanan;
use App\Filament\Clusters\Laporan\Resources\Pesanans\Pages\EditPesanan;
use App\Filament\Clusters\Laporan\Resources\Pesanans\Pages\ListPesanans;
use App\Filament\Clusters\Laporan\Resources\Pesanans\Pages\ViewPesanan;
use App\Filament\Clusters\Laporan\Resources\Pesanans\RelationManagers\DetailsRelationManager;
use App\Filament\Clusters\Laporan\Resources\Pesanans\Schemas\PesananForm;
use App\Filament\Clusters\Laporan\Resources\Pesanans\Schemas\PesananInfolist;
use App\Filament\Clusters\Laporan\Resources\Pesanans\Tables\PesanansTable;
use App\Models\Pesanan;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;

class PesananResource extends Resource
{
    protected static ?string $model = Pesanan::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?int $navigationSort = 1;

    protected static ?string $cluster = LaporanCluster::class;

    protected static ?string $recordTitleAttribute = 'kode_pesanan';

    protected static ?string $pluralLabel = 'Riwayat Pesanan';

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
        return PesananForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return PesananInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return PesanansTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            DetailsRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListPesanans::route('/'),
            'create' => CreatePesanan::route('/create'),
            'view' => ViewPesanan::route('/{record}'),
            'edit' => EditPesanan::route('/{record}/edit'),
        ];
    }
}
