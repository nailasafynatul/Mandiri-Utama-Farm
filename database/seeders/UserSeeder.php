<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. Admin Utama
        User::create([
            'name'     => 'Admin Utama',
            'email'    => 'admin@gmail.com',
            'password' => Hash::make('password123'),
            'role'     => 'admin',   
        ]);

        // 2. Customer Contoh (opsional)
        // User::create([
        //     'name'     => 'Budi Pembeli',
        //     'email'    => 'budi@gmail.com',
        //     'password' => Hash::make('password123'),
        //     'role'     => 'customer',
        // ]);
    }
}
