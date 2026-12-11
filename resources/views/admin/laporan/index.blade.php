<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Laporan - CiraKost</title>

    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: Arial, sans-serif;
        }

        body {
            background: #f4f7fb;
            color: #333;
            padding: 30px;
        }

        .container {
            max-width: 1200px;
            margin: auto;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
            margin-bottom: 25px;
        }

        .header h1 {
            color: #245c4f;
            font-size: 28px;
        }

        .header p {
            color: #777;
            margin-top: 8px;
        }

        .btn {
            display: inline-block;
            padding: 11px 18px;
            background: #245c4f;
            color: white;
            text-decoration: none;
            border-radius: 7px;
            font-size: 14px;
        }

        .btn:hover {
            background: #19483d;
        }

        .cards {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 18px;
            margin-bottom: 25px;
        }

        .card {
            background: white;
            padding: 22px;
            border-radius: 12px;
            box-shadow: 0 3px 12px rgba(0, 0, 0, 0.06);
        }

        .card h3 {
            color: #777;
            font-size: 14px;
            margin-bottom: 12px;
        }

        .card .angka {
            color: #245c4f;
            font-size: 25px;
            font-weight: bold;
        }

        .table-card {
            background: white;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 3px 12px rgba(0, 0, 0, 0.06);
        }

        .table-card h2 {
            color: #245c4f;
            margin-bottom: 15px;
        }

        .table-wrapper {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th,
        td {
            padding: 14px 12px;
            border-bottom: 1px solid #eee;
            text-align: left;
            white-space: nowrap;
        }

        th {
            background: #245c4f;
            color: white;
            font-size: 14px;
        }

        td {
            font-size: 14px;
        }

        tr:hover td {
            background: #f8fbfa;
        }

        .empty {
            text-align: center;
            color: #777;
            padding: 25px;
        }

        @media (max-width: 900px) {
            .cards {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 600px) {
            body {
                padding: 15px;
            }

            .cards {
                grid-template-columns: 1fr;
            }

            .header h1 {
                font-size: 23px;
            }

            .table-card {
                padding: 15px;
            }
        }
    </style>
</head>

<body>

    <div class="container">

        <div class="header">
            <div>
                <h1>Laporan CiraKost</h1>
                <p>Ringkasan data pengelolaan rumah kos</p>
            </div>

            <a href="{{ route('admin.dashboard') }}" class="btn">
                Kembali ke Dashboard
            </a>
        </div>

        <div class="cards">

            <div class="card">
                <h3>Total Kamar</h3>
                <div class="angka">
                    {{ $totalKamar }}
                </div>
            </div>

            <div class="card">
                <h3>Total Penghuni</h3>
                <div class="angka">
                    {{ $totalPenghuni }}
                </div>
            </div>

            <div class="card">
                <h3>Total Pembayaran</h3>
                <div class="angka">
                    {{ $totalPembayaran }}
                </div>
            </div>

            <div class="card">
                <h3>Total Pendapatan</h3>
                <div class="angka">
                    Rp {{ number_format($totalPendapatan, 0, ',', '.') }}
                </div>
            </div>

        </div>

        <div class="table-card">

            <h2>Riwayat Pembayaran</h2>

            <div class="table-wrapper">

                <table>

                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Nama Penghuni</th>
                            <th>Periode</th>
                            <th>Tanggal Pembayaran</th>
                            <th>Jumlah Bayar</th>
                            <th>Metode</th>
                            <th>Status</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse ($pembayaran as $item)

                                            <tr>

                                                <td>{{ $loop->iteration }}</td>

                                                <td>{{ $item->nama ?? '-' }}</td>

                                                <td>{{ $item->periode ?? '-' }}</td>

                                                <td>
                                                    {{ $item->tanggal_bayar
                            ? \Carbon\Carbon::parse($item->tanggal_bayar)->format('d-m-Y')
                            : '-' }}
                                                </td>

                                                <td>
                                                    Rp {{ number_format($item->jumlah_bayar, 0, ',', '.') }}
                                                </td>

                                                <td>
                                                    {{ $item->metode_pembayaran ?? '-' }}
                                                </td>

                                                <td>
                                                    {{ ucfirst($item->status ?? '-') }}
                                                </td>

                                            </tr>

                        @empty

                            <tr>
                                <td colspan="7" class="empty">
                                    Belum ada data pembayaran.
                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>

    </div>

</body>

</html>