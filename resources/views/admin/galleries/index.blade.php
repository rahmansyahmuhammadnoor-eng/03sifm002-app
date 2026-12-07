@extends('layouts.admin')
@section('title', 'Kelola Galeri')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2 class="fw-bold mb-0">Galeri</h2>
    <a href="{{ route('admin.galleries.create') }}" class="btn btn-brand">+ Tambah Foto</a>
</div>

<div class="admin-card p-3">
    <div class="row g-3">
        @forelse ($galleries as $gallery)
            <div class="col-md-4 col-lg-3">
                <div class="card h-100">
                    <img src="{{ asset($gallery->image) }}" class="card-img-top" alt="{{ $gallery->title }}" style="aspect-ratio:4/3;object-fit:cover">
                    <div class="card-body">
                        <h6 class="fw-bold">{{ $gallery->title }}</h6>
                        @if ($gallery->description)
                            <p class="small text-muted mb-2">{{ \Illuminate\Support\Str::limit($gallery->description, 80) }}</p>
                        @endif
                        <div class="d-flex gap-1">
                            <a href="{{ route('admin.galleries.edit', $gallery) }}" class="btn btn-outline-primary btn-sm">Ubah</a>
                            <form method="POST" action="{{ route('admin.galleries.destroy', $gallery) }}"
                                  onsubmit="return confirm('Hapus foto ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-outline-danger btn-sm">Hapus</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12 text-center text-muted py-4">Belum ada foto galeri.</div>
        @endforelse
    </div>
    <div class="mt-3">{{ $galleries->links() }}</div>
</div>
@endsection
