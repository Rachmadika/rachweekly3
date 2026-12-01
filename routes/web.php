<?php

use App\Http\Controllers\BeritaController;
use App\Http\Controllers\MahasiswaController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', function () {
    return view('home', [
        "title" => "Home",
    ]);
})->name('home');

Route::get('/profile', function () {
    return view('profile', [
        "title" => "Profile",
        "jeneng" => "Rachmadika",
        "nim" => "13242520055",
        "prodi" => "Teknologi Informasi",
        "gambar" => "rach.png",
    ]);
})->name('profile');

Route::get('/berita', [BeritaController::class, 'tampilBerita'])->name('berita.index');
Route::get('/berita/{slug}', [BeritaController::class, 'getBerita'])->name('berita.show');

Route::get('/mahasiswa', [MahasiswaController::class, 'index'])->name('mahasiswa');

Route::get('/kontak', function () {
    return view('kontak', [
        "title" => "Kontak",
    ]);
})->name('kontak');
