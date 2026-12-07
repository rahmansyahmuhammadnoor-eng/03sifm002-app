@extends('layouts.app')
@section('title', 'Beranda')

@section('content')
<section class="hero">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-6">
                <span class="eyebrow">Mitra Transformasi Digital Terpercaya</span>
                <h1>Teknologi yang mempercepat pertumbuhan bisnis Anda.</h1>
                <p class="lead my-4">Kami merancang, membangun, dan merawat solusi digital berskala enterprise yang aman, andal, dan siap berkembang.</p>
                <a href="{{ route('services.index') }}" class="btn btn-brand btn-lg me-2">Jelajahi Layanan</a>
                <a href="{{ route('contact') }}" class="btn btn-ghost btn-lg">Hubungi Kami</a>
            </div>
            <div class="col-lg-6">
                <div class="hero-visual"><img src="{{ asset('images/services/data-analytics.jpg') }}" alt="Dashboard"></div>
            </div>
        </div>
    </div>
</section>

<section class="stats">
    <div class="container">
        <div class="row g-3">
            <div class="col-6 col-md-3"><div class="stat-box"><div class="num">8+</div><div class="text-muted">Tahun Pengalaman</div></div></div>
            <div class="col-6 col-md-3"><div class="stat-box"><div class="num">150+</div><div class="text-muted">Proyek Selesai</div></div></div>
            <div class="col-6 col-md-3"><div class="stat-box"><div class="num">40+</div><div class="text-muted">Tenaga Ahli</div></div></div>
            <div class="col-6 col-md-3"><div class="stat-box"><div class="num">98%</div><div class="text-muted">Klien Puas</div></div></div>
        </div>
    </div>
</section>

<section class="clients">
    <div class="container">
        <div class="label">Dipercaya oleh berbagai perusahaan</div>
        <div class="logos"><span>BANKARA</span><span>Logistik.id</span><span>MediCare</span><span>EduPrima</span><span>RetailKu</span></div>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="section-title">Layanan Unggulan</h2>
            <p class="section-sub">Solusi end-to-end yang dapat disesuaikan dengan kebutuhan industri Anda.</p>
        </div>
        <div class="row g-4">
            @foreach ($services as $service)
                @include('services._card', ['service' => $service])
            @endforeach
        </div>
        <div class="text-center mt-5"><a href="{{ route('services.index') }}" class="btn btn-brand">Lihat Semua Layanan</a></div>
    </div>
</section>

<section class="section section-soft">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="section-title">Proses Kerja Kami</h2>
            <p class="section-sub">Alur yang terstruktur agar proyek selesai tepat waktu dan sesuai harapan.</p>
        </div>
        <div class="row g-4">
            <div class="col-md-6 col-lg-3"><div class="step"><div class="no">01</div><h5 class="fw-bold mt-2">Konsultasi</h5><p class="text-muted mb-0">Memahami kebutuhan dan tujuan bisnis Anda.</p></div></div>
            <div class="col-md-6 col-lg-3"><div class="step"><div class="no">02</div><h5 class="fw-bold mt-2">Perancangan</h5><p class="text-muted mb-0">Menyusun arsitektur, desain, dan rencana kerja.</p></div></div>
            <div class="col-md-6 col-lg-3"><div class="step"><div class="no">03</div><h5 class="fw-bold mt-2">Pengembangan</h5><p class="text-muted mb-0">Membangun solusi dengan pengujian di setiap tahap.</p></div></div>
            <div class="col-md-6 col-lg-3"><div class="step"><div class="no">04</div><h5 class="fw-bold mt-2">Peluncuran</h5><p class="text-muted mb-0">Go-live, pelatihan, dan dukungan berkelanjutan.</p></div></div>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="text-center mb-5"><h2 class="section-title">Apa Kata Klien</h2></div>
        <div class="row g-4">
            @foreach ([['Rina Wulandari','Direktur Operasional','Sistem ERP dari Anubiz Digital merapikan seluruh proses kami. Tim-nya responsif dan profesional.'],['Budi Santoso','CTO, Logistik.id','Migrasi ke cloud berjalan mulus tanpa downtime. Sangat merekomendasikan.'],['Maya Putri','Marketing Manager','Website baru kami lebih cepat dan trafik organik naik signifikan dalam tiga bulan.']] as $t)
            <div class="col-md-4"><div class="testi">
                <div class="quote">&ldquo;</div>
                <p class="text-muted">{{ $t[2] }}</p>
                <div class="d-flex align-items-center gap-3 mt-3">
                    <div class="avatar">{{ substr($t[0], 0, 1) }}</div>
                    <div><div class="fw-bold">{{ $t[0] }}</div><div class="small text-muted">{{ $t[1] }}</div></div>
                </div>
            </div></div>
            @endforeach
        </div>
    </div>
</section>

<section class="section pt-0">
    <div class="container">
        <div class="cta">
            <h2 class="fw-bold">Siap memulai proyek Anda?</h2>
            <p class="mb-4">Jadwalkan konsultasi gratis dengan tim ahli kami hari ini.</p>
            <a href="{{ route('contact') }}" class="btn btn-light btn-lg fw-semibold">Konsultasi Gratis</a>
        </div>
    </div>
</section>
@endsection
