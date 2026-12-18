<?php

namespace App\Console\Commands;

// Mengimpor Job untuk menjalankan proses sinkronisasi buku
use App\Jobs\SyncBooksJob;

// Mengimpor Command bawaan Laravel
use Illuminate\Console\Command;

class TestSyncBooks extends Command
{
    // Menentukan nama perintah yang akan dijalankan di terminal
    protected $signature = 'books:sync {query=laravel}';

    // Menjelaskan fungsi perintah ini
    protected $description = 'Menjalankan sinkronisasi buku dari Open Library';

    // Fungsi yang dijalankan ketika perintah dipanggil
    public function handle(): int
    {
        // Mengambil kata kunci dari argumen terminal
        $query = $this->argument('query');

        // Menjalankan Job sinkronisasi secara langsung
        // dispatchSync membuat Job langsung diproses tanpa worker Queue
        SyncBooksJob::dispatchSync($query);

        // Menampilkan pesan jika perintah selesai
        $this->info('Proses sinkronisasi buku selesai dijalankan.');

        // Menandakan perintah berhasil
        return self::SUCCESS;
    }
}
