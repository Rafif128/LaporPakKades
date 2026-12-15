<?php

namespace App\Http\Controllers;

use App\Models\Pengguna;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class RegisterController extends Controller
{
    public function index()
    {
        return response()->json(Pengguna::all());
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'tanggal_lahir' => 'required|date',
            'nik' => 'required|string|size:16|unique:pengguna,nik',
            'jenis_kelamin' => 'required|string',
            'alamat' => 'required|string',
            'email' => 'nullable|email|unique:pengguna,email',
            'nohp' => 'required|string|max:15',
            'password' => 'required|string|min:6',
        ]);

        $pengguna = Pengguna::create([
            'nama' => $validated['nama'],
            'tanggal_lahir' => $validated['tanggal_lahir'],
            'nik' => $validated['nik'],
            'jenis_kelamin' => $validated['jenis_kelamin'],
            'alamat' => $validated['alamat'],
            'email' => $validated['email'] ?? null,
            'nohp' => $validated['nohp'],
            'password' => Hash::make($validated['password']),
        ]);

        return response()->json([
            'message' => 'Registrasi berhasil',
            'user' => $pengguna->only([
                'id_user',
                'nama',
                'email',
                'role',
            ]),
        ], 201);
    }
}