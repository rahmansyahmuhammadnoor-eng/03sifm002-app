<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Concerns\HandlesImageUpload;
use App\Http\Controllers\Controller;
use App\Models\CompanyProfile;
use Illuminate\Http\Request;

class CompanyProfileController extends Controller
{
    use HandlesImageUpload;

    /**
     * Profil perusahaan hanya ada satu data (singleton).
     * Halaman admin hanya menyediakan form ubah, tanpa tambah/hapus.
     */
    public function edit()
    {
        $profile = CompanyProfile::firstOrCreate(
            ['id' => 1],
            [
                'name' => 'PT Anubiz Digital Solusi',
                'tagline' => 'Mitra Transformasi Digital Terpercaya',
                'description' => 'PT Anubiz Digital Solusi berdiri sejak 2018 dan bergerak di bidang pengembangan perangkat lunak, infrastruktur cloud, serta konsultasi teknologi informasi.',
                'vision' => 'Menjadi mitra teknologi terpercaya bagi bisnis di seluruh Indonesia.',
                'mission' => 'Menghadirkan solusi digital berkualitas, aman, dan terjangkau.',
                'address' => 'Jl. Pajajaran No. 10, Bogor',
                'phone' => '087840056800',
                'email' => 'info@rahmansyah.muhammadnoor',
                'founded_year' => 2018,
            ]
        );

        return view('admin.profile.edit', compact('profile'));
    }

    public function update(Request $request)
    {
        $profile = CompanyProfile::firstOrFail();

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'tagline' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'vision' => ['nullable', 'string'],
            'mission' => ['nullable', 'string'],
            'address' => ['nullable', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:50'],
            'email' => ['nullable', 'email', 'max:255'],
            'founded_year' => ['nullable', 'integer', 'min:1900', 'max:2100'],
            'logo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ], [
            'name.required' => 'Nama perusahaan wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'founded_year.integer' => 'Tahun berdiri harus berupa angka.',
            'logo.image' => 'File harus berupa gambar.',
            'logo.mimes' => 'Logo harus berformat JPG, JPEG, PNG, atau WebP.',
            'logo.max' => 'Ukuran logo maksimal 2 MB.',
        ]);

        if ($request->hasFile('logo')) {
            $this->deleteImage($profile->logo);
            $data['logo'] = $this->storeImage($request->file('logo'), 'profil');
        }

        $profile->update($data);

        return redirect()->route('admin.profile.edit')->with('success', 'Profil perusahaan berhasil disimpan.');
    }
}
