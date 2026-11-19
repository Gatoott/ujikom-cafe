<?php

namespace App\Filament\Imports;

use App\Models\Kategori;
use App\Models\Menu;
use Filament\Actions\Imports\Exceptions\RowImportFailedException;
use Filament\Actions\Imports\ImportColumn;
use Filament\Actions\Imports\Importer;
use Filament\Actions\Imports\Models\Import;
use Illuminate\Support\Number;

class MenuImporter extends Importer
{
    protected static ?string $model = Menu::class;

    public static function getColumns(): array
    {
        return [
            ImportColumn::make('kode_menu')
                ->guess(['kode'])
                ->requiredMapping()
                ->rules(['required', 'string', 'max:255']),

            ImportColumn::make('nama_menu')
                ->requiredMapping()
                ->rules(['required', 'string', 'max:255']),

            ImportColumn::make('kategori')
                ->requiredMapping()
                ->fillRecordUsing(fn () => null)
                ->rules(['required', 'string', 'max:255']),

            ImportColumn::make('harga')
                ->guess(['harga_jual'])
                ->requiredMapping()
                ->numeric(decimalPlaces: 2)
                ->rules(['required', 'numeric', 'min:0']),
        ];
    }

    public function resolveRecord(): Menu
    {
        $kategori = Kategori::whereRaw('LOWER(TRIM(nama_kategori)) = ?', [mb_strtolower(trim($this->data['kategori']))])->first();

        if (!$kategori) {
            throw new RowImportFailedException('Kategori tidak ditemukan.');
        }

        $menu = Menu::firstOrNew([
            'kode_menu' => trim($this->data['kode_menu']),
        ]);

        $menu->kategori_id = $kategori->id;

        return $menu;
    }

    public static function getCompletedNotificationBody(Import $import): string
    {
        $pesan = 'Import menu selesai. ' . Number::format($import->successful_rows) . ' baris berhasil diimport.';

        if ($gagal_import = $import->getFailedRowsCount()) {
            $pesan .= ' ' . Number::format($gagal_import) . ' baris gagal diimport.';
        }

        return $pesan;
    }
}
