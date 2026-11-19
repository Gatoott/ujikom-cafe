<?php

namespace App\Filament\Widgets;

use App\Models\BahanBaku;
use Filament\Actions\BulkActionGroup;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;
use Illuminate\Database\Eloquent\Builder;

class StokMenipis extends TableWidget
{
    protected int|string|array $columnSpan = 'full';
    public function table(Table $table): Table
    {
        return $table
            ->query(BahanBaku::whereColumn('stok', '<=', 'batas_min'))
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
            ->headerActions([
                //
            ])
            ->recordActions([
                //
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    //
                ]),
            ]);
    }
}
