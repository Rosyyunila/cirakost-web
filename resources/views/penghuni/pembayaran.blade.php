<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pembayaran - CiraKost</title>

    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: Arial, sans-serif;
        }

        body {
            background: #a6b2e1;
            color: #151515;
        }

        .navbar {
            background: white;
            padding: 18px 40px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
        }

        .logo {
            font-size: 24px;
            font-weight: bold;
        }

        .container {
            max-width: 700px;
            margin: 40px auto;
            padding: 0 20px;
        }

        .card {
            background: white;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
        }

        h1 {
            margin-bottom: 25px;
        }

        .data {
            margin-bottom: 25px;
        }

        .row {
            display: grid;
            grid-template-columns: 180px 1fr;
            gap: 15px;
            margin-bottom: 15px;
        }

        .label {
            font-weight: bold;
        }

        label {
            display: block;
            font-weight: bold;
            margin-bottom: 8px;
        }

        select,
        input[type="file"] {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 6px;
            margin-bottom: 20px;
        }

        .button {
            border: none;
            background: #198754;
            color: white;
            padding: 11px 18px;
            border-radius: 6px;
            cursor: pointer;
        }

        .back {
            display: inline-block;
            margin-left: 10px;
            background: #6c757d;
            color: white;
            padding: 11px 18px;
            border-radius: 6px;
            text-decoration: none;
        }

        .error {
            background: #f8d7da;
            color: #842029;
            padding: 12px;
            border-radius: 6px;
            margin-bottom: 20px;
        }

        @media (max-width: 600px) {
            .row {
                grid-template-columns: 1fr;
                gap: 5px;
            }
        }
    </style>
</head>

<body>

    <div class="navbar">
        <div class="logo">CiraKost</div>
    </div>

    <div class="container">

        <div class="card">

            <h1>💳 Pembayaran Tagihan</h1>

            @if($errors->any())
                <div class="error">
                    @foreach($errors->all() as $error)
                        <div>{{ $error }}</div>
                    @endforeach
                </div>
            @endif

            <div class="data">

                <div class="row">
                    <div class="label">Nama</div>
                    <div>{{ $tagihan->nama }}</div>
                </div>

                <div class="row">
                    <div class="label">Periode</div>
                    <div>{{ $tagihan->periode }}</div>
                </div>

                <div class="row">
                    <div class="label">Jumlah Tagihan</div>
                    <div>
                        Rp {{ number_format($tagihan->jumlah_tagihan, 0, ',', '.') }}
                    </div>
                </div>

                <div class="row">
                    <div class="label">Jatuh Tempo</div>
                    <div>
                        {{ date('d-m-Y', strtotime($tagihan->tanggal_jatuh_tempo)) }}
                    </div>
                </div>

            </div>

            <form action="{{ route('pembayaran.store', $tagihan->id_tagihan) }}" method="POST"
                enctype="multipart/form-data">

                @csrf

                <label for="metode_pembayaran">
                    Metode Pembayaran
                </label>

                <select name="metode_pembayaran" id="metode_pembayaran" required>
                    <option value="">-- Pilih Metode --</option>
                    <option value="Transfer Bank">Transfer Bank</option>
                    <option value="Cash">Cash</option>
                </select>

                <label for="bukti_pembayaran">
                    Bukti Pembayaran
                </label>

                <input type="file" name="bukti_pembayaran" id="bukti_pembayaran" accept=".jpg,.jpeg,.png" required>

                <button type="submit" class="button">
                    Bayar Sekarang
                </button>

                <a href="{{ route('penghuni.dashboard') }}" class="back">
                    Kembali
                </a>

            </form>

        </div>

    </div>

</body>

</html>