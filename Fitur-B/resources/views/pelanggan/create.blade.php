<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Pelanggan &amp; Alamat</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <style>
        * { box-sizing: border-box; }
        body { height: auto; min-height: 100vh; padding: 20px; }
        .card { background: #ffffff; padding: 35px; border-radius: 12px; box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08); width: 100%; max-width: 500px; }
        .card form { background: none; box-shadow: none; padding: 0; max-width: none; }
        .alert-error { background-color: #ffe6e6; color: #d9534f; padding: 12px; border-radius: 6px; margin-bottom: 20px; font-size: 13px; }
        .form-group { margin-bottom: 16px; }
        .form-group label { display: block; margin-bottom: 6px; color: #555; font-size: 14px; }
        .form-control { width: 100%; padding: 10px 14px; border: 1px solid #ddd; border-radius: 6px; font-size: 14px; }
        textarea.form-control { height: 80px; }
    </style>
</head>
<body>

    <div class="card">
        <h2>Tambah Pelanggan &amp; Alamat</h2>

        @if ($errors->any())
            <div class="alert-error">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('pelanggan.store') }}" method="POST">
            @csrf

            <div class="form-group">
                <label>Nama Lengkap</label>
                <input type="text" name="name" class="form-control" value="{{ old('name') }}" placeholder="Nama pembeli">
            </div>

            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email" class="form-control" value="{{ old('email') }}" placeholder="Email aktif">
            </div>

            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" class="form-control" placeholder="Minimal 6 karakter">
            </div>

            <div class="form-group">
                <label>No. HP</label>
                <input type="text" name="phone_number" class="form-control" value="{{ old('phone_number') }}" placeholder="Nomor handphone">
            </div>

            <div class="form-group">
                <label>Jenis Kelamin</label>
                <select name="gender" class="form-control">
                    <option value="">-- Pilih --</option>
                    <option value="L" @selected(old('gender') == 'L')>Laki-laki</option>
                    <option value="P" @selected(old('gender') == 'P')>Perempuan</option>
                </select>
            </div>

            <div class="form-group">
                <label>Alamat Pengiriman</label>
                <textarea name="full_address" class="form-control" placeholder="Masukkan alamat lengkap (Jalan, Kota, Kode Pos)">{{ old('full_address') }}</textarea>
            </div>

            <button type="submit">Simpan Data</button>
        </form>
    </div>

</body>
</html>