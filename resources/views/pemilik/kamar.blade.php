<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Data Kamar - Pemilik CiraKost</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #d8e5be;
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

        .room-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 25px;
        }

        .room-card {
            background: white;
            border-radius: 15px;
            padding: 25px;
            box-shadow: 0 5px 18px rgba(0, 0, 0, 0.08);
        }

        .room-content h2 {
            font-size: 22px;
            margin-bottom: 18px;
            color: #354a3b;
        }

        .room-info {
            margin-bottom: 10px;
            font-size: 14px;
        }

        .room-info strong {
            color: #354a3b;
        }

        .status {
            display: inline-block;
            padding: 7px 13px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
            margin-top: 10px;
        }

        .tersedia {
            background: #e4f1e5;
            color: #34703b;
        }

        .terisi {
            background: #f7e5e5;
            color: #a33b3b;
        }

        .kosong {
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
            .room-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 600px) {
            .room-grid {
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

            <h1>Data Kamar</h1>

            <p>
                Melihat informasi kamar yang tersedia dan terisi.
            </p>

        </div>


        @if($kamar->count() > 0)

            <div class="room-grid">

                @foreach($kamar as $item)

                    <div class="room-card">

                        <div class="room-content">

                            <h2>
                                Kamar {{ $item->no_kamar }}
                            </h2>

                            <div class="room-info">
                                <strong>Tipe:</strong>
                                {{ $item->tipe_kamar }}
                            </div>

                            <div class="room-info">
                                <strong>Lokasi:</strong>
                                {{ $item->nama_lokasi ?? '-' }}
                            </div>

                            <div class="room-info">
                                <strong>Harga:</strong>
                                Rp{{ number_format($item->harga, 0, ',', '.') }}
                            </div>

                            <div class="room-info">
                                <strong>Alamat:</strong>
                                {{ $item->alamat ?? '-' }}
                            </div>


                            {{-- STATUS --}}
                            @if(strtolower($item->status) == 'tersedia')

                                <span class="status tersedia">
                                    Tersedia
                                </span>

                            @elseif(strtolower($item->status) == 'terisi')

                                <span class="status terisi">
                                    Terisi
                                </span>

                            @else

                                <span class="status kosong">
                                    {{ ucfirst($item->status) }}
                                </span>

                            @endif

                        </div>

                    </div>

                @endforeach

            </div>

        @else

            <div class="empty">
                Belum ada data kamar.
            </div>

        @endif

    </main>

</body>

</html>