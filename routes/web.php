<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\KatalogController;
use App\Http\Controllers\ProdukController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\MasalahKulitController;
use App\Http\Controllers\JenisKulitController;
use App\Http\Controllers\WarnaKulitController;
use App\Http\Controllers\KeranjangController;
use App\Http\Controllers\DetailController;

/*
|--------------------------------------------------------------------------
| WEB ROUTES
|--------------------------------------------------------------------------
*/

/* =========================
   AUTH
========================= */

// halaman awal → login
Route::get('/', function () {
    return view('login');
});

// login
Route::get('/login', function () {
    return view('login');
});

// register
Route::get('/register', function () {
    return view('register');
});

// welcome 
Route::get('/welcome', function () {
    return view('welcome');
});


/* =========================
   HALAMAN USER
========================= */

// katalog produk
Route::get('/katalog', [KatalogController::class, 'index'])
->name('produk.index');

Route::get('/detail/{id}', [DetailController::class, 'show'])
    ->name('produk.detail');

// keranjang
Route::get('/keranjang', [KeranjangController::class, 'index']);

// checkout
Route::get('/checkout', function () {
    return view('checkout');
});

// struk
Route::get('/struk', function () {
    return view('struk');
});


/* =========================
   DATA MASTER
========================= */

Route::get('/produk', [ProdukController::class, 'index']);

Route::get('/produk/{id}', [ProdukController::class, 'kategori']);

Route::get('/user', [UserController::class, 'index']);

Route::get('/review', [ReviewController::class, 'index']);

Route::get('/masalah_kulit', [MasalahKulitController::class, 'index']);

Route::get('/jenis_kulit', [JenisKulitController::class, 'index']);

Route::get('/warna_kulit', [WarnaKulitController::class, 'index']);


/* =========================
   ADMIN
========================= */

// sementara arahkan admin ke welcome
Route::get('/admin-dashboard', function () {
    return view('welcome');
});