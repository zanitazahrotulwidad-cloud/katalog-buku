<?php

namespace Tests\Feature;

use App\Models\Book;
use App\Models\SyncLog;
use App\Services\OpenLibraryService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Mockery\MockInterface;
use Tests\TestCase;

class SyncBooksApiTest extends TestCase
{
    // Mengatur ulang database untuk setiap pengujian
    use RefreshDatabase;

    // Menguji proses sinkronisasi buku dari API eksternal
    public function test_api_can_sync_books_from_open_library(): void
    {
        // Membuat simulasi respons dari Open Library
        $this->mock(OpenLibraryService::class, function (MockInterface $mock) {
            $mock->shouldReceive('searchBooks')
                ->once()
                ->with('laravel')
                ->andReturn([
                    'docs' => [
                        [
                            'key' => '/works/OL123456W',
                            'title' => 'Belajar Laravel',
                            'author_name' => ['Zanita'],
                            'first_publish_year' => 2026,
                        ],
                    ],
                ]);
        });

        // Mengirim permintaan sinkronisasi ke API aplikasi
        $response = $this->postJson('/api/books/sync', [
            'query' => 'laravel',
        ]);

        // Memastikan endpoint memberikan respons berhasil
        $response->assertStatus(200);
        $response->assertJsonPath('success', true);

        // Memastikan data buku tersimpan di database
        $this->assertDatabaseHas('books', [
            'external_id' => '/works/OL123456W',
            'title' => 'Belajar Laravel',
            'author_name' => 'Zanita',
            'first_publish_year' => 2026,
        ]);

        // Memastikan riwayat sinkronisasi berhasil dicatat
        $this->assertDatabaseHas('sync_logs', [
            'total_fetched' => 1,
            'total_inserted' => 1,
            'total_updated' => 0,
            'error_message' => null,
        ]);

        // Memastikan satu buku berhasil tersimpan
        $this->assertSame(1, Book::count());

        // Memastikan satu riwayat sinkronisasi tercatat
        $this->assertSame(1, SyncLog::count());
    }
}
