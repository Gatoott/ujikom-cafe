<?php

namespace App\Filament\Clusters\Laporan\Resources\Bahanmenipis\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class BahanmenipisTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->modifyQueryUsing(fn ($query) => $query->whereColumn('stok', '<=', 'batas_min'))
            ->columns([
                TextColumn::make('nama_bahan')
                    ->searchable(),
                TextColumn::make('stok')
                    ->label('Stok Saat Ini')
                    ->sortable(),
                TextColumn::make('batas_min')
                    ->label('Stok Minimum')
                    ->sortable(),
                TextColumn::make('satuan_dasar')
                    ->searchable(),
            ])
            ->filters([
                //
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
