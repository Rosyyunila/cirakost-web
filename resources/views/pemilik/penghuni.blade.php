<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Data Penghuni - Pemilik CiraKost</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #7b7d74;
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

        .resident-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 25px;
        }

        .resident-card {
            background: white;
            border-radius: 15px;
            padding: 25px;
            box-shadow: 0 5px 18px rgba(0, 0, 0, 0.08);
        }

        .resident-card h2 {
            font-size: 21px;
            margin-bottom: 18px;
            color: #354a3b;
        }

        .resident-info {
            margin-bottom: 10px;
            font-size: 14px;
            line-height: 1.5;
        }

        .resident-info strong {
            color: #354a3b;
        }

        .room {
            display: inline-block;
            background: #e4f1e5;
            color: #34703b;
            padding: 7px 13px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
            margin-top: 8px;
        }

        .empty {
            background: white;
            padding: 40px;
            text-align: center;
            border-radius: 15px;
            color: #737a72;
        }

        @media (max-width: 900px) {
            .resident-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 600px) {
            .resident-grid {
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

            <h1>Data Penghuni</h1>

            <p>
                Melihat informasi penghuni yang sedang menempati kamar.
            </p>

        </div>


        @if($penghuni->count() > 0)

            <div class="resident-grid">

                @foreach($penghuni as $item)

                    <div class="resident-card">

                        <h2>
                            {{ $item->nama }}
                        </h2>

                        <div class="resident-info">
                            <strong>Kamar:</strong>
                            {{ $item->no_kamar ?? '-' }}
                        </div>

                        <div class="resident-info">
                            <strong>Tipe Kamar:</strong>
                            {{ $item->tipe_kamar ?? '-' }}
                        </div>

                        <div class="resident-info">
                            <strong>No. HP:</strong>
                            {{ $item->no_hp ?? '-' }}
                        </div>

                        <div class="resident-info">
                            <strong>Email:</strong>
                            {{ $item->email ?? '-' }}
                        </div>

                        <div class="resident-info">
                            <strong>Alamat:</strong>
                            {{ $item->alamat ?? '-' }}
                        </div>

                        <div class="resident-info">
                            <strong>Instansi:</strong>
                            {{ $item->instansi ?? '-' }}
                        </div>

                        <span class="room">
                            Kamar {{ $item->no_kamar ?? '-' }}
                        </span>

                    </div>

                @endforeach

            </div>

        @else

            <div class="empty">
                Belum ada data penghuni.
            </div>

        @endif

    </main>

</body>

</html>