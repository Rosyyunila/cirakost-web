<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Riwayat Pembayaran - Pemilik CiraKost</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f4f5f2;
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

        .history-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 25px;
        }

        .history-card {
            background: white;
            border-radius: 15px;
            padding: 25px;
            box-shadow: 0 5px 18px rgba(0, 0, 0, 0.08);
        }

        .history-card h2 {
            font-size: 21px;
            margin-bottom: 18px;
            color: #354a3b;
        }

        .history-info {
            margin-bottom: 10px;
            font-size: 14px;
            line-height: 1.5;
        }

        .history-info strong {
            color: #354a3b;
        }

        .jumlah {
            font-size: 20px;
            font-weight: bold;
            color: #354a3b;
            margin: 15px 0;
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
        }

        @media (max-width: 900px) {
            .history-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 600px) {
            .history-grid {
                grid-template-columns: 1fr;
            }

            .container {
                padding: 30px 5%;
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

            <h1>Riwayat Pembayaran</h1>

            <p>
                Melihat seluruh riwayat pembayaran penghuni.
            </p>

        </div>


        @if($riwayat->count() > 0)

            <div class="history-grid">

                @foreach($riwayat as $item)

                    <div class="history-card">

                        <h2>
                            {{ $item->nama ?? 'Penghuni Lama' }}
                        </h2>

                        <div class="history-info">
                            <strong>Kamar:</strong>
                            {{ $item->no_kamar ?? '-' }}
                        </div>

                        <div class="history-info">
                            <strong>Periode:</strong>
                            {{ $item->periode ?? '-' }}
                        </div>

                        <div class="history-info">
                            <strong>Tanggal Bayar:</strong>
                            {{ $item->tanggal_bayar ?? '-' }}
                        </div>

                        <div class="history-info">
                            <strong>Metode:</strong>
                            {{ $item->metode_pembayaran ?? '-' }}
                        </div>

                        <div class="history-info">
                            <strong>Transaksi:</strong>
                            {{ $item->jenis_transaksi ?? '-' }}
                        </div>

                        <div class="jumlah">
                            Rp{{ number_format($item->jumlah_bayar, 0, ',', '.') }}
                        </div>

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

                    </div>

                @endforeach

            </div>

        @else

            <div class="empty">
                Belum ada riwayat pembayaran.
            </div>

        @endif

    </main>

</body>

</html>