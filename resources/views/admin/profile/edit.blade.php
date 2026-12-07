@extends('layouts.admin')
@section('title', 'Profil Perusahaan')

@section('content')
<h2 class="fw-bold mb-3">Profil Perusahaan</h2>
<p class="text-muted">Data ini tampil di halaman "Tentang" website. Hanya ada satu profil perusahaan.</p>

<div class="admin-card p-4">
    <form method="POST" action="{{ route('admin.profile.update') }}" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="row">
            <div class="col-md-8 mb-3">
                <label for="name" class="form-label">Nama Perusahaan *</label>
                <input type="text" id="name" name="name" value="{{ old('name', $profile->name) }}"
                       class="form-control @error('name') is-invalid @enderror" required>
                @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-4 mb-3">
                <label for="founded_year" class="form-label">Tahun Berdiri</label>
                <input type="number" id="founded_year" name="founded_year" min="1900" max="2100"
                       value="{{ old('founded_year', $profile->founded_year) }}"
                       class="form-control @error('founded_year') is-invalid @enderror">
                @error('founded_year')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
        </div>

        <div class="mb-3">
            <label for="tagline" class="form-label">Tagline</label>
            <input type="text" id="tagline" name="tagline" value="{{ old('tagline', $profile->tagline) }}"
                   class="form-control @error('tagline') is-invalid @enderror">
            @error('tagline')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <div class="mb-3">
            <label for="description" class="form-label">Deskripsi Perusahaan</label>
            <textarea id="description" name="description" rows="4"
                      class="form-control @error('description') is-invalid @enderror">{{ old('description', $profile->description) }}</textarea>
            @error('description')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <div class="row">
            <div class="col-md-6 mb-3">
                <label for="vision" class="form-label">Visi</label>
                <textarea id="vision" name="vision" rows="3"
                          class="form-control @error('vision') is-invalid @enderror">{{ old('vision', $profile->vision) }}</textarea>
                @error('vision')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-6 mb-3">
                <label for="mission" class="form-label">Misi</label>
                <textarea id="mission" name="mission" rows="3"
                          class="form-control @error('mission') is-invalid @enderror">{{ old('mission', $profile->mission) }}</textarea>
                @error('mission')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
        </div>

        <div class="mb-3">
            <label for="address" class="form-label">Alamat</label>
            <input type="text" id="address" name="address" value="{{ old('address', $profile->address) }}"
                   class="form-control @error('address') is-invalid @enderror">
            @error('address')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <div class="row">
            <div class="col-md-6 mb-3">
                <label for="phone" class="form-label">Telepon</label>
                <input type="text" id="phone" name="phone" value="{{ old('phone', $profile->phone) }}"
                       class="form-control @error('phone') is-invalid @enderror">
                @error('phone')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-6 mb-3">
                <label for="email" class="form-label">Email</label>
                <input type="email" id="email" name="email" value="{{ old('email', $profile->email) }}"
                       class="form-control @error('email') is-invalid @enderror">
                @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
        </div>

        <div class="mb-3">
            <label for="logo" class="form-label">Logo</label>
            <input type="file" id="logo" name="logo" accept="image/*"
                   class="form-control @error('logo') is-invalid @enderror">
            @error('logo')<div class="invalid-feedback">{{ $message }}</div>@enderror
            <div class="form-text">Format JPG, JPEG, PNG, atau WebP. Maksimal 2 MB.</div>
            @if ($profile->logo)
                <div class="mt-2">
                    <img src="{{ asset($profile->logo) }}" alt="Logo" width="160" style="border-radius:.5rem">
                    <div class="small text-muted">Logo saat ini. Unggah logo baru untuk menggantinya.</div>
                </div>
            @endif
        </div>

        <button type="submit" class="btn btn-brand">Simpan Profil</button>
    </form>
</div>
@endsection
