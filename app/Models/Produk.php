<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Produk extends Model
{
    protected $table = 'produks';
    protected $primaryKey = 'id_produk';

    protected $fillable = [
        'namaproduk',
        'harga',
        'stok'
    ];

    // Relasi: 1 produk bisa berada di banyak detail penjualan
    public function detailpenjualans()
    {
        return $this->hasMany(DetailPenjualan::class, 'id_produk');
    }
}
