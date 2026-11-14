<?php

namespace Database\Seeders;

use App\Models\Pesanan;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PesananSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Pesanan::create([
            'kode_pesanan' => 'KS-GI3A',
            'no_meja' => 1,
            'kasir_id' => 2, 
            'pelanggan_id' => 3,
            'metode_bayar' => 'qris',
            'subtotal' => 44000,
            'biaya_service' => 2200,
            'pajak' => 4400,
            'total_akhir' => 50600,
            'status' => 'selesai',
        ]);

        Pesanan::create([
            'kode_pesanan' => 'KS-SAKJ',
            'no_meja' => 5,
            'kasir_id' => 2,
            'pelanggan_id' => 3,
            'metode_bayar' => 'tunai',
            'subtotal' => 25000,
            'biaya_service' => 1250,
            'pajak' => 2500,
            'total_akhir' => 28750,
            'status' => 'proses',
        ]);
    }
}
