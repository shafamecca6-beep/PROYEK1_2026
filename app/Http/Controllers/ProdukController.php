<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use App\Models\Katalog;
use Illuminate\Http\Request;

class ProdukController extends Controller
{
    public function index()
    {
        // Ambil semua data produk

         $produk = Produk::with([
    'katalog',
    'jenisKulit',
    'masalahKulit',
    'warnaKulit'
])->get();

        // Kirim ke view produk.index
        dd($produk);
    }

    public function kategori($id)
    {
        $katalog = Katalog::findOrFail($id);

        $produk = Produk::where('id_katalog', $id)->get();

        return view('produk', compact('produk', 'katalog'));
    }
}