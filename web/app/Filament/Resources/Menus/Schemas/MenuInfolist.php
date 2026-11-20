<?php

namespace App\Filament\Resources\Menus\Schemas;

use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\ImageEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class MenuInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                ImageEntry::make('image')
                    ->placeholder('-'),
                TextEntry::make('nama_menu'),
                TextEntry::make('kategori.nama_kategori')
                    ->placeholder('-'),
                TextEntry::make('harga')
                    ->money("IDR"),
                TextEntry::make('hpp')
                    ->money("IDR"),
                TextEntry::make('margin')
                    ->money("IDR"),
                IconEntry::make('is_aktif')
                    ->label('Menu Aktif')
                    ->boolean(),
                TextEntry::make('status')
                    ->badge(),
                TextEntry::make('created_at')
                    ->dateTime()
                    ->placeholder('-'),
                TextEntry::make('updated_at')
                    ->dateTime()
                    ->placeholder('-'),
            ]);
    }
}
