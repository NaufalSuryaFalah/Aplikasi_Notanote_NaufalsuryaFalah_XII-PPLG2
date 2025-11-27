<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Produk;

class ProdukSeeder extends Seeder
{
    public function run(): void
    {
        Produk::create([
            'namaproduk' => 'Pulpen Hitam',
            'harga' => 3000,
            'stok' => 100,
        ]);

        Produk::create([
            'namaproduk' => 'Buku Tulis',
            'harga' => 5000,
            'stok' => 200,
        ]);

        Produk::create([
            'namaproduk' => 'Pensil 2B',
            'harga' => 2500,
            'stok' => 150,
        ]);

        Produk::create([
            'namaproduk' => 'Penghapus',
            'harga' => 2000,
            'stok' => 80,
        ]);

        Produk::create([
            'namaproduk' => 'Spidol',
            'harga' => 6000,
            'stok' => 60,
        ]);
    }
}
