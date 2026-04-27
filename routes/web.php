<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PasienController;
use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Halaman beranda (publik)
Route::get('/', [HomeController::class, 'index'])->name('home');

// Autentikasi
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Halaman data pasien (wajib login)
Route::get('/data-pasien', [PasienController::class, 'index'])
    ->middleware('auth')
    ->name('pasien.index');

// Halaman data produk/obat (wajib login)
Route::get('/data-produk', [ProductController::class, 'index'])
    ->middleware('auth')
    ->name('product.index');

