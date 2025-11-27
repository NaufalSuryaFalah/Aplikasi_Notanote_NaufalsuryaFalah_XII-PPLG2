<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use App\Models\Penjualan;
use App\Models\Pelanggan;
use App\Models\DetailPenjualan;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $totalProduk = Produk::count();
        $totalPenjualan = Penjualan::count();
        $totalPelanggan = Pelanggan::count();
        $totalStok = Produk::sum('stok');
        $produks = Produk::select('namaproduk', 'stok')->get();
        $lowStockProduks = Produk::where('stok', '<', 10)->get(); // Low stock threshold: less than 10
        $recentPenjualan = Penjualan::with('pelanggan')->latest()->take(5)->get();

        return view('home.dashboard', compact('totalProduk', 'totalPenjualan', 'totalPelanggan', 'totalStok', 'produks', 'lowStockProduks', 'recentPenjualan'));
    }
}
