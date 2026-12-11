<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Kos {{ $namaKategori }} | CiraKost</title>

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
            max-width: 650px;
        }

        main {
            padding: 35px 7% 65px;
        }

        .grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
            gap: 25px;
        }

        .card {
            background: #ffffff;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 5px 22px rgba(34, 54, 78, 0.08);
            transition: transform 0.2s, box-shadow 0.2s;
        }

        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 28px rgba(34, 54, 78, 0.13);
        }

        .room-image {
            width: 100%;
            height: 220px;
            background: #e7edf4;
            overflow: hidden;
        }

        .room-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }

        .card-content {
            padding: 22px;
        }

        .category {
            display: inline-block;
            background: #eaf2fb;
            color: #345b82;
            padding: 7px 12px;
            border-radius: 20px;
            font-size: 12px;
            margin-bottom: 12px;
        }

        .card h2 {
            font-size: 21px;
            margin-bottom: 12px;
        }

        .info {
            color: #718096;
            line-height: 1.8;
            font-size: 14px;
            margin-bottom: 18px;
        }

        .button {
            display: block;
            text-align: center;
            background: #345b82;
            color: white;
            text-decoration: none;
            padding: 12px 16px;
            border-radius: 9px;
            font-weight: bold;
            transition: background 0.2s;
        }

        .button:hover {
            background: #263f5b;
        }

        .empty {
            background: white;
            padding: 35px;
            text-align: center;
            border-radius: 14px;
            color: #718096;
            line-height: 1.8;
        }

        footer {
            background: #263f5b;
            color: #ffffff;
            text-align: center;
            padding: 24px 15px;
            font-size: 14px;
        }

        @media (max-width: 600px) {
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
        }
    </style>
</head>

<body>

    <header>
        <a href="/" class="logo">CiraKost</a>
        <a href="/" class="back-link">← Kembali ke Beranda</a>
    </header>

    <section class="hero">

        <p>CiraKost / Kategori Kamar</p>

        <h1>Kamar Kos {{ $namaKategori }}</h1>

        <div class="description">
            Temukan kamar kos yang nyaman dan sesuai dengan kebutuhanmu.
            Pilih kamar untuk melihat informasi selengkapnya.
        </div>

    </section>

    <main>

        @if ($kamar->isEmpty())

            <div class="empty">

                <h2>Belum Ada Kamar</h2>

                <p>
                    Maaf, kamar untuk kategori ini belum tersedia.
                    Silakan periksa kembali nanti.
                </p>

            </div>

        @else

            <div class="grid">

                @foreach ($kamar as $item)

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
                        | PRIORITAS FOTO
                        |--------------------------------------
                        | 1. Foto database kosong:
                        |    gunakan foto lama.
                        |
                        | 2. Foto database berupa nama file
                        |    yang ada di public/image/kamar:
                        |    gunakan public/image/kamar.
                        |
                        | 3. Foto database diawali "kamar/":
                        |    gunakan storage.
                        |
                        | 4. Foto database hanya nama file
                        |    dan tidak ada di public:
                        |    gunakan storage/kamar.
                        */

                        if (empty($item->foto)) {

                            $namaFoto = $fotoKamar[trim($item->no_kamar)] ?? 'foto4.jpg';

                            $urlFoto = asset('image/kamar/' . $namaFoto);

                        } elseif (file_exists(public_path('image/kamar/' . $item->foto))) {

                            $urlFoto = asset('image/kamar/' . $item->foto);

                        } elseif (str_starts_with($item->foto, 'kamar/')) {

                            $urlFoto = asset('storage/' . $item->foto);

                        } else {

                            $urlFoto = asset('storage/kamar/' . $item->foto);

                        }

                    @endphp

                    <article class="card">

                        <div class="room-image">

                            <img src="{{ $urlFoto }}" alt="Kamar {{ $item->no_kamar }}" loading="lazy">

                        </div>

                        <div class="card-content">

                            <span class="category">
                                {{ $item->tipe_kamar }}
                            </span>

                            <h2>
                                Kamar {{ $item->no_kamar }}
                            </h2>

                            <div class="info">

                                <p>
                                    <strong>Nomor Kamar:</strong>
                                    {{ $item->no_kamar }}
                                </p>

                                <p>
                                    <strong>Kategori:</strong>
                                    {{ $item->tipe_kamar }}
                                </p>

                                @if (isset($item->harga))

                                    <p>
                                        <strong>Harga:</strong>
                                        Rp {{ number_format($item->harga, 0, ',', '.') }}
                                    </p>

                                @endif

                            </div>

                            <a href="{{ route('kamar.detail', $item->id_kamar) }}" class="button">
                                Lihat Detail Kamar →
                            </a>

                        </div>

                    </article>

                @endforeach

            </div>

        @endif

    </main>

    <footer>

        <p>
            &copy; {{ date('Y') }} CiraKost.
            Temukan kos nyaman untukmu.
        </p>

    </footer>

</body>

</html>