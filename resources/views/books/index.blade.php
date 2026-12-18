<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Daftar Buku - Katalog Buku</title>

    <style>
        /* Mengatur tampilan dasar halaman */
        * {
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f1f5f9;
            margin: 0;
            padding: 35px 20px;
            color: #334155;
        }

        /* Membatasi lebar halaman */
        .container {
            max-width: 1200px;
            margin: auto;
        }

        /* Bagian judul */
        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
            margin-bottom: 25px;
        }

        h1 {
            color: #1e293b;
            margin: 0 0 8px;
            font-size: 28px;
        }

        .subtitle {
            color: #64748b;
            margin: 0;
            font-size: 14px;
        }

        /* Tombol tambah buku */
        .btn-add {
            display: inline-block;
            padding: 12px 18px;
            background: #2563eb;
            color: white;
            text-decoration: none;
            border-radius: 8px;
            font-size: 14px;
            font-weight: bold;
            transition: 0.2s;
        }

        .btn-add:hover {
            background: #1d4ed8;
        }

        /* Pesan berhasil */
        .success {
            background: #dcfce7;
            color: #166534;
            padding: 14px 18px;
            border-radius: 8px;
            margin-bottom: 20px;
            border: 1px solid #bbf7d0;
        }

        /* Kotak tabel */
        .table-box {
            background: white;
            padding: 22px;
            border-radius: 12px;
            box-shadow: 0 3px 12px rgba(0,0,0,0.05);
            overflow-x: auto;
        }

        /* Tabel */
        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 750px;
        }

        th {
            background: #eff6ff;
            color: #1e40af;
            padding: 16px 14px;
            text-align: left;
            font-size: 13px;
            text-transform: uppercase;
            letter-spacing: 0.4px;
            white-space: nowrap;
        }

        td {
            padding: 16px 14px;
            border-bottom: 1px solid #e2e8f0;
            font-size: 14px;
            line-height: 1.5;
            vertical-align: middle;
        }

        tbody tr:hover {
            background: #f8fafc;
        }

        tbody tr:last-child td {
            border-bottom: none;
        }

        /* Lebar kolom */
        th:first-child,
        td:first-child {
            width: 65px;
            text-align: center;
        }

        th:nth-child(4),
        td:nth-child(4) {
            width: 130px;
            text-align: center;
        }

        th:last-child,
        td:last-child {
            width: 210px;
        }

        /* Tombol aksi */
        .action {
            white-space: nowrap;
        }

        .action a,
        .action button {
            display: inline-block;
            padding: 7px 11px;
            margin: 2px;
            border: none;
            border-radius: 6px;
            text-decoration: none;
            color: white;
            font-size: 12px;
            font-weight: bold;
            cursor: pointer;
            transition: 0.2s;
        }

        .btn-detail {
            background: #0ea5e9;
        }

        .btn-detail:hover {
            background: #0284c7;
        }

        .btn-edit {
            background: #f59e0b;
        }

        .btn-edit:hover {
            background: #d97706;
        }

        .btn-delete {
            background: #ef4444;
        }

        .btn-delete:hover {
            background: #dc2626;
        }

        /* Form hapus tetap sejajar */
        .action form {
            display: inline-block;
            margin: 0;
        }

        /* Pesan jika data kosong */
        .empty {
            text-align: center;
            color: #64748b;
            padding: 35px;
        }

        /* Pembungkus pagination */
        .pagination-wrapper {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
            margin-top: 25px;
            padding-top: 20px;
            border-top: 1px solid #e2e8f0;
        }

        /* Informasi jumlah buku */
        .table-info {
            color: #64748b;
            font-size: 13px;
        }

        /* Susunan tombol pagination */
        .pagination {
            display: flex;
            align-items: center;
            gap: 6px;
            flex-wrap: wrap;
        }

        /* Semua tombol pagination */
        .pagination a,
        .pagination span {
            min-width: 36px;
            height: 36px;
            padding: 0 10px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 7px;
            text-decoration: none;
            font-size: 13px;
            font-weight: 600;
        }

        /* Tombol halaman biasa */
        .pagination a {
            color: #475569;
            background: #f1f5f9;
            transition: 0.2s;
        }

        .pagination a:hover {
            background: #dbeafe;
            color: #1d4ed8;
        }

        /* Halaman aktif */
        .pagination .active {
            background: #2563eb;
            color: white;
        }

        /* Tombol yang tidak aktif */
        .pagination .disabled {
            background: #f8fafc;
            color: #cbd5e1;
            cursor: not-allowed;
        }

        /* Tampilan layar kecil */
        @media (max-width: 600px) {
            body {
                padding: 20px 12px;
            }

            h1 {
                font-size: 23px;
            }

            .header {
                align-items: flex-start;
            }

            .table-box {
                padding: 12px;
            }

            .pagination-wrapper {
                flex-direction: column;
                align-items: flex-start;
            }
        }
    </style>
