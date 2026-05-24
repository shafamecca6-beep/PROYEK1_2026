<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pesanan extends Model
{
    protected $table = 'pesanan';

    protected $primaryKey = 'id_pesanan';

    public $timestamps = false;

    protected $fillable = [
        'id_user',
        'nama_penerima',
        'no_hp',
        'alamat',
        'kode_pos',
        'metode_pengiriman',
        'ongkos_kirim',
        'total_bayar',
        'tanggal_pesan'
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'id_user');
    }

    public function detailPesanan()
    {
        return $this->hasMany(DetailPesanan::class, 'id_pesanan');
    }

    public function struk()
    {
        return $this->hasOne(Struk::class, 'id_pesanan');
    }
}