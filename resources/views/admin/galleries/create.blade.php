@extends('layouts.admin')
@section('title', 'Tambah Foto Galeri')

@section('content')
<h2 class="fw-bold mb-3">Tambah Foto Galeri</h2>
<div class="admin-card p-4">
    <form method="POST" action="{{ route('admin.galleries.store') }}" enctype="multipart/form-data">
        @csrf
        @include('admin.galleries._form')
        <button type="submit" class="btn btn-brand">Simpan Foto</button>
        <a href="{{ route('admin.galleries.index') }}" class="btn btn-outline-secondary">Batal</a>
    </form>
</div>
@endsection
