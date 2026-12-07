<div class="mb-3">
    <label for="title" class="form-label">Judul *</label>
    <input type="text" id="title" name="title" value="{{ old('title', $article->title ?? '') }}"
           class="form-control @error('title') is-invalid @enderror" required>
    @error('title')<div class="invalid-feedback">{{ $message }}</div>@enderror
</div>

<div class="row">
    <div class="col-md-6 mb-3">
        <label for="category" class="form-label">Kategori *</label>
        <input type="text" id="category" name="category" value="{{ old('category', $article->category ?? '') }}"
               class="form-control @error('category') is-invalid @enderror" placeholder="mis. Web, Marketing" required>
        @error('category')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-6 mb-3">
        <label for="published_at" class="form-label">Tanggal Terbit</label>
        <input type="datetime-local" id="published_at" name="published_at"
               value="{{ old('published_at', isset($article->published_at) ? $article->published_at->format('Y-m-d\TH:i') : '') }}"
               class="form-control @error('published_at') is-invalid @enderror">
        @error('published_at')<div class="invalid-feedback">{{ $message }}</div>@enderror
        <div class="form-text">Kosongkan bila artikel belum ingin diterbitkan.</div>
    </div>
</div>

<div class="mb-3">
    <label for="excerpt" class="form-label">Ringkasan</label>
    <textarea id="excerpt" name="excerpt" rows="2" maxlength="500"
              class="form-control @error('excerpt') is-invalid @enderror">{{ old('excerpt', $article->excerpt ?? '') }}</textarea>
    @error('excerpt')<div class="invalid-feedback">{{ $message }}</div>@enderror
</div>

<div class="mb-3">
    <label for="content" class="form-label">Isi Artikel *</label>
    <textarea id="content" name="content" rows="8"
              class="form-control @error('content') is-invalid @enderror" required>{{ old('content', $article->content ?? '') }}</textarea>
    @error('content')<div class="invalid-feedback">{{ $message }}</div>@enderror
</div>

<div class="mb-3">
    <label for="image" class="form-label">Gambar Sampul</label>
    <input type="file" id="image" name="image" accept="image/*"
           class="form-control @error('image') is-invalid @enderror">
    @error('image')<div class="invalid-feedback">{{ $message }}</div>@enderror
    <div class="form-text">Format JPG, JPEG, PNG, atau WebP. Maksimal 2 MB.</div>
    @if (! empty($article->image))
        <div class="mt-2">
            <img src="{{ asset($article->image) }}" alt="" width="160" style="border-radius:.5rem">
            <div class="small text-muted">Gambar saat ini. Unggah gambar baru untuk menggantinya.</div>
        </div>
    @endif
</div>
