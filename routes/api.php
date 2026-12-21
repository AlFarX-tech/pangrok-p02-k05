<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\KomoditasController;
use App\Http\Controllers\Api\PasarController;
use App\Http\Controllers\Api\PencatatanHargaController;
use App\Http\Controllers\Api\RekapController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes - PANGROK (Pangan Rakyat OK)
|--------------------------------------------------------------------------
| Semua endpoint REST API dikelompokkan per modul agar setiap anggota
| bisa mengerjakan branch masing-masing tanpa konflik.
*/

// Autentikasi publik (job Muhammad Al Faruq)
Route::post('/login', [AuthController::class, 'login']);

// Endpoint terproteksi token Sanctum
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/me', [AuthController::class, 'me']);

    // --- Akses baca: boleh untuk petugas dan pimpinan ---
    // Modul Komoditas (Sarina)
    Route::get('/komoditas', [KomoditasController::class, 'index']);
    Route::get('/komoditas/{komoditas}', [KomoditasController::class, 'show']);

    // Modul Pasar (Hilda)
    Route::get('/pasar', [PasarController::class, 'index']);
    Route::get('/pasar/{pasar}', [PasarController::class, 'show']);

    // Modul Pencatatan Harga (Huzaifah)
    Route::get('/pencatatan-harga', [PencatatanHargaController::class, 'index']);
    Route::get('/pencatatan-harga/{pencatatanHarga}', [PencatatanHargaController::class, 'show']);

    // Modul Rekap (Fahri)
    Route::get('/rekap', [RekapController::class, 'index']);

    // --- Akses tulis/ubah/hapus: hanya petugas (pimpinan diblokir HTTP 403) ---
    Route::middleware('role:petugas')->group(function () {
        // Master Komoditas (Sarina)
        Route::post('/komoditas', [KomoditasController::class, 'store']);
        Route::match(['put', 'patch'], '/komoditas/{komoditas}', [KomoditasController::class, 'update']);
        Route::delete('/komoditas/{komoditas}', [KomoditasController::class, 'destroy']);

        // Master Pasar (Hilda)
        Route::post('/pasar', [PasarController::class, 'store']);
        Route::match(['put', 'patch'], '/pasar/{pasar}', [PasarController::class, 'update']);
        Route::delete('/pasar/{pasar}', [PasarController::class, 'destroy']);

        // Transaksi Pencatatan Harga (Huzaifah)
        Route::post('/pencatatan-harga', [PencatatanHargaController::class, 'store']);
        Route::match(['put', 'patch'], '/pencatatan-harga/{pencatatanHarga}', [PencatatanHargaController::class, 'update']);
        Route::delete('/pencatatan-harga/{pencatatanHarga}', [PencatatanHargaController::class, 'destroy']);
    });
});
