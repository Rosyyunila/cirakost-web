<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Pemilik - CiraKost</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #434f7f;
            margin: 0;
            padding: 30px;
            color: #161515;
        }

        .container {
            max-width: 1100px;
            margin: auto;
            background: white;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
        }

        h2 {
            margin-bottom: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th,
        td {
            padding: 12px;
            border: 1px solid #ddd;
            text-align: left;
        }

        th {
            background: #d8a5a5;
        }

        tr:hover {
            background: #fafafa;
        }
    </style>
</head>

<body>

    <div class="container">

        <h2>Data Pemilik</h2>

        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama</th>
                    <th>Email</th>
                    <th>No. HP</th>
                    <th>Alamat</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($pemilik as $data)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $data->nama }}</td>
                        <td>{{ $data->email }}</td>
                        <td>{{ $data->no_hp }}</td>
                        <td>{{ $data->alamat }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" style="text-align: center;">
                            Belum ada data pemilik.
                        </td>
                    </tr>
                @endforelse
            </tbody>

        </table>

    </div>

</body>

</html>