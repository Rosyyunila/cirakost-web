<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar - CiraKost</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 30px 16px;
            font-family: Arial, sans-serif;
            background: #f3f5ed;
            color: #34483b;
        }

        .register-card {
            width: 100%;
            max-width: 480px;
            padding: 35px;
            background: white;
            border-radius: 20px;
            box-shadow: 0 10px 35px #263c3015;
        }

        h1 {
            margin: 0 0 8px;
            text-align: center;
            color: #385844;
        }

        .subtitle {
            margin-bottom: 28px;
            text-align: center;
            color: #7a857b;
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-size: 14px;
            font-weight: 600;
        }

        input {
            width: 100%;
            padding: 13px;
            margin-bottom: 18px;
            border: 1px solid #dce3d9;
            border-radius: 10px;
            outline: none;
            font-size: 14px;
            background: #fff;
        }

        input:focus {
            border-color: #66856b;
            box-shadow: 0 0 0 3px #66856b18;
        }

        input[type="file"] {
            background: #f8faf6;
            font-size: 13px;
        }

        .hint {
            display: block;
            margin-top: -10px;
            margin-bottom: 18px;
            color: #7a857b;
            font-size: 12px;
        }

        button {
            width: 100%;
            padding: 14px;
            border: none;
            border-radius: 10px;
            background: #496b51;
            color: white;
            font-weight: bold;
            font-size: 15px;
            cursor: pointer;
            transition: background 0.2s;
        }

        button:hover {
            background: #385844;
        }

        .footer {
            margin-top: 22px;
            text-align: center;
            font-size: 14px;
        }

        a {
            color: #496b51;
            text-decoration: none;
            font-weight: bold;
        }

        .back {
            display: block;
            margin-top: 20px;
            text-align: center;
            font-size: 14px;
        }

        .error-box {
            padding: 12px 15px;
            margin-bottom: 20px;
            border-radius: 10px;
            background: #fff0f0;
            color: #a12d2d;
            font-size: 13px;
        }

        .success-box {
            padding: 12px 15px;
            margin-bottom: 20px;
            border-radius: 10px;
            background: #edf8ee;
            color: #2e6738;
            font-size: 13px;
        }

        @media (max-width: 480px) {
            .register-card {
                padding: 25px 20px;
            }
        }
    </style>
</head>

<body>

    <div class="register-card">

        <h1>CiraKost</h1>

        <p class="subtitle">
            Buat akun penghuni baru kamu
        </p>

        @if ($errors->any())
            <div class="error-box">
                <strong>Pendaftaran belum berhasil:</strong>
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @if (session('success'))
            <div class="success-box">
                {{ session('success') }}
            </div>
        @endif

        <form action="{{ route('register.store') }}" method="POST" enctype="multipart/form-data">

            @csrf

            {{-- ID kamar yang dipilih dari halaman detail kamar --}}
            <input type="hidden" name="id_kamar" value="{{ $idKamar }}">

            <label for="nama">Nama Lengkap</label>
            <input type="text" id="nama" name="nama" value="{{ old('nama') }}" placeholder="Masukkan nama lengkap"
                maxlength="100" required>

            <label for="email">Email</label>
            <input type="email" id="email" name="email" value="{{ old('email') }}" placeholder="Masukkan email aktif"
                maxlength="100" required>

            <label for="no_hp">Nomor HP</label>
            <input type="tel" id="no_hp" name="no_hp" value="{{ old('no_hp') }}" placeholder="Contoh: 081234567890"
                maxlength="20" required>

            <label for="alamat">Alamat</label>
            <input type="text" id="alamat" name="alamat" value="{{ old('alamat') }}" placeholder="Masukkan alamat"
                required>

            <label for="instansi">Instansi</label>
            <input type="text" id="instansi" name="instansi" value="{{ old('instansi') }}"
                placeholder="Nama kampus atau tempat kerja" maxlength="100" required>

            <label for="password">Password</label>
            <input type="password" id="password" name="password" placeholder="Minimal 8 karakter" minlength="8"
                required>

            <label for="password_confirmation">Konfirmasi Password</label>
            <input type="password" id="password_confirmation" name="password_confirmation"
                placeholder="Masukkan ulang password" minlength="8" required>

            <label for="foto_ktp">Foto KTP</label>
            <input type="file" id="foto_ktp" name="foto_ktp" accept=".jpg,.jpeg,.png,image/jpeg,image/png" required>

            <span class="hint">
                Format JPG, JPEG, atau PNG. Maksimal 2 MB.
            </span>

            <button type="submit">
                Daftar Sekarang
            </button>

        </form>

        <p class="footer">
            Sudah punya akun?
            <a href="{{ url('/login') }}">Login</a>
        </p>

        <a class="back" href="{{ url('/') }}">
            ← Kembali ke Beranda
        </a>

    </div>

</body>

</html>