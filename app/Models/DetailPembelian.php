<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DetailPenjualan extends Model
{
    protected $table = 'detailpenjualans';
    protected $primaryKey = 'id_detail';

    protected $fillable = [
        'id_penjualan',
        'id_produk',
        'jumlahproduk',
        'subtotal'
    ];

    // Relasi: Detail belongsTo Penjualan
    public function penjualan()
    {
        return $this->belongsTo(Penjualan::class, 'id_penjualan');
    }

    // Relasi: Detail belongsTo Produk
    public function produk()
    {
        return $this->belongsTo(Produk::class, 'id_produk');
    }
}
