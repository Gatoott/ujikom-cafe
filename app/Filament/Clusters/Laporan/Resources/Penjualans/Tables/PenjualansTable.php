<?php

namespace App\Filament\Clusters\Laporan\Resources\Penjualans\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DatePicker;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class PenjualansTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->modifyQueryUsing(fn ($query) => $query
                ->selectRaw('
                    menu_id as id,
                    menu_id,
                    SUM(jumlah) as total_terjual,
                    SUM(subtotal) as total_penjualan
                ')
                ->whereHas('pesanan', function ($query) {
                    $query->where('status', 'selesai');
                })
                ->groupBy('menu_id')
                ->with('menu')
            )
            ->columns([
                TextColumn::make('menu.nama_menu')
                    ->searchable()
                    ->label('Nama Menu'),

                TextColumn::make('total_terjual')
                    ->sortable()
                    ->label('Jumlah Terjual'),
                TextColumn::make('total_penjualan')
                    ->sortable()
                    ->money('IDR')
                    ->label('Jumlah Pendapatan'),
            ])
            ->filters([
                Filter::make('periode')
                    ->schema([
                        DatePicker::make('dari')
                            ->label('Dari Tanggal'),

                        DatePicker::make('sampai')
                            ->label('Sampai Tanggal'),
                    ])
                    ->query(fn (Builder $query, array $data) => $query
                        ->when(
                            $data['dari'] ?? null,
                            fn (Builder $query, $tanggal_pilih) =>
                                $query->whereDate('pesanans.created_at', '>=', $tanggal_pilih)
                        )
                        ->when(
                            $data['sampai'] ?? null,
                            fn (Builder $query, $tanggal_pilih) =>
                                $query->whereDate('pesanans.created_at', '<=', $tanggal_pilih)
                        )
                    ),
            ])
            ->recordActions([
                // EditAction::make(),
            ])
            ->toolbarActions([
                // BulkActionGroup::make([
                //     DeleteBulkAction::make(),
                // ]),
            ]);
    }
}
