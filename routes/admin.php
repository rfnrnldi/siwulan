<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Backend\BrtController;
use App\Http\Controllers\Backend\AkapController;
use App\Http\Controllers\Backend\AkdpController;
use App\Http\Controllers\Backend\NewsController;
use App\Http\Controllers\Backend\RuteController;
use App\Http\Controllers\Backend\AdminController;
use App\Http\Controllers\Backend\AngkotController;
use App\Http\Controllers\Backend\JadwalController;
use App\Http\Controllers\Backend\NewsTagController;
use App\Http\Controllers\Backend\ProfileController;
use App\Http\Controllers\Backend\ShuttleController;
use App\Http\Controllers\Backend\OperatorController;
use App\Http\Controllers\Backend\NewsCategoryController;
use App\Http\Controllers\Backend\JenisAngkutanController;
use App\Http\Controllers\Backend\AdminManagementController;

/*
|--------------------------------------------------------------------------
| Admin Routes
|--------------------------------------------------------------------------
|
| Di sini adalah tempat untuk mendefinisikan rute khusus admin.
| Semua route di sini sudah otomatis menggunakan middleware 'web', 'auth', dan 'role:admin'
| sesuai dengan konfigurasi di RouteServiceProvider.
|
*/

// Dashboard Admin
Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');

// Manajemen Jenis Angkutan
Route::get('/informasi-angkutan', [JenisAngkutanController::class, 'index'])->name('jenis-angkutan.index');
Route::get('/informasi-angkutan/create', [JenisAngkutanController::class, 'create'])->name('jenis-angkutan.create');
Route::post('/informasi-angkutan', [JenisAngkutanController::class, 'store'])->name('jenis-angkutan.store');
Route::get('/informasi-angkutan/{jenisAngkutan}', [JenisAngkutanController::class, 'show'])->name('jenis-angkutan.show');
Route::get('/informasi-angkutan/{jenisAngkutan}/edit', [JenisAngkutanController::class, 'edit'])->name('jenis-angkutan.edit');
Route::put('/informasi-angkutan/{jenisAngkutan}', [JenisAngkutanController::class, 'update'])->name('jenis-angkutan.update');
Route::delete('/informasi-angkutan/{jenisAngkutan}', [JenisAngkutanController::class, 'destroy'])->name('jenis-angkutan.destroy');

// AKAP
Route::get('/akap', [AkapController::class, 'index'])->name('akap.index');
Route::get('/akap/create', [AkapController::class, 'create'])->name('akap.create');
Route::post('/akap', [AkapController::class, 'store'])->name('akap.store');
Route::get('/akap/search', [AkapController::class, 'search'])->name('akap.search');
Route::get('/akap/{akap}', [AkapController::class, 'show'])->name('akap.show');
Route::get('/akap/{akap}/edit', [AkapController::class, 'edit'])->name('akap.edit');
Route::put('/akap/{akap}', [AkapController::class, 'update'])->name('akap.update');
Route::delete('/akap/{akap}', [AkapController::class, 'destroy'])->name('akap.destroy');

// AKDP
Route::get('/akdp', [AkdpController::class, 'index'])->name('akdp.index');
Route::get('/akdp/create', [AkdpController::class, 'create'])->name('akdp.create');
Route::post('/akdp', [AkdpController::class, 'store'])->name('akdp.store');
Route::get('/akdp/search', [AkdpController::class, 'search'])->name('akdp.search');
Route::get('/akdp/{akdp}', [AkdpController::class, 'show'])->name('akdp.show');
Route::get('/akdp/{akdp}/edit', [AkdpController::class, 'edit'])->name('akdp.edit');
Route::put('/akdp/{akdp}', [AkdpController::class, 'update'])->name('akdp.update');
Route::delete('/akdp/{akdp}', [AkdpController::class, 'destroy'])->name('akdp.destroy');

