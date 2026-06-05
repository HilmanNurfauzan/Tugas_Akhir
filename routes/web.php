<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\PasienController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Auth\GoogleAuthController;
use Illuminate\Support\Facades\Route;

// Google SSO Routes
Route::get('/auth/google', [GoogleAuthController::class, 'redirectToGoogle'])->name('auth.google');
Route::get('/auth/google/callback', [GoogleAuthController::class, 'handleGoogleCallback']);

// Halaman Beranda (publik)
Route::get('/', [HomeController::class, 'index'])->name('home');

// Halaman Dashboard & Profile (wajib login)
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    
    // Halaman Data Pasien (wajib login)
    Route::get('/data-pasien', [PasienController::class, 'index'])->name('pasien.index');
    
    // Halaman Data Produk/Obat (wajib login)
    Route::get('/data-produk', [ProductController::class, 'index'])->name('product.index');
});

// Aksi Pengelolaan Produk (wajib login & role admin)
Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::post('/data-produk/store', [ProductController::class, 'store'])->name('product.store');
    Route::post('/data-produk/{id}/update', [ProductController::class, 'update'])->name('product.update');
    Route::post('/data-produk/{id}/destroy', [ProductController::class, 'destroy'])->name('product.destroy');
});

require __DIR__.'/auth.php';
