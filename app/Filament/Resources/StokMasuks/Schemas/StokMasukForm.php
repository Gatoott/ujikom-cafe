<?php

namespace App\Filament\Resources\StokMasuks\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class StokMasukForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('bahan_id')
                    ->required()
                    ->relationship('bahan', 'nama_bahan'),
                TextInput::make('jumlah')
                    ->required()
                    ->numeric()
                    ->inputMode('decimal'),
                TextInput::make('catatan')
                    ->default(null),
                DatePicker::make('tanggal_masuk')
                    ->default(fn () => now()->toDateString())
                    ->required(),
            ]);
    }
}
