@extends('layouts.admin')
@section('title', 'Kelola Layanan')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2 class="fw-bold mb-0">Produk / Layanan</h2>
    <div class="d-flex gap-2">
        <a href="{{ route('admin.services.pdf') }}" class="btn btn-outline-secondary">Cetak PDF</a>
        <a href="{{ route('admin.services.create') }}" class="btn btn-brand">+ Tambah Layanan</a>
    </div>
</div>

<div class="admin-card p-3">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th style="width:90px">Gambar</th>
                    <th>Nama Layanan</th>
                    <th>Kategori</th>
                    <th>Harga</th>
                    <th>Durasi</th>
                    <th style="width:170px">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($services as $service)
                    <tr>
                        <td>
                            @if ($service->image)
                                <img src="{{ asset($service->image) }}" alt="" width="80" height="50" style="object-fit:cover;border-radius:.4rem">
                            @else
                                <span class="text-muted small">—</span>
                            @endif
                        </td>
                        <td>
                            <strong>{{ $service->name }}</strong>
                            <div class="small text-muted">{{ $service->slug }}</div>
                        </td>
                        <td>{{ $service->category }}</td>
                        <td>Rp {{ number_format($service->price, 0, ',', '.') }}</td>
                        <td>{{ $service->duration }}</td>
                        <td>
                            <a href="{{ route('services.show', $service->slug) }}" class="btn btn-outline-secondary btn-sm" target="_blank">Lihat</a>
                            <a href="{{ route('admin.services.edit', $service) }}" class="btn btn-outline-primary btn-sm">Ubah</a>
                            <form method="POST" action="{{ route('admin.services.destroy', $service) }}" class="d-inline"
                                  onsubmit="return confirm('Hapus layanan ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-outline-danger btn-sm">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-center text-muted py-4">Belum ada layanan.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-3">{{ $services->links() }}</div>
</div>
@endsection
