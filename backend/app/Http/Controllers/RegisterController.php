<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;

class  RegisterController extends Controller
{
    //Definisi variabel yang bisa diakses di dalam class atau luar folder (Public)
    public $Register;

    //Pembuatan consstruct utnuk test traffic API apakah untuk masing masing method sudah bisa diakses dan jalan atau belum.
    public function __construct()
    {
        for($i = 0; $i < 10; $i++){
            $this->Register[] = [
                'Nama' => 'Nama User ke-'.$i,
                'TanggalLahir' => 'Tanggal Lahir User',
                'NIK' => 'NIK User',
                'Alamat' => 'Alamat User',
                'Email' => 'Email User',
                'NoHP' => 'No HP User',
                'Password' => 'Password User',
            ];
        }
    }

    //Method index untuk menampilkan seluruh data | Nanti akan dikonfigurasikan dengan blade view, untuk menampilkan data dari FE
    Public function index()
    {
        return $this->Register;
    }

    //Method store untuk memasukkan data ke dalam database. DItest dulu di dalam mocking API apakah sudah masuk dengan membuat index baru atau belum. Jika error, perhatikan nama parameter body nya dan klik format
    Public function store()
    {
        $this->Register[] = [
            'Nama' => request('Nama'),
            'TanggalLahir' => request('TanggalLahir'),
            'NIK' => request('NIK'),
            'Alamat' => request('Alamat'),
            'Email' => request('Email'),
            'NoHP' => request('NoHP'),
            'Password' => request('Password'),
        ];
        return $this->Register;
    }
}
