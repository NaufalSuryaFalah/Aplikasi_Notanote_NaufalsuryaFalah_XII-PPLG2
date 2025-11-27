<?php

namespace App\Http\Controllers;

use App\Models\Pelanggan;
use Illuminate\Http\Request;

class PelangganController extends Controller
{
    // Tampilkan daftar pelanggan
    public function index()
    {
        $pelanggans = Pelanggan::all();
        return view('home.pelanggan.index', compact('pelanggans'));
    }

    // Form tambah pelanggan
    public function create()
    {
        return view('home.pelanggan.tambah');
    }

    // Simpan pelanggan
    public function store(Request $request)
    {
        $request->validate([
            'nama_pelanggan' => 'required',
            'nomortelepon' => 'nullable',
            'alamat' => 'nullable'
        ]);

        Pelanggan::create($request->all());

        return redirect()->route('pelanggan.index')
            ->with('success', 'Pelanggan berhasil ditambahkan!');
    }

    // Form edit pelanggan
    public function edit($pelanggan)
    {
        $pelanggan = Pelanggan::findOrFail($pelanggan);
        return view('home.pelanggan.edit', compact('pelanggan'));
    }

    // Update pelanggan
    public function update(Request $request, $pelanggan)
    {
        $request->validate([
            'nama_pelanggan' => 'required',
            'nomortelepon' => 'nullable',
            'alamat' => 'nullable'
        ]);

        $pelanggan = Pelanggan::findOrFail($pelanggan);
        $pelanggan->update($request->all());

        return redirect()->route('pelanggan.index')
            ->with('success', 'Data pelanggan berhasil diperbarui!');
    }

    // Hapus pelanggan
    public function destroy($pelanggan)
    {
        $pelanggan = Pelanggan::findOrFail($pelanggan);
        $pelanggan->delete();

        return redirect()->route('pelanggan.index')
            ->with('success', 'Pelanggan berhasil dihapus!');
    }
}
