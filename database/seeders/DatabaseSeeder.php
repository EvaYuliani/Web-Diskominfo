<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Catatan: Seeder Category sudah dihapus agar tidak error

        // 1. Akun Admin (Akses ke semua menu)
        User::create([
            'name' => 'Administrator',
            'email' => 'admin@gmail.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'is_active' => true,
        ]);

        // 2. Akun Karyawan (Akses ke Dashboard & Laporan Project)
        User::create([
            'name' => 'Akun Karyawan',
            'email' => 'karyawan@gmail.com',
            'password' => Hash::make('password'),
            'role' => 'karyawan', // Sesuai dengan middleware baru kita
            'is_active' => true,
        ]);

        // 3. Akun Programmer (Akses ke Dashboard & Laporan Layanan TI)
        User::create([
            'name' => 'Akun Programmer',
            'email' => 'programmer@gmail.com',
            'password' => Hash::make('password'),
            'role' => 'programmer', // Role baru
            'is_active' => true,
        ]);
    }
}