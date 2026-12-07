@extends('layouts.admin')
@section('title', 'Ubah Artikel')

@section('content')
<h2 class="fw-bold mb-3">Ubah Artikel</h2>
<div class="admin-card p-4">
    <form method="POST" action="{{ route('admin.articles.update', $article) }}" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        @include('admin.articles._form')
        <button type="submit" class="btn btn-brand">Simpan Perubahan</button>
        <a href="{{ route('admin.articles.index') }}" class="btn btn-outline-secondary">Batal</a>
    </form>
</div>
@endsection
