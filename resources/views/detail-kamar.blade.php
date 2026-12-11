<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Kamar {{ $kamar->no_kamar }} | CiraKost</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f8f9fc;
            color: #263248;
        }

        header {
            background: #ffffff;
            padding: 20px 7%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 12px rgba(0, 0, 0, 0.05);
        }

        .logo {
            color: #345b82;
            font-size: 25px;
            font-weight: bold;
            text-decoration: none;
        }

        .back-link {
            text-decoration: none;
            color: #345b82;
            font-weight: bold;
        }

        .hero {
            padding: 55px 7% 35px;
            background: linear-gradient(135deg, #eaf2fb, #ffffff);
        }

        .hero p {
            color: #718096;
            margin-bottom: 12px;
        }

        .hero h1 {
            font-size: 34px;
            margin-bottom: 14px;
            color: #263f5b;
        }

        .hero .description {
            line-height: 1.7;
            max-width: 700px;
            color: #718096;
        }

        main {
            padding: 40px 7% 70px;
        }

        .detail-container {
            max-width: 1100px;
            margin: auto;
            background: #ffffff;
            border-radius: 18px;
            overflow: hidden;
            box-shadow: 0 5px 22px rgba(34, 54, 78, 0.08);
        }

        .room-image {
            width: 100%;
            height: 430px;
            background: #e7edf4;
            overflow: hidden;
        }

        .room-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }

        .content {
            padding: 32px;
        }

        .category {
            display: inline-block;
            background: #eaf2fb;
            color: #345b82;
            padding: 8px 14px;
            border-radius: 20px;
            font-size: 13px;
            margin-bottom: 15px;
        }

        .content h2 {
            font-size: 30px;
            color: #263f5b;
            margin-bottom: 20px;
        }

        .info {
            line-height: 2;
            color: #718096;
            font-size: 15px;
        }

        .info p {
            margin-bottom: 4px;
        }

        .info strong {
            color: #263248;
        }

        .description-box {
            margin-top: 25px;
            padding: 20px;
            background: #f8f9fc;
            border-radius: 12px;
            line-height: 1.7;
            color: #718096;
        }

        .description-box h3 {
            color: #263f5b;
            margin-bottom: 8px;
            font-size: 18px;
        }

        .location-box {
            margin-top: 20px;
            padding: 20px;
            background: #f8f9fc;
            border-radius: 12px;
            line-height: 1.7;
        }

        .location-box h3 {
            color: #263f5b;
            margin-bottom: 8px;
            font-size: 18px;
        }

        .location-box p {
            color: #718096;
        }

        .button-container {
            margin-top: 30px;
            display: flex;
            gap: 12px;
        }

        .button {
            display: inline-block;
            text-align: center;
            background: #345b82;
            color: white;
            text-decoration: none;
            padding: 13px 20px;
            border-radius: 9px;
            font-weight: bold;
            transition: background 0.2s;
        }

        .button:hover {
            background: #263f5b;
        }

        .button-back {
            display: inline-block;
            text-align: center;
            background: #eaf2fb;
            color: #345b82;
            text-decoration: none;
            padding: 13px 20px;
            border-radius: 9px;
            font-weight: bold;
        }

        footer {
            background: #263f5b;
            color: #ffffff;
            text-align: center;
            padding: 24px 15px;
            font-size: 14px;
        }

        @media (max-width: 700px) {

            header {
                padding: 18px 5%;
            }

            .hero {
                padding: 40px 5% 25px;
            }

            .hero h1 {
                font-size: 27px;
            }

            main {
                padding: 25px 5% 45px;
            }

            .room-image {
                height: 280px;
            }

            .content {
                padding: 24px;
            }

            .content h2 {
                font-size: 25px;
            }

            .button-container {
                flex-direction: column;
            }

            .button,
            .button-back {
                width: 100%;
            }
        }
    </style>
</head>

