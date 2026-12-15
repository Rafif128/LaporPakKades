<?php

namespace App\Http\Controllers;

use App\Models\Pengguna;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class LoginController extends Controller
{
    public function index()
    {
        return response()->json([
            'message' => 'Endpoint login aktif',
        ]);
    }

    public function authenticate(Request $request)
    {
        $credentials = $request->validate([
            'nik' => 'required|string|size:16',
            'password' => 'required|string',
        ]);

        $pengguna = Pengguna::where('nik', $credentials['nik'])->first();

        if (! $pengguna || ! Hash::check($credentials['password'], $pengguna->password)) {
            return response()->json([
                'message' => 'NIK atau password salah',
            ], 401);
        }

        return response()->json([
            'message' => 'Login berhasil',
            'user' => $pengguna,
        ], 200);
    }
}