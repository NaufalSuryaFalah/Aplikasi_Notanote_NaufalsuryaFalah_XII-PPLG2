<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Penjualan; // ⬅ WAJIB! supaya relasi tidak error

class Pelanggan extends Model
{
    protected $table = 'pelanggans';
    protected $primaryKey = 'id_pelanggan';

    protected $fillable = [
        'nama_pelanggan',
        'alamat',
        'nomortelepon'
    ];

    // Relasi: 1 Pelanggan memiliki banyak Penjualan
    public function penjualans()
    {
        return $this->hasMany(Penjualan::class, 'id_pelanggan');
    }
}
