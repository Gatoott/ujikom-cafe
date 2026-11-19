<?php

namespace App\Filament\Clusters\Laporan\Resources\Pesanans\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class PesanansTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('kode_pesanan')
                    ->searchable(),
                TextColumn::make('kasir.username')
                    ->placeholder('-')
                    ->searchable(),
                TextColumn::make('pelanggan.no_hp')
                    ->placeholder('-')
                    ->searchable(),
                TextColumn::make('metode_bayar')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'tunai' => 'success',
                        'qris' => 'info',
                    }),
                TextColumn::make('total_akhir')
                    ->money('IDR', locale: 'id')
                    ->sortable(),
                TextColumn::make('status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'baru' => 'gray',
                        'proses' => 'warning',
                        'selesai' => 'success',
                        default => 'gray',
                    }),
                TextColumn::make('created_at')
                    ->label('Tanggal')
                    ->dateTime()
                    ->sortable(),
                TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('metode_bayar')
                    ->options([
                        'qirs' => 'qris',
                        'tunai' => 'tunai'
                    ]),
                SelectFilter::make('status')
                    ->options([
                        'baru' => 'Baru',
                        'proses' => 'Proses',
                        'selesai' => 'Selesai',
                        'batal' => 'Batal'
                    ]),
            ])
            ->recordActions([
                ViewAction::make(),
                // EditAction::make(),
            ])
            ->toolbarActions([
                // BulkActionGroup::make([
                //     DeleteBulkAction::make(),
                // ]),
            ]);
    }
}
