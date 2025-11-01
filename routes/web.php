<?php

use App\Http\Controllers\Backend\AdminController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\visitor\AKDPController;
use App\Http\Controllers\visitor\AKAPController;
use App\Http\Controllers\visitor\DalamKotaController;
use App\Http\Controllers\visitor\JadwalController;
use App\Http\Controllers\visitor\HomeController;
use App\Http\Controllers\visitor\BeritaController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/
Route::fallback(function () {
    return response()->view('visitor.404.404', [], 404);
});

Route::get('/', [HomeController::class, 'index']);
Route::get('/berita/{article:slug}', [BeritaController::class, 'show'])->name('berita.show');
Route::get('/search-view-trayek', [DalamKotaController::class, 'searchAngkot'])->name('search-view-trayek');
Route::get('/view-brt', [DalamKotaController::class, 'searchBRT'])->name('search-view-brt');

Route::get('/view-semua-jadwal', [JadwalController::class, 'index']);

Route::get('/dalam-kota', [DalamKotaController::class, 'jadwal']);

Route::get('/view-jadwal-akdp', [AKDPController::class, 'jadwal']);
Route::get('/view-akdp', [AKDPController::class, 'index']);
Route::get('/search-view-akdp', [AKDPController::class, 'search'])->name('search-view-akdp');

Route::get('/view-akap', [AKAPController::class, 'index']);
Route::get('/view-jadwal-akap', [AKAPController::class, 'jadwal']);
Route::get('/search-view-akap', [AKAPController::class, 'search'])->name('search-view-akap');

Route::get('/berita', [BeritaController::class, 'index']);
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

// Route::middleware('auth')->group(function () {
//     Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
//     Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
//     Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
// });

require __DIR__ . '/auth.php';


