<?php

namespace App\Filament\Clusters\Laporan\Resources\Pesanans\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class PesananInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('kode_pesanan'),
                TextEntry::make('no_meja')
                    ->numeric(),
                TextEntry::make('kasir.username')
                    ->label('Kasir')
                    ->placeholder('-'),
                TextEntry::make('pelanggan.no_hp')
                    ->label('Pelanggan')
                    ->placeholder('-'),
                TextEntry::make('metode_bayar')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'qris' => 'info',
                        'tunai' => 'success',
                    }),
                TextEntry::make('subtotal')
                    ->money('IDR'),
                TextEntry::make('biaya_service')
                    ->money('IDR'),
                TextEntry::make('pajak')
                    ->money('IDR'),
                TextEntry::make('total_akhir')
                    ->money('IDR'),
                TextEntry::make('status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'baru' => 'gray',
                        'proses' => 'warning',
                        'selesai' => 'success',
                        default => 'gray',
                    }),
                TextEntry::make('created_at')
                    ->dateTime()
                    ->placeholder('-'),
                TextEntry::make('updated_at')
                    ->dateTime()
                    ->placeholder('-'),
            ]);
    }
}
