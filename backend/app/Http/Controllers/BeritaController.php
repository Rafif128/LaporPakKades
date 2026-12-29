<?php

namespace App\Http\Controllers;

use App\Models\Berita;
use App\Models\Pengguna;
use Illuminate\Http\Request;

class BeritaController extends Controller
{
    // Bisa dibaca semua user (Warga & Admin)
    public function index()
    {
        $berita = Berita::orderBy('tanggal_publish', 'desc')->get();
        return response()->json($berita);
    }

    // Hanya Admin yang bisa tambah berita
    public function store(Request $request)
    {
        $user = Pengguna::find($request->id_user);
        if (! $user || $user->role !== 'admin') {
            return response()->json(['message' => 'Hanya admin yang dapat memposting berita'], 403);
        }

        $validated = $request->validate([
            'id_user' => 'required|exists:pengguna,id_user',
            'judul' => 'required|string|max:255',
            'isi' => 'required|string',
            'gambar' => 'nullable|string',
            'tanggal_publish' => 'required|date',
        ]);

        $berita = Berita::create($validated);

        return response()->json([
            'message' => 'Berita berhasil ditambahkan',
            'berita' => $berita,
        ], 201);
    }

    // Hanya Admin yang bisa edit berita
    public function update(Request $request, $id)
    {
        $user = Pengguna::find($request->id_user);
        if (! $user || $user->role !== 'admin') {
            return response()->json(['message' => 'Hanya admin yang dapat mengubah berita'], 403);
        }

        $berita = Berita::findOrFail($id);

        $validated = $request->validate([
            'judul' => 'sometimes|string|max:255',
            'isi' => 'sometimes|string',
            'gambar' => 'nullable|string',
            'tanggal_publish' => 'sometimes|date',
        ]);

        $berita->update($validated);

        return response()->json([
            'message' => 'Berita berhasil diperbarui',
            'berita' => $berita,
        ]);
    }

    // Hanya Admin yang bisa hapus berita
    public function destroy(Request $request, $id)
    {
        $user = Pengguna::find($request->id_user);
        if (! $user || $user->role !== 'admin') {
            return response()->json(['message' => 'Hanya admin yang dapat menghapus berita'], 403);
        }

        $berita = Berita::findOrFail($id);
        $berita->delete();

        return response()->json([
            'message' => 'Berita berhasil dihapus',
        ]);
    }
}