<body>

    <header>

        <a href="/" class="logo">
            CiraKost
        </a>

        <a href="/" class="back-link">
            ← Kembali ke Beranda
        </a>

    </header>

    @php

        $fotoKamar = [

            // EKONOMIS
            'E001' => 'foto4.jpg',
            'E002' => 'foto16.jpg',
            'E003' => 'foto5.jpg',
            'E004' => 'foto7.jpg',
            'E005' => 'foto6.jpg',

            // EKONOMIS BARU
            'E008' => 'foto4.jpg',
            'E009' => 'foto7.jpg',

            // SUPERIOR
            'S001' => 'foto14.jpg',
            'S002' => 'foto2.jpg',
            'S003' => 'foto12.jpg',
            'S004' => 'foto8.jpg',
            'S005' => 'foto9.jpg',

            // SUPERIOR BARU
            'S006' => 'foto12.jpg',
            'S007' => 'foto2.jpg',

            // EKSKLUSIF
            'X001' => 'foto15.jpg',
            'X002' => 'foto1.png',
            'X003' => 'foto13.jpg',
            'X004' => 'foto3.jpg',

            // EKSKLUSIF BARU
            'X005' => 'foto15.jpg',
            'X006' => 'foto13.jpg',
        ];

        /*
        |--------------------------------------
        | MENENTUKAN URL FOTO
        |--------------------------------------
        |
        | 1. Jika foto kosong:
        |    gunakan foto lama.
        |
        | 2. Jika nama file ada di
        |    public/image/kamar:
        |    gunakan public/image/kamar.
        |
        | 3. Jika diawali "kamar/":
        |    gunakan storage.
        |
        | 4. Jika hanya nama file dan tidak
        |    ditemukan di public:
        |    gunakan storage/kamar.
        */

        if (empty($kamar->foto)) {

            $namaFoto = $fotoKamar[trim($kamar->no_kamar)] ?? 'foto4.jpg';

            $urlFoto = asset('image/kamar/' . $namaFoto);

        } elseif (file_exists(public_path('image/kamar/' . $kamar->foto))) {

            $urlFoto = asset('image/kamar/' . $kamar->foto);

        } elseif (str_starts_with($kamar->foto, 'kamar/')) {

            $urlFoto = asset('storage/' . $kamar->foto);

        } else {

            $urlFoto = asset('storage/kamar/' . $kamar->foto);

        }

    @endphp


    <section class="hero">

        <p>
            CiraKost / Detail Kamar
        </p>

        <h1>
            Kamar {{ $kamar->no_kamar }}
        </h1>

        <div class="description">
            Lihat informasi lengkap mengenai kamar yang tersedia
            di CiraKost.
        </div>

    </section>


    <main>

        <div class="detail-container">

            <div class="room-image">

                <img src="{{ $urlFoto }}" alt="Kamar {{ $kamar->no_kamar }}">

            </div>


            <div class="content">

                <span class="category">
                    {{ $kamar->tipe_kamar }}
                </span>

                <h2>
                    Kamar {{ $kamar->no_kamar }}
                </h2>


                <div class="info">

                    <p>
                        <strong>Nomor Kamar:</strong>
                        {{ $kamar->no_kamar }}
                    </p>

                    <p>
                        <strong>Kategori:</strong>
                        {{ $kamar->tipe_kamar }}
                    </p>

                    <p>
                        <strong>Harga:</strong>
                        Rp {{ number_format($kamar->harga, 0, ',', '.') }}
                    </p>

                    <p>
                        <strong>Status:</strong>
                        {{ ucfirst($kamar->status) }}
                    </p>

                </div>


                @if (!empty($kamar->deskripsi))

                    <div class="description-box">

                        <h3>
                            Deskripsi Kamar
                        </h3>

                        <p>
                            {{ $kamar->deskripsi }}
                        </p>

                    </div>

                @endif


                @if (!empty($kamar->nama_lokasi) || !empty($kamar->alamat))

                    <div class="location-box">

                        <h3>
                            Lokasi
                        </h3>

                        @if (!empty($kamar->nama_lokasi))

                            <p>
                                <strong>Nama Lokasi:</strong>
                                {{ $kamar->nama_lokasi }}
                            </p>

                        @endif

                        @if (!empty($kamar->alamat))

                            <p>
                                <strong>Alamat:</strong>
                                {{ $kamar->alamat }}
                            </p>

                        @endif

                        @if (!empty($kamar->keterangan))

                            <p>
                                <strong>Keterangan:</strong>
                                {{ $kamar->keterangan }}
                            </p>

                        @endif

                    </div>

                @endif


                <div class="button-container">

                    <a href="/" class="button-back">
                        ← Kembali
                    </a>

                    @if ($kamar->status === 'tersedia')

                        <a href="{{ route('register', ['id_kamar' => $kamar->id_kamar]) }}" class="button">
                            Daftar untuk Kamar Ini
                        </a>

                    @endif

                </div>

            </div>

        </div>

    </main>


    <footer>

        <p>
            &copy; {{ date('Y') }} CiraKost.
            Temukan kos nyaman untukmu.
        </p>

    </footer>

</body>

</html>