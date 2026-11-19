<?php

namespace Database\Seeders;

use App\Models\DetailPesanan;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DetailPesananSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DetailPesanan::create([
            'pesanan_id' => 1,
            'menu_id' => 1,
            'jumlah' => 2,
            'harga_satuan' => 22000,
            'subtotal' => 44000,
        ]);

        DetailPesanan::create([
            'pesanan_id' => 2,
            'menu_id' => 2,
            'jumlah' => 1,
            'harga_satuan' => 25000,
            'subtotal' => 25000,
        ]);
    }
}
