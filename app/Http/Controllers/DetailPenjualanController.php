<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Penjualan;
use App\Models\DetailPenjualan;
use App\Models\Produk;
use Illuminate\Support\Facades\DB;

class DetailPenjualanController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $detailpenjualans = DetailPenjualan::with('produk', 'penjualan')->get();
        return view('home.detailpenjualan.index', compact('detailpenjualans'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $produks = Produk::all();
        $penjualans = Penjualan::all();
        return view('home.detailpenjualan.tambah', compact('produks', 'penjualans'));
    }

    /**
     * Display the specified resource.
     */
    public function show($id_penjualan)
    {
        $detailpenjualans = DetailPenjualan::with('produk', 'penjualan')->where('id_penjualan', $id_penjualan)->get();
        return view('home.detailpenjualan.index', compact('detailpenjualans'));
    }

    /**
     * Simpan detail penjualan (dari halaman tambah item)
     */
    public function store(Request $request, $id_penjualan)
    {
        $request->validate([
            'items' => 'required'
        ]);

        // Ambil data penjualan
        $penjualan = Penjualan::findOrFail($id_penjualan);

        // Decode JSON dari view
        $items = json_decode($request->items, true);

        if (!$items || count($items) == 0) {
            return back()->with('error', 'Item penjualan tidak boleh kosong!');
        }

        DB::transaction(function () use ($items, $penjualan) {

            $total = 0;

            foreach ($items as $item) {

                $produk = Produk::find($item['produk_id']);

                if (!$produk) {
                    throw new \Exception("Produk dengan ID {$item['produk_id']} tidak ditemukan.");
                }

                // Hitung subtotal (harga * jumlah)
                $subtotal = $item['harga'] * $item['jumlah'];

                // Simpan detail
                DetailPenjualan::create([
                    'id_penjualan' => $penjualan->id,
                    'id_produk'    => $item['produk_id'],
                    'harga'        => $item['harga'],
                    'jumlah'       => $item['jumlah'],
                    'subtotal'     => $subtotal,
                ]);

                // Tambahkan ke total keseluruhan
                $total += $subtotal;
            }

            // Update total ke tabel penjualan
            $penjualan->update([
                'total' => $total
            ]);
        });

        return redirect()
            ->route('penjualan.show', $penjualan->id)
            ->with('success', 'Detail penjualan berhasil disimpan!');
    }



    /**
     * EDIT DETAIL PENJUALAN
     */
    public function edit($id)
    {
        $detail = DetailPenjualan::findOrFail($id);
        $produk = Produk::all();

        return view('home.detailpenjualan.edit', compact('detail', 'produk'));
    }



    /**
     * UPDATE DETAIL PENJUALAN
     */
    public function update(Request $request, $id)
    {
        $detail = DetailPenjualan::findOrFail($id);

        $request->validate([
            'id_produk' => 'required',
            'jumlah'    => 'required|numeric|min:1'
        ]);

        $produk = Produk::findOrFail($request->id_produk);

        // Hitung ulang harga & subtotal
        $harga = $produk->harga;
        $subtotal = $harga * $request->jumlah;

        // Update detail
        $detail->update([
            'id_produk' => $request->id_produk,
            'harga'     => $harga,
            'jumlah'    => $request->jumlah,
            'subtotal'  => $subtotal
        ]);

        // Update total penjualan
        $this->updateTotalPenjualan($detail->id_penjualan);

        return redirect()
            ->route('penjualan.show', $detail->id_penjualan)
            ->with('success', 'Item berhasil diperbarui.');
    }



    /**
     * HAPUS ITEM DETAIL
     */
    public function destroy($id)
    {
        $detail = DetailPenjualan::findOrFail($id);
        $id_penjualan = $detail->id_penjualan;

        $detail->delete();

        // Update total penjualan setelah hapus
        $this->updateTotalPenjualan($id_penjualan);

        return redirect()
            ->route('penjualan.show', $id_penjualan)
            ->with('success', 'Item berhasil dihapus.');
    }



    /**
     * HITUNG TOTAL ULANG
     */
    private function updateTotalPenjualan($id_penjualan)
    {
        $penjualan = Penjualan::findOrFail($id_penjualan);

        $totalBaru = DetailPenjualan::where('id_penjualan', $id_penjualan)
            ->sum('subtotal');

        $penjualan->update([
            'total' => $totalBaru
        ]);
    }
}
