<?php

namespace App\Http\Controllers;

use App\Models\Penjualan;
use App\Models\Pelanggan;
use App\Models\Produk;
use App\Models\DetailPenjualan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PenjualanController extends Controller
{
    // Tampilkan daftar penjualan
    public function index()
    {
        $penjualans = Penjualan::with('pelanggan')->get();
        return view('home.penjualan.index', compact('penjualans'));
    }

    // Form tambah penjualan
    public function create()
    {
        $pelanggans = Pelanggan::all();
        $produks = Produk::where('stok', '>', 0)->get();
        return view('home.penjualan.create', compact('pelanggans', 'produks'));
    }

    // Simpan penjualan
    public function store(Request $request)
    {
        $request->validate([
            'id_pelanggan' => 'required|exists:pelanggans,id_pelanggan',
            'tanggal_penjualan' => 'required|date',
            'total_harga' => 'required|numeric|min:0',
            'diskon' => 'required|numeric|min:0|max:90',
        ]);

        DB::transaction(function () use ($request) {
            $penjualan = Penjualan::create([
                'tanggalpenjualan' => $request->tanggal_penjualan,
                'id_pelanggan' => $request->id_pelanggan,
                'totalharga' => $request->total_harga,
                'diskon' => $request->diskon,
            ]);

            // Handle detail penjualans if produks are provided
            if ($request->has('produks')) {
                foreach ($request->produks as $produkData) {
                    if (!empty($produkData['id_produk']) && !empty($produkData['jumlah'])) {
                        DetailPenjualan::create([
                            'id_penjualan' => $penjualan->id_penjualan,
                            'id_produk' => $produkData['id_produk'],
                            'jumlah' => $produkData['jumlah'],
                            'harga' => Produk::find($produkData['id_produk'])->harga,
                            'subtotal' => Produk::find($produkData['id_produk'])->harga * $produkData['jumlah'],
                        ]);

                        // Update stok produk
                        $produk = Produk::find($produkData['id_produk']);
                        $produk->stok -= $produkData['jumlah'];
                        $produk->save();
                    }
                }
            }
        });

        return redirect()->route('penjualan.index')
            ->with('success', 'Penjualan berhasil ditambahkan!');
    }

    // Form edit penjualan
    public function edit($penjualan)
    {
        $penjualan = Penjualan::findOrFail($penjualan);
        $pelanggans = Pelanggan::all();
        return view('home.penjualan.edit', compact('penjualan', 'pelanggans'));
    }

    // Update penjualan
    public function update(Request $request, $penjualan)
    {
        $request->validate([
            'id_pelanggan' => 'required|exists:pelanggans,id_pelanggan',
            'tanggal_penjualan' => 'required|date',
            'total_harga' => 'required|numeric|min:0',
        ]);

        $penjualan = Penjualan::findOrFail($penjualan);
        $penjualan->update($request->all());

        return redirect()->route('penjualan.index')
            ->with('success', 'Data penjualan berhasil diperbarui!');
    }

    // Hapus penjualan
    public function destroy($penjualan)
    {
        $penjualan = Penjualan::findOrFail($penjualan);
        $penjualan->delete();

        return redirect()->route('penjualan.index')
            ->with('success', 'Penjualan berhasil dihapus!');
    }

    // Show detail penjualan
    public function show($penjualan)
    {
        $penjualan = Penjualan::with('pelanggan', 'detailpenjualans.produk')->findOrFail($penjualan);
        return view('home.penjualan.show', compact('penjualan'));
    }
}
