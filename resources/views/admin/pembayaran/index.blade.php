<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Pembayaran - CiraKost</title>

    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: Arial, sans-serif;
        }

        body {
            background: #929dac;
            color: #1b1919;
            padding: 30px;
        }

        .container {
            max-width: 1200px;
            margin: auto;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
            margin-bottom: 25px;
        }

        .header h1 {
            color: #245c4f;
            font-size: 28px;
        }

        .header p {
            color: #1b1717;
            margin-top: 8px;
        }

        .btn {
            display: inline-block;
            padding: 11px 18px;
            background: #245c4f;
            color: white;
            text-decoration: none;
            border-radius: 7px;
            font-size: 14px;
        }

        .btn:hover {
            background: #19483d;
        }

        .card {
            background: white;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 3px 12px rgba(0, 0, 0, 0.06);
        }

        .table-wrapper {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }

        th,
        td {
            padding: 15px 12px;
            text-align: left;
            border-bottom: 1px solid #eee;
            white-space: nowrap;
        }

        th {
            background: #245c4f;
            color: white;
            font-size: 14px;
        }

        td {
            font-size: 14px;
        }

        tr:hover td {
            background: #f8fbfa;
        }

        .empty {
            text-align: center;
            padding: 25px;
            color: #777;
        }

        @media (max-width: 600px) {
            body {
                padding: 15px;
            }

            .header h1 {
                font-size: 23px;
            }

            .card {
                padding: 15px;
            }
        }
    </style>
</head>

<body>
    <div class="container">

        <div class="header">
            <div>
                <h1>Data Pembayaran</h1>
                <p>Daftar pembayaran penghuni CiraKost</p>
            </div>

            <a href="{{ route('admin.dashboard') }}" class="btn">
                Kembali ke Dashboard
            </a>
        </div>

        <div class="card">
            <div class="table-wrapper">
                <table>
                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Nama Penghuni</th>
                            <th>Periode Tagihan</th>
                            <th>ID Pembayaran</th>
                            <th>Tanggal Pembayaran</th>
                            <th>Jumlah Bayar</th>
                            <th>Metode Pembayaran</th>
                            <th>Status</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($pembayaran as $item)
                                            <tr>
                                                <td>{{ $loop->iteration }}</td>

                                                <td>{{ $item->nama ?? '-' }}</td>

                                                <td>{{ $item->periode ?? '-' }}</td>

                                                <td>{{ $item->id_pembayaran }}</td>

                                                <td>
                                                    {{ $item->tanggal_bayar
                            ? \Carbon\Carbon::parse($item->tanggal_bayar)->format('d-m-Y')
                            : '-' }}
                                                </td>

                                                <td>
                                                    Rp {{ number_format($item->jumlah_bayar, 0, ',', '.') }}
                                                </td>

                                                <td>{{ $item->metode_pembayaran ?? '-' }}</td>

                                                <td>{{ ucfirst($item->status ?? '-') }}</td>
                                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="empty">
                                    Belum ada data pembayaran.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    </div>
</body>

</html>