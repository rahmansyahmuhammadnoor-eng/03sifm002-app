@extends('layouts.admin')
@section('title', 'Ubah Foto Galeri')

@section('content')
<h2 class="fw-bold mb-3">Ubah Foto Galeri</h2>
<div class="admin-card p-4">
    <form method="POST" action="{{ route('admin.galleries.update', $gallery) }}" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        @include('admin.galleries._form')
        <button type="submit" class="btn btn-brand">Simpan Perubahan</button>
        <a href="{{ route('admin.galleries.index') }}" class="btn btn-outline-secondary">Batal</a>
    </form>
</div>
@endsection
