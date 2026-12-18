<?php

namespace App\Services;

// Menggunakan HTTP Client bawaan Laravel
use Illuminate\Support\Facades\Http;

// Mengimpor exception untuk menangani kesalahan koneksi
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\RequestException;

// Mengimpor Exception PHP
use Exception;

class OpenLibraryService
{
    // Menentukan alamat utama API Open Library
    protected string $baseUrl = 'https://openlibrary.org';

    // Fungsi untuk mencari buku berdasarkan kata kunci
    public function searchBooks(string $query): array
    {
        try {
            // Mengirim permintaan GET dengan maksimal 3 percobaan
            // Jeda 1000 milidetik (1 detik) antarpercobaan
            $response = Http::retry(
                3,
                1000,
                function (Exception $exception) {

                    // Mengulangi permintaan jika terjadi masalah koneksi
                    if ($exception instanceof ConnectionException) {
                        return true;
                    }

                    // Mengulangi permintaan jika server memberikan status 429 atau 5xx
                    if ($exception instanceof RequestException) {
                        $status = $exception->response->status();

                        return $status === 429 || $status >= 500;
                    }

                    // Tidak mengulangi jenis kesalahan lainnya
                    return false;
                }
            )

                // Membatasi waktu tunggu setiap permintaan maksimal 10 detik
                ->timeout(10)

                // Mengakses endpoint pencarian buku
                ->get($this->baseUrl . '/search.json', [
                    'q' => $query,
                ]);

            // Memunculkan error jika respons HTTP gagal
            $response->throw();

            // Mengubah respons JSON menjadi array PHP
            return $response->json();

        } catch (Exception $e) {

            // Mengirim pesan error agar bisa dicatat oleh Job
            throw new Exception(
                'Gagal mengambil data dari Open Library: ' . $e->getMessage()
            );
        }
    }
}
