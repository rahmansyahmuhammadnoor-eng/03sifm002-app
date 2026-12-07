<div class="row">
    <div class="col-md-6 mb-3">
        <label for="name" class="form-label">Nama Layanan *</label>
        <input type="text" id="name" name="name" value="{{ old('name', $service->name ?? '') }}"
               class="form-control @error('name') is-invalid @enderror" required>
        @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-6 mb-3">
        <label for="category" class="form-label">Kategori *</label>
        <input type="text" id="category" name="category" value="{{ old('category', $service->category ?? '') }}"
               class="form-control @error('category') is-invalid @enderror" placeholder="mis. Web, Mobile" required>
        @error('category')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
</div>

<div class="mb-3">
    <label for="description" class="form-label">Deskripsi *</label>
    <textarea id="description" name="description" rows="4"
              class="form-control @error('description') is-invalid @enderror" required>{{ old('description', $service->description ?? '') }}</textarea>
    @error('description')<div class="invalid-feedback">{{ $message }}</div>@enderror
</div>

<div class="row">
    <div class="col-md-6 mb-3">
        <label for="price" class="form-label">Harga (Rp) *</label>
        <input type="number" id="price" name="price" min="0" step="1" value="{{ old('price', $service->price ?? '') }}"
               class="form-control @error('price') is-invalid @enderror" required>
        @error('price')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-6 mb-3">
        <label for="duration" class="form-label">Estimasi Pengerjaan *</label>
        <input type="text" id="duration" name="duration" value="{{ old('duration', $service->duration ?? '') }}"
               class="form-control @error('duration') is-invalid @enderror" placeholder="mis. 2-4 minggu" required>
        @error('duration')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
</div>

<div class="mb-3">
    <label for="image" class="form-label">Gambar Layanan</label>
    <input type="file" id="image" name="image" accept="image/*"
           class="form-control @error('image') is-invalid @enderror">
    @error('image')<div class="invalid-feedback">{{ $message }}</div>@enderror
    <div class="form-text">Format JPG, JPEG, PNG, atau WebP. Maksimal 2 MB.</div>
    @if (! empty($service->image))
        <div class="mt-2">
            <img src="{{ asset($service->image) }}" alt="" width="160" style="border-radius:.5rem">
            <div class="small text-muted">Gambar saat ini. Unggah gambar baru untuk menggantinya.</div>
        </div>
    @endif
</div>
