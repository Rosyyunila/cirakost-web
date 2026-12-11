<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Laporan - Pemilik CiraKost</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #696d61;
            color: #29352c;
        }

        .navbar {
            background: #354a3b;
            color: white;
            padding: 18px 6%;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .logo {
            font-size: 24px;
            font-weight: bold;
        }

        .back {
            color: white;
            text-decoration: none;
            font-size: 14px;
        }

        .container {
            padding: 45px 6%;
        }

        .header {
            margin-bottom: 30px;
        }

        .header h1 {
            font-size: 32px;
            margin-bottom: 8px;
        }

        .header p {
            color: #737a72;
        }

        .summary {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
            margin-bottom: 30px;
        }

        .summary-card {
            background: white;
            padding: 25px;
            border-radius: 15px;
            box-shadow: 0 5px 18px rgba(0, 0, 0, 0.08);
        }

        .summary-card h3 {
            color: #737a72;
            font-size: 14px;
            margin-bottom: 10px;
        }

        .summary-card p {
            color: #354a3b;
            font-size: 24px;
            font-weight: bold;
        }

        .report {
            background: white;
            border-radius: 15px;
            padding: 25px;
            box-shadow: 0 5px 18px rgba(0, 0, 0, 0.08);
            overflow-x: auto;
        }

        .report h2 {
            color: #354a3b;
            margin-bottom: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 800px;
        }

        th {
            background: #354a3b;
            color: white;
            padding: 13px;
            text-align: left;
            font-size: 14px;
        }

        td {
            padding: 13px;
            border-bottom: 1px solid #eeeeee;
            font-size: 14px;
        }

        tr:hover {
            background: #f8f9f7;
        }

        .jumlah {
            font-weight: bold;
            color: #354a3b;
        }

        .status {
            display: inline-block;
            padding: 7px 13px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
        }

        .berhasil {
            background: #e4f1e5;
            color: #34703b;
        }

        .gagal {
            background: #f7e5e5;
            color: #a33b3b;
        }

        .lainnya {
            background: #eeeeee;
            color: #666666;
        }

        .empty {
            background: white;
            padding: 40px;
            text-align: center;
            border-radius: 15px;
            color: #737a72;
            box-shadow: 0 5px 18px rgba(0, 0, 0, 0.08);
        }

        @media (max-width: 900px) {
            .summary {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 600px) {
            .container {
                padding: 30px 5%;
            }

            .header h1 {
                font-size: 26px;
            }
        }
    </style>
</head>

<body>

    {{-- NAVBAR --}}
    <nav class="navbar">

        <div class="logo">
            CiraKost.
        </div>

        <a href="{{ route('pemilik.dashboard') }}" class="back">
            ← Kembali ke Dashboard
        </a>

    </nav>


    {{-- KONTEN --}}
    <main class="container">

        <div class="header">

            <h1>Laporan Pemilik</h1>

            <p>
                Laporan pembayaran yang telah dilakukan oleh penghuni.
            </p>

        </div>


        @php
            $totalTransaksi = $laporan->count();

            $totalBerhasil = $laporan
                ->filter(function ($item) {
                    return strtolower(trim($item->status)) == 'berhasil';
                })
                ->count();

            $totalPendapatan = $laporan
                ->filter(function ($item) {
                    return strtolower(trim($item->status)) == 'berhasil';
                })
                ->sum('jumlah_bayar');
        @endphp


        {{-- RINGKASAN --}}
        <div class="summary">

            <div class="summary-card">

                <h3>Total Transaksi</h3>

                <p>
                    {{ $totalTransaksi }}
                </p>

            </div>


            <div class="summary-card">

                <h3>Pembayaran Berhasil</h3>

                <p>
                    {{ $totalBerhasil }}
                </p>

            </div>


            <div class="summary-card">

                <h3>Total Pendapatan</h3>

                <p>
                    Rp{{ number_format($totalPendapatan, 0, ',', '.') }}
                </p>

            </div>

        </div>


        {{-- TABEL LAPORAN --}}
        @if($laporan->count() > 0)

            <div class="report">

                <h2>Data Laporan Pembayaran</h2>

                <table>

                    <thead>

                        <tr>

                            <th>No</th>

                            <th>Penghuni</th>

                            <th>Kamar</th>

                            <th>Periode</th>

                            <th>Tanggal Bayar</th>

                            <th>Metode</th>

                            <th>Jumlah</th>

                            <th>Status</th>

                        </tr>

                    </thead>

                    <tbody>

                        @foreach($laporan as $index => $item)

                            <tr>

                                <td>
                                    {{ $index + 1 }}
                                </td>

                                <td>
                                    {{ $item->nama ?? '-' }}
                                </td>

                                <td>
                                    {{ $item->no_kamar ?? '-' }}
                                </td>

                                <td>
                                    {{ $item->periode ?? '-' }}
                                </td>

                                <td>
                                    {{ $item->tanggal_bayar ?? '-' }}
                                </td>

                                <td>
                                    {{ $item->metode_pembayaran ?? '-' }}
                                </td>

                                <td class="jumlah">
                                    Rp{{ number_format($item->jumlah_bayar, 0, ',', '.') }}
                                </td>

                                <td>

                                    @if(strtolower(trim($item->status)) == 'berhasil')

                                        <span class="status berhasil">
                                            Berhasil
                                        </span>

                                    @elseif(strtolower(trim($item->status)) == 'gagal')

                                        <span class="status gagal">
                                            Gagal
                                        </span>

                                    @else

                                        <span class="status lainnya">
                                            {{ $item->status }}
                                        </span>

                                    @endif

                                </td>

                            </tr>

                        @endforeach

                    </tbody>

                </table>

            </div>

        @else

            <div class="empty">

                Belum ada data laporan pembayaran.

            </div>

        @endif

    </main>

</body>

</html>