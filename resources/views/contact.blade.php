@extends('layouts.app')
@section('title', 'Kontak')

@section('content')
<section class="page-header text-center">
    <div class="container"><h1 class="fw-bold">Hubungi Kami</h1><p class="mb-0">Tim kami siap membantu Anda</p></div>
</section>

<section class="section">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-5">
                <div class="contact-card">
                    <h4 class="fw-bold mb-4">Informasi Kontak</h4>
                    <p class="mb-3"><strong>Alamat</strong><br><span class="text-muted">Jl. Pajajaran No. 10, Bogor, Jawa Barat 16143</span></p>
                    <p class="mb-3"><strong>Telepon</strong><br><span class="text-muted">087840056800</span></p>
                    <p class="mb-3"><strong>Email</strong><br><span class="text-muted">info@rahmansyah.muhammadnoor</span></p>
                    <p class="mb-0"><strong>Jam Kerja</strong><br><span class="text-muted">Senin - Jumat, 08.00 - 17.00 WIB</span></p>
                </div>
            </div>
            <div class="col-lg-7">
                <div class="contact-card">
                    <h4 class="fw-bold mb-4">Kirim Pesan</h4>
                    <div class="row g-3">
                        <div class="col-md-6"><label class="form-label">Nama Lengkap</label><input type="text" class="form-control" placeholder="Nama Anda"></div>
                        <div class="col-md-6"><label class="form-label">Email</label><input type="email" class="form-control" placeholder="nama@email.com"></div>
                        <div class="col-12"><label class="form-label">Subjek</label><input type="text" class="form-control" placeholder="Topik pesan"></div>
                        <div class="col-12"><label class="form-label">Pesan</label><textarea rows="5" class="form-control" placeholder="Tulis kebutuhan Anda"></textarea></div>
                        <div class="col-12"><button class="btn btn-brand" type="button">Kirim Pesan</button></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
