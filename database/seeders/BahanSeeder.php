<?php

namespace Database\Seeders;

use App\Models\BahanBaku;
use Illuminate\Database\Seeder;

class BahanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $dataBahan = [
            [
                'kode_bahan' => 'BHN-001',
                'nama_bahan' => 'Biji kopi arabika',
                'harga' => 185.40,
                'stok' => 5000.00,
                'satuan_dasar' => 'g',
                'batas_min' => 1000.00,
                'tgl_update_harga' => now(),
            ],
            [
                'kode_bahan' => 'BHN-002',
                'nama_bahan' => 'Biji kopi robusta',
                'harga' => 116.40,
                'stok' => 5000.00,
                'satuan_dasar' => 'g',
                'batas_min' => 1000.00,
                'tgl_update_harga' => now(),
            ],
            [
                'kode_bahan' => 'BHN-003',
                'nama_bahan' => 'Susu UHT',
                'harga' => 18.54,
                'stok' => 12000.00,
                'satuan_dasar' => 'ml',
                'batas_min' => 3000.00,
                'tgl_update_harga' => now(),
            ],
            [
                'kode_bahan' => 'BHN-004',
                'nama_bahan' => 'Gula pasir',
                'harga' => 16.48,
                'stok' => 10000.00,
                'satuan_dasar' => 'g',
                'batas_min' => 2000.00,
                'tgl_update_harga' => now(),
            ],
            [
                'kode_bahan' => 'BHN-005',
                'nama_bahan' => 'Gula aren cair',
                'harga' => 45.00,
                'stok' => 5000.00,
                'satuan_dasar' => 'ml',
                'batas_min' => 1000.00,
                'tgl_update_harga' => now(),
            ],
        ];

        foreach ($dataBahan as $bahan) {
            BahanBaku::create($bahan);
        }
    }
}
