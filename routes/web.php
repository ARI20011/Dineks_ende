<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ResourceController;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

Route::get('/', function () {
    return view('home');
})->name('home');

Route::view('/profil', 'pages.profile')->name('profil');
Route::view('/faskes', 'pages.facilities')->name('faskes');
Route::view('/program', 'pages.programs')->name('program');
Route::view('/berita', 'pages.news')->name('news');
Route::view('/dokumen', 'pages.documents')->name('documents');
Route::view('/kontak', 'pages.contact')->name('contact');
Route::view('/perizinan/sip-sik', 'pages.sip-sik')->name('sip-sik');
Route::view('/rujukan', 'pages.referrals')->name('referrals');

Route::prefix('admin')->name('admin.')->group(function (): void {
    Route::middleware('guest')->group(function (): void {
        Route::get('/login', [AuthController::class, 'create'])->name('login');
        Route::post('/login', [AuthController::class, 'store'])->middleware('throttle:5,1')->name('login.store');
    });

    Route::middleware('auth')->group(function (): void {
        Route::get('/', DashboardController::class)->name('dashboard');
        Route::post('/logout', [AuthController::class, 'destroy'])->name('logout');

        Route::middleware('can:manage-admin')->prefix('resources')->name('resources.')->group(function (): void {
            Route::get('/{resource}', [ResourceController::class, 'index'])->name('index');
            Route::get('/{resource}/create', [ResourceController::class, 'create'])->name('create');
            Route::post('/{resource}', [ResourceController::class, 'store'])->name('store');
            Route::get('/{resource}/{id}/edit', [ResourceController::class, 'edit'])->whereNumber('id')->name('edit');
            Route::put('/{resource}/{id}', [ResourceController::class, 'update'])->whereNumber('id')->name('update');
            Route::delete('/{resource}/{id}', [ResourceController::class, 'destroy'])->whereNumber('id')->name('destroy');
            Route::get('/{resource}/{id}/download', [ResourceController::class, 'download'])->whereNumber('id')->name('download');
        });
    });
});

Route::get('/images/{image}', function (string $image): BinaryFileResponse {
    $images = [
        'dinkes-ende.webp' => resource_path('img/dinkes-ende.webp'),
        'fransisca-nusanumba-ero.jfif' => resource_path('img/fransisca-nusanumba-ero.jfif'),
        'healthcare-team.jpg' => resource_path('img/healthcare-team.jpg'),
        'news-clinic.jpg' => resource_path('img/news-clinic.jpg'),
        'news-community.jpg' => resource_path('img/news-community.jpg'),
        'news-family.jpg' => resource_path('img/news-family.jpg'),
    ];

    abort_unless(isset($images[$image]), 404);

    return response()->file($images[$image], [
        'Cache-Control' => 'public, max-age=604800',
    ]);
})->name('images.show');