</head>

<body>

<div class="container">

    <!-- Bagian judul dan tombol tambah -->
    <div class="header">
        <div>
            <h1>Katalog Buku</h1>
            <p class="subtitle">
                Daftar buku yang tersimpan di database.
            </p>
        </div>

        <a href="{{ route('books.create') }}" class="btn-add">
            + Tambah Buku
        </a>
    </div>

    <!-- Pesan berhasil -->
    @if (session('success'))
        <div class="success">
            {{ session('success') }}
        </div>
    @endif

    <!-- Tabel daftar buku -->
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
                @forelse ($books as $book)
                    <tr>
                        <td>{{ $books->firstItem() + $loop->index }}</td>

                        <td>{{ $book->title }}</td>

                        <td>{{ $book->author_name ?? '-' }}</td>

                        <td>{{ $book->first_publish_year ?? '-' }}</td>

                        <td class="action">

                            <!-- Tombol detail -->
                            <a href="{{ route('books.show', $book->id) }}"
                               class="btn-detail">
                                Detail
                            </a>

                            <!-- Tombol edit -->
                            <a href="{{ route('books.edit', $book->id) }}"
                               class="btn-edit">
                                Edit
                            </a>

                            <!-- Tombol hapus -->
                            <form action="{{ route('books.destroy', $book->id) }}"
                                  method="POST"
                                  onsubmit="return confirm('Yakin ingin menghapus buku ini?')">

                                @csrf
                                @method('DELETE')

                                <button type="submit" class="btn-delete">
                                    Hapus
                                </button>
                            </form>

                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="empty">
                            Belum ada data buku.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <!-- Pagination khusus katalog buku -->
        <div class="pagination-wrapper">

            <!-- Informasi jumlah buku -->
            <div class="table-info">
                Menampilkan {{ $books->firstItem() ?? 0 }}
                sampai {{ $books->lastItem() ?? 0 }}
                dari {{ $books->total() }} buku
            </div>

            <!-- Navigasi halaman -->
            @if ($books->hasPages())
                <div class="pagination">

                    <!-- Tombol Previous -->
                    @if ($books->onFirstPage())
                        <span class="disabled">‹ Prev</span>
                    @else
                        <a href="{{ $books->previousPageUrl() }}">
                            ‹ Prev
                        </a>
                    @endif

                    <!-- Menentukan nomor halaman yang ditampilkan -->
                    @php
                        $start = max(1, $books->currentPage() - 2);
                        $end = min($books->lastPage(), $books->currentPage() + 2);
                    @endphp

                    <!-- Nomor halaman -->
                    @foreach ($books->getUrlRange($start, $end) as $page => $url)

                        @if ($page == $books->currentPage())
                            <span class="active">{{ $page }}</span>
                        @else
                            <a href="{{ $url }}">{{ $page }}</a>
                        @endif

                    @endforeach

                    <!-- Tombol Next -->
                    @if ($books->hasMorePages())
                        <a href="{{ $books->nextPageUrl() }}">
                            Next ›
                        </a>
                    @else
                        <span class="disabled">Next ›</span>
                    @endif

                </div>
            @endif

        </div>

    </div>

</div>

</body>
</html>
