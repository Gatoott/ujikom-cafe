<?php

namespace App\Filament\Resources\BahanBakus\Tables;

use App\Filament\Resources\Bahanmenipis\Schemas\BahanmenipisEditForm;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class BahanBakusTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('nama_bahan')
                    ->searchable(),
                TextColumn::make('harga')
                    ->money('IDR', locale: 'id', decimalPlaces: 2)
                    ->sortable(),
                TextColumn::make('stok')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('satuan_dasar')
                    ->searchable(),
                TextColumn::make('batas_min')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('tgl_update_harga')
                    ->label('Tanggal Update Harga')
                    ->placeholder('-')
                    ->date()
                    ->sortable(),
                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                EditAction::make()
                    ->schema(fn (Schema $schema) => BahanmenipisEditForm::configure($schema)),
            ])
            ->toolbarActions([
                // BulkActionGroup::make([
                //     DeleteBulkAction::make(),
                // ]),
            ]);
    }
}
