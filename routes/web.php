<?php

use Illuminate\Support\Facades\Route;

// Mengimpor Controller untuk mengelola CRUD buku
use App\Http\Controllers\BookController;

// Route halaman utama
Route::get('/', function () {
    // Mengarahkan pengunjung ke halaman daftar buku
    return redirect()->route('books.index');
});

// Membuat tujuh route CRUD buku secara otomatis
Route::resource('books', BookController::class);
