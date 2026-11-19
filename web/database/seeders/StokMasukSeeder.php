<?php

namespace Database\Seeders;

use App\Models\StokMasuk;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class StokMasukSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        StokMasuk::create([
            'bahan_id' => 1, 
            'jumlah' => 2000,
            'tanggal_masuk' => now()->toDateString(),
        ]);

        StokMasuk::create([
            'bahan_id' => 3, 
            'jumlah' => 6000,
            'tanggal_masuk' => now()->toDateString(),
        ]);
    }
}
