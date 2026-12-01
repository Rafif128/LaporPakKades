<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;


class LoginController extends Controller
{
    //Definisi variabel yang bisa diakses oleh banyak method di class AuthController & Route Auth
    public $AuthN;

    //Konstruk untuk data temporary untuk test Mock API, apakah logic yang ditulisa sudah berjalan atau belum
    public function __construct()
    {
        for($i = 0; $i < 10; $i++){
            $this->AuthN[] = [
                'id' => 'Id User ke-'.$i,
                'username' => 'Username User',
                'Password' => 'Password User',
            ];
        }
    }

    //Method index untuk menampilkan seluruh data | Nanti akan dikonfigurasikan dengan blade view, untuk menampilkan data dari FE
    Public function index()
    {
        return $this->AuthN;
    }

    //Belum dikerjakan, karena belum belajar. Nanti akan dibuat untuk verifikasi login. Dengan verifikasi dari data inputan user dengan data yang ada di database
    /* Public function login(Request $request)
    {
        $username = $request->input('username');
        $password = $request->input('password');

        foreach ($this->AuthN as $user) {
            if ($user['username'] === $username && $user['Password'] === $password) {
                return redirect()->route('dashboard');
            }
        }

        return redirect()->back()->with('error', 'Invalid credentials');
    }
        */

}
