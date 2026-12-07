<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Layanan — PT Anubiz Digital Solusi</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 11px; color: #0f172a; }
        h1 { font-size: 18px; margin: 0 0 4px; }
        .sub { color: #64748b; margin-bottom: 16px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #cbd5e1; padding: 6px 8px; text-align: left; vertical-align: top; }
        th { background: #eef2ff; }
        .meta { margin-bottom: 12px; }
    </style>
</head>
<body>
    <h1>Laporan Daftar Layanan</h1>
    <div class="sub">PT Anubiz Digital Solusi &middot; Dicetak pada {{ $generatedAt->format('d F Y, H:i') }} WIB</div>

    <table>
        <thead>
            <tr>
                <th style="width:5%">No</th>
                <th style="width:25%">Nama Layanan</th>
                <th style="width:12%">Kategori</th>
                <th style="width:33%">Deskripsi</th>
                <th style="width:13%">Harga</th>
                <th style="width:12%">Durasi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($services as $i => $service)
                <tr>
                    <td>{{ $i + 1 }}</td>
                    <td>{{ $service->name }}</td>
                    <td>{{ $service->category }}</td>
                    <td>{{ $service->description }}</td>
                    <td>Rp {{ number_format($service->price, 0, ',', '.') }}</td>
                    <td>{{ $service->duration }}</td>
                </tr>
            @empty
                <tr><td colspan="6" style="text-align:center">Belum ada layanan.</td></tr>
            @endforelse
        </tbody>
    </table>

    <p class="meta">Total layanan: {{ $services->count() }}</p>
</body>
</html>
