<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Pemilik - CiraKost</title>

    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: Arial, sans-serif;
        }

        body {
            background: #7d7f89;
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

        .logout {
            background: #dc3545;
            color: white;
            border: none;
            padding: 9px 16px;
            border-radius: 6px;
            cursor: pointer;
        }

        .container {
            padding: 35px 40px;
        }

        .welcome {
            margin-bottom: 30px;
        }

        .welcome h1 {
            margin-bottom: 8px;
        }

        .cards {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 20px;
        }

        .card {
            background: white;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
            text-decoration: none;
            color: #333;
            display: block;
            cursor: pointer;
            transition: 0.2s;
        }

        .card:hover {
            transform: translateY(-3px);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.15);
        }

        .card h3 {
            margin-bottom: 10px;
        }

        .card p {
            color: #777;
        }

        .menu {
            margin-top: 30px;
            background: white;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
        }

        .menu h2 {
            margin-bottom: 20px;
        }

        .menu-item {
            padding: 15px;
            border-bottom: 1px solid #eee;
            text-decoration: none;
            color: #333;
            display: block;
            cursor: pointer;
            transition: 0.2s;
        }

        .menu-item:hover {
            background: #f5f5f5;
        }

        .menu-item:last-child {
            border-bottom: none;
        }

        @media (max-width: 900px) {
            .cards {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 600px) {
            .cards {
                grid-template-columns: 1fr;
            }

            .container {
                padding: 25px 20px;
            }

            .navbar {
                padding: 18px 20px;
            }
        }
    </style>
</head>

<body>

    {{-- NAVBAR --}}
    <div class="navbar">

        <div class="logo">
            CiraKost - Pemilik
        </div>

        <div>

            Halo, {{ Auth::user()->name }}

            <form action="{{ route('logout') }}" method="POST" style="display:inline;">

                @csrf

                <button class="logout" type="submit">
                    Logout
                </button>

            </form>

        </div>

    </div>


    {{-- KONTEN --}}
    <div class="container">

        <div class="welcome">

            <h1>Dashboard Pemilik</h1>

            <p>
                Kelola dan pantau rumah kos Anda.
            </p>

        </div>


        {{-- ==================== --}}
        {{-- CARD MENU --}}
        {{-- ==================== --}}

        <div class="cards">

            {{-- KAMAR --}}
            <a href="{{ route('pemilik.kamar') }}" class="card">

                <h3>🏠 Kamar</h3>

                <p>
                    Melihat kamar yang tersedia dan terisi.
                </p>

            </a>


            {{-- PENGHUNI --}}
            <a href="{{ route('pemilik.penghuni') }}" class="card">

                <h3>👥 Penghuni</h3>

                <p>
                    Melihat data penghuni kos.
                </p>

            </a>


            {{-- TAGIHAN --}}
            <a href="{{ route('pemilik.tagihan') }}" class="card">

                <h3>💰 Tagihan</h3>

                <p>
                    Melihat tagihan penghuni.
                </p>

            </a>


            {{-- PEMBAYARAN --}}
            <a href="{{ route('pemilik.pembayaran') }}" class="card">

                <h3>💳 Pembayaran</h3>

                <p>
                    Melihat pembayaran yang masuk.
                </p>

            </a>

        </div>


        {{-- ==================== --}}
        {{-- MENU PEMILIK --}}
        {{-- ==================== --}}

        <div class="menu">

            <h2>Menu Pemilik</h2>


            {{-- DATA KAMAR --}}
            <a href="{{ route('pemilik.kamar') }}" class="menu-item">

                🏠 Data Kamar

            </a>


            {{-- DATA PENGHUNI --}}
            <a href="{{ route('pemilik.penghuni') }}" class="menu-item">

                👥 Data Penghuni

            </a>


            {{-- TAGIHAN --}}
            <a href="{{ route('pemilik.tagihan') }}" class="menu-item">

                💰 Tagihan

            </a>


            {{-- PEMBAYARAN --}}
            <a href="{{ route('pemilik.pembayaran') }}" class="menu-item">

                💳 Pembayaran

            </a>


            {{-- RIWAYAT PEMBAYARAN --}}
            <a href="{{ route('pemilik.riwayat') }}" class="menu-item">

                📋 Riwayat Pembayaran

            </a>


            {{-- LAPORAN --}}
            <a href="{{ route('pemilik.laporan') }}" class="menu-item">

                📊 Laporan

            </a>

        </div>

    </div>

</body>

</html>