<?php

namespace App\Jobs;

// Mengimpor Model Book untuk mengakses tabel books
use App\Models\Book;

// Mengimpor Model SyncLog untuk mencatat riwayat sinkronisasi
use App\Models\SyncLog;

// Mengimpor Service untuk mengambil data dari Open Library
use App\Services\OpenLibraryService;

// Mengimpor Carbon untuk mengelola tanggal dan waktu
use Illuminate\Support\Carbon;

// Mengimpor fitur Job dan Queue Laravel
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

// Mengimpor Exception untuk menangani kesalahan
use Throwable;

class SyncBooksJob implements ShouldQueue
{
    use Queueable;

    // Menyimpan kata kunci buku yang akan dicari melalui API
    public function __construct(
        public string $query = 'laravel'
    ) {
    }

    
    public function handle(OpenLibraryService $openLibrary): void
    {
        // Mencatat waktu dimulainya proses sinkronisasi
        $startedAt = now();

        // Membuat catatan awal sinkronisasi di database
        $log = SyncLog::create([
            'started_at' => $startedAt,
            'total_fetched' => 0,
            'total_inserted' => 0,
            'total_updated' => 0,
        ]);

        try {
            // Mengambil data buku dari API Open Library
            $response = $openLibrary->searchBooks($this->query);

            // Mengambil daftar buku dari respons API
            $books = $response['docs'] ?? [];

            // Mencatat jumlah buku yang berhasil diambil
            $log->update([
                'total_fetched' => count($books),
            ]);

            // Menyiapkan penghitung buku baru dan buku yang diperbarui
            $totalInserted = 0;
            $totalUpdated = 0;

            // Memeriksa setiap data buku dari API
            foreach ($books as $item) {

                // Mengambil identitas buku dari Open Library
                $externalId = $item['key'] ?? null;

                // Melewati data jika tidak memiliki identitas atau judul
                if (!$externalId || empty($item['title'])) {
                    continue;
                }

                // Mengubah daftar nama penulis menjadi satu teks
                $authorName = isset($item['author_name'])
                    ? implode(', ', $item['author_name'])
                    : null;

                // Menyiapkan data buku yang akan disimpan
                $bookData = [
                    'title' => $item['title'],
                    'author_name' => $authorName,
                    'first_publish_year' => $item['first_publish_year'] ?? null,
                    'synced_at' => $startedAt,
                ];

                // Mencari buku berdasarkan identitas dari Open Library
                $book = Book::where('external_id', $externalId)->first();

                // Jika buku belum ada, simpan sebagai buku baru
                if (!$book) {
                    Book::create(array_merge(
                        ['external_id' => $externalId],
                        $bookData
                    ));

                    // Menambah jumlah buku baru
                    $totalInserted++;

                // Jika buku sudah ada, periksa waktu sinkronisasinya
                } elseif (!$book->synced_at || $startedAt->greaterThan($book->synced_at)) {

                    // Memperbarui data jika waktu sinkronisasi lebih baru
                    $book->update($bookData);

                    // Menambah jumlah buku yang diperbarui
                    $totalUpdated++;
                }
            }

            // Menyimpan hasil akhir sinkronisasi
            $log->update([
                'total_inserted' => $totalInserted,
                'total_updated' => $totalUpdated,
                'finished_at' => now(),
            ]);

        } catch (Throwable $e) {

            // Mencatat pesan kesalahan jika sinkronisasi gagal
            $log->update([
                'finished_at' => now(),
                'error_message' => $e->getMessage(),
            ]);

            // Melempar kembali error agar Laravel mengetahui proses gagal
            throw $e;
        }
    }
    
}
