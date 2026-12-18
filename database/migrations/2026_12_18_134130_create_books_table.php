<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Membuat file migration untuk mengatur tabel database
return new class extends Migration
{
    // Fungsi untuk menjalankan pembuatan tabel
    public function up(): void
    {
        // Membuat tabel bernama books
        Schema::create('books', function (Blueprint $table) {

            // Membuat ID unik sebagai primary key
            $table->id();

            // Menyimpan ID buku dari Open Library
            // unique() mencegah ID buku yang sama tersimpan dua kali
            $table->string('external_id')->unique();

            // Menyimpan judul buku
            $table->string('title');

            // Menyimpan nama penulis, boleh kosong jika tidak tersedia
            $table->string('author_name')->nullable();

            // Menyimpan tahun pertama buku diterbitkan
            $table->unsignedSmallInteger('first_publish_year')->nullable();

            // Menyimpan waktu terakhir data buku disinkronkan
            $table->timestamp('synced_at')->nullable();

            // Membuat kolom created_at dan updated_at secara otomatis
            $table->timestamps();
        });
    }

    // Fungsi untuk menghapus tabel books jika migration dibatalkan
    public function down(): void
    {
        Schema::dropIfExists('books');
    }
};