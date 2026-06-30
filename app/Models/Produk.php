<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Produk extends Model
{
    protected $fillable = ['gambar', 'nama_produk', 'bahan', 'harga', 'pengrajin', 'stok'];
}
