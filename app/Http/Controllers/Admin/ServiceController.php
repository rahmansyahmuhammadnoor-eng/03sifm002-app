<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Concerns\HandlesImageUpload;
use App\Http\Controllers\Controller;
use App\Models\Service;
use Illuminate\Http\Request;

class ServiceController extends Controller
{
    use HandlesImageUpload;

    public function index()
    {
        $services = Service::orderBy('name')->paginate(10);

        return view('admin.services.index', compact('services'));
    }

    public function create()
    {
        return view('admin.services.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'category' => ['required', 'string', 'max:100'],
            'description' => ['required', 'string'],
            'price' => ['required', 'numeric', 'min:0'],
            'duration' => ['required', 'string', 'max:100'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ], [
            'name.required' => 'Nama layanan wajib diisi.',
            'category.required' => 'Kategori wajib diisi.',
            'description.required' => 'Deskripsi wajib diisi.',
            'price.required' => 'Harga wajib diisi.',
            'price.numeric' => 'Harga harus berupa angka.',
            'duration.required' => 'Estimasi pengerjaan wajib diisi.',
            'image.image' => 'File harus berupa gambar.',
            'image.mimes' => 'Gambar harus berformat JPG, JPEG, PNG, atau WebP.',
            'image.max' => 'Ukuran gambar maksimal 2 MB.',
        ]);

        $data['slug'] = $this->uniqueSlug(Service::class, $data['name']);

        if ($request->hasFile('image')) {
            $data['image'] = $this->storeImage($request->file('image'), 'services');
        } else {
            $data['image'] = 'images/services/pengembangan-website.png';
        }

        Service::create($data);

        return redirect()->route('admin.services.index')->with('success', 'Layanan berhasil ditambahkan.');
    }

    public function edit(Service $service)
    {
        return view('admin.services.edit', compact('service'));
    }

    public function update(Request $request, Service $service)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'category' => ['required', 'string', 'max:100'],
            'description' => ['required', 'string'],
            'price' => ['required', 'numeric', 'min:0'],
            'duration' => ['required', 'string', 'max:100'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ], [
            'name.required' => 'Nama layanan wajib diisi.',
            'category.required' => 'Kategori wajib diisi.',
            'description.required' => 'Deskripsi wajib diisi.',
            'price.required' => 'Harga wajib diisi.',
            'price.numeric' => 'Harga harus berupa angka.',
            'duration.required' => 'Estimasi pengerjaan wajib diisi.',
            'image.image' => 'File harus berupa gambar.',
            'image.mimes' => 'Gambar harus berformat JPG, JPEG, PNG, atau WebP.',
            'image.max' => 'Ukuran gambar maksimal 2 MB.',
        ]);

        if ($data['name'] !== $service->name) {
            $data['slug'] = $this->uniqueSlug(Service::class, $data['name'], $service->id);
        }

        if ($request->hasFile('image')) {
            $this->deleteServiceImage($service);
            $data['image'] = $this->storeImage($request->file('image'), 'services');
        }

        $service->update($data);

        return redirect()->route('admin.services.index')->with('success', 'Layanan berhasil diubah.');
    }

    public function destroy(Service $service)
    {
        $this->deleteServiceImage($service);
        $service->delete();

        return redirect()->route('admin.services.index')->with('success', 'Layanan berhasil dihapus.');
    }

    /**
     * Hapus gambar layanan, kecuali bila masih dipakai layanan lain
     * (mis. gambar bawaan yang dipakai bersama).
     */
    protected function deleteServiceImage(Service $service): void
    {
        if (! $service->image) {
            return;
        }

        $shared = Service::where('image', $service->image)
            ->where('id', '!=', $service->id)
            ->exists();

        if (! $shared) {
            $this->deleteImage($service->image);
        }
    }
}
