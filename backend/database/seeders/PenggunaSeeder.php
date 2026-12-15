<?php

namespace Database\Seeders;

use App\Models\Pengguna;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class PenggunaSeeder extends Seeder
{
    public function run(): void
    {
        Pengguna::create([
            'nama' => 'Budi Santoso',
            'tanggal_lahir' => '1995-05-17',
            'nik' => '3201011705950001',
            'jenis_kelamin' => 'Laki-laki',
            'alamat' => 'RT 01/RW 02, Dusun Krajan',
            'email' => 'budi@example.com',
            'nohp' => '081234567890',
            'password' => Hash::make('password123'),
        ]);
    }
}