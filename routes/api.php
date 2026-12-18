<?php

// Mengimpor Request untuk mengambil data pengguna yang login
use Illuminate\Http\Request;

// Mengimpor Route untuk mendaftarkan alamat API
use Illuminate\Support\Facades\Route;

// Mengimpor Controller khusus API buku
use App\Http\Controllers\Api\BookApiController;

// Mengimpor Controller untuk menjalankan sinkronisasi buku
use App\Http\Controllers\Api\SyncApiController;

// Route bawaan Sanctum untuk mengambil informasi pengguna yang login
Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

// Mengambil seluruh daftar buku
Route::get('/books', [BookApiController::class, 'index']);

// Menambahkan buku baru
Route::post('/books', [BookApiController::class, 'store']);

// Mengambil detail satu buku berdasarkan ID
Route::get('/books/{id}', [BookApiController::class, 'show']);

// Memperbarui data buku berdasarkan ID
Route::put('/books/{id}', [BookApiController::class, 'update']);

// Menghapus buku berdasarkan ID
Route::delete('/books/{id}', [BookApiController::class, 'destroy']);

// Menjalankan sinkronisasi buku dari Open Library
Route::post('/books/sync', [SyncApiController::class, 'sync']);