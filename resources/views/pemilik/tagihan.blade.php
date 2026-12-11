<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Tagihan - Pemilik CiraKost</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #e7f1d4;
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

        .tagihan-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 25px;
        }

        .tagihan-card {
            background: white;
            border-radius: 15px;
            padding: 25px;
            box-shadow: 0 5px 18px rgba(0, 0, 0, 0.08);
        }

        .tagihan-card h2 {
            font-size: 21px;
            margin-bottom: 18px;
            color: #354a3b;
        }

        .tagihan-info {
            margin-bottom: 10px;
            font-size: 14px;
            line-height: 1.5;
        }

        .tagihan-info strong {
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

        /* BELUM BAYAR = OREN */
        .belum {
            background: #fff1d6;
            color: #a56a00;
        }

        /* SUDAH DIBAYAR = HIJAU */
        .sudah {
            background: #e4f1e5;
            color: #34703b;
        }

        /* STATUS LAIN */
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
            .tagihan-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 600px) {
            .tagihan-grid {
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

            <h1>Data Tagihan</h1>

            <p>
                Melihat tagihan penghuni kos.
            </p>

        </div>


        @if($tagihan->count() > 0)

            <div class="tagihan-grid">

                @foreach($tagihan as $item)

                    <div class="tagihan-card">

                        {{-- NAMA PENGHUNI --}}
                        <h2>
                            {{ $item->nama ?? 'Penghuni Lama' }}
                        </h2>


                        {{-- KAMAR --}}
                        <div class="tagihan-info">

                            <strong>Kamar:</strong>

                            {{ $item->no_kamar ?? '-' }}

                        </div>


                        {{-- TIPE KAMAR --}}
                        <div class="tagihan-info">

                            <strong>Tipe Kamar:</strong>

                            {{ $item->tipe_kamar ?? '-' }}

                        </div>


                        {{-- PERIODE --}}
                        <div class="tagihan-info">

                            <strong>Periode:</strong>

                            {{ $item->periode ?? '-' }}

                        </div>


                        {{-- JATUH TEMPO --}}
                        <div class="tagihan-info">

                            <strong>Jatuh Tempo:</strong>

                            {{ $item->tanggal_jatuh_tempo ?? '-' }}

                        </div>


                        {{-- JUMLAH --}}
                        <div class="jumlah">

                            Rp{{ number_format($item->jumlah_tagihan, 0, ',', '.') }}

                        </div>


                        {{-- STATUS --}}
                        @php
                            $status = strtolower(trim($item->status));
                        @endphp


                        @if(
                            $status == 'belum bayar' ||
                            $status == 'belum dibayar'
                        )

                            <span class="status belum">

                                Belum Bayar

                            </span>


                        @elseif(
                            $status == 'sudah bayar' ||
                            $status == 'sudah dibayar'
                        )

                            <span class="status sudah">

                                Sudah Dibayar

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

                Belum ada data tagihan.

            </div>

        @endif

    </main>

</body>

</html>
