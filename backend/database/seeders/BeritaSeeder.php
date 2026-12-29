<?php

namespace Database\Seeders;

use App\Models\Berita;
use App\Models\Pengguna;
use Illuminate\Database\Seeder;

class BeritaSeeder extends Seeder
{
    public function run(): void
    {
        $admin = Pengguna::where('role', 'admin')->first();

        if (! $admin) {
            return;
        }

        $data = [
            [
                'id_user' => $admin->id_user,
                'judul' => 'Kerja Bakti Minggu Bersih',
                'isi' => 'Jadwal pembersihan saluran irigasi RT 01 - RT 05 dimulai pukul 07.00 WIB.',
                'gambar' => 'https://images.unsplash.com/photo-1542601906990-b4d3fb778b09?auto=format&fit=crop&w=500&q=80',
                'tanggal_publish' => '2026-12-20',
            ],
            [
                'id_user' => $admin->id_user,
                'judul' => 'Musyawarah Perencanaan Pembangunan Desa 2026',
                'isi' => 'Pemerintah desa mengundang perwakilan warga untuk membahas prioritas perbaikan jalan dan penerangan umum.',
                'gambar' => 'https://images.unsplash.com/photo-1517048676732-d65bc937f952?auto=format&fit=crop&w=800&q=80',
                'tanggal_publish' => '2026-12-22',
            ],
            [
                'id_user' => $admin->id_user,
                'judul' => 'Perbaikan PJU Tahap 2',
                'isi' => 'Pemasangan lampu jalan tenaga surya di jalan utama desa sedang berlangsung.',
                'gambar' => 'https://images.unsplash.com/photo-1581092160562-40aa08e78837?auto=format&fit=crop&w=500&q=80',
                'tanggal_publish' => '2026-12-25',
            ],
        ];

        foreach ($data as $item) {
            Berita::create($item);
        }
    }
}