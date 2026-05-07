<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Review extends Model
{
    protected $table = 'review';
    protected $primaryKey = 'id_review';
    public $timestamps = false;
    protected $fillable = [
        'id_user',
        'id_produk',
        'rating',
        'komentar'
        ];
}

