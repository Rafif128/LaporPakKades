<?php

namespace App\Http\Controllers;

use App\Models\Pengguna;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        // Mengambil pengguna berdasarkan ID
        $pengguna = Pengguna::find($request->id_user);

        if (!$pengguna) {
            return response()->json([
                'message' => 'Pengguna tidak ditemukan'
            ], 404);
        }

        // Mengambil laporan melalui relasi pengguna
        $laporan = $pengguna->laporan();

        return response()->json([
            'message' => 'Data dashboard berhasil diambil',

            'user' => [
                'id_user' => $pengguna->id_user,
                'nama' => $pengguna->nama,
                'role' => $pengguna->role,
            ],

            'statistik' => [
                'total' => (clone $laporan)->count(),
                'menunggu' => (clone $laporan)->where('status', 'menunggu')->count(),
                'diproses' => (clone $laporan)->where('status', 'diproses')->count(),
                'selesai' => (clone $laporan)->where('status', 'selesai')->count(),
            ],

            'laporan_terbaru' => (clone $laporan)
                ->latest()
                ->take(5)
                ->get(),
        ], 200);
    }
}
