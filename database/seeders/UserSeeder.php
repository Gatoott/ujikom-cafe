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
            'username' => 'manager',
            'role' => 'manager',
            'password' => Hash::make('manager'),
        ],);
        User::create([
            'username' => 'kasir',
            'role' => 'kasir',
            'password' => Hash::make('kasir'),
        ],);
        User::create([
            'username' => 'pelanggan',
            'role' => 'pelanggan',
            'password' => Hash::make('pelanggan'),
        ],);
    }
}
