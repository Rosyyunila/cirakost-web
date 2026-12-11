<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>CiraKost - Temukan Kos Impianmu</title>

    <link
        href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@500;600;700&display=swap"
        rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        :root {
            --sage: #526b58;
            --sage-dark: #354a3b;
            --sage-light: #e8eee6;
            --cream: #faf8f2;
            --white: #ffffff;
            --text: #29352c;
            --muted: #737a72;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            font-family: 'DM Sans', sans-serif;
            background: var(--cream);
            color: var(--text);
        }

        a {
            text-decoration: none;
            color: inherit;
        }

        /* NAVBAR */
        .navbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 20px 7%;
            background: var(--cream);
            border-bottom: 1px solid #e8e9e0;
            position: sticky;
            top: 0;
            z-index: 100;
        }

        .logo {
            font-family: 'Playfair Display', serif;
            font-size: 29px;
            font-weight: 700;
            color: var(--sage-dark);
        }

        .logo span {
            color: var(--sage);
        }

        .nav-links {
            display: flex;
            align-items: center;
            gap: 28px;
        }

        .nav-links a {
            font-size: 14px;
            font-weight: 600;
            transition: 0.3s;
        }

        .nav-links a:hover {
            color: var(--sage);
        }

        .nav-button {
            background: var(--sage-dark);
            color: white !important;
            padding: 11px 23px;
            border-radius: 30px;
        }

        .nav-button:hover {
            background: var(--sage);
        }

        /* HERO */
        .hero {
            padding: 75px 7%;
            min-height: 560px;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 55px;
            align-items: center;
        }

        .hero-label {
            display: inline-block;
            background: var(--sage-light);
            color: var(--sage-dark);
            padding: 9px 16px;
            border-radius: 30px;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 1.5px;
            margin-bottom: 22px;
        }

        .hero h1 {
            font-family: 'Playfair Display', serif;
            font-size: clamp(40px, 5vw, 62px);
            line-height: 1.15;
            color: var(--sage-dark);
            margin-bottom: 22px;
        }

        .hero h1 span {
            color: var(--sage);
            font-style: italic;
        }

        .hero p {
            max-width: 480px;
            font-size: 15px;
            line-height: 1.9;
            color: var(--muted);
            margin-bottom: 30px;
        }

        .primary-button {
            display: inline-block;
            padding: 15px 26px;
            background: var(--sage-dark);
            color: white;
            border-radius: 30px;
            font-size: 14px;
            font-weight: 600;
            transition: 0.3s;
        }

        .primary-button:hover {
            background: var(--sage);
            transform: translateY(-2px);
        }

        .hero-image {
            height: 410px;
            position: relative;
        }

        .hero-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            border-radius: 180px 180px 20px 20px;
            box-shadow: 0 20px 45px rgba(53, 74, 59, 0.13);
        }

        .hero-note {
            position: absolute;
            bottom: 25px;
            left: -25px;
            background: white;
            padding: 17px 22px;
            border-radius: 14px;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.08);
        }

        .hero-note strong {
            display: block;
            font-size: 15px;
            color: var(--sage-dark);
            margin-bottom: 4px;
        }

        .hero-note small {
            color: var(--muted);
            font-size: 12px;
        }

        /* KEUNGGULAN */
        .benefits {
            padding: 35px 7%;
            background: var(--sage-light);
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 25px;
        }

        .benefit {
            text-align: center;
            padding: 15px;
        }

        .benefit-icon {
            font-size: 28px;
            margin-bottom: 12px;
        }

        .benefit h3 {
            font-size: 15px;
            color: var(--sage-dark);
            margin-bottom: 8px;
        }

        .benefit p {
            color: var(--muted);
            font-size: 13px;
            line-height: 1.8;
        }

        /* PILIHAN KOS */
        .section {
            padding: 85px 7%;
        }

        .section-heading {
            text-align: center;
            max-width: 650px;
            margin: 0 auto 45px;
        }

        .section-heading>span {
            color: var(--sage);
            font-size: 12px;
            font-weight: 700;
            letter-spacing: 2px;
            text-transform: uppercase;
        }

        .section-heading h2 {
            font-family: 'Playfair Display', serif;
            font-size: clamp(30px, 4vw, 43px);
            color: var(--sage-dark);
            margin: 13px 0;
        }

        .section-heading p {
            color: var(--muted);
            font-size: 14px;
            line-height: 1.8;
        }

        .room-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 27px;
        }

        .room-card {
            background: white;
            border: 1px solid #ecece4;
            border-radius: 18px;
            overflow: hidden;
            transition: 0.3s;
        }

        .room-card:hover {
            transform: translateY(-7px);
            box-shadow: 0 15px 35px rgba(53, 74, 59, 0.11);
        }

        .room-image {
            width: 100%;
            height: 235px;
            overflow: hidden;
            background: var(--sage-light);
        }

        .room-image img {
            display: block;
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.5s;
        }

        .room-card:hover .room-image img {
            transform: scale(1.05);
        }

        .room-content {
            padding: 25px;
        }

        .room-tag {
            display: inline-block;
            background: var(--sage-light);
            color: var(--sage-dark);
            padding: 7px 12px;
            border-radius: 30px;
            font-size: 11px;
            font-weight: 700;
            margin-bottom: 14px;
        }

        .room-content h3 {
            font-family: 'Playfair Display', serif;
            font-size: 24px;
            color: var(--sage-dark);
            margin-bottom: 11px;
        }

        .room-content p {
            min-height: 70px;
            font-size: 13px;
            line-height: 1.8;
            color: var(--muted);
            margin-bottom: 18px;
        }

        .room-price {
            color: var(--sage-dark);
            font-size: 20px;
            font-weight: 700;
            margin-bottom: 20px;
        }

        .room-price span {
            color: var(--muted);
            font-size: 12px;
            font-weight: 400;
        }

        .room-link {
            display: block;
            text-align: center;
            padding: 13px;
            border: 1px solid var(--sage);
            border-radius: 30px;
            color: var(--sage-dark);
            font-size: 13px;
            font-weight: 700;
            transition: 0.3s;
        }

        .room-link:hover {
            color: white;
            background: var(--sage-dark);
            border-color: var(--sage-dark);
        }

        /* TENTANG */
        .about {
            padding: 75px 7%;
            background: var(--sage-light);
            text-align: center;
        }

        .about h2 {
            font-family: 'Playfair Display', serif;
            font-size: 36px;
            color: var(--sage-dark);
            margin-bottom: 18px;
        }

        .about p {
            max-width: 700px;
            margin: 0 auto;
            color: var(--muted);
            font-size: 14px;
            line-height: 1.9;
        }

        /* FOOTER */
        footer {
            background: var(--sage-dark);
            color: white;
            padding: 30px 7%;
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 18px;
        }

        .footer-logo {
            font-family: 'Playfair Display', serif;
            font-size: 25px;
            font-weight: 700;
        }

        footer p {
            font-size: 12px;
            color: #e1e7df;
        }

        /* RESPONSIVE */
        @media (max-width: 900px) {
            .hero {
                grid-template-columns: 1fr;
                gap: 40px;
            }

            .hero-image {
                max-width: 600px;
                width: 100%;
                margin: 0 auto;
            }

            .room-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (max-width: 600px) {
            .navbar {
                padding: 17px 5%;
                gap: 14px;
                align-items: flex-start;
            }

            .logo {
                font-size: 23px;
            }

            .nav-links {
                gap: 12px;
                flex-wrap: wrap;
                justify-content: flex-end;
            }

            .nav-links a {
                font-size: 11px;
            }

            .nav-button {
                padding: 9px 13px;
            }

            .hero {
                padding: 48px 6%;
            }

            .hero-image {
                height: 300px;
            }

            .hero-note {
                left: -5px;
            }

            .benefits {
                grid-template-columns: 1fr;
                gap: 5px;
            }

            .section {
                padding: 60px 6%;
            }

            .room-grid {
                grid-template-columns: 1fr;
            }

            .room-image {
                height: 245px;
            }

            footer {
                justify-content: center;
                text-align: center;
            }
        }
    </style>
</head>

<body>

    {{-- NAVBAR --}}
    <nav class="navbar">
        <a href="{{ url('/') }}" class="logo">
            Cira<span>Kost.</span>
        </a>

        <div class="nav-links">
            <a href="{{ url('/') }}">Beranda</a>
            <a href="#pilihan-kos">Pilihan Kos</a>
            <a href="{{ url('/tentang-kami') }}">Tentang Kami</a>
            <a href="{{ url('/login') }}" class="nav-button">Masuk</a>
        </div>
    </nav>

    {{-- HERO --}}
    <section class="hero">

        <div class="hero-text">

            <span class="hero-label">
                SELAMAT DATANG DI CIRAKOST
            </span>

            <h1>
                Temukan Kos yang
                <span>Nyaman</span>
                untukmu.
            </h1>

            <p>
                Temukan tempat tinggal yang sesuai dengan kebutuhanmu.
                Jelajahi pilihan kos, lihat harga, dan pilih hunian yang
                cocok untuk perjalanan kuliah maupun pekerjaanmu.
            </p>

            <a href="#pilihan-kos" class="primary-button">
                Jelajahi Pilihan Kos &rarr;
            </a>

        </div>

        <div class="hero-image">

            <img src="https://kostpagarungu.com/_next/image?q=75&url=%2Fkamar-sedang.webp&w=3840"
                alt="Foto kamar kos sedang">

            <div class="hero-note">
                <strong>Hunian Nyaman</strong>
                <small>Temukan pilihan kos favoritmu</small>
            </div>

        </div>

    </section>

    {{-- KEUNGGULAN --}}
    <section class="benefits">

        <div class="benefit">
            <div class="benefit-icon">🏡</div>
            <h3>Pilihan Beragam</h3>
            <p>
                Pilih kategori kos sesuai kebutuhan dan anggaranmu.
            </p>
        </div>

        <div class="benefit">
            <div class="benefit-icon">💰</div>
            <h3>Harga Transparan</h3>
            <p>
                Lihat harga sewa sebelum menentukan pilihan.
            </p>
        </div>

        <div class="benefit">
            <div class="benefit-icon">🔑</div>
            <h3>Mudah Dijelajahi</h3>
            <p>
                Lihat pilihan kamar terlebih dahulu sebelum mengajukan sewa.
            </p>
        </div>

    </section>

    {{-- PILIHAN KATEGORI KOS --}}
    <section class="section" id="pilihan-kos">

        <div class="section-heading">

            <span>Pilihan Hunian</span>

            <h2>Temukan Kos Pilihanmu</h2>

            <p>
                Tersedia tiga kategori kos dengan pilihan harga berbeda.
                Klik Lihat Kos untuk membuka kategori yang kamu inginkan.
            </p>

        </div>

        <div class="room-grid">

            {{-- KOS EKONOMIS --}}
            <article class="room-card">

                <div class="room-image">

                    <img src="https://kostpagarungu.com/_next/image?q=75&url=%2Fkamar-kecil.webp&w=3840"
                        alt="Kamar kos ekonomis" loading="lazy">

                </div>

                <div class="room-content">

                    <span class="room-tag">
                        HEMAT & NYAMAN
                    </span>

                    <h3>
                        Kos Ekonomis
                    </h3>

                    <p>
                        Kamar sederhana dan nyaman dengan tempat tidur,
                        meja belajar, rak penyimpanan, lampu, dan jendela.
                    </p>

                    <div class="room-price">
                        Rp3.000.000
                        <span>/ tahun</span>
                    </div>

                    <a href="{{ route('kamar.kategori', 'ekonomis') }}" class="room-link">
                        Lihat Kos &rarr;
                    </a>

                </div>

            </article>

            {{-- KOS SUPERIOR --}}
            <article class="room-card">

                <div class="room-image">

                    <img src="https://kostpagarungu.com/_next/image?q=75&url=%2Fkamar-sedang.webp&w=3840"
                        alt="Kamar kos superior" loading="lazy">

                </div>

                <div class="room-content">

                    <span class="room-tag">
                        LEBIH NYAMAN
                    </span>

                    <h3>
                        Kos Superior
                    </h3>

                    <p>
                        Kamar lebih luas dengan area belajar yang lebih nyaman,
                        tempat tidur, meja dan kursi, rak penyimpanan,
                        pencahayaan yang baik, serta jendela yang memberikan
                        suasana lebih terang.
                    </p>

                    <div class="room-price">
                        Rp5.000.000
                        <span>/ tahun</span>
                    </div>

                    <a href="{{ route('kamar.kategori', 'superior') }}" class="room-link">
                        Lihat Kos &rarr;
                    </a>

                </div>

            </article>

            {{-- KOS EKSKLUSIF --}}
            <article class="room-card">

                <div class="room-image">

                    <img src="https://kostpagarungu.com/_next/image?q=75&url=%2Fkamar-besar.webp&w=3840"
                        alt="Kamar kos eksklusif" loading="lazy">

                </div>

                <div class="room-content">

                    <span class="room-tag">
                        PREMIUM
                    </span>

                    <h3>
                        Kos Eksklusif
                    </h3>

                    <p>
                        Kamar luas dengan desain modern, tempat tidur,
                        meja belajar, kursi, rak penyimpanan, AC,
                        dan jendela besar.
                    </p>

                    <div class="room-price">
                        Rp7.000.000
                        <span>/ tahun</span>
                    </div>

                    <a href="{{ route('kamar.kategori', 'eksklusif') }}" class="room-link">
                        Lihat Kos &rarr;
                    </a>

                </div>

            </article>

        </div>

    </section>

    {{-- TENTANG CIRAKOST --}}
    <section class="about">

        <h2>
            Hunian Nyaman Dimulai di Sini
        </h2>

        <p>
            CiraKost membantu kamu menjelajahi pilihan hunian dengan
            mudah. Lihat kategori kamar dan harga yang tersedia,
            lalu masuk atau daftar apabila ingin melanjutkan proses
            penyewaan.
        </p>

    </section>

    {{-- FOOTER --}}
    <footer>

        <div class="footer-logo">
            CiraKost.
        </div>

        <p>
            &copy; {{ date('Y') }} CiraKost. Hak cipta dilindungi.
        </p>

        <p>
            Temukan hunian nyamanmu.
        </p>

    </footer>

</body>

</html>