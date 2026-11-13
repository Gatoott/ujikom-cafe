<?php

namespace App\Filament\Resources\BahanBakus\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class BahanBakuForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('nama_bahan')
                    ->required(),
                TextInput::make('harga')
                    ->prefix('Rp')
                    ->required()
                    ->numeric(),
                TextInput::make('stok')
                    ->required()
                    ->numeric(),
                Select::make('satuan_dasar')
                    ->options([
                        'g' => 'Gram (g)',
                        'ml' => 'Mililiter (ml)',
                        'pcs' => 'Pieces (pcs)',
                    ])
                    ->required(),
                TextInput::make('batas_min')
                    ->required()
                    ->numeric()
                    ->default(0.0),
                Hidden::make('tgl_update_harga')
                    ->default(fn () => now()->toDateString()),
            ]);
    }
}
