<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\RegisterController;

Route::get('/', function () {
    return view('welcome');
});

Route::group(
    [
        'prefix' => 'login',
        ],

        function () {

        //Route untuk tampilan halaman login (METHOD GET)
        Route::get('/', [LoginController::class, 'index']);

        //Route untuk proses login (METHOD POST)
        Route::post('/', [LoginController::class, 'login']);
});

//Route group untuk route register (prefix : register) untuk perlu 2 untuk gather dari FE dan kirim data untuk DB
Route::group(
    [
        'prefix' => 'register',
        ],

        function () {

        //Route untuk menampilkan tampilam halaman Register dari view/FE (Method Get)
        Route::get('/', [RegisterController::class, 'index']);

        //Route untuk memproses data register untuk diinputkan ke dalam database, menggunakan method post dan controller method store (Auto tambah index)
        Route::Post('/', [RegisterController::class, 'store']);
    
});

//Route Dashboard 
Route::group(
    [
        'prefix' => 'dashboard',
        'middleware' => ['IsAuthN'],
    ],

    function () {
        Route::get('/', function (){
            return view('dashboard');
        })->name('dashboard');
    }
);
