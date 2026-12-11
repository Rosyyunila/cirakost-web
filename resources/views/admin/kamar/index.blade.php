<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Kamar - CiraKost</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #7b83a3;
            margin: 0;
            padding: 30px;
        }

        .container {
            max-width: 1100px;
            margin: auto;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
        }

        h1 {
            margin: 0;
        }

        .header-buttons {
            display: flex;
            gap: 10px;
            align-items: center;
        }

        .tambah-button,
        .kembali-button {
            padding: 11px 18px;
            text-decoration: none;
            border-radius: 7px;
            font-weight: bold;
        }

        .tambah-button {
            background: #2563eb;
            color: white;
        }

        .tambah-button:hover {
            background: #1d4ed8;
        }

        .kembali-button {
            background: #e5e7eb;
            color: #333;
        }

        .kembali-button:hover {
            background: #d1d5db;
        }

        .success {
            background: #dcfce7;
            color: #166534;
            padding: 12px;
            border-radius: 7px;
            margin-bottom: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
            border-radius: 10px;
            overflow: hidden;
        }

        th,
        td {
            padding: 14px;
            border-bottom: 1px solid #e28b8b;
            text-align: left;
        }

        th {
            background: #565353;
            color: white;
        }

        .tersedia {
            color: green;
            font-weight: bold;
        }

        .terisi {
            color: red;
            font-weight: bold;
        }
    </style>
</head>

<body>

    <div class="container">

        <div class="header">

            <h1>Data Kamar CiraKost</h1>

            <div class="header-buttons">

                <a href="{{ route('admin.dashboard') }}" class="kembali-button">
                    ← Kembali ke Dashboard
                </a>

                <a href="{{ route('admin.kamar.create') }}" class="tambah-button">
                    + Tambah Kamar
                </a>

            </div>

        </div>

        @if (session('success'))

            <div class="success">
                {{ session('success') }}
            </div>

        @endif

        <table>

            <thead>

                <tr>
                    <th>No</th>
                    <th>No. Kamar</th>
                    <th>Tipe Kamar</th>
                    <th>Lokasi</th>
                    <th>Harga</th>
                    <th>Status</th>
                </tr>

            </thead>

            <tbody>

                @foreach ($kamar as $item)

                    <tr>

                        <td>
                            {{ $loop->iteration }}
                        </td>

                        <td>
                            {{ $item->no_kamar }}
                        </td>

                        <td>
                            {{ $item->tipe_kamar }}
                        </td>

                        <td>
                            {{ $item->nama_lokasi }}
                        </td>

                        <td>
                            Rp {{ number_format($item->harga, 0, ',', '.') }}
                        </td>

                        <td>

                            @if ($item->status == 'tersedia')

                                <span class="tersedia">
                                    Tersedia
                                </span>

                            @else

                                <span class="terisi">
                                    {{ ucfirst($item->status) }}
                                </span>

                            @endif

                        </td>

                    </tr>

                @endforeach

            </tbody>

        </table>

    </div>

</body>

</html>