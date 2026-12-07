<div class="mb-3">
    <label for="title" class="form-label">Judul Foto *</label>
    <input type="text" id="title" name="title" value="{{ old('title', $gallery->title ?? '') }}"
           class="form-control @error('title') is-invalid @enderror" required>
    @error('title')<div class="invalid-feedback">{{ $message }}</div>@enderror
</div>

<div class="mb-3">
    <label for="description" class="form-label">Keterangan</label>
    <textarea id="description" name="description" rows="3"
              class="form-control @error('description') is-invalid @enderror">{{ old('description', $gallery->description ?? '') }}</textarea>
    @error('description')<div class="invalid-feedback">{{ $message }}</div>@enderror
</div>

<div class="mb-3">
    <label for="image" class="form-label">Foto {{ isset($gallery) ? '' : '*' }}</label>
    <input type="file" id="image" name="image" accept="image/*"
           class="form-control @error('image') is-invalid @enderror" {{ isset($gallery) ? '' : 'required' }}>
    @error('image')<div class="invalid-feedback">{{ $message }}</div>@enderror
    <div class="form-text">Format JPG, JPEG, PNG, atau WebP. Maksimal 2 MB.</div>
    @if (! empty($gallery->image))
        <div class="mt-2">
            <img src="{{ asset($gallery->image) }}" alt="" width="200" style="border-radius:.5rem">
            <div class="small text-muted">Foto saat ini. Unggah foto baru untuk menggantinya.</div>
        </div>
    @endif
</div>
