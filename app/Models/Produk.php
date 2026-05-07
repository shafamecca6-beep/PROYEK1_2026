<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Produk extends Model
{
    protected $table = 'produk';
    protected $primaryKey = 'id_produk';
    public $timestamps = false;
    protected $fillable = [
    'id_jenis_kulit', 
    'id_katalog',
    'id_masalah_kulit', 
    'id_warna_kulit', 
    'deskripsi_produk',
    'harga', 
    'stock', 
    'brand'
    ];

    public function jenisKulit()
{
    return $this->belongsTo(JenisKulit::class, 'id_jenis_kulit');
}

public function katalog()
{
    return $this->belongsTo(Katalog::class, 'id_katalog');
}

public function masalahKulit()
{
    return $this->belongsTo(MasalahKulit::class, 'id_masalah_kulit');
}

public function warnaKulit()
{
    return $this->belongsTo(WarnaKulit::class, 'id_warna_kulit');
}}
