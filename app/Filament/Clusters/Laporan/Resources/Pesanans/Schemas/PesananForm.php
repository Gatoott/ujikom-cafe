<?php

namespace App\Filament\Clusters\Laporan\Resources\Pesanans\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class PesananForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('kode_pesanan')
                    ->required(),
                TextInput::make('no_meja')
                    ->required()
                    ->numeric(),
                TextInput::make('kasir_id')
                    ->required()
                    ->numeric(),
                TextInput::make('pelanggan_id')
                    ->required()
                    ->numeric(),
                Select::make('metode_bayar')
                    ->options(['qris' => 'Qris', 'tunai' => 'Tunai'])
                    ->required(),
                TextInput::make('subtotal')
                    ->required()
                    ->numeric(),
                TextInput::make('biaya_service')
                    ->required()
                    ->numeric(),
                TextInput::make('pajak')
                    ->required()
                    ->numeric(),
                TextInput::make('total_akhir')
                    ->required()
                    ->numeric(),
                Select::make('status')
                    ->options(['baru' => 'Baru', 'proses' => 'Proses', 'selesai' => 'Selesai'])
                    ->required(),
            ]);
    }
}
