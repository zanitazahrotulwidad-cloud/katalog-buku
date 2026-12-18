<?php

namespace App\Http\Controllers\Api;

// Mengimpor Controller utama Laravel
use App\Http\Controllers\Controller;

// Mengimpor Model Book untuk mengakses database
use App\Models\Book;

// Mengimpor Request untuk menerima data dari API
use Illuminate\Http\Request;

class BookApiController extends Controller
{
    // Menampilkan seluruh data buku dalam format JSON
    public function index()
    {
        // Mengambil semua buku dari database
        $books = Book::latest()->get();

        // Mengirim data buku sebagai respons JSON
        return response()->json([
            'success' => true,
            'message' => 'Daftar buku berhasil diambil.',
            'data' => $books,
        ], 200);
    }

    // Menampilkan detail satu buku berdasarkan ID
    public function show(string $id)
    {
        // Mencari buku berdasarkan ID
        $book = Book::find($id);

        // Memeriksa apakah buku ditemukan
        if (!$book) {
            return response()->json([
                'success' => false,
                'message' => 'Buku tidak ditemukan.',
            ], 404);
        }

        // Mengirim detail buku dalam format JSON
        return response()->json([
            'success' => true,
            'message' => 'Detail buku berhasil diambil.',
            'data' => $book,
        ], 200);
    }

    // Menambahkan buku baru melalui API
    public function store(Request $request)
    {
        // Memvalidasi data yang dikirim
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'author_name' => 'nullable|string|max:255',
            'first_publish_year' => 'nullable|integer|min:0|max:65535',
        ]);

        // Membuat ID lokal untuk buku yang ditambahkan manual
        $validated['external_id'] = 'LOCAL-' . \Illuminate\Support\Str::uuid();

        // Mencatat waktu perubahan data
        $validated['synced_at'] = now();

        // Menyimpan buku baru ke database
        $book = Book::create($validated);

        // Mengirim respons bahwa buku berhasil dibuat
        return response()->json([
            'success' => true,
            'message' => 'Buku berhasil ditambahkan.',
            'data' => $book,
        ], 201);
    }

    // Memperbarui data buku melalui API
    public function update(Request $request, string $id)
    {
        // Mencari buku yang akan diperbarui
        $book = Book::find($id);

        // Memeriksa apakah buku ditemukan
        if (!$book) {
            return response()->json([
                'success' => false,
                'message' => 'Buku tidak ditemukan.',
            ], 404);
        }

        // Memvalidasi data yang dikirim
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'author_name' => 'nullable|string|max:255',
            'first_publish_year' => 'nullable|integer|min:0|max:65535',
        ]);

        // Memperbarui waktu perubahan data
        $validated['synced_at'] = now();

        // Menyimpan perubahan ke database
        $book->update($validated);

        // Mengirim respons data terbaru
        return response()->json([
            'success' => true,
            'message' => 'Buku berhasil diperbarui.',
            'data' => $book->fresh(),
        ], 200);
    }

    // Menghapus buku melalui API
    public function destroy(string $id)
    {
        // Mencari buku berdasarkan ID
        $book = Book::find($id);

        // Memeriksa apakah buku ditemukan
        if (!$book) {
            return response()->json([
                'success' => false,
                'message' => 'Buku tidak ditemukan.',
            ], 404);
        }

        // Menghapus buku dari database
        $book->delete();

        // Mengirim respons bahwa buku berhasil dihapus
        return response()->json([
            'success' => true,
            'message' => 'Buku berhasil dihapus.',
        ], 200);
    }
}
