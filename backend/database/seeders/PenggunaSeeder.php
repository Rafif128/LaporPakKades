<?php

namespace Database\Seeders;

use App\Models\Pengguna;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class PenggunaSeeder extends Seeder
{
    public function run(): void
    {
        Pengguna::firstOrCreate(
            ['nik' => '3201011705950001'],
            [
                'nama' => 'Budi Santoso',
                'tanggal_lahir' => '1995-05-17',
                'jenis_kelamin' => 'Laki-laki',
                'alamat' => 'RT 01/RW 02, Dusun Krajan',
                'email' => 'budi@example.com',
                'nohp' => '081234567890',
                'password' => Hash::make('password123'),
                'role' => 'warga',
            ]
        );

        Pengguna::firstOrCreate(
            ['nik' => '3201010101010000'],
            [
                'nama' => 'Pak Kades',
                'tanggal_lahir' => '1980-01-01',
                'jenis_kelamin' => 'Laki-laki',
                'alamat' => 'Kantor Kepala Desa',
                'email' => 'kades@desa.id',
                'nohp' => '081111111111',
                'password' => Hash::make('admin123'),
                'role' => 'admin',
            ]
        );
    }
}