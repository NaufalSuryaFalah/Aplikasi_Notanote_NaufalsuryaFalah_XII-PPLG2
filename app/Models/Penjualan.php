<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Pelanggan;
use App\Models\DetailPenjualan;

class Penjualan extends Model
{
    protected $table = 'penjualans';
    protected $primaryKey = 'id_penjualan';

    protected $fillable = [
        'tanggalpenjualan',
        'id_pelanggan',
        'totalharga',
        'diskon'
    ];

    protected static $rules = [
        'diskon' => 'numeric|min:0|max:90'
    ];

    public function pelanggan()
    {
        return $this->belongsTo(Pelanggan::class, 'id_pelanggan');
    }

    public function detail()
    {
        return $this->hasMany(DetailPenjualan::class, 'id_penjualan');
    }
}
