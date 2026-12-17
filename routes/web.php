<?php

use App\Http\Controllers\Admin\CategoryController as AdminCategoryController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\InformationController as AdminInformationController;
use App\Http\Controllers\Admin\ProductModerationController as AdminProductModerationController;
use App\Http\Controllers\Admin\UmkmValidationController as AdminUmkmValidationController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PublicController;
use App\Http\Controllers\Umkm\DashboardController as UmkmDashboardController;
use App\Http\Controllers\Umkm\EventController as UmkmEventController;
use App\Http\Controllers\Umkm\ProductController as UmkmProductController;
use App\Http\Controllers\Umkm\ProfileController as UmkmProfileController;
use Illuminate\Support\Facades\Route;

// 1. MODUL PENGUNJUNG (PUBLIC FACING - TANPA LOGIN)
Route::get('/', [PublicController::class, 'index'])->name('public.index');
Route::get('/geojson/umkm', [PublicController::class, 'geojsonUmkm'])->name('api.geojson.umkm');
Route::get('/katalog', [PublicController::class, 'katalog'])->name('public.katalog');
Route::get('/katalog/{slug}', [PublicController::class, 'detailProduk'])->name('public.produk.detail');
Route::get('/informasi', [PublicController::class, 'informasi'])->name('public.informasi');
Route::get('/informasi/{slug}', [PublicController::class, 'detailInformasi'])->name('public.informasi.detail');

// 2. AUTENTIKASI ADMIN & PEMILIK UMKM
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// 3. MODUL ADMIN (PENGURUS PAGUYUBAN)
Route::prefix('admin')->name('admin.')->middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
    Route::resource('categories', AdminCategoryController::class)->except(['create', 'show', 'edit']);
    Route::get('/validasi-umkm', [AdminUmkmValidationController::class, 'index'])->name('umkm.index');
    Route::patch('/validasi-umkm/{user}/approve', [AdminUmkmValidationController::class, 'approve'])->name('umkm.approve');
    Route::patch('/validasi-umkm/{user}/reject', [AdminUmkmValidationController::class, 'reject'])->name('umkm.reject');
    Route::get('/moderasi-produk', [AdminProductModerationController::class, 'index'])->name('products.index');
    Route::patch('/moderasi-produk/{product}/toggle', [AdminProductModerationController::class, 'toggleVisibility'])->name('products.toggle');
    Route::delete('/moderasi-produk/{product}', [AdminProductModerationController::class, 'destroy'])->name('products.destroy');
    Route::resource('informations', AdminInformationController::class)->except(['show']);
});

// 4. MODUL PEMILIK UMKM
Route::prefix('umkm')->name('umkm.')->middleware(['auth', 'role:umkm'])->group(function () {
    Route::get('/dashboard', [UmkmDashboardController::class, 'index'])->name('dashboard');
    Route::get('/profil-toko', [UmkmProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profil-toko', [UmkmProfileController::class, 'update'])->name('profile.update');
    Route::resource('products', UmkmProductController::class)->except(['show']);
    Route::get('/informasi-event', [UmkmEventController::class, 'index'])->name('events.index');
    Route::post('/informasi-event/{information}/partisipasi', [UmkmEventController::class, 'respond'])->name('events.respond');
});