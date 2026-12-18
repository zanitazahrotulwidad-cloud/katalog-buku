<?php

namespace App\Http\Controllers\Api;

// Mengimpor Controller utama Laravel
use App\Http\Controllers\Controller;

// Mengimpor Job untuk menjalankan sinkronisasi buku
use App\Jobs\SyncBooksJob;

// Mengimpor Model SyncLog untuk mengambil hasil sinkronisasi
use App\Models\SyncLog;

// Mengimpor Request untuk menerima input API
use Illuminate\Http\Request;

class SyncApiController extends Controller
{
    // Menjalankan sinkronisasi buku melalui API
    public function sync(Request $request)
    {
        // Memeriksa kata kunci yang dikirim pengguna
        $validated = $request->validate([
            'query' => 'nullable|string|max:255',
        ]);

        // Menggunakan kata kunci laravel jika tidak ada input
        $query = $validated['query'] ?? 'laravel';

        // Menjalankan Job sinkronisasi secara langsung
        SyncBooksJob::dispatchSync($query);

        // Mengambil catatan sinkronisasi terbaru
        $log = SyncLog::latest()->first();

        // Mengirim hasil sinkronisasi dalam format JSON
        return response()->json([
            'success' => true,
            'message' => 'Sinkronisasi buku berhasil dijalankan.',
            'data' => $log,
        ], 200);
    }
}
