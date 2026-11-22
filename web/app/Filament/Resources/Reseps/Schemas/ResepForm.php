<?php

namespace App\Filament\Resources\Reseps\Schemas;

use App\Models\BahanBaku;
use App\Models\Menu;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;

class ResepForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('menu_id')
                ->label('Pilih Menu')
                ->options(Menu::doesntHave('reseps')->pluck('nama_menu', 'id'))
                ->searchable()
                ->visibleOn('create')
                ->columnSpanFull()
                ->required(),

            Repeater::make('daftar_bahan')
                ->label('Bahan Baku')
                ->columnSpanFull()
                ->columns(2)
                ->addActionLabel('Tambah Bahan')
                ->required()
                ->schema([
                    Select::make('bahan_id')
                        ->label('Bahan Baku')
                        ->live()
                        ->options(BahanBaku::pluck('nama_bahan', 'id'))
                        ->searchable()
                        ->required(),

                    TextInput::make('takaran')
                        ->label('Takaran')
                        ->numeric()
                        ->required()
                        ->suffix(fn (Get $get) => BahanBaku::find($get('bahan_id'))?->satuan_dasar),
                ]),
            ]);
    }
}
