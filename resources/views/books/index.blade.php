<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Daftar Buku - Katalog Buku</title>

    <style>
        /* Mengatur tampilan dasar halaman */
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f9;
            margin: 0;
            padding: 30px;
            color: #333;
        }

        /* Membatasi lebar konten */
        .container {
            max-width: 1100px;
            margin: auto;
        }

        /* Mengatur judul halaman */
        h1 {
            color: #26364a;
        }

        /* Mengatur tombol tambah buku */
        .btn {
            display: inline-block;
            padding: 10px 16px;
            background: #2563eb;
            color: white;
            text-decoration: none;
            border-radius: 6px;
            margin-bottom: 20px;
        }

        /* Mengatur kotak tabel */
        .table-box {
            background: white;
            padding: 20px;
            border-radius: 10px;
            overflow-x: auto;
        }

        /* Mengatur tabel */
        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            padding: 12px;
            border-bottom: 1px solid #ddd;
            text-align: left;
        }

        th {
            background: #eaf0f8;
        }

        /* Mengatur pesan berhasil */
        .success {
            background: #dcfce7;
            color: #166534;
            padding: 12px;
            border-radius: 6px;
            margin-bottom: 15px;
        }

        /* Mengatur tombol aksi */
        .action a {
            margin-right: 8px;
        }

        /* Memperbaiki ukuran ikon panah pagination Laravel */
        nav[role="navigation"] svg {
            width: 16px !important;
            height: 16px !important;
            display: inline-block;
        }

        /* Merapikan navigasi halaman */
        nav[role="navigation"] {
            margin-top: 20px;
            font-size: 14px;
        }
    </style>
</head>

<body>

<div class="container">

    <!-- Judul halaman katalog buku -->
    <h1>Katalog Buku</h1>

    <p>Daftar buku yang tersimpan di database.</p>

    <!-- Menampilkan pesan berhasil jika tersedia -->
    @if (session('success'))
        <div class="success">
            {{ session('success') }}
        </div>
    @endif

    <!-- Tombol menuju formulir tambah buku -->
    <a href="{{ route('books.create') }}" class="btn">
        + Tambah Buku
    </a>

    <div class="table-box">

        <table>
            <thead>
                <tr>
                    <th>No.</th>
                    <th>Judul Buku</th>
                    <th>Penulis</th>
                    <th>Tahun Terbit</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>

                <!-- Mengulang setiap data buku dari database -->
                @forelse ($books as $book)
                    <tr>
                        <td>{{ $books->firstItem() + $loop->index }}</td>
                        <td>{{ $book->title }}</td>
                        <td>{{ $book->author_name ?? '-' }}</td>
                        <td>{{ $book->first_publish_year ?? '-' }}</td>

                        <td class="action">
                            <!-- Tombol melihat detail buku -->
                            <a href="{{ route('books.show', $book->id) }}">
                                Detail
                            </a>

                            <!-- Tombol mengedit buku -->
                            <a href="{{ route('books.edit', $book->id) }}">
                                Edit
                            </a>

                            <!-- Form untuk menghapus buku -->
                            <form action="{{ route('books.destroy', $book->id) }}"
                                  method="POST"
                                  style="display:inline;">

                                @csrf
                                @method('DELETE')

                                <button type="submit"
                                        onclick="return confirm('Yakin ingin menghapus buku ini?')">
                                    Hapus
                                </button>
                            </form>
                        </td>
                    </tr>

                @empty
                    <!-- Ditampilkan jika belum ada buku -->
                    <tr>
                        <td colspan="5">Belum ada data buku.</td>
                    </tr>
                @endforelse

            </tbody>
        </table>

        <!-- Menampilkan navigasi halaman -->
        {{ $books->links() }}

    </div>

</div>

</body>
</html>
