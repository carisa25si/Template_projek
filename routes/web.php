<?php

use App\Http\Controllers\QuestionController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\GuestController;
use App\Http\Controllers\PelangganController;
use App\Http\Controllers\ProdukController;
use App\Http\Controllers\DiskonController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\KatalogController;
use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;



Route::get('/', function () {
    return view('welcome');
});

Route::get('/question', function () {
    return view('home');
});

Route::post('/question/store', [QuestionController::class, 'store'])->name('question.store');

// route guest (Home, Login, Register)
Route::get('/guest', [GuestController::class, 'index'])->name('home');

// hanya untuk yang BELUM login (jika sudah login, diarahkan ke dashboard)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.attempt');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.store');
});

<<<<<<< HEAD
// hanya untuk yang SUDAH login (jika belum, diarahkan ke halaman login)
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // route admin
    Route::get('/admin', [AdminController::class, 'index'])->name('dashboard');

    // route resource admin (CRUD): URL /admin/pelanggan, /admin/produk, /admin/diskon, /admin/user, /admin/kategori, /admin/katalog
    // nama route tetap: pelanggan.index, produk.create, diskon.edit, dst.
    Route::prefix('admin')->group(function () {
        Route::resource('pelanggan', PelangganController::class);
        Route::resource('produk', ProdukController::class);
        Route::resource('diskon', DiskonController::class);
        Route::resource('user', UserController::class);

        // CRUD baru yang saling berelasi (katalogs.kategori_id -> kategoris.id)
        // dan datanya tampil di halaman Guest:
        Route::resource('kategori', KategoriController::class)->except('show'); // Query Builder
        Route::resource('katalog', KatalogController::class)->except('show');   // Eloquent
    });
});
=======
//route guest
Route::get('/guest',[GuestController::class,'index'])->name('guest');

Route::prefix('guest')->group(function () {
    Route::resource('login', LoginController::class);
});


>>>>>>> 3d94094d29a0be5ca8a99ee5eb1c419cd01967b5
