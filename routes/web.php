<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DiskonController;
use App\Http\Controllers\GuestController;
use App\Http\Controllers\KatalogController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\PelangganController;
use App\Http\Controllers\ProdukController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\QuestionController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/question', function () {
    return view('home');
});

Route::post('/question/store', [QuestionController::class, 'store'])->name('question.store');

// route guest (Home)
Route::get('/guest', [GuestController::class, 'index'])->name('home');

// hanya untuk yang BELUM login (jika sudah login, diarahkan sesuai role)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.attempt');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.store');

    // Google OAuth (Laravel Socialite - Pertemuan 12)
    Route::get('/auth/redirect-google', [AuthController::class, 'redirectToGoogle'])->name('redirect.google');
    Route::get('/google/callback', [AuthController::class, 'handleGoogleCallback'])->name('google.callback');
});

// hanya untuk yang SUDAH login (jika belum, diarahkan ke halaman login)
Route::middleware('checkislogin')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // profil & pengaturan akun (bisa diakses oleh admin maupun guest yang sudah login)
    Route::get('/profile', [ProfileController::class, 'index'])->name('profile.index');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::get('/settings', [ProfileController::class, 'settings'])->name('profile.settings');

    // route admin dashboard & operasional (Super Admin, admin, mitra)
    Route::middleware('checkrole:Super Admin,admin,mitra')->group(function () {
        Route::get('/admin', [AdminController::class, 'index'])->name('dashboard');

        Route::prefix('admin')->group(function () {
            Route::resource('pelanggan', PelangganController::class);
            Route::resource('produk', ProdukController::class);
            Route::resource('diskon', DiskonController::class);

            // CRUD yang saling berelasi (katalogs.kategori_id -> kategoris.id)
            Route::resource('kategori', KategoriController::class)->except('show'); // Query Builder
            Route::resource('katalog', KatalogController::class)->except('show');   // Eloquent
        });
    });

    // pengelolaan user hanya untuk Super Admin / admin
    Route::prefix('admin')->middleware('checkrole:Super Admin,admin')->group(function () {
        Route::resource('user', UserController::class);
    });
});
