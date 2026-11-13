<?php

namespace App\Filament\Resources\Menus\Schemas;

use App\Models\BahanBaku;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;

class MenuForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                FileUpload::make('image')
                    ->columnSpanFull()
                    ->image(),
                TextInput::make('nama_menu')
                    ->required(),
                TextInput::make('kategori')
                    ->default(null),
                TextInput::make('harga')
                    ->required()
                    ->numeric(),
                Toggle::make('is_aktif')
                    ->label('Menu Aktif')
                    ->default(true)
                    ->inline(false)
                    ->required(),
                Hidden::make('status')
                    ->default('tersedia'),
                Repeater::make('reseps')
                    ->label('Resep')
                    ->columnSpanFull()
                    ->relationship()
                    ->columns(2)
                    ->addActionLabel('Tambah Barang')
                    ->required()
                    ->schema([
                        Select::make('bahan_id')
                            ->label('Bahan Baku')
                            ->live()
                            ->relationship('bahan', 'nama_bahan')
                            ->required(),
                        TextInput::make('takaran')
                            ->live()
                            ->required()
                            ->label('Takaran')
                            ->suffix(fn (Get $get) =>
                                BahanBaku::find($get('bahan_id'))?->satuan_dasar
                            ),
                    ]),
            ]);
    }
}
