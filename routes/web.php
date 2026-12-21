<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes - PANGROK (Pangan Rakyat OK)
|--------------------------------------------------------------------------
| Halaman Blade yang memanggil REST API lewat Axios CDN (tanpa Node/npm).
*/

// Halaman utama / ringkasan fondasi proyek
Route::get('/', function () {
    return view('dashboard');
})->name('dashboard');

// Halaman login (job Muhammad Al Faruq)
Route::get('/login', function () {
    return view('auth.login');
})->name('login');

// Placeholder modul anggota agar navigasi & branch tidak bentrok
Route::get('/komoditas', function () {
    return view('pages.placeholder', [
        'title' => 'Master Komoditas',
        'pic' => 'Sarina',
        'branch' => 'feat/komoditas',
        'endpoint' => '/api/komoditas',
        'deskripsi' => 'Kelola daftar komoditas pangan beserta satuan dan kategorinya.',
    ]);
})->name('komoditas.index');

Route::get('/pasar', function () {
    return view('pages.placeholder', [
        'title' => 'Master Pasar',
        'pic' => 'Hilda',
        'branch' => 'feat/pasar',
        'endpoint' => '/api/pasar',
        'deskripsi' => 'Kelola daftar pasar tradisional, alamat, dan kecamatan.',
    ]);
})->name('pasar.index');

Route::get('/pencatatan-harga', function () {
    return view('pages.placeholder', [
        'title' => 'Pencatatan Harga',
        'pic' => 'Huzaifah',
        'branch' => 'feat/pencatatan-harga',
        'endpoint' => '/api/pencatatan-harga',
        'deskripsi' => 'Input dan perbarui harga komoditas harian per pasar tradisional.',
    ]);
})->name('pencatatan-harga.index');

Route::get('/rekap', function () {
    return view('pages.placeholder', [
        'title' => 'Rekap & Perbandingan',
        'pic' => 'Fahri',
        'branch' => 'feat/rekap',
        'endpoint' => '/api/rekap',
        'deskripsi' => 'Ringkasan harga harian, kenaikan/penurunan, dan perbandingan antar pasar.',
    ]);
})->name('rekap.index');
