<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Detail Buku - Katalog Buku</title>

    <style>
        /* Mengatur tampilan dasar halaman */
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f9;
            padding: 30px;
            color: #333;
        }

        /* Mengatur kotak detail buku */
        .container {
            max-width: 600px;
            margin: auto;
            background: white;
            padding: 25px;
            border-radius: 10px;
        }

        /* Mengatur setiap informasi buku */
        .detail {
            padding: 12px 0;
            border-bottom: 1px solid #eee;
        }

        /* Mengatur label informasi */
        strong {
            display: inline-block;
            width: 150px;
        }

        /* Mengatur tombol kembali */
        .btn {
            display: inline-block;
            margin-top: 20px;
            padding: 10px 16px;
            background: #2563eb;
            color: white;
            text-decoration: none;
            border-radius: 6px;
        }
    </style>
</head>

<body>

<div class="container">

    <!-- Judul halaman -->
    <h1>Detail Buku</h1>

    <!-- Menampilkan judul buku -->
    <div class="detail">
        <strong>Judul Buku:</strong>
        {{ $book->title }}
    </div>

    <!-- Menampilkan nama penulis -->
    <div class="detail">
        <strong>Nama Penulis:</strong>
        {{ $book->author_name ?? '-' }}
    </div>

    <!-- Menampilkan tahun terbit -->
    <div class="detail">
        <strong>Tahun Terbit:</strong>
        {{ $book->first_publish_year ?? '-' }}
    </div>

    <!-- Menampilkan ID dari Open Library atau ID lokal -->
    <div class="detail">
        <strong>External ID:</strong>
        {{ $book->external_id }}
    </div>

    <!-- Menampilkan waktu sinkronisasi terakhir -->
    <div class="detail">
        <strong>Sinkronisasi:</strong>
        {{ $book->synced_at ?? '-' }}
    </div>

    <!-- Tombol kembali ke daftar buku -->
    <a href="{{ route('books.index') }}" class="btn">
        Kembali ke Daftar Buku
    </a>

</div>

</body>
</html>
