<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Pelanggan</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <style>
        body { display: block; }
        .card { background: #ffffff; padding: 35px; border-radius: 12px; box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08); max-width: 600px; margin: 0 auto; }
        a { color: #4a90e2; text-decoration: none; font-weight: 600; margin-right: 12px; }
    </style>
</head>
<body>

    <div class="card">
        <h2>Detail Pelanggan</h2>

        <p><strong>Nama:</strong> {{ $pelanggan->name }}</p>
        <p><strong>Email:</strong> {{ $pelanggan->email }}</p>
        <p><strong>No. HP:</strong> {{ $pelanggan->profile?->phone_number ?? '-' }}</p>
        <p><strong>Jenis Kelamin:</strong> {{ ['L' => 'Laki-laki', 'P' => 'Perempuan'][$pelanggan->profile?->gender ?? ''] ?? '-' }}</p>

        <p><strong>Alamat:</strong></p>
        <ul>
            @forelse ($pelanggan->addresses as $alamat)
                              <li>{{ $alamat->recipient_name }} ({{ $alamat->phone_number }}): {{ $alamat->full_address }}</li>
            @empty
                <li>Belum ada alamat</li>
            @endforelse
        </ul>

        <a href="{{ route('pelanggan.index') }}">Kembali</a>
        <a href="{{ route('pelanggan.edit', $pelanggan->id) }}">Edit</a>
    </div>

</body>
</html>