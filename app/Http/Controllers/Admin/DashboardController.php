<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\CompanyProfile;
use App\Models\Gallery;
use App\Models\Service;

class DashboardController extends Controller
{
    public function index()
    {
        $profile = CompanyProfile::first();

        $filled = 0;
        $total = 0;
        if ($profile) {
            $fields = ['name', 'tagline', 'description', 'vision', 'mission', 'address', 'phone', 'email', 'founded_year', 'logo'];
            foreach ($fields as $field) {
                $total++;
                if (! empty($profile->{$field})) {
                    $filled++;
                }
            }
        }

        return view('admin.dashboard', [
            'articleCount' => Article::count(),
            'serviceCount' => Service::count(),
            'galleryCount' => Gallery::count(),
            'latestArticles' => Article::latest()->take(5)->get(),
            'profile' => $profile,
            'profileFilled' => $filled,
            'profileTotal' => $total,
        ]);
    }
}
