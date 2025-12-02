<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Produk extends Model
{
    protected $table = 'produks';

    protected $fillable = [
        'nama',
        'harga', 
        'stok', 
        'gambar', 
        'status', 
        'deskripsi'
    ];

    public function pemesanans() {
        return $this->hasMany(Pemesanan::class);
    }
}
