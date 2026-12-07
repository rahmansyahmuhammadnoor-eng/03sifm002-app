<?php

namespace App\Http\Controllers;

use App\Models\CompanyProfile;
use App\Models\Service;

class PageController extends Controller
{
    public function home()
    {
        $services = Service::latest()->take(3)->get();
        return view('home', compact('services'));
    }

    public function about()
    {
        $profile = CompanyProfile::first();

        return view('about', compact('profile'));
    }

    public function contact()
    {
        return view('contact');
    }
}
