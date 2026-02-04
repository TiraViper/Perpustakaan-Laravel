<?php

use App\Http\Controllers\BlogController;
use App\Http\Controllers\BukuController;
use App\Http\Controllers\GuruController;
use App\Http\Controllers\PenerbitController;
use App\Http\Controllers\PenulisController;
use App\Http\Controllers\PetugasController;
use App\Http\Controllers\PinjamController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SiswaController;

Route::get('/', function () {
    return view('index');
});

Route::get('/coba', function () {
    return ('hai');
});

Route::get('/hello', function () {
    return 'Hello World';
});

Route::get('/belajar', function () {
    echo '<h1>Hello World</h1>';
    echo '<p>Sedang belajar Laravel</p>';
});

Route::get('/siswa/rpl/atira', function () {
    echo '<h2 style="text-align: center"><u>Welcome Atira</u></h2>';
});


Route::get('/guru/{nama}', [GuruController::class, 'gurutampil']);
Route::get('/formulir', [GuruController::class, 'formulir']);
Route::post('/formulir/proses', [GuruController::class, 'proses']);


Route::get('/blog', [BlogController::class, 'home']);
Route::get('/blog/tentang', [BlogController::class, 'tentang']);
Route::get('/blog/kontak', [BlogController::class, 'kontak']);

Route::get('/siswa', [SiswaController::class, 'siswatampil']);
Route::get('/siswa/tambah', [SiswaController::class, 'tambah']);
Route::post('/siswa/tambahaksi', [SiswaController::class, 'tambahaksi']);
Route::get('/siswa/edit/{id_siswa}', [SiswaController::class, 'edit']);
Route::post('/siswa/editaksi', [SiswaController::class, 'editaksi']);
Route::get('/siswa/hapus/{id_siswa}', [SiswaController::class, 'hapus']);


Route::get('/penerbit', [PenerbitController::class, 'penerbittampil']);
Route::get('/penerbit/tambah', [PenerbitController::class, 'tambah']);
Route::post('/penerbit/tambahaksi', [PenerbitController::class, 'tambahaksi']);
Route::get('/penerbit/edit/{id_penerbit}', [PenerbitController::class, 'edit']);
Route::post('/penerbit/editaksi', [PenerbitController::class, 'editaksi']);
Route::get('/penerbit/hapus/{id_penerbit}', [PenerbitController::class, 'hapus']);


Route::get('/penulis', [PenulisController::class, 'penulistampil']);
Route::get('/penulis/tambah', [PenulisController::class, 'tambah']);
Route::post('/penulis/tambahaksi', [PenulisController::class, 'tambahaksi']);
Route::get('/penulis/edit/{id_penulis}', [PenulisController::class, 'edit']);
Route::post('/penulis/editaksi', [PenulisController::class, 'editaksi']);
Route::get('/penulis/hapus/{id_penulis}', [PenulisController::class, 'hapus']);


Route::get('/petugas', [PetugasController::class, 'petugastampil']);
Route::get('/petugas/tambah', [PetugasController::class, 'tambah']);
Route::post('/petugas/tambahaksi', [PetugasController::class, 'tambahaksi']);
Route::get('/petugas/edit/{id_petugas}', [PetugasController::class, 'edit']);
Route::post('/petugas/editaksi', [PetugasController::class, 'editaksi']);
Route::get('/petugas/hapus/{id_petugas}', [PetugasController::class, 'hapus']);


Route::get('/buku', [BukuController::class, 'bukutampil']);
Route::get('/buku/tambah', [BukuController::class, 'tambah']);
Route::post('/buku/tambahaksi', [BukuController::class, 'tambahaksi']);
Route::get('/buku/edit/{id_buku}', [BukuController::class, 'edit']);
Route::post('/buku/editaksi', [BukuController::class, 'editaksi']);
Route::get('/buku/hapus/{id_buku}', [BukuController::class, 'hapus']);


Route::get('/pinjam', [PinjamController::class, 'pinjamtampil']);
Route::get('/pinjam/tambah', [PinjamController::class, 'tambah']);
Route::post('/pinjam/tambahaksi', [PinjamController::class, 'tambahaksi']);
Route::get('/pinjam/edit/{id_pinjam}', [PinjamController::class, 'edit']);
Route::post('/pinjam/editaksi', [PinjamController::class, 'editaksi']);
Route::get('/pinjam/hapus/{id_pinjam}', [PinjamController::class, 'hapus']);
Route::post('/pinjam/detail', [PinjamController::class, 'detail']);
