<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Admin
        User::create([
            'name'     => 'Admin',
            'email'    => 'admin@gmail.com',
            'password' => Hash::make('admin123'),
            'role'     => 'admin',
            'id_loket' => null,
        ]);

        // Loket Kecamatan
        User::create([
            'name'     => 'Petugas Kecamatan',
            'email'    => 'kecamatan@gmail.com',
            'password' => Hash::make('kecamatan123'),
            'role'     => 'petugas',
            'id_loket' => 1,
        ]);

        // Loket Samsat
        User::create([
            'name'     => 'Petugas Samsat',
            'email'    => 'samsat@gmail.com',
            'password' => Hash::make('samsat123'),
            'role'     => 'petugas',
            'id_loket' => 2,
        ]);

        // Loket Capil
        User::create([
            'name'     => 'Petugas Capil',
            'email'    => 'capil@gmail.com',
            'password' => Hash::make('capil123'),
            'role'     => 'petugas',
            'id_loket' => 3,
        ]);
    }
}