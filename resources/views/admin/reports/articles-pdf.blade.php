<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Artikel — PT Anubiz Digital Solusi</title>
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
    <h1>Laporan Daftar Artikel</h1>
    <div class="sub">PT Anubiz Digital Solusi &middot; Dicetak pada {{ $generatedAt->format('d F Y, H:i') }} WIB</div>

    <table>
        <thead>
            <tr>
                <th style="width:5%">No</th>
                <th style="width:35%">Judul</th>
                <th style="width:15%">Kategori</th>
                <th style="width:30%">Ringkasan</th>
                <th style="width:15%">Tanggal Terbit</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($articles as $i => $article)
                <tr>
                    <td>{{ $i + 1 }}</td>
                    <td>{{ $article->title }}</td>
                    <td>{{ $article->category }}</td>
                    <td>{{ $article->excerpt ?? '-' }}</td>
                    <td>{{ $article->published_at?->format('d/m/Y') ?? 'Belum diterbitkan' }}</td>
                </tr>
            @empty
                <tr><td colspan="5" style="text-align:center">Belum ada artikel.</td></tr>
            @endforelse
        </tbody>
    </table>

    <p class="meta">Total artikel: {{ $articles->count() }}</p>
</body>
</html>
