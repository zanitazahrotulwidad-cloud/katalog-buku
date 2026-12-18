<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Edit Buku - Katalog Buku</title>

    <style>
        /* Mengatur tampilan dasar halaman */
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f9;
            padding: 30px;
            color: #333;
        }

        /* Mengatur kotak formulir */
        .container {
            max-width: 600px;
            margin: auto;
            background: white;
            padding: 25px;
            border-radius: 10px;
        }

        /* Mengatur kelompok input */
        .form-group {
            margin-bottom: 18px;
        }

        /* Mengatur label */
        label {
            display: block;
            margin-bottom: 7px;
            font-weight: bold;
        }

        /* Mengatur kotak input */
        input {
            width: 100%;
            padding: 11px;
            box-sizing: border-box;
            border: 1px solid #ccc;
            border-radius: 6px;
        }

        /* Mengatur tombol simpan */
        button {
            background: #2563eb;
            color: white;
            padding: 11px 18px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
        }

        /* Mengatur tautan kembali */
        .back {
            color: #2563eb;
            text-decoration: none;
            margin-left: 10px;
        }

        /* Mengatur pesan kesalahan */
        .error {
            color: #dc2626;
            font-size: 13px;
            margin-top: 5px;
        }
    </style>
</head>

<body>

<div class="container">

    <!-- Judul halaman edit -->
    <h1>Edit Buku</h1>
    <p>Ubah informasi buku sesuai kebutuhan.</p>

    <!-- Form untuk mengirim perubahan data -->
    <form action="{{ route('books.update', $book->id) }}" method="POST">

        <!-- Token keamanan Laravel -->
        @csrf

        <!-- Mengubah metode POST menjadi PUT -->
        @method('PUT')

        <div class="form-group">
            <label for="title">Judul Buku</label>

            <input type="text"
                   id="title"
                   name="title"
                   value="{{ old('title', $book->title) }}"
                   required>

            @error('title')
                <div class="error">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label for="author_name">Nama Penulis</label>

            <input type="text"
                   id="author_name"
                   name="author_name"
                   value="{{ old('author_name', $book->author_name) }}">

            @error('author_name')
                <div class="error">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label for="first_publish_year">Tahun Terbit</label>

            <input type="number"
                   id="first_publish_year"
                   name="first_publish_year"
                   value="{{ old('first_publish_year', $book->first_publish_year) }}"
                   min="0"
                   max="65535">

            @error('first_publish_year')
                <div class="error">{{ $message }}</div>
            @enderror
        </div>

        <!-- Tombol menyimpan perubahan -->
        <button type="submit">Simpan Perubahan</button>

        <!-- Tautan kembali ke daftar buku -->
        <a href="{{ route('books.index') }}" class="back">
            Kembali
        </a>

    </form>

</div>

</body>
</html>
