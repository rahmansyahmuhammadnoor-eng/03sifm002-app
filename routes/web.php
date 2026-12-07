<?php

use App\Http\Controllers\Admin\ArticleController as AdminArticleController;
use App\Http\Controllers\Admin\CompanyProfileController as AdminCompanyProfileController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\GalleryController as AdminGalleryController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Admin\ServiceController as AdminServiceController;
use App\Http\Controllers\ArticleController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\GalleryController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\ServiceController;
use Illuminate\Support\Facades\Route;

// ---------- Halaman publik ----------
Route::get('/', [PageController::class, 'home'])->name('home');
Route::get('/tentang', [PageController::class, 'about'])->name('about');
Route::get('/layanan', [ServiceController::class, 'index'])->name('services.index');
Route::get('/layanan/{slug}', [ServiceController::class, 'show'])->name('services.show');
Route::get('/artikel', [ArticleController::class, 'index'])->name('articles.index');
Route::get('/artikel/{slug}', [ArticleController::class, 'show'])->name('articles.show');
Route::get('/galeri', [GalleryController::class, 'index'])->name('galleries.index');
Route::get('/kontak', [PageController::class, 'contact'])->name('contact');

// ---------- Autentikasi manual (tanpa package auth) ----------
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.attempt');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// ---------- Area admin (dilindungi middleware 'admin') ----------
Route::prefix('admin')->name('admin.')->middleware('admin')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    Route::resource('artikel', AdminArticleController::class)
        ->parameters(['artikel' => 'article'])
        ->names([
            'index' => 'articles.index',
            'create' => 'articles.create',
            'store' => 'articles.store',
            'edit' => 'articles.edit',
            'update' => 'articles.update',
            'destroy' => 'articles.destroy',
        ])
        ->except(['show']);
    Route::get('artikel/pdf', [ReportController::class, 'articlesPdf'])->name('articles.pdf');

    Route::resource('layanan', AdminServiceController::class)
        ->parameters(['layanan' => 'service'])
        ->names([
            'index' => 'services.index',
            'create' => 'services.create',
            'store' => 'services.store',
            'edit' => 'services.edit',
            'update' => 'services.update',
            'destroy' => 'services.destroy',
        ])
        ->except(['show']);
    Route::get('layanan/pdf', [ReportController::class, 'servicesPdf'])->name('services.pdf');

    Route::resource('galeri', AdminGalleryController::class)
        ->parameters(['galeri' => 'gallery'])
        ->names([
            'index' => 'galleries.index',
            'create' => 'galleries.create',
            'store' => 'galleries.store',
            'edit' => 'galleries.edit',
            'update' => 'galleries.update',
            'destroy' => 'galleries.destroy',
        ])
        ->except(['show']);

    Route::get('profil', [AdminCompanyProfileController::class, 'edit'])->name('profile.edit');
    Route::put('profil', [AdminCompanyProfileController::class, 'update'])->name('profile.update');
});
