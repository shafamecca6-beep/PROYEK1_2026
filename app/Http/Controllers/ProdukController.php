<?php

namespace App\Http\Controllers;
use App\Models\Produk;
use Illuminate\Http\Request;

class ProdukController extends Controller
{
    public function index()
    {
        // Ambil semua data produk
        $produk = Produk::all(); 
        
        // Kirim ke view produk.index
        return view('produk.index', compact('produk'));
    }
}
