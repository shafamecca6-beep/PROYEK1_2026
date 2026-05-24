<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Produk;

class DetailController extends Controller
{
    public function index()
    {
        $produk = Produk::all();

        return view('katalog', compact('produk'));
    }

    public function show($id)
    {
        $produk = Produk::findOrFail($id);

        return view('detail', compact('produk'));
    }
}