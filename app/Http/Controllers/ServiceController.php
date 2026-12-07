<?php

namespace App\Http\Controllers;

use App\Models\Service;
use Illuminate\Http\Request;

class ServiceController extends Controller
{
    public function index(Request $request)
    {
        $categories = Service::select('category')->distinct()->orderBy('category')->pluck('category');

        $services = Service::when($request->kategori, fn ($q, $kategori) => $q->where('category', $kategori))
            ->orderBy('name')
            ->get();

        return view('services.index', compact('services', 'categories'));
    }

    public function show(string $slug)
    {
        $service = Service::where('slug', $slug)->firstOrFail();
        $related = Service::where('category', '!=', $service->category)->inRandomOrder()->take(3)->get();
        return view('services.show', compact('service', 'related'));
    }
}
