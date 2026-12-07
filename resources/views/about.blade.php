@extends('layouts.app')
@section('title', 'Tentang')

@section('content')
<section class="page-header text-center">
    <div class="container"><h1 class="fw-bold">Tentang Kami</h1><p class="mb-0">Mengenal lebih dekat {{ $profile->name ?? 'PT Anubiz Digital Solusi' }}</p></div>
</section>

<section class="section">
    <div class="container">
        <div class="row g-5">
            <div class="col-lg-7">
                <h2 class="section-title">Profil Perusahaan</h2>
                <p class="text-muted">{{ $profile->description ?? 'PT Anubiz Digital Solusi berdiri sejak 2018 dan bergerak di bidang pengembangan perangkat lunak, infrastruktur cloud, serta konsultasi teknologi informasi. Kami melayani klien dari berbagai industri, mulai dari startup hingga korporasi.' }}</p>
                <div class="row g-3 mt-2">
                    <div class="col-md-6"><div class="value-box"><h5 class="fw-bold">Visi</h5><p class="mb-0 text-muted">{{ $profile->vision ?? 'Menjadi mitra teknologi terpercaya bagi bisnis di seluruh Indonesia.' }}</p></div></div>
                    <div class="col-md-6"><div class="value-box"><h5 class="fw-bold">Misi</h5><p class="mb-0 text-muted">{{ $profile->mission ?? 'Menghadirkan solusi digital berkualitas, aman, dan terjangkau.' }}</p></div></div>
                </div>
            </div>
            <div class="col-lg-5">
                <h4 class="fw-bold mb-4">Perjalanan Kami</h4>
                <div class="timeline">
                    <div class="item"><strong>2018</strong><div class="text-muted">Perusahaan didirikan di Bogor.</div></div>
                    <div class="item"><strong>2020</strong><div class="text-muted">Meluncurkan layanan cloud dan keamanan siber.</div></div>
                    <div class="item"><strong>2023</strong><div class="text-muted">Melampaui 100 proyek untuk klien enterprise.</div></div>
                    <div class="item"><strong>2026</strong><div class="text-muted">Tim berkembang menjadi 40+ tenaga ahli.</div></div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="section section-soft">
    <div class="container">
        <div class="text-center mb-5"><h2 class="section-title">Nilai Perusahaan</h2></div>
        <div class="row g-4">
            @foreach ([['Integritas','Jujur dan transparan dalam setiap kerja sama.'],['Inovasi','Terus mencari cara baru yang lebih efektif.'],['Kualitas','Standar tinggi pada setiap hasil kerja.'],['Kolaborasi','Bekerja bersama klien sebagai satu tim.']] as $v)
            <div class="col-md-6 col-lg-3"><div class="value-box"><h5 class="fw-bold">{{ $v[0] }}</h5><p class="mb-0 text-muted">{{ $v[1] }}</p></div></div>
            @endforeach
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="text-center mb-5"><h2 class="section-title">Tim Kepemimpinan</h2></div>
        <div class="row g-4 justify-content-center">
            @foreach ([['Muhammad Noor Rahman Syah','Direktur']] as $m)
            <div class="col-6 col-lg-3 team-card">
                <img src="{{ asset('images/services/ef144113-b8fa-4165-8677-d39682af74cb.jpg') }}" class="rounded-circle mb-3 shadow" width="140" height="140" style="object-fit:cover" alt="{{ $m[0] }}">
                <h6 class="fw-bold mb-0">{{ $m[0] }}</h6>
                <div class="text-muted small">{{ $m[1] }}</div>
            </div>
            @endforeach
        </div>
    </div>
</section>
