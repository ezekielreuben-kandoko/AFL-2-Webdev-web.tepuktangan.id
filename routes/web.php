<?php

use App\Http\Controllers\AdminAuthController;
use App\Http\Controllers\AdminClientAssetController;
use App\Http\Controllers\AdminClientController;
use App\Http\Controllers\ClientController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\InquiryController;
use Illuminate\Support\Facades\Route;

// Halaman publik: admin otomatis logout saat kembali ke menu utama
Route::middleware('logout.admin.public')->group(function () {
    Route::get('/', [HomeController::class, 'index'])->name('root');
    Route::get('/home', [HomeController::class, 'index'])->name('home');

    Route::view('/inquiry', 'main.inquiry')->name('inquiry');
    Route::post('/inquiry', [InquiryController::class, 'store'])->name('inquiry.store');

    // /gallery, /photobooth, /lumenara, /livestreaming beserta halaman detailnya
    foreach (array_keys(ClientController::CATEGORIES) as $category) {
        Route::get("/{$category}", [ClientController::class, 'index'])
            ->defaults('category', $category)
            ->name($category);

        Route::get("/{$category}/{client}", [ClientController::class, 'show'])
            ->defaults('category', $category)
            ->name("{$category}.detail");
    }
});

// Auth (admin login)
Route::get('/login', [AdminAuthController::class, 'create'])->name('login');
Route::post('/login', [AdminAuthController::class, 'store'])->name('login.store');
Route::post('/logout', [AdminAuthController::class, 'destroy'])->name('logout');

// Admin routes (dilindungi auth + middleware custom)
Route::middleware(['auth', 'log.admin.access'])->group(function () {
    Route::redirect('/admin', '/admin/clients')->name('admin.dashboard');

    Route::resource('admin/clients', AdminClientController::class)
        ->except('show')
        ->names('admin.clients');

    Route::get('/admin/clients/{client}/assets', [AdminClientAssetController::class, 'index'])->name('admin.clients.assets');
    Route::post('/admin/clients/{client}/assets/sync', [AdminClientAssetController::class, 'sync'])->name('admin.clients.assets.sync');
    Route::delete('/admin/assets/{clientAsset}', [AdminClientAssetController::class, 'destroy'])->name('admin.assets.destroy');
});
