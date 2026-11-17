<?php

namespace App\Filament\Imports;

use App\Models\BahanBaku;
use Filament\Actions\Imports\ImportColumn;
use Filament\Actions\Imports\Importer;
use Filament\Actions\Imports\Models\Import;
use Illuminate\Support\Number;
use Illuminate\Validation\Rule;

class BahanBakuImporter extends Importer
{
    protected static ?string $model = BahanBaku::class;

    public static function getColumns(): array
    {
        return [
            ImportColumn::make('kode_bahan')
                ->guess(['kode', 'kode_menu'])
                ->requiredMapping()
                ->rules(['required', 'string', 'max:255']),

            ImportColumn::make('nama_bahan')
                ->requiredMapping()
                ->rules(['required', 'string', 'max:255']),

            ImportColumn::make('stok')
                ->guess(['stok_awal'])
                ->requiredMapping()
                ->numeric(decimalPlaces: 2)
                ->rules(['required', 'numeric', 'min:0']),

            ImportColumn::make('satuan_dasar')
                ->guess(['satuan'])
                ->requiredMapping()
                ->castStateUsing(fn (string $state): string => strtolower(trim($state)))
                ->rules([
                    'required',
                    Rule::in(['kg', 'g', 'gram', 'liter', 'l', 'ml', 'pcs']),
                ]),

            ImportColumn::make('harga')
                ->guess(['harga_per_satuan'])
                ->requiredMapping()
                ->numeric(decimalPlaces: 2)
                ->rules(['required', 'numeric', 'min:0']),
        ];
    }

    public function resolveRecord(): BahanBaku
    {
        $kodeBahan = trim($this->data['kode_bahan']);

        return BahanBaku::firstOrNew([
            'kode_bahan' => $kodeBahan,
        ]);
    }

    protected function beforeSave(): void
    {
        $stok = (float) $this->record->stok;
        $harga = (float) $this->record->harga;
        $satuan = strtolower(trim($this->record->satuan_dasar));

        switch ($satuan) {
            case 'kg':
                $stok *= 1000;
                $harga /= 1000;
                $satuan = 'g';
                break;

            case 'gram':
                $satuan = 'g';
                break;

            case 'liter':
            case 'l':
                $stok *= 1000;
                $harga /= 1000;
                $satuan = 'ml';
                break;
        }

        $this->record->stok = $stok;
        $this->record->harga = $harga;
        $this->record->satuan_dasar = $satuan;
    }

    public static function getCompletedNotificationBody(Import $import): string
    {
        $pesan = 'Import bahan baku selesai. ' . Number::format($import->successful_rows) . ' baris berhasil diimport.';

        if ($gagal_import = $import->getFailedRowsCount()) {
            $pesan .= ' ' . Number::format($gagal_import) . ' baris gagal diimport.';
        }

        return $pesan;
    }
}   