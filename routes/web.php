<?php

use Illuminate\Support\Facades\Route;
use App\Models\Produk;

// TAMBAHKAN BARIS INI: Supaya Route tahu di mana letak Controller kamu
use App\Http\Controllers\KatalogController;
use App\Http\Controllers\ProdukController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\MasalahKulitController;
use App\Http\Controllers\JenisKulitController;
use App\Http\Controllers\WarnaKulitController;
Route::get('/', function () {
    return view('welcome');
});

// TAMBAHKAN BARIS INI: Papan penunjuk jalan ke halaman katalog
Route::get('/katalog', [KatalogController::class, 'index']);
Route::get('/produk', [ProdukController::class, 'index']);
Route::get('/user', [UserController::class, 'index']);
Route::get('/review', [ReviewController::class, 'index']);
Route::get('/masalah_kulit', [MasalahKulitController::class, 'index']);
Route::get('/jenis_kulit', [JenisKulitController::class, 'index']);
Route::get('/warna_kulit', [WarnaKulitController::class, 'index']);


Route::get('/test', function () {

    $produk = Produk::with('katalog')->get();

    return $produk;

});