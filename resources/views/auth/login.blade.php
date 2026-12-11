<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - CiraKost</title>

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
            padding: 20px;
            font-family: Arial, sans-serif;
            background: #f3f5ed;
            color: #34483b;
        }

        .login-card {
            width: 90%;
            max-width: 420px;
            padding: 35px;
            background: white;
            border-radius: 20px;
            box-shadow: 0 10px 35px #263c3015;
        }

        h1 {
            text-align: center;
            margin-bottom: 8px;
            color: #385844;
        }

        .subtitle {
            text-align: center;
            color: #7a857b;
            margin-bottom: 28px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-size: 14px;
        }

        input {
            width: 100%;
            padding: 13px;
            margin-bottom: 18px;
            border: 1px solid #dce3d9;
            border-radius: 10px;
            outline: none;
        }

        input:focus {
            border-color: #66856b;
        }

        button {
            width: 100%;
            padding: 14px;
            border: none;
            border-radius: 10px;
            background: #496b51;
            color: white;
            font-weight: bold;
            cursor: pointer;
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
            text-align: center;
            margin-top: 20px;
        }

        .error-box {
            margin-bottom: 18px;
            padding: 12px;
            background: #fff0f0;
            color: #a12d2d;
            border-radius: 10px;
            font-size: 13px;
        }

        .success-box {
            margin-bottom: 18px;
            padding: 12px;
            background: #edf8ee;
            color: #2e6738;
            border-radius: 10px;
            font-size: 13px;
        }
    </style>
</head>

<body>
    <div class="login-card">
        <h1>CiraKost</h1>
        <p class="subtitle">Selamat datang kembali!</p>

        @if ($errors->any())
            <div class="error-box">
                @foreach ($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        @if (session('success'))
            <div class="success-box">
                {{ session('success') }}
            </div>
        @endif

        <form action="{{ route('login.process') }}" method="POST">
            @csrf

            <label for="email">Email</label>
            <input type="email" id="email" name="email" value="{{ old('email') }}" placeholder="Masukkan email kamu"
                required autocomplete="email">

            <label for="password">Password</label>
            <input type="password" id="password" name="password" placeholder="Masukkan password" required
                autocomplete="current-password">

            <button type="submit">Login</button>
        </form>

        <p class="footer">
            Belum punya akun?
            <a href="{{ url('/register') }}">Daftar sekarang</a>
        </p>

        <a class="back" href="{{ url('/') }}">← Kembali ke Beranda</a>
    </div>
</body>

</html>