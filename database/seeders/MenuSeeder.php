<?php

namespace Database\Seeders;

use App\Models\Menu;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class MenuSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Menu::create([
            'kode_menu' => 'MNU-015',
            'nama_menu' => 'Es Kopi Susu Gula Aren',
            'kategori' => 'minuman',
            'harga' => 22000,
            'is_aktif' => true,
            'status' => 'tersedia',
        ]);

        Menu::create([
            'kode_menu' => 'MNU-016',
            'nama_menu' => 'Hot Caffe Latte',
            'kategori' => 'minuman',
            'harga' => 25000,
            'is_aktif' => true,
            'status' => 'tersedia',
        ]);
    }
}
