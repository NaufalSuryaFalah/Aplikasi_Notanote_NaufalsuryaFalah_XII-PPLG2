<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Pelanggan;

class PelangganSeeder extends Seeder
{
    public function run(): void
    {
        Pelanggan::create([
            'nama_pelanggan' => 'Mr. Abah',
            'alamat' => 'Bandung',
            'nomortelepon' => '081234567890',
        ]);

        Pelanggan::create([
            'nama_pelanggan' => 'Yasa',
            'alamat' => 'Jakarta',
            'nomortelepon' => '081223344556',
        ]);

        Pelanggan::create([
            'nama_pelanggan' => 'Stelle',
            'alamat' => 'Surabaya',
            'nomortelepon' => '081298765432',
        ]);
    }
}
