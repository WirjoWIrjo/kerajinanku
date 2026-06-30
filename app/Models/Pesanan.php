<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pesanan extends Model
{
    protected $fillable = ['nama_pelanggan', 'produk_id', 'jumlah', 'tanggal_pesanan'];

    protected $casts = [
        'tanggal_pesanan' => 'date',
    ];

    public function produk()
    {
        return $this->belongsTo(Produk::class);
    }

    public function getTotalAttribute()
    {
        return $this->produk->harga * $this->jumlah;
    }
}
