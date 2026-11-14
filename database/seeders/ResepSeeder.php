<?php

namespace Database\Seeders;

use App\Models\Resep;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ResepSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Resep::create([
            'menu_id' => 1,
            'bahan_id' => 2, 
            'takaran' => 18.00,
        ]);
        Resep::create([
            'menu_id' => 1,
            'bahan_id' => 3,
            'takaran' => 150.00,
        ]);
        Resep::create([
            'menu_id' => 1,
            'bahan_id' => 5, 
            'takaran' => 25.00,
        ]);

        Resep::create([
            'menu_id' => 2,
            'bahan_id' => 1, 
            'takaran' => 18.00,
        ]);
        Resep::create([
            'menu_id' => 2,
            'bahan_id' => 3, 
            'takaran' => 200.00,
        ]);
    }
}
