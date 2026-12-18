<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    // Menentukan kolom tabel books yang boleh diisi secara massal
    protected $fillable = [
        'external_id',          // ID buku dari Open Library
        'title',                // Judul buku
        'author_name',          // Nama penulis
        'first_publish_year',   // Tahun pertama diterbitkan
        'synced_at',            // Waktu terakhir sinkronisasi
    ];

    // Mengubah nilai synced_at dari database menjadi objek tanggal/waktu
    protected function casts(): array
    {
        return [
            'synced_at' => 'datetime',
        ];
    }
}
