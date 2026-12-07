<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\Service;
use Barryvdh\DomPDF\Facade\Pdf;

class ReportController extends Controller
{
    /** Unduh laporan daftar artikel sebagai PDF. */
    public function articlesPdf()
    {
        $articles = Article::orderBy('published_at', 'desc')->orderBy('created_at', 'desc')->get();

        $pdf = Pdf::loadView('admin.reports.articles-pdf', [
            'articles' => $articles,
            'generatedAt' => now(),
        ])->setPaper('a4', 'portrait');

        return $pdf->download('laporan-artikel-anubiz-digital.pdf');
    }

    /** Unduh laporan daftar layanan sebagai PDF. */
    public function servicesPdf()
    {
        $services = Service::orderBy('name')->get();

        $pdf = Pdf::loadView('admin.reports.services-pdf', [
            'services' => $services,
            'generatedAt' => now(),
        ])->setPaper('a4', 'landscape');

        return $pdf->download('laporan-layanan-anubiz-digital.pdf');
    }
}
