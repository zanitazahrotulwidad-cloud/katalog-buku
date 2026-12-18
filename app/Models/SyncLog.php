<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SyncLog extends Model
{
    // Menentukan nama tabel yang digunakan oleh Model ini
    protected $table = 'sync_logs';

    // Menentukan kolom yang boleh diisi secara massal
    protected $fillable = [
        'started_at',       // Waktu sinkronisasi dimulai
        'finished_at',      // Waktu sinkronisasi selesai
        'total_fetched',    // Jumlah data yang diambil dari API
        'total_inserted',   // Jumlah buku baru yang ditambahkan
        'total_updated',    // Jumlah buku yang diperbarui
        'error_message',    // Pesan kesalahan jika proses gagal
    ];

    // Mengubah kolom tanggal menjadi objek tanggal/waktu
    protected function casts(): array
    {
        return [
            'started_at' => 'datetime',
            'finished_at' => 'datetime',
        ];
    }
}
