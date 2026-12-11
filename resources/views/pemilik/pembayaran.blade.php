<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Pembayaran - Pemilik CiraKost</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #d9e9ba;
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

        .payment-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 25px;
        }

        .payment-card {
            background: white;
            border-radius: 15px;
            padding: 25px;
            box-shadow: 0 5px 18px rgba(0, 0, 0, 0.08);
        }

        .payment-card h2 {
            font-size: 21px;
            margin-bottom: 18px;
            color: #354a3b;
        }

        .payment-info {
            margin-bottom: 10px;
            font-size: 14px;
            line-height: 1.5;
        }

        .payment-info strong {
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
            .payment-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 600px) {
            .payment-grid {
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

            <h1>Data Pembayaran</h1>

            <p>
                Melihat pembayaran yang masuk dari penghuni.
            </p>

        </div>


        @if($pembayaran->count() > 0)

            <div class="payment-grid">

                @foreach($pembayaran as $item)

                    <div class="payment-card">

                        <h2>
                            {{ $item->nama ?? 'Penghuni Lama' }}
                        </h2>

                        <div class="payment-info">
                            <strong>Kamar:</strong>
                            {{ $item->no_kamar ?? '-' }}
                        </div>

                        <div class="payment-info">
                            <strong>Tanggal Bayar:</strong>
                            {{ $item->tanggal_bayar ?? '-' }}
                        </div>

                        <div class="payment-info">
                            <strong>Metode:</strong>
                            {{ $item->metode_pembayaran ?? '-' }}
                        </div>

                        <div class="payment-info">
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
                Belum ada data pembayaran.
            </div>

        @endif

    </main>

</body>

</html>