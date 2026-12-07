@extends('layouts.app')
@section('title', 'Galeri')

@section('content')
<section class="page-header">
    <div class="container text-center">
        <h1 class="fw-bold">Galeri</h1>
        <p class="mb-0">Dokumentasi kegiatan dan karya Anubiz Digital</p>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="row g-4">
            @forelse ($galleries as $gallery)
                <div class="col-md-6 col-lg-4">
                    <div class="card h-100 service-card shadow-sm">
                        <img src="{{ asset($gallery->image) }}" class="card-img-top" alt="{{ $gallery->title }}">
                        <div class="card-body p-4">
                            <h5 class="fw-bold">{{ $gallery->title }}</h5>
                            @if ($gallery->description)
                                <p class="text-muted mb-0">{{ $gallery->description }}</p>
                            @endif
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12 text-center text-muted py-5">Belum ada foto galeri.</div>
            @endforelse
        </div>
        <div class="mt-4">{{ $galleries->links() }}</div>
    </div>
</section>
@endsection
