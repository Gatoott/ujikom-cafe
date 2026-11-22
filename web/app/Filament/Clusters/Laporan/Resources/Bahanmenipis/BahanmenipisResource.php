<?php

namespace App\Filament\Clusters\Laporan\Resources\Bahanmenipis;

use App\Filament\Clusters\Laporan\LaporanCluster;
use App\Filament\Clusters\Laporan\Resources\Bahanmenipis\Pages\CreateBahanmenipis;
use App\Filament\Clusters\Laporan\Resources\Bahanmenipis\Pages\EditBahanmenipis;
use App\Filament\Clusters\Laporan\Resources\Bahanmenipis\Pages\ListBahanmenipis;
use App\Filament\Clusters\Laporan\Resources\Bahanmenipis\Schemas\BahanmenipisForm;
use App\Filament\Clusters\Laporan\Resources\Bahanmenipis\Tables\BahanmenipisTable;
use App\Models\BahanBaku;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;
use Override;

class BahanmenipisResource extends Resource
{
    protected static ?string $model = BahanBaku::class;

    protected static ?string $pluralLabel = 'Bahan Menipis';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?int $navigationSort = 2;
    protected static ?string $cluster = LaporanCluster::class;

    protected static ?string $recordTitleAttribute = 'nama_bahan';

    public static function getNavigationBadge(): ?string
    {
        return (string) BahanBaku::query()
            ->whereColumn('stok', '<=', 'batas_min')
            ->count();
    }

    public static function getNavigationBadgeColor(): ?string
    {
        return 'danger';
    }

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
        return BahanmenipisForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return BahanmenipisTable::configure($table);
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
            'index' => ListBahanmenipis::route('/'),
            // 'create' => CreateBahanmenipis::route('/create'),
            // 'edit' => EditBahanmenipis::route('/{record}/edit'),
        ];
    }
}
