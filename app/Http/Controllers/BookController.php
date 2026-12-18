<?php

namespace App\Http\Controllers;

// Mengimpor Model Book untuk mengakses tabel books
use App\Models\Book;

// Mengimpor Request untuk menerima input dari formulir
use Illuminate\Http\Request;

class BookController extends Controller
{
    // Menampilkan daftar buku dari database
    public function index()
    {
        // Mengambil data buku dan menampilkan 10 buku per halaman
        $books = Book::latest()->paginate(10);

        // Mengirim data buku ke halaman daftar buku
        return view('books.index', compact('books'));
    }

    // Menampilkan halaman formulir tambah buku
    public function create()
    {
        // Membuka halaman formulir tambah buku
        return view('books.create');
    }

    // Menyimpan buku baru ke database
    public function store(Request $request)
    {
        // Memeriksa apakah input yang diberikan sudah sesuai
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'author_name' => 'nullable|string|max:255',
            'first_publish_year' => 'nullable|integer|min:0|max:65535',
        ]);

        // Membuat ID lokal agar tidak bertabrakan dengan ID Open Library
        $validated['external_id'] = 'LOCAL-' . \Illuminate\Support\Str::uuid();

        // Mencatat waktu data dibuat atau disinkronkan
        $validated['synced_at'] = now();

        // Menyimpan data buku baru
        Book::create($validated);

        // Kembali ke daftar buku dengan pesan berhasil
        return redirect()->route('books.index')
            ->with('success', 'Buku berhasil ditambahkan.');
    }

    // Menampilkan detail satu buku
    public function show(Book $book)
    {
        // Mengirim data buku ke halaman detail
        return view('books.show', compact('book'));
    }

    // Menampilkan formulir untuk mengubah data buku
    public function edit(Book $book)
    {
        // Membuka halaman edit dengan data buku yang dipilih
        return view('books.edit', compact('book'));
    }

    // Memperbarui data buku di database
    public function update(Request $request, Book $book)
    {
        // Memeriksa input sebelum data diperbarui
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'author_name' => 'nullable|string|max:255',
            'first_publish_year' => 'nullable|integer|min:0|max:65535',
        ]);

        // Memperbarui waktu perubahan data
        $validated['synced_at'] = now();

        // Menyimpan perubahan data buku
        $book->update($validated);

        // Kembali ke daftar buku dengan pesan berhasil
        return redirect()->route('books.index')
            ->with('success', 'Buku berhasil diperbarui.');
    }

    // Menghapus buku dari database
    public function destroy(Book $book)
    {
        // Menghapus data buku yang dipilih
        $book->delete();

        // Kembali ke daftar buku dengan pesan berhasil
        return redirect()->route('books.index')
            ->with('success', 'Buku berhasil dihapus.');
    }
}
