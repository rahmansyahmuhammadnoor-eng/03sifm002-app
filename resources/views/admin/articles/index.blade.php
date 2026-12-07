@extends('layouts.admin')
@section('title', 'Kelola Artikel')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2 class="fw-bold mb-0">Artikel / Berita</h2>
    <div class="d-flex gap-2">
        <a href="{{ route('admin.articles.pdf') }}" class="btn btn-outline-secondary">Cetak PDF</a>
        <a href="{{ route('admin.articles.create') }}" class="btn btn-brand">+ Tambah Artikel</a>
    </div>
</div>

<div class="admin-card p-3">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th style="width:90px">Gambar</th>
                    <th>Judul</th>
                    <th>Kategori</th>
                    <th>Tanggal Terbit</th>
                    <th style="width:170px">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($articles as $article)
                    <tr>
                        <td>
                            @if ($article->image)
                                <img src="{{ asset($article->image) }}" alt="" width="80" height="50" style="object-fit:cover;border-radius:.4rem">
                            @else
                                <span class="text-muted small">—</span>
                            @endif
                        </td>
                        <td>
                            <strong>{{ $article->title }}</strong>
                            <div class="small text-muted">{{ $article->slug }}</div>
                        </td>
                        <td>{{ $article->category }}</td>
                        <td>{{ $article->published_at?->format('d M Y') ?? 'Belum diterbitkan' }}</td>
                        <td>
                            <a href="{{ route('articles.show', $article->slug) }}" class="btn btn-outline-secondary btn-sm" target="_blank">Lihat</a>
                            <a href="{{ route('admin.articles.edit', $article) }}" class="btn btn-outline-primary btn-sm">Ubah</a>
                            <form method="POST" action="{{ route('admin.articles.destroy', $article) }}" class="d-inline"
                                  onsubmit="return confirm('Hapus artikel ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-outline-danger btn-sm">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="text-center text-muted py-4">Belum ada artikel.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-3">{{ $articles->links() }}</div>
</div>
@endsection
