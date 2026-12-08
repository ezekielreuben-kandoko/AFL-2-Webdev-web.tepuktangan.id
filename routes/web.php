<?php

use App\Http\Controllers\AdminAuthController;
use App\Http\Controllers\AdminClientController;
use App\Http\Controllers\ClientController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\InquiryController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| USER (pengunjung website)
|--------------------------------------------------------------------------
| Tampilannya sama untuk semua orang, termasuk admin yang masih login.
*/

Route::get('/', [HomeController::class, 'index'])->name('root');
Route::get('/home', [HomeController::class, 'index'])->name('home');

Route::view('/inquiry', 'main.inquiry')->name('inquiry');
Route::post('/inquiry', [InquiryController::class, 'store'])->name('inquiry.store');

// Daftar klien per kategori, dan halaman detail satu klien (misalnya /gallery/1)
Route::get('/gallery', [ClientController::class, 'index'])->defaults('category', 'gallery')->name('gallery');
Route::get('/gallery/{client}', [ClientController::class, 'show'])->defaults('category', 'gallery')->name('gallery.detail');

Route::get('/photobooth', [ClientController::class, 'index'])->defaults('category', 'photobooth')->name('photobooth');
Route::get('/photobooth/{client}', [ClientController::class, 'show'])->defaults('category', 'photobooth')->name('photobooth.detail');

Route::get('/lumenara', [ClientController::class, 'index'])->defaults('category', 'lumenara')->name('lumenara');
Route::get('/lumenara/{client}', [ClientController::class, 'show'])->defaults('category', 'lumenara')->name('lumenara.detail');

Route::get('/livestreaming', [ClientController::class, 'index'])->defaults('category', 'livestreaming')->name('livestreaming');
Route::get('/livestreaming/{client}', [ClientController::class, 'show'])->defaults('category', 'livestreaming')->name('livestreaming.detail');

/*
|--------------------------------------------------------------------------
| ADMIN
|--------------------------------------------------------------------------
| Login & logout bisa dibuka siapa saja. Halaman /admin/... wajib login.
*/

Route::get('/login', [AdminAuthController::class, 'create'])->name('login');
Route::post('/login', [AdminAuthController::class, 'store'])->name('login.store');
Route::post('/logout', [AdminAuthController::class, 'destroy'])->name('logout');

Route::middleware('auth')->prefix('admin')->name('admin.')->group(function () {
    Route::redirect('/', '/admin/clients')->name('dashboard');

    Route::resource('clients', AdminClientController::class)->except('show');

    Route::get('clients/{client}/assets', [AdminClientController::class, 'assets'])->name('clients.assets');
    Route::post('clients/{client}/assets/sync', [AdminClientController::class, 'syncAssets'])->name('clients.assets.sync');
    Route::delete('assets/{clientAsset}', [AdminClientController::class, 'destroyAsset'])->name('assets.destroy');
});
