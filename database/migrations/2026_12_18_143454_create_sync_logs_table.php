<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Membuat migration untuk tabel pencatatan sinkronisasi
return new class extends Migration
{
    // Fungsi untuk membuat tabel sync_logs
    public function up(): void
    {
        Schema::create('sync_logs', function (Blueprint $table) {

            // Membuat ID unik sebagai primary key
            $table->id();

            // Mencatat waktu ketika proses sinkronisasi dimulai
            $table->timestamp('started_at');

            // Mencatat waktu ketika proses sinkronisasi selesai
            // Boleh kosong jika proses belum selesai atau gagal di tengah jalan
            $table->timestamp('finished_at')->nullable();

            // Menyimpan jumlah seluruh data yang berhasil diambil dari API
            $table->unsignedInteger('total_fetched')->default(0);

            // Menyimpan jumlah buku baru yang berhasil dimasukkan ke database
            $table->unsignedInteger('total_inserted')->default(0);

            // Menyimpan jumlah buku lama yang berhasil diperbarui
            $table->unsignedInteger('total_updated')->default(0);

            // Menyimpan pesan kesalahan jika proses sinkronisasi gagal
            $table->text('error_message')->nullable();

            // Membuat kolom created_at dan updated_at secara otomatis
            $table->timestamps();
        });
    }

    // Fungsi untuk menghapus tabel jika migration dibatalkan
    public function down(): void
    {
        Schema::dropIfExists('sync_logs');
    }
};
