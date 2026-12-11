<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Data Tagihan - Admin CiraKost</title>

    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: Arial, sans-serif;
        }

        body {
            background: #9498ce;
            color: #333;
        }

        .navbar {
            background: white;
            padding: 18px 40px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
        }

        .logo {
            font-size: 24px;
            font-weight: bold;
        }

        .container {
            max-width: 1100px;
            margin: auto;
            padding: 35px 40px;
        }

        .header {
            margin-bottom: 25px;
        }

        .header h1 {
            margin-bottom: 8px;
        }

        .table-box {
            background: white;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th,
        td {
            padding: 14px;
            border-bottom: 1px solid #eee;
            text-align: left;
        }

        th {
            background: #afbbc6;
            color: white;
        }

        .status {
            display: inline-block;
            padding: 6px 12px;
            border-radius: 20px;
            font-weight: bold;
        }

        /* BELUM BAYAR = MERAH */
        .belum {
            background: #f8d7da !important;
            color: #842029 !important;
        }

        /* SUDAH BAYAR = HIJAU */
        .sudah {
            background: #e8f5e9 !important;
            color: #2e7d32 !important;
        }

        .back-button {
            display: inline-block;
            margin-top: 20px;
            background: #6c757d;
            color: white;
            padding: 9px 16px;
            border-radius: 6px;
            text-decoration: none;
        }
    </style>
</head>

<body>

    <div class="navbar">

        <div class="logo">
            CiraKost - Admin
        </div>

        <div>
            {{ Auth::user()->name }}
        </div>

    </div>

    <div class="container">

        <div class="header">

            <h1>
                Data Tagihan
            </h1>

            <p>
                Daftar seluruh tagihan penghuni CiraKost.
            </p>

        </div>

        <div class="table-box">

            @if($tagihan->count() > 0)

                <table>

                    <thead>

                        <tr>
                            <th>No</th>
                            <th>Nama Penghuni</th>
                            <th>Periode</th>
                            <th>Jumlah</th>
                            <th>Jatuh Tempo</th>
                            <th>Status</th>
                        </tr>

                    </thead>

                    <tbody>

                        @foreach($tagihan as $item)

                            @php
                                $statusTagihan = strtolower(trim((string) $item->status));
                            @endphp

                            <tr>

                                <td>
                                    {{ $loop->iteration }}
                                </td>

                                <td>
                                    {{ $item->nama }}
                                </td>

                                <td>
                                    {{ $item->periode }}
                                </td>

                                <td>
                                    Rp {{ number_format($item->jumlah_tagihan, 0, ',', '.') }}
                                </td>

                                <td>
                                    {{ date('d-m-Y', strtotime($item->tanggal_jatuh_tempo)) }}
                                </td>

                                <td>

                                    @if($statusTagihan === 'belum dibayar' || $statusTagihan === 'belum bayar')

                                        <span class="status belum">
                                            Belum Bayar
                                        </span>

                                    @else

                                        <span class="status sudah">
                                            Sudah Dibayar
                                        </span>

                                    @endif

                                </td>

                            </tr>

                        @endforeach

                    </tbody>

                </table>

            @else

                <p>
                    Belum ada data tagihan.
                </p>

            @endif

            <a href="{{ route('admin.dashboard') }}" class="back-button">
                Kembali ke Dashboard
            </a>

        </div>

    </div>

</body>

</html>