@extends('layouts.admin')
@section('title', 'Tambah Artikel')

@section('content')
<h2 class="fw-bold mb-3">Tambah Artikel</h2>
<div class="admin-card p-4">
    <form method="POST" action="{{ route('admin.articles.store') }}" enctype="multipart/form-data">
        @csrf
        @include('admin.articles._form')
        <button type="submit" class="btn btn-brand">Simpan Artikel</button>
        <a href="{{ route('admin.articles.index') }}" class="btn btn-outline-secondary">Batal</a>
    </form>
</div>
@endsection
