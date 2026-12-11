<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Penghuni - CiraKost</title>

    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: Arial, sans-serif;
        }

        body {
            background: #636981;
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
            border: none;
            background: #dc3545;
            color: white;
            padding: 9px 16px;
            border-radius: 6px;
            cursor: pointer;
        }

        .container {
            padding: 35px 40px;
            max-width: 1100px;
            margin: auto;
        }

        .welcome {
            margin-bottom: 30px;
        }

        .welcome h1 {
            margin-bottom: 8px;
        }

        .profile {
            background: white;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
            margin-bottom: 25px;
        }

        .profile h2 {
            margin-bottom: 20px;
        }

        .data {
            display: grid;
            grid-template-columns: 150px 1fr;
            gap: 15px;
        }

        .label {
            font-weight: bold;
        }

        /* MENU */

        .menu {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 20px;
            margin-top: 25px;
        }

        .menu-card {
            background: white;
            padding: 25px 20px;
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
            cursor: pointer;
            transition: 0.2s;
            text-align: center;
        }

        .menu-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.12);
        }

        .menu-icon {
            font-size: 38px;
            margin-bottom: 12px;
        }

        .menu-card h3 {
            margin-bottom: 7px;
        }

        .menu-card p {
            color: #777;
            font-size: 14px;
        }

        /* DETAIL */

        .detail {
            display: none;
            background: white;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
            margin-top: 25px;
        }

        .detail.active {
            display: block;
        }

        .detail h2 {
            margin-bottom: 25px;
        }

        .kamar-data {
            display: grid;
            grid-template-columns: 180px 1fr;
            gap: 15px;
        }

        .kamar-label {
            font-weight: bold;
        }

        .status {
            display: inline-block;
            padding: 6px 12px;
            border-radius: 20px;
            background: #e8f5e9;
            color: #2e7d32;
            font-weight: bold;
        }

        /* TABEL */

        .tagihan-table {
            width: 100%;
            border-collapse: collapse;
        }

        .tagihan-table th,
        .tagihan-table td {
            padding: 14px;
            border-bottom: 1px solid #7bd6b6;
            text-align: left;
        }

        .tagihan-table th {
            background: #3ed87c;
        }

        /* STATUS TAGIHAN */

        .status-tagihan {
            display: inline-block;
            padding: 6px 12px;
            border-radius: 20px;
            background: #f8d7da;
            color: #842029;
            font-weight: bold;
        }

        /* TOMBOL BAYAR */

        .bayar-button {
            display: inline-block;
            background-color: #198754 !important;
            color: white !important;
            padding: 7px 12px;
            border-radius: 5px;
            text-decoration: none !important;
            font-weight: bold;
            border: none;
            cursor: pointer;
        }

        .bayar-button:hover {
            background-color: #157347 !important;
            color: white !important;
        }

        /* SUDAH BAYAR */

        .sudah-bayar {
            color: #198754;
            font-weight: bold;
        }

        /* STATUS BERHASIL */

        .status-berhasil {
            display: inline-block;
            padding: 6px 12px;
            border-radius: 20px;
            background: #53c85d;
            color: #2e7d32;
            font-weight: bold;
        }

        .back-button {
            margin-top: 20px;
            border: none;
            background: #6c757d;
            color: white;
            padding: 9px 16px;
            border-radius: 6px;
            cursor: pointer;
        }

        @media (max-width: 800px) {
            .menu {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 600px) {
            .container {
                padding: 25px 20px;
            }

            .navbar {
                padding: 18px 20px;
            }

            .menu {
                grid-template-columns: 1fr;
            }

            .data,
            .kamar-data {
                grid-template-columns: 1fr;
                gap: 5px;
            }

            .tagihan-table {
                font-size: 13px;
            }
        }
    </style>
</head>

<body>

    <!-- NAVBAR -->

    <div class="navbar">

        <div class="logo">
            CiraKost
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

        <!-- SELAMAT DATANG -->

        <div class="welcome">

            <h1>Dashboard Penghuni</h1>

            <p>
                Selamat datang di sistem CiraKost.
            </p>

        </div>


        <!-- DATA DIRI -->

        <div class="profile">

            <h2>👤 Data Diri</h2>

            @if($penghuni)

                <div class="data">

                    <div class="label">Nama</div>
                    <div>{{ $penghuni->nama }}</div>

                    <div class="label">Email</div>
                    <div>{{ $penghuni->email }}</div>

                    <div class="label">No. HP</div>
                    <div>{{ $penghuni->no_hp }}</div>

                    <div class="label">Alamat</div>
                    <div>{{ $penghuni->alamat }}</div>

                    <div class="label">Instansi</div>
                    <div>{{ $penghuni->instansi }}</div>

                </div>

            @else

                <p>
                    Data penghuni tidak ditemukan.
                </p>

            @endif

        </div>


        <!-- MENU -->

        <div class="menu">

            <!-- KAMAR -->

            <div class="menu-card" onclick="showDetail('kamar')">

                <div class="menu-icon">
                    🏠
                </div>

                <h3>
                    Kamar Saya
                </h3>

                <p>
                    Lihat informasi kamar
                </p>

            </div>


            <!-- TAGIHAN -->

            <div class="menu-card" onclick="showDetail('tagihan')">

                <div class="menu-icon">
                    💰
                </div>

                <h3>
                    Tagihan
                </h3>

                <p>
                    Lihat tagihan kos
                </p>

            </div>


            <!-- PEMBAYARAN -->

            <div class="menu-card" onclick="showDetail('pembayaran')">

                <div class="menu-icon">
                    💳
                </div>

                <h3>
                    Pembayaran
                </h3>

                <p>
                    Lihat pembayaran
                </p>

            </div>


            <!-- RIWAYAT -->

            <div class="menu-card" onclick="showDetail('riwayat')">

                <div class="menu-icon">
                    📋
                </div>

                <h3>
                    Riwayat
                </h3>

                <p>
                    Lihat riwayat pembayaran
                </p>

            </div>

        </div>


        <!-- DETAIL KAMAR -->

        <div id="kamar" class="detail">

            <h2>
                🏠 Kamar Saya
            </h2>

            @if($penghuni && $penghuni->id_kamar)

                <div class="kamar-data">

                    <div class="kamar-label">
                        Nomor Kamar
                    </div>

                    <div>
                        {{ $penghuni->no_kamar }}
                    </div>


                    <div class="kamar-label">
                        Tipe Kamar
                    </div>

                    <div>
                        {{ $penghuni->tipe_kamar }}
                    </div>


                    <div class="kamar-label">
                        Lokasi
                    </div>

                    <div>
                        {{ $penghuni->nama_lokasi }}
                    </div>


                    <div class="kamar-label">
                        Alamat
                    </div>

                    <div>
                        {{ $penghuni->alamat_lokasi }}
                    </div>


                    <div class="kamar-label">
                        Harga
                    </div>

                    <div>
                        Rp {{ number_format($penghuni->harga, 0, ',', '.') }} / tahun
                    </div>


                    <div class="kamar-label">
                        Status
                    </div>

                    <div>

                        <span class="status">
                            {{ ucfirst($penghuni->status_kamar) }}
                        </span>

                    </div>


                    <div class="kamar-label">
                        Deskripsi
                    </div>

                    <div>
                        {{ $penghuni->deskripsi }}
                    </div>

                </div>

            @else

                <p>
                    Belum ada kamar yang ditempati.
                </p>

            @endif


            <button class="back-button" onclick="hideDetail('kamar')">
                Kembali
            </button>

        </div>


        <!-- DETAIL TAGIHAN -->

        <div id="tagihan" class="detail">

            <h2>
                💰 Tagihan
            </h2>

            @if($tagihan && $tagihan->count() > 0)

                <table class="tagihan-table">

                    <thead>

                        <tr>

                            <th>
                                Periode
                            </th>

                            <th>
                                Jumlah Tagihan
                            </th>

                            <th>
                                Jatuh Tempo
                            </th>

                            <th>
                                Status
                            </th>

                            <th>
                                Aksi
                            </th>

                        </tr>

                    </thead>


                    <tbody>

                        @foreach($tagihan as $item)

                            @php
                                $statusTagihan = strtolower(trim((string) $item->status));
                            @endphp

                            <tr>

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

                                    @if($statusTagihan === 'belum bayar')

                                        <span class="status-tagihan">
                                            Belum Dibayar
                                        </span>

                                    @else

                                        <span class="status-berhasil">
                                            Sudah Dibayar
                                        </span>

                                    @endif

                                </td>

                                <td>

                                    @if($statusTagihan === 'belum bayar')

                                        <a href="{{ route('pembayaran.create', $item->id_tagihan) }}" class="bayar-button">
                                            Bayar
                                        </a>

                                    @else

                                        <span class="sudah-bayar">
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
                    Belum ada tagihan.
                </p>

            @endif


            <button class="back-button" onclick="hideDetail('tagihan')">
                Kembali
            </button>

        </div>


        <!-- PEMBAYARAN -->

        <div id="pembayaran" class="detail">

            <h2>
                💳 Pembayaran
            </h2>

            <p>
                Untuk melakukan pembayaran, pilih tagihan yang ingin dibayar pada menu Tagihan.
            </p>

            <button class="back-button" onclick="hideDetail('pembayaran')">
                Kembali
            </button>

        </div>


        <!-- RIWAYAT -->

        <div id="riwayat" class="detail">

            <h2>
                📋 Riwayat Pembayaran
            </h2>

            @if($riwayat && $riwayat->count() > 0)

                <table class="tagihan-table">

                    <thead>

                        <tr>

                            <th>
                                Periode
                            </th>

                            <th>
                                Jumlah
                            </th>

                            <th>
                                Tanggal Bayar
                            </th>

                            <th>
                                Metode
                            </th>

                            <th>
                                Status
                            </th>

                        </tr>

                    </thead>


                    <tbody>

                        @foreach($riwayat as $item)

                            <tr>

                                <td>
                                    {{ $item->periode ?? '-' }}
                                </td>

                                <td>
                                    Rp {{ number_format($item->jumlah_bayar, 0, ',', '.') }}
                                </td>

                                <td>
                                    {{ date('d-m-Y', strtotime($item->tanggal_bayar)) }}
                                </td>

                                <td>
                                    {{ $item->metode_pembayaran }}
                                </td>

                                <td>

                                    <span class="status-berhasil">
                                        {{ $item->status }}
                                    </span>

                                </td>

                            </tr>

                        @endforeach

                    </tbody>

                </table>

            @else

                <p>
                    Belum ada riwayat pembayaran.
                </p>

            @endif


            <button class="back-button" onclick="hideDetail('riwayat')">
                Kembali
            </button>

        </div>

    </div>


    <!-- JAVASCRIPT -->

    <script>

        function showDetail(id) {

            document.querySelectorAll('.detail').forEach(function (detail) {

                detail.classList.remove('active');

            });

            document.getElementById(id).classList.add('active');

            document.getElementById(id).scrollIntoView({
                behavior: 'smooth'
            });

        }


        function hideDetail(id) {

            document.getElementById(id).classList.remove('active');

            window.scrollTo({
                top: 0,
                behavior: 'smooth'
            });

        }

    </script>

</body>

</html>