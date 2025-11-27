<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DetailPenjualan extends Model
{
    protected $table = 'detail_penjualans';
    protected $primaryKey = 'id_detail';

    protected $fillable = [
        'id_penjualan',
        'id_produk',
        'harga',
        'jumlah',
        'subtotal',
    ];

    // Relasi: 1 detail penjualan milik 1 penjualan
    public function penjualan()
    {
        return $this->belongsTo(Penjualan::class, 'id_penjualan');
    }

    // Relasi: 1 detail penjualan milik 1 produk
    public function produk()
    {
        return $this->belongsTo(Produk::class, 'id_produk');
    }
}
