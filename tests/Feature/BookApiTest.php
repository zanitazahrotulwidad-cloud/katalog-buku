<?php

namespace Tests\Feature;

use App\Models\Book;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BookApiTest extends TestCase
{
    // Mengatur ulang database setiap pengujian dijalankan
    use RefreshDatabase;

    // Menguji apakah API dapat menampilkan daftar buku
    public function test_api_can_display_books(): void
    {
        // Membuat satu data buku untuk pengujian
        Book::create([
            'external_id' => 'TEST-001',
            'title' => 'Belajar Laravel',
            'author_name' => 'Zanita',
            'first_publish_year' => 2026,
            'synced_at' => now(),
        ]);

        // Mengakses API daftar buku
        $response = $this->getJson('/api/books');

        // Memastikan API memberikan respons berhasil
        $response->assertStatus(200);
        $response->assertJsonPath('success', true);
    }

    // Menguji apakah API dapat menambahkan buku
    public function test_api_can_create_book(): void
    {
        $response = $this->postJson('/api/books', [
            'title' => 'Pengujian Laravel',
            'author_name' => 'Zanita',
            'first_publish_year' => 2026,
        ]);

        // Memastikan data berhasil ditambahkan
        $response->assertStatus(201);

        // Memastikan buku tersimpan di database
        $this->assertDatabaseHas('books', [
            'title' => 'Pengujian Laravel',
            'author_name' => 'Zanita',
        ]);
    }

    // Menguji apakah API dapat melihat detail buku
    public function test_api_can_display_book_detail(): void
    {
        $book = Book::create([
            'external_id' => 'TEST-002',
            'title' => 'Belajar PHP',
            'author_name' => 'Zanita',
            'first_publish_year' => 2025,
            'synced_at' => now(),
        ]);

        // Mengakses detail buku berdasarkan ID
        $response = $this->getJson('/api/books/' . $book->id);

        $response->assertStatus(200);
    }

    // Menguji apakah API dapat mengubah data buku
    public function test_api_can_update_book(): void
    {
        $book = Book::create([
            'external_id' => 'TEST-003',
            'title' => 'Laravel Lama',
            'author_name' => 'Zanita',
            'first_publish_year' => 2025,
            'synced_at' => now(),
        ]);

        $response = $this->putJson('/api/books/' . $book->id, [
            'title' => 'Laravel Terbaru',
            'author_name' => 'Zanita',
            'first_publish_year' => 2026,
        ]);

        $response->assertStatus(200);

        // Memastikan judul buku sudah berubah
        $this->assertDatabaseHas('books', [
            'id' => $book->id,
            'title' => 'Laravel Terbaru',
        ]);
    }

    // Menguji apakah API dapat menghapus buku
    public function test_api_can_delete_book(): void
    {
        $book = Book::create([
            'external_id' => 'TEST-004',
            'title' => 'Buku untuk Dihapus',
            'author_name' => 'Zanita',
            'first_publish_year' => 2026,
            'synced_at' => now(),
        ]);

        $response = $this->deleteJson('/api/books/' . $book->id);

        $response->assertStatus(200);

        // Memastikan buku sudah tidak ada di database
        $this->assertDatabaseMissing('books', [
            'id' => $book->id,
        ]);
    }
}
