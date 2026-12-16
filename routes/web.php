<?php

use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\ImportController;
use App\Http\Controllers\Admin\ResourceController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PublicContentController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/data', [DashboardController::class, 'index'])->name('dashboard');
Route::get('/data/export.csv', [DashboardController::class, 'export'])->name('dashboard.export');
Route::get('/peta-keamanan-pangan', [DashboardController::class, 'map'])->name('map');
Route::get('/edukasi', [PublicContentController::class, 'education'])->name('education');
Route::get('/edukasi/{slug}', [PublicContentController::class, 'article'])->name('articles.show');
Route::get('/cek-produk', [PublicContentController::class, 'productCheck'])->name('product-check');
Route::get('/bantuan', [PublicContentController::class, 'help'])->name('help');
Route::get('/tentang', [PublicContentController::class, 'about'])->name('about');
Route::post('/masukan', [HomeController::class, 'feedback'])->middleware('throttle:5,10')->name('feedback.store');

Route::middleware('guest')->group(function (): void {
    Route::get('/admin/login', [AuthController::class, 'create'])->name('login');
    Route::post('/admin/login', [AuthController::class, 'store'])->middleware('throttle:6,1')->name('login.store');
});

Route::post('/admin/logout', [AuthController::class, 'destroy'])->middleware('auth')->name('logout');

Route::prefix('admin')->name('admin.')->middleware(['auth', 'admin'])->group(function (): void {
    Route::get('/', [AdminDashboardController::class, 'index'])->name('dashboard');
    Route::get('/imports', [ImportController::class, 'index'])->name('imports.index');
    Route::post('/imports', [ImportController::class, 'store'])->middleware('throttle:10,1')->name('imports.store');

    Route::get('/resources/{resource}', [ResourceController::class, 'index'])->where('resource', 'articles|categories|datasets|indicators|regions|sources|admins|feedbacks')->name('resources.index');
    Route::get('/resources/{resource}/create', [ResourceController::class, 'create'])->where('resource', 'articles|categories|datasets|indicators|regions|sources|admins|feedbacks')->name('resources.create');
    Route::post('/resources/{resource}', [ResourceController::class, 'store'])->where('resource', 'articles|categories|datasets|indicators|regions|sources|admins|feedbacks')->name('resources.store');
    Route::get('/resources/{resource}/{record}/edit', [ResourceController::class, 'edit'])->where('resource', 'articles|categories|datasets|indicators|regions|sources|admins|feedbacks')->whereNumber('record')->name('resources.edit');
    Route::put('/resources/{resource}/{record}', [ResourceController::class, 'update'])->where('resource', 'articles|categories|datasets|indicators|regions|sources|admins|feedbacks')->whereNumber('record')->name('resources.update');
    Route::delete('/resources/{resource}/{record}', [ResourceController::class, 'destroy'])->where('resource', 'articles|categories|datasets|indicators|regions|sources|admins|feedbacks')->whereNumber('record')->name('resources.destroy');
});
