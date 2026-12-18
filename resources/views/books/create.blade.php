<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Tambah Buku - Katalog Buku</title>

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

        /* Mengatur setiap kelompok input */
        .form-group {
            margin-bottom: 18px;
        }

        /* Mengatur label input */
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

        /* Mengatur tombol kembali */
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

    <!-- Judul formulir -->
    <h1>Tambah Buku</h1>
    <p>Masukkan informasi buku yang ingin ditambahkan.</p>

    <!-- Form untuk mengirim data buku ke Controller -->
    <form action="{{ route('books.store') }}" method="POST">

        <!-- Token keamanan Laravel -->
        @csrf

        <div class="form-group">
            <label for="title">Judul Buku</label>

            <input type="text"
                   id="title"
                   name="title"
                   value="{{ old('title') }}"
                   placeholder="Masukkan judul buku"
                   required>

            <!-- Menampilkan kesalahan judul jika ada -->
            @error('title')
                <div class="error">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label for="author_name">Nama Penulis</label>

            <input type="text"
                   id="author_name"
                   name="author_name"
                   value="{{ old('author_name') }}"
                   placeholder="Masukkan nama penulis">

            <!-- Menampilkan kesalahan penulis jika ada -->
            @error('author_name')
                <div class="error">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label for="first_publish_year">Tahun Terbit</label>

            <input type="number"
                   id="first_publish_year"
                   name="first_publish_year"
                   value="{{ old('first_publish_year') }}"
                   placeholder="Contoh: 2024"
                   min="0"
                   max="65535">

            <!-- Menampilkan kesalahan tahun jika ada -->
            @error('first_publish_year')
                <div class="error">{{ $message }}</div>
            @enderror
        </div>

        <!-- Tombol menyimpan buku -->
        <button type="submit">Simpan Buku</button>

        <!-- Tautan kembali ke daftar buku -->
        <a href="{{ route('books.index') }}" class="back">
            Kembali
        </a>

    </form>

</div>

</body>
</html>
