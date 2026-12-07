@extends('layouts.app')
@section('title', $service->name)

@section('content')
<section class="page-header">
    <div class="container">
        <nav aria-label="breadcrumb"><ol class="breadcrumb mb-2">
            <li class="breadcrumb-item"><a class="text-white-50" href="{{ route('services.index') }}">Layanan</a></li>
            <li class="breadcrumb-item active text-white">{{ $service->name }}</li>
        </ol></nav>
        <h1 class="fw-bold mb-0">{{ $service->name }}</h1>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="row g-5 align-items-center">
            <div class="col-md-6"><img src="{{ asset($service->image) }}" class="img-fluid rounded-4 shadow" alt="{{ $service->name }}"></div>
            <div class="col-md-6">
                <span class="service-card badge-cat" style="border:0">{{ $service->category }}</span>
                <p class="lead text-muted mt-3">{{ $service->description }}</p>
                <div class="row g-3 my-4">
                    <div class="col-6"><div class="stat-box"><div class="small text-muted">Harga mulai dari</div><div class="fw-bold">Rp {{ number_format($service->price, 0, ',', '.') }}</div></div></div>
                    <div class="col-6"><div class="stat-box"><div class="small text-muted">Estimasi</div><div class="fw-bold">{{ $service->duration }}</div></div></div>
                </div>
                <a href="{{ route('contact') }}" class="btn btn-brand">Konsultasi Sekarang</a>
                <a href="{{ route('services.index') }}" class="btn btn-outline-secondary">Kembali</a>
            </div>
        </div>
    </div>
</section>

<section class="section section-soft">
    <div class="container">
        <h3 class="section-title mb-4">Layanan Lainnya</h3>
        <div class="row g-4">
            @foreach ($related as $service)
                @include('services._card', ['service' => $service])
            @endforeach
        </div>
    </div>
</section>
@endsection
