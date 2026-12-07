@extends('layouts.app')
@section('title', 'Layanan')

@section('content')
<section class="page-header">
    <div class="container text-center">
        <h1 class="fw-bold">Layanan Kami</h1>
        <p class="mb-0">{{ $services->count() }} layanan profesional untuk kebutuhan digital bisnis Anda</p>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="filter-pills text-center mb-5">
            <a href="{{ route('services.index') }}" class="btn {{ !request('kategori') ? 'active' : '' }}">Semua</a>
            @foreach ($categories as $cat)
                <a href="{{ route('services.index', ['kategori' => $cat]) }}" class="btn {{ request('kategori') === $cat ? 'active' : '' }}">{{ $cat }}</a>
            @endforeach
        </div>
        <div class="row g-4">
            @foreach ($services as $service)
                @include('services._card', ['service' => $service])
            @endforeach
        </div>
    </div>
</section>
@endsection
