<?php

namespace App\Filament\Resources\Bahanmenipis\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class BahanmenipisEditForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('nama_bahan')
                    ->label('Nama Bahan'),

                TextInput::make('batas_min')
                    ->label('Batas Minimum')
                    ->numeric()
                    ->required(),

                TextInput::make('satuan_dasar')
            ]);
    }
}