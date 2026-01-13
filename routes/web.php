<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\PanganController;
use App\Http\Controllers\DistribusiController;
use App\Http\Controllers\LaporanController;

Route::get('/', function () {
    return redirect()->route('login');
});
Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
Route::post('/produk', [ProductController::class, 'store']);

// Route tanpa login
Route::get('/login', [LoginController::class, 'showLogin'])->name('login');
Route::post('/login', [LoginController::class, 'authenticate']);

// Route login
Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/pangan', [ProductController::class, 'index'])->name('pangan.index');
    Route::get('/distribusi', [DistribusiController::class, 'index'])->name('distribusi.index');
    Route::post('/distribusi', [DistribusiController::class, 'store'])->name('distribusi.store');
    Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan.index');

    Route::post('/produk', [ProductController::class, 'store']);
    Route::delete('/produk/{id}', [ProductController::class, 'destroy'])->name('produk.destroy');
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

    Route::get('/pangan', [PanganController::class, 'index'])->name('pangan.index');
    Route::put('/pangan/{id}', [PanganController::class, 'update'])->name('pangan.update');
    Route::delete('/pangan/{id}', [PanganController::class, 'destroy'])->name('pangan.destroy');

    Route::get('/laporan/export', [LaporanController::class, 'export'])->name('laporan.export');

    Route::get('/profile', [App\Http\Controllers\ProfileController::class, 'index'])->name('profile.index');
    Route::post('/profile', [App\Http\Controllers\ProfileController::class, 'update'])->name('profile.update');
});
