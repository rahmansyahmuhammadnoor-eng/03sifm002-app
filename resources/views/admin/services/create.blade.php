@extends('layouts.admin')
@section('title', 'Tambah Layanan')

@section('content')
<h2 class="fw-bold mb-3">Tambah Layanan</h2>
<div class="admin-card p-4">
    <form method="POST" action="{{ route('admin.services.store') }}" enctype="multipart/form-data">
        @csrf
        @include('admin.services._form')
        <button type="submit" class="btn btn-brand">Simpan Layanan</button>
        <a href="{{ route('admin.services.index') }}" class="btn btn-outline-secondary">Batal</a>
    </form>
</div>
@endsection
