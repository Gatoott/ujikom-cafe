<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::create([
            'nama' => 'manager',
            'no_hp' => '0123456789',
            'role' => 'manager',
            'password' => Hash::make('manager'),
        ],);
        User::create([
            'nama' => 'kasir',
            'no_hp' => '1234567890',
            'role' => 'kasir',
            'password' => Hash::make('kasir'),
        ],);
    }
}
