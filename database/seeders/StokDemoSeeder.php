<?php

namespace Database\Seeders;

use App\Models\BahanBaku;
use App\Services\UpdateStatusTersedia;
use Illuminate\Database\Seeder;

class StokDemoSeeder extends Seeder
{
    public function run(): void
    {
        $file = fopen(database_path('data/Data_Seeder_CSV/seed_stok_demo.csv'), 'r');

        fgetcsv($file);

        while (($data = fgetcsv($file)) !== false) {
            $namaBahan = trim($data[0]);
            $jumlah = (float) $data[1];
            $satuan = strtolower(trim($data[2]));

            if ($satuan === 'kg') {
                $jumlah *= 1000;
                $satuan = 'g';

            } elseif ($satuan === 'gram') {
                $satuan = 'g';

            } elseif ($satuan === 'liter' || $satuan === 'l') {
                $jumlah *= 1000;
                $satuan = 'ml';
            }

            BahanBaku::where('nama_bahan', $namaBahan)
                ->update([
                    'stok' => $jumlah,
                    'satuan_dasar' => $satuan,
                ]);
        }

        app(UpdateStatusTersedia::class)->update_status_tersedia();

        fclose($file);
    }
}