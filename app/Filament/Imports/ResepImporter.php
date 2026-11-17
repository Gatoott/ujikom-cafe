<?php

namespace App\Filament\Imports;

use App\Models\BahanBaku;
use App\Models\Menu;
use App\Models\Resep;
use Filament\Actions\Imports\Exceptions\RowImportFailedException;
use Filament\Actions\Imports\ImportColumn;
use Filament\Actions\Imports\Importer;
use Filament\Actions\Imports\Models\Import;
use Illuminate\Support\Number;

class ResepImporter extends Importer
{
    protected static ?string $model = Resep::class;

    public static function getColumns(): array
    {
        return [
            ImportColumn::make('kode_menu')
                ->requiredMapping()
                ->fillRecordUsing(fn () => null)
                ->rules(['required', 'string']),

            ImportColumn::make('nama_bahan')
                ->requiredMapping()
                ->fillRecordUsing(fn () => null)
                ->rules(['required', 'string']),

            ImportColumn::make('takaran')
                ->requiredMapping()
                ->numeric(decimalPlaces: 2)
                ->rules(['required', 'numeric', 'min:0.01']),
        ];
    }

    public function resolveRecord(): Resep
    {
        $menu = Menu::where(
            'kode_menu',
            trim($this->data['kode_menu'])
        )->first();

        if (!$menu) {
            throw new RowImportFailedException('Kode menu tidak ditemukan.');
        }

        $nama_bahan_csv = mb_strtolower(trim($this->data['nama_bahan']));

        $daftar_bahan = BahanBaku::all();

        $bahan = $daftar_bahan->first(function ($item) use ($nama_bahan_csv) {
            return mb_strtolower(trim($item->nama_bahan)) === $nama_bahan_csv;
        });

        if (!$bahan) {
            foreach ($daftar_bahan as $bahan_baku) {
                $namaDatabase = mb_strtolower(trim($bahan_baku->nama_bahan));

                if (levenshtein($nama_bahan_csv, $namaDatabase) <= 1) {
                    $bahan = $bahan_baku;
                    break;
                }
            }
        }

        if (!$bahan) {
            throw new RowImportFailedException(
                "Bahan '{$this->data['nama_bahan']}' tidak ditemukan atau terlalu berbeda."
            );
        }

        $resep = Resep::firstOrNew([
            'menu_id' => $menu->id,
            'bahan_id' => $bahan->id,
        ]);

        if ($resep->exists) {
            throw new RowImportFailedException(
                "Baris ganda: bahan '{$bahan->nama_bahan}' sudah ada pada menu {$menu->kode_menu}."
            );
        }

        return $resep;
    }

    public static function getCompletedNotificationBody(Import $import): string
    {
        $pesan = 'Import resep selesai. ' . Number::format($import->successful_rows) . ' baris berhasil diimport.';

        if ($gagalImport = $import->getFailedRowsCount()) {
            $pesan .= ' ' . Number::format($gagalImport) . ' baris dilewati/gagal. Unduh file baris gagal untuk melihat alasannya.';
        }

        return $pesan;
    }
}