// Angkot
Route::get('/angkot', [AngkotController::class, 'index'])->name('angkot.index');
Route::get('/angkot/create', [AngkotController::class, 'create'])->name('angkot.create');
Route::post('/angkot', [AngkotController::class, 'store'])->name('angkot.store');
Route::get('/angkot/search', [AngkotController::class, 'search'])->name('angkot.search');
Route::get('/angkot/{angkot}', [AngkotController::class, 'show'])->name('angkot.show');
Route::get('/angkot/{angkot}/edit', [AngkotController::class, 'edit'])->name('angkot.edit');
Route::put('/angkot/{angkot}', [AngkotController::class, 'update'])->name('angkot.update');
Route::delete('/angkot/{angkot}', [AngkotController::class, 'destroy'])->name('angkot.destroy');

// BRT
Route::prefix('brt')->name('brt.')->group(function () {
    Route::get('/', [BrtController::class, 'index'])->name('index');
    Route::get('/create', [BrtController::class, 'create'])->name('create');
    Route::post('/', [BrtController::class, 'store'])->name('store');
    Route::get('/search', [BrtController::class, 'search'])->name('search');
    Route::get('/{brt}', [BrtController::class, 'show'])->name('show');
    Route::get('/{brt}/edit', [BrtController::class, 'edit'])->name('edit');
    Route::put('/{brt}', [BrtController::class, 'update'])->name('update');
    Route::delete('/{brt}', [BrtController::class, 'destroy'])->name('destroy');
});


Route::prefix('shuttle')->name('shuttle.')->group(function () {
    Route::get('/', [ShuttleController::class, 'index'])->name('index');
    Route::get('/create', [ShuttleController::class, 'create'])->name('create');
    Route::post('/', [ShuttleController::class, 'store'])->name('store');
    Route::get('/search', [ShuttleController::class, 'search'])->name('search');
    Route::get('/{shuttle}', [ShuttleController::class, 'show'])->name('show');
    Route::get('/{shuttle}/edit', [ShuttleController::class, 'edit'])->name('edit');
    Route::put('/{shuttle}', [ShuttleController::class, 'update'])->name('update');
    Route::delete('/{shuttle}', [ShuttleController::class, 'destroy'])->name('destroy');
});

Route::prefix('blog')->name('blog.')->group(function () {

    // Articles Management
    Route::get('/articles', [NewsController::class, 'index'])->name('articles.index');
    Route::get('/articles/create', [NewsController::class, 'create'])->name('articles.create');
    Route::post('/articles', [NewsController::class, 'store'])->name('articles.store');
    Route::get('/articles/{article}', [NewsController::class, 'show'])->name('articles.show');
    Route::get('/articles/{article}/edit', [NewsController::class, 'edit'])->name('articles.edit');
    Route::put('/articles/{article}', [NewsController::class, 'update'])->name('articles.update');
    Route::delete('/articles/{article}', [NewsController::class, 'destroy'])->name('articles.destroy');
    Route::patch('/articles/{article}/toggle-featured', [NewsController::class, 'toggleFeatured'])->name('articles.toggle-featured');

    // Categories Management
    Route::get('/categories', [NewsCategoryController::class, 'index'])->name('categories.index');
    Route::post('/categories', [NewsCategoryController::class, 'store'])->name('categories.store');
    Route::put('/categories/{category}', [NewsCategoryController::class, 'update'])->name('categories.update');
    Route::delete('/categories/{category}', [NewsCategoryController::class, 'destroy'])->name('categories.destroy');

    // Tags Management
    Route::get('/tags', [NewsTagController::class, 'index'])->name('tags.index');
    Route::post('/tags', [NewsTagController::class, 'store'])->name('tags.store');
    Route::put('/tags/{tag}', [NewsTagController::class, 'update'])->name('tags.update');
    Route::delete('/tags/{tag}', [NewsTagController::class, 'destroy'])->name('tags.destroy');

});

Route::prefix('profile')->name('profile.')->group(function () {
    Route::get('/', [ProfileController::class, 'index'])->name('index');
    Route::put('/', [ProfileController::class, 'updateProfile'])->name('update');
    Route::put('/password', [ProfileController::class, 'updatePassword'])->name('password');
    Route::post('/avatar', [ProfileController::class, 'updateAvatar'])->name('avatar');
});
