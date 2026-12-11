<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Tambah Kamar - CiraKost</title>

    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: Arial, sans-serif;
        }

        body {
            background: #f5f7fb;
            padding: 30px;
        }

        .container {
            max-width: 700px;
            margin: auto;
            background: white;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
        }

        h2 {
            margin-bottom: 25px;
            color: #222;
        }

        .form-group {
            margin-bottom: 18px;
        }

        label {
            display: block;
            margin-bottom: 7px;
            font-weight: bold;
            color: #333;
        }

        input,
        select,
        textarea {
            width: 100%;
            padding: 11px;
            border: 1px solid #ccc;
            border-radius: 7px;
            font-size: 14px;
        }

        textarea {
            height: 100px;
            resize: vertical;
        }

        input:focus,
        select:focus,
        textarea:focus {
            outline: none;
            border-color: #4f46e5;
        }

        .error {
            color: #dc2626;
            font-size: 13px;
            margin-top: 5px;
        }

        .alert {
            background: #fee2e2;
            color: #991b1b;
            padding: 12px;
            border-radius: 7px;
            margin-bottom: 20px;
        }

        .info {
            display: block;
            margin-top: 6px;
            color: #666;
            font-size: 13px;
        }

        .buttons {
            display: flex;
            gap: 10px;
            margin-top: 25px;
        }

        .button {
            padding: 11px 18px;
            border: none;
            border-radius: 7px;
            text-decoration: none;
            cursor: pointer;
            font-size: 14px;
        }

        .simpan {
            background: #2563eb;
            color: white;
        }

        .kembali {
            background: #e5e7eb;
            color: #333;
        }

        .button:hover {
            opacity: 0.9;
        }
    </style>
</head>

<body>

    <div class="container">

        <h2>Tambah Kamar</h2>

        @if ($errors->any())
            <div class="alert">
                <strong>Periksa kembali data:</strong>

                <ul style="margin-top: 8px; padding-left: 20px;">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('admin.kamar.store') }}" method="POST" enctype="multipart/form-data">

            @csrf

            <!-- NOMOR KAMAR -->
            <div class="form-group">
                <label for="no_kamar">Nomor Kamar</label>

                <input type="text" id="no_kamar" name="no_kamar" value="{{ old('no_kamar') }}"
                    placeholder="Contoh: E008" required>

                @error('no_kamar')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <!-- TIPE KAMAR -->
            <div class="form-group">
                <label for="tipe_kamar">Tipe Kamar</label>

                <select id="tipe_kamar" name="tipe_kamar" required>
                    <option value="">-- Pilih Tipe Kamar --</option>

                    <option value="Ekonomis" {{ old('tipe_kamar') == 'Ekonomis' ? 'selected' : '' }}>
                        Ekonomis
                    </option>

                    <option value="Superior" {{ old('tipe_kamar') == 'Superior' ? 'selected' : '' }}>
                        Superior
                    </option>

                    <option value="Eksklusif" {{ old('tipe_kamar') == 'Eksklusif' ? 'selected' : '' }}>
                        Eksklusif
                    </option>
                </select>

                @error('tipe_kamar')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <!-- LOKASI -->
            <div class="form-group">
                <label for="id_lokasi">Lokasi</label>

                <select id="id_lokasi" name="id_lokasi" required>
                    <option value="">-- Pilih Lokasi --</option>

                    @foreach ($lokasi as $item)
                        <option value="{{ $item->id_lokasi }}" {{ old('id_lokasi') == $item->id_lokasi ? 'selected' : '' }}>
                            {{ $item->nama_lokasi }}
                        </option>
                    @endforeach
                </select>

                @error('id_lokasi')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <!-- HARGA -->
            <div class="form-group">
                <label for="harga">Harga Kamar</label>

                <input type="number" id="harga" name="harga" value="{{ old('harga') }}" placeholder="Contoh: 3000000"
                    min="0" required>

                @error('harga')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <!-- STATUS -->
            <div class="form-group">
                <label for="status">Status Kamar</label>

                <select id="status" name="status" required>
                    <option value="">-- Pilih Status --</option>

                    <option value="tersedia" {{ old('status') == 'tersedia' ? 'selected' : '' }}>
                        Tersedia
                    </option>

                    <option value="terisi" {{ old('status') == 'terisi' ? 'selected' : '' }}>
                        Terisi
                    </option>
                </select>

                @error('status')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <!-- DESKRIPSI -->
            <div class="form-group">
                <label for="deskripsi">Deskripsi</label>

                <textarea id="deskripsi" name="deskripsi"
                    placeholder="Masukkan deskripsi kamar...">{{ old('deskripsi') }}</textarea>

                @error('deskripsi')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <!-- FOTO KAMAR -->
            <div class="form-group">
                <label for="foto">Foto Kamar</label>

                <input type="file" id="foto" name="foto" accept=".jpg,.jpeg,.png" required>

                <small class="info">
                    Format: JPG, JPEG, PNG. Maksimal 2 MB.
                </small>

                @error('foto')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <!-- BUTTON -->
            <div class="buttons">

                <a href="{{ route('admin.kamar') }}" class="button kembali">
                    Kembali
                </a>

                <button type="submit" class="button simpan">
                    Simpan Kamar
                </button>

            </div>

        </form>

    </div>

</body>

</html>