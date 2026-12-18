# Katalog Buku - Integrasi Open Library API

Aplikasi katalog buku berbasis Laravel yang mengintegrasikan API eksternal Open Library untuk mengambil dan menyinkronkan data buku ke database lokal.

## Deskripsi Proyek

Proyek ini dibuat untuk memenuhi tugas integrasi API eksternal dan hasil sinkronisasi data CRUD.

Aplikasi memungkinkan pengguna mengelola data buku secara lokal serta mengambil data buku dari Open Library melalui API.

## Fitur Utama

- Menampilkan daftar buku.
- Menambahkan data buku.
- Melihat detail buku.
- Mengubah data buku.
- Menghapus data buku.
- Mengambil data buku dari Open Library API.
- Menyinkronkan data API ke database lokal.
- Mencegah duplikasi buku menggunakan external_id.
- Mencatat riwayat sinkronisasi pada tabel sync_logs.
- Menyediakan REST API untuk operasi CRUD buku.

## Teknologi yang Digunakan

- PHP 8.3
- Laravel 13
- MySQL 8
- Composer
- Open Library Search API
- Insomnia untuk pengujian API
- Git dan GitHub

## API Eksternal

Aplikasi menggunakan Open Library Search API.

Alamat API:
https://openlibrary.org/search.json?q=laravel

Data yang diambil meliputi:
- ID buku (work_key)
- Judul buku
- Nama penulis
- Tahun pertama diterbitkan

## Struktur Database

### Tabel books

| Kolom | Keterangan |
|---|---|
| id | ID lokal buku |
| external_id | ID buku dari Open Library |
| title | Judul buku |
| author_name | Nama penulis |
| first_publish_year | Tahun pertama diterbitkan |
| synced_at | Waktu sinkronisasi |

### Tabel sync_logs

| Kolom | Keterangan |
|---|---|
| id | ID log |
| started_at | Waktu mulai sinkronisasi |
| finished_at | Waktu selesai sinkronisasi |
| total_fetched | Jumlah data yang diambil |
| total_inserted | Jumlah data baru |
| total_updated | Jumlah data diperbarui |
| error_message | Pesan kesalahan |

## Instalasi dan Menjalankan Aplikasi

1. Clone repository:

   ```bash
   git clone https://github.com/zanitazahrotulwidad-cloud/katalog-buku.git
   ```

2. Masuk ke folder proyek:

   ```bash
   cd katalog-buku
   ```

3. Install dependency:

   ```bash
   composer install
   ```

4. Salin file konfigurasi:

   ```bash
   cp .env.example .env
   ```

5. Buat application key:

   ```bash
   php artisan key:generate
   ```

6. Buat database MySQL dengan nama `db_katalog_buku`, kemudian sesuaikan konfigurasi database pada file `.env`.

7. Jalankan migrasi:

   ```bash
   php artisan migrate
   ```

8. Jalankan aplikasi:

   ```bash
   php artisan serve
   ```

9. Buka aplikasi melalui:

   http://127.0.0.1:8000

## REST API Endpoints

| Method | Endpoint | Fungsi |
|---|---|---|
| GET | /api/books | Menampilkan semua buku |
| POST | /api/books | Menambahkan buku |
| GET | /api/books/{id} | Melihat detail buku |
| PUT | /api/books/{id} | Mengubah buku |
| DELETE | /api/books/{id} | Menghapus buku |
| POST | /api/books/sync | Menjalankan sinkronisasi |

## Menjalankan Sinkronisasi

Jalankan perintah:

```bash
php artisan books:sync laravel
```

Perintah tersebut mengambil data buku dari Open Library dan menyimpannya ke database lokal.

## Pengujian Otomatis

Jalankan pengujian:

```bash
php artisan test --filter=BookApiTest
```

Pengujian mencakup:
- Menampilkan daftar buku.
- Menambahkan buku.
- Melihat detail buku.
- Mengubah data buku.
- Menghapus buku.

## Repository

https://github.com/zanitazahrotulwidad-cloud/katalog-buku

## Catatan

Pastikan file `.env` telah dikonfigurasi sesuai database lokal sebelum menjalankan aplikasi.
