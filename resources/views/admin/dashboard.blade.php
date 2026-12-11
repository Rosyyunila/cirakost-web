<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - CiraKost</title>

    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: Arial, sans-serif;
        }

        body {
            background: #7d91e0;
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
            color: #243b64;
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
            display: block;
            background: white;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
            text-decoration: none;
            color: #333;
            transition: 0.2s;
        }

        .card:hover {
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
            transform: translateY(-3px);
        }

        .card h3 {
            margin-bottom: 10px;
        }

        .card p {
            color: #3b3636;
            line-height: 1.5;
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
            border-bottom: 1px solid #f08e8e;
        }

        .menu-item:last-child {
            border-bottom: none;
        }

        .menu-item a {
            text-decoration: none;
            color: #333;
            display: block;
        }

        .menu-item a:hover {
            color: #007bff;
        }

        @media (max-width: 900px) {
            .cards {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 600px) {
            .navbar {
                padding: 18px;
                gap: 15px;
                flex-wrap: wrap;
            }

            .container {
                padding: 25px 18px;
            }

            .cards {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>

<body>

    <div class="navbar">

        <div class="logo">
            CiraKost - Admin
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

    <div class="container">

        <div class="welcome">
            <h1>Dashboard Admin</h1>
            <p>Kelola seluruh data dan aktivitas CiraKost.</p>
        </div>

        <div class="cards">

            <!-- Penghuni -->
            <a href="{{ route('admin.penghuni') }}" class="card">
                <h3>👥 Penghuni</h3>
                <p>Kelola data penghuni.</p>
            </a>

            <!-- Kamar -->
            <a href="{{ route('admin.kamar') }}" class="card">
                <h3>🏠 Kamar</h3>
                <p>Kelola data dan status kamar.</p>
            </a>

            <!-- Tagihan -->
            <a href="{{ route('admin.tagihan') }}" class="card">
                <h3>💰 Tagihan</h3>
                <p>Kelola tagihan penghuni.</p>
            </a>

            <!-- Pembayaran -->
            <a href="{{ route('admin.pembayaran.index') }}" class="card">
                <h3>💳 Pembayaran</h3>
                <p>Lihat data pembayaran penghuni.</p>
            </a>

        </div>

        <div class="menu">

            <h2>Menu Admin</h2>

            <!-- Data Penghuni -->
            <div class="menu-item">
                <a href="{{ route('admin.penghuni') }}">
                    👥 Data Penghuni
                </a>
            </div>

            <!-- Data Pemilik -->
            <div class="menu-item">
                <a href="{{ route('admin.pemilik') }}">
                    👤 Data Pemilik
                </a>
            </div>

            <!-- Data Kamar -->
            <div class="menu-item">
                <a href="{{ route('admin.kamar') }}">
                    🏠 Data Kamar
                </a>
            </div>

            <!-- Data Tagihan -->
            <div class="menu-item">
                <a href="{{ route('admin.tagihan') }}">
                    💰 Data Tagihan
                </a>
            </div>

            <!-- Verifikasi Pembayaran -->
            <div class="menu-item">
                <a href="{{ route('admin.pembayaran.index') }}">
                    💳 Verifikasi Pembayaran
                </a>
            </div>

            <!-- Laporan -->
            <div class="menu-item">
                <a href="{{ route('admin.laporan') }}">
                    📊 Laporan
                </a>
            </div>

        </div>

    </div>

</body>

</html>