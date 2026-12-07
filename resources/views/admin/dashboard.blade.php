@extends('layouts.admin')
@section('title', 'Dashboard Admin')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="fw-bold mb-0">Dashboard Admin</h2>
    <a href="{{ route('home') }}" class="btn btn-outline-secondary btn-sm" target="_blank">Lihat Website</a>
</div>

<div class="row g-3 mb-4">
    <div class="col-6 col-lg-3">
        <div class="admin-card p-3 text-center">
            <div class="stat-num">{{ $articleCount }}</div>
            <div class="text-muted">Artikel</div>
            <a href="{{ route('admin.articles.index') }}" class="btn btn-brand btn-sm mt-2">Kelola Artikel</a>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="admin-card p-3 text-center">
            <div class="stat-num">{{ $serviceCount }}</div>
            <div class="text-muted">Layanan</div>
            <a href="{{ route('admin.services.index') }}" class="btn btn-brand btn-sm mt-2">Kelola Layanan</a>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="admin-card p-3 text-center">
            <div class="stat-num">{{ $galleryCount }}</div>
            <div class="text-muted">Foto Galeri</div>
            <a href="{{ route('admin.galleries.index') }}" class="btn btn-brand btn-sm mt-2">Kelola Galeri</a>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="admin-card p-3 text-center">
            <div class="stat-num">{{ $profileFilled }}/{{ $profileTotal }}</div>
            <div class="text-muted">Profil Terisi</div>
            <a href="{{ route('admin.profile.edit') }}" class="btn btn-brand btn-sm mt-2">Ubah Profil</a>
        </div>
    </div>
</div>

<div class="row g-3">
    <div class="col-lg-7">
        <div class="admin-card p-4">
            <h5 class="fw-bold mb-3">Artikel Terbaru</h5>
            @forelse ($latestArticles as $article)
                <div class="d-flex justify-content-between align-items-center border-bottom py-2">
                    <div>
                        <strong>{{ $article->title }}</strong>
                        <div class="small text-muted">{{ $article->category }} &middot; {{ $article->published_at?->format('d M Y') ?? 'Belum diterbitkan' }}</div>
                    </div>
                    <a href="{{ route('admin.articles.edit', $article) }}" class="btn btn-outline-secondary btn-sm">Ubah</a>
                </div>
            @empty
                <p class="text-muted mb-0">Belum ada artikel. <a href="{{ route('admin.articles.create') }}">Tambah artikel pertama</a>.</p>
            @endforelse
        </div>
    </div>
    <div class="col-lg-5">
        <div class="admin-card p-4">
            <h5 class="fw-bold mb-3">Menu Pengelolaan</h5>
            <div class="list-group">
                <a href="{{ route('admin.articles.create') }}" class="list-group-item list-group-item-action">+ Tambah Artikel</a>
                <a href="{{ route('admin.services.create') }}" class="list-group-item list-group-item-action">+ Tambah Layanan</a>
                <a href="{{ route('admin.galleries.create') }}" class="list-group-item list-group-item-action">+ Tambah Foto Galeri</a>
                <a href="{{ route('admin.profile.edit') }}" class="list-group-item list-group-item-action">Ubah Profil Perusahaan</a>
                <a href="{{ route('admin.articles.pdf') }}" class="list-group-item list-group-item-action">Cetak Laporan Artikel (PDF)</a>
                <a href="{{ route('admin.services.pdf') }}" class="list-group-item list-group-item-action">Cetak Laporan Layanan (PDF)</a>
            </div>
        </div>
    </div>
</div>
@endsection
