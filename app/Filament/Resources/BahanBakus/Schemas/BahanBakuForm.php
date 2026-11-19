<?php

namespace App\Filament\Resources\BahanBakus\Schemas;

use App\Models\BahanBaku;
use Closure;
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
                    ->rules([
                        fn ($record) => function ($attribute, $value, $fail) use ($record) {
                            $nama = mb_strtolower(trim($value));

                            $query = BahanBaku::whereRaw(
                                'LOWER(TRIM(nama_bahan)) = ?',
                                [$nama]
                            );

                            if ($record) {
                                $query->where('id', '!=', $record->id);
                            }

                            if ($query->exists()) {
                                $fail('Nama bahan ini sudah ada.');
                            }
                        },
                    ])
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
