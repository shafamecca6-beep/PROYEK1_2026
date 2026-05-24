<?php

namespace App\Http\Controllers;
use App\Models\Katalog;
use Illuminate\Http\Request;

class KatalogController extends Controller
{
    public function index()
    {
        // Mengambil semua data dari tabel katalog
        $katalog = Katalog::all();

        // Mengirim data ke file view (nanti kita buat filenya)
        return view('katalog.index', compact('katalog'));
    }
}
