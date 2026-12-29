<?php

namespace App\Http\Controllers;

use App\Models\Laporan;
use Illuminate\Http\Request;

class LaporanController extends Controller
{
    // Ambil semua laporan (mendukung filter ?kategori=Air,Jalan dan ?id_user=1)
    public function index(Request $request)
    {
        $query = Laporan::orderBy('created_at', 'desc');

        if ($request->filled('kategori')) {
            $kategoriList = explode(',', $request->kategori);
            $query->whereIn('kategori', $kategoriList);
        }

        if ($request->filled('id_user')) {
            $query->where('id_user', $request->id_user);
        }

        return response()->json($query->get());
    }

    // Simpan laporan baru dari warga
    public function store(Request $request)
    {
        $validated = $request->validate([
            'id_user' => 'required|exists:pengguna,id_user',
            'kategori' => 'required|in:Air,Jalan,Listrik,Lainnya',
            'isi_laporan' => 'required|string',
            'foto_bukti' => 'nullable|string',
        ]);

        $laporan = Laporan::create([
            'id_user' => $validated['id_user'],
            'kategori' => $validated['kategori'],
            'isi_laporan' => $validated['isi_laporan'],
            'foto_bukti' => $validated['foto_bukti'] ?? null,
            'status' => 'Menunggu',
        ]);

        return response()->json([
            'message' => 'Laporan berhasil dikirim',
            'laporan' => $laporan,
        ], 201);
    }

    // Update laporan (warga edit isi/kategori, atau admin ubah status & tanggapan_desa)
    public function update(Request $request, $id)
    {
        $laporan = Laporan::findOrFail($id);

        $validated = $request->validate([
            'kategori' => 'sometimes|in:Air,Jalan,Listrik,Lainnya',
            'isi_laporan' => 'sometimes|string',
            'status' => 'sometimes|in:Menunggu,Diproses,Selesai,Ditolak',
            'tanggapan_desa' => 'nullable|string',
        ]);

        $laporan->update($validated);

        return response()->json([
            'message' => 'Laporan berhasil diperbarui',
            'laporan' => $laporan,
        ]);
    }

    // Hapus laporan
    public function destroy($id)
    {
        $laporan = Laporan::findOrFail($id);
        $laporan->delete();

        return response()->json([
            'message' => 'Laporan berhasil dihapus',
        ]);
    }
}