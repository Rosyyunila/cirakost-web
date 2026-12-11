<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Penghuni - CiraKost</title>

    <style>
        * {
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            margin: 0;
            background: #0e323a;
            color: #060606;
        }

        .container {
            padding: 35px 40px;
        }

        h1 {
            margin-bottom: 25px;
            color: white;
        }

        h2 {
            color: white;
            margin-top: 35px;
            margin-bottom: 15px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
            margin-bottom: 25px;
        }

        th,
        td {
            padding: 14px;
            border-bottom: 1px solid #eee;
            text-align: left;
        }

        th {
            background: #a2afec;
        }

        tr:last-child td {
            border-bottom: none;
        }

        .verifikasi-button {
            background: #198754;
            color: white;
            border: none;
            padding: 8px 12px;
            border-radius: 5px;
            cursor: pointer;
            font-weight: bold;
        }

        .verifikasi-button:hover {
            background: #157347;
        }

        .tolak-button {
            background: #dc3545;
            color: white;
            border: none;
            padding: 8px 12px;
            border-radius: 5px;
            cursor: pointer;
            font-weight: bold;
            margin-left: 5px;
        }

        .tolak-button:hover {
            background: #bb2d3b;
        }

        .hapus-button {
            background: #dc3545;
            color: white;
            border: none;
            padding: 8px 12px;
            border-radius: 5px;
            cursor: pointer;
            font-weight: bold;
        }

        .hapus-button:hover {
            background: #bb2d3b;
        }

        .kembali-button {
            display: inline-block;
            margin-bottom: 20px;
            background: #6c757d;
            color: white;
            padding: 9px 16px;
            border-radius: 6px;
            text-decoration: none;
        }

        .kembali-button:hover {
            background: #5c636a;
        }

        .kosong {
            background: white;
            padding: 18px;
            border-radius: 10px;
            margin-bottom: 25px;
        }

        .pesan {
            background: #d1e7dd;
            color: #0f5132;
            padding: 12px 15px;
            border-radius: 6px;
            margin-bottom: 20px;
        }
    </style>
</head>

<body>

    <div class="container">

        <h1>Data Penghuni</h1>

        <a href="{{ route('admin.dashboard') }}" class="kembali-button">
            Kembali ke Dashboard
        </a>

        {{-- PESAN BERHASIL --}}
        @if (session('success'))
            <div class="pesan">
                {{ session('success') }}
            </div>
        @endif

        {{-- ============================= --}}
        {{-- CALON PENGHUNI --}}
        {{-- ============================= --}}

        <h2>Menunggu Verifikasi</h2>

        @if ($calon->count() > 0)

            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama</th>
                        <th>Email</th>
                        <th>No. HP</th>
                        <th>Alamat</th>
                        <th>Instansi</th>
                        <th>Kamar</th>
                        <th>Foto KTP</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>

                    @foreach ($calon as $item)

                        <tr>
                            <td>{{ $loop->iteration }}</td>

                            <td>{{ $item->name }}</td>

                            <td>{{ $item->email }}</td>

                            <td>{{ $item->no_hp }}</td>

                            <td>{{ $item->alamat }}</td>

                            <td>{{ $item->instansi }}</td>

                            <td>
                                {{ $item->id_kamar ?? '-' }}
                            </td>

                            <td>
                                @if ($item->foto_ktp)
                                    <a href="{{ asset('storage/' . $item->foto_ktp) }}" target="_blank">
                                        Lihat KTP
                                    </a>
                                @else
                                    -
                                @endif
                            </td>

                            <td>

                                <form action="{{ route('admin.penghuni.verifikasi', ['id' => $item->id]) }}" method="POST"
                                    style="display:inline;"
                                    onsubmit="return confirm('Yakin ingin memverifikasi {{ $item->name }}?');">
                                    @csrf

                                    <button type="submit" class="verifikasi-button">
                                        Verifikasi
                                    </button>
                                </form>

                                <form action="{{ route('admin.penghuni.tolak', ['id' => $item->id]) }}" method="POST"
                                    style="display:inline;"
                                    onsubmit="return confirm('Yakin ingin menolak pendaftaran {{ $item->name }}?');">
                                    @csrf

                                    <button type="submit" class="tolak-button">
                                        Tolak
                                    </button>
                                </form>

                            </td>
                        </tr>

                    @endforeach

                </tbody>
            </table>

        @else

            <div class="kosong">
                Tidak ada calon penghuni yang menunggu verifikasi.
            </div>

        @endif


        {{-- ============================= --}}
        {{-- PENGHUNI YANG SUDAH DIVERIFIKASI --}}
        {{-- ============================= --}}

        <h2>Data Penghuni yang Sudah Diverifikasi</h2>

        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama</th>
                    <th>Tanggal Daftar</th>
                    <th>Email</th>
                    <th>No. HP</th>
                    <th>Alamat</th>
                    <th>Instansi</th>
                    <th>Kamar</th>
                    <th>Tipe Kamar</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>

                @forelse ($penghuni as $item)

                    <tr>
                        <td>{{ $loop->iteration }}</td>

                        <td>{{ $item->nama }}</td>

                        <td>
                            {{ $item->tanggal_daftar ? date('d-m-Y', strtotime($item->tanggal_daftar)) : '-' }}
                        </td>

                        <td>{{ $item->email }}</td>

                        <td>{{ $item->no_hp }}</td>

                        <td>{{ $item->alamat }}</td>

                        <td>{{ $item->instansi }}</td>

                        <td>
                            {{ $item->no_kamar ?? '-' }}
                        </td>

                        <td>
                            {{ $item->tipe_kamar ?? '-' }}
                        </td>

                        <td>

                            <form action="{{ route('admin.penghuni.destroy', ['id' => $item->id_penghuni]) }}" method="POST"
                                onsubmit="return confirm('Yakin ingin menghapus penghuni {{ $item->nama }}? Kamar akan kembali tersedia.');">

                                @csrf
                                @method('DELETE')

                                <button type="submit" class="hapus-button">
                                    Hapus
                                </button>

                            </form>

                        </td>
                    </tr>

                @empty

                    <tr>
                        <td colspan="10" style="text-align:center;">
                            Belum ada data penghuni.
                        </td>
                    </tr>

                @endforelse

            </tbody>
        </table>

    </div>

</body>

</html>