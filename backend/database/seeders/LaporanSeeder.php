<?php

namespace Database\Seeders;

use App\Models\Laporan;
use App\Models\Pengguna;
use Illuminate\Database\Seeder;

class LaporanSeeder extends Seeder
{
    public function run(): void
    {
        $wargaIds = Pengguna::where('role', 'warga')->pluck('id_user');

        if ($wargaIds->isEmpty()) {
            return;
        }

        $data = [
            [
                'id_user' => $wargaIds->first(),
                'kategori' => 'Air',
                'isi_laporan' => 'Kok air desa kotor ya pak kades? Apakah ada tindakan lanjut?',
                'status' => 'Selesai',
                'tanggapan_desa' => 'Sedang ada perbaikan di saluran, mohon bersabar ya.',
            ],
            [
                'id_user' => $wargaIds->last(),
                'kategori' => 'Jalan',
                'isi_laporan' => 'Jalan rusak di depan masjid, tolong perbaiki.',
                'status' => 'Diproses',
                'tanggapan_desa' => 'Akan segera diproses!',
            ],
            [
                'id_user' => $wargaIds->first(),
                'kategori' => 'Listrik',
                'isi_laporan' => 'Lampu PJU di pertigaan RT 02 mati sejak 2 hari lalu.',
                'status' => 'Menunggu',
                'tanggapan_desa' => null,
            ],
            [
                'id_user' => $wargaIds->last(),
                'kategori' => 'Lainnya',
                'isi_laporan' => 'Mohon disediakan tempat sampah terpilah di sekitar lapangan desa.',
                'status' => 'Menunggu',
                'tanggapan_desa' => null,
            ],
        ];

        foreach ($data as $item) {
            Laporan::create($item);
        }
    }
}