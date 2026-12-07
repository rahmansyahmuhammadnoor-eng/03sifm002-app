<?php

namespace App\Http\Controllers\Concerns;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

trait HandlesImageUpload
{
    /**
     * Simpan file gambar ke public/images/<folder>/ dengan nama unik.
     * Mengembalikan path relatif terhadap folder public, mis. images/artikel/abc123.jpg
     */
    protected function storeImage(UploadedFile $file, string $folder): string
    {
        $filename = time() . '_' . Str::random(10) . '.' . $file->getClientOriginalExtension();
        $file->move(public_path('images/' . $folder), $filename);

        return 'images/' . $folder . '/' . $filename;
    }

    /** Hapus file gambar lama dari folder public jika masih ada. */
    protected function deleteImage(?string $path): void
    {
        if ($path && File::exists(public_path($path))) {
            File::delete(public_path($path));
        }
    }

    /** Buat slug unik dari sebuah teks (tambah -2, -3, ... bila sudah dipakai). */
    protected function uniqueSlug(string $model, string $text, ?int $ignoreId = null): string
    {
        $slug = Str::slug($text);
        $base = $slug;
        $i = 2;

        while ($model::where('slug', $slug)->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))->exists()) {
            $slug = $base . '-' . $i;
            $i++;
        }

        return $slug;
    }
}
