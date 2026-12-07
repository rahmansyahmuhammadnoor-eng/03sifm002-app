@extends('layouts.admin')
@section('title', 'Ubah Layanan')

@section('content')
<h2 class="fw-bold mb-3">Ubah Layanan</h2>
<div class="admin-card p-4">
    <form method="POST" action="{{ route('admin.services.update', $service) }}" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        @include('admin.services._form')
        <button type="submit" class="btn btn-brand">Simpan Perubahan</button>
        <a href="{{ route('admin.services.index') }}" class="btn btn-outline-secondary">Batal</a>
    </form>
</div>
@endsection
