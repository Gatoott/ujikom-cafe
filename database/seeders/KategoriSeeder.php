<?php

namespace Database\Seeders;

use App\Models\Kategori;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class KategoriSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Kategori::create([
            'kode_kategori' => 'DRINK',
            'nama_kategori' => 'Minuman'
        ]);
        Kategori::create([
            'kode_kategori' => 'FOOD',
            'nama_kategori' => 'Makanan'
        ]);
    }
}
