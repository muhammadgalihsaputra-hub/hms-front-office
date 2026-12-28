<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class PmsAccountSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Akun Developer / Master Web (Akses penuh, tidak bisa diregister publik)
        User::updateOrCreate(
            ['email' => 'dev@pms.ac.id'],
            [
                'name' => 'Muhammad Galih Saputra (Developer)',
                'nidn_nim' => 'DEV001',
                'role' => 'master',
                'password' => Hash::make('DevPms#2026'),
            ]
        );

        // 2. Akun Demo Dosen (Pengamat / Pembimbing FO & HK + Import Mahasiswa)
        User::updateOrCreate(
            ['email' => 'dosen.demo@pms.ac.id'],
            [
                'name' => 'Dosen Demo Perhotelan',
                'nidn_nim' => 'DSN001',
                'role' => 'admin',
                'password' => Hash::make('Dosen#2026'),
            ]
        );

        // 3. Akun Demo Mahasiswa (Login bisa pakai NIM atau email, password awal = NIM)
        User::updateOrCreate(
            ['email' => '2301000@pms.ac.id'],
            [
                'name' => 'Mahasiswa Demo Perhotelan',
                'nidn_nim' => '2301000',
                'role' => 'front_office',
                'password' => Hash::make('2301000'),
            ]
        );
    }
}