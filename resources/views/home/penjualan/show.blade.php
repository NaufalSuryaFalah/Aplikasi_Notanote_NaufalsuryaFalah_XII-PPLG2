@extends('layouts.master')

@section('content')
<div class="container-fluid">

    <div class="card card-primary">
        <div class="card-header">
            <h3 class="card-title">Detail Penjualan</h3>
        </div>

        <form action="{{ route('penjualan.storeDetail', $penjualan->id) }}" method="POST">
            @csrf

            <div class="card-body">

                {{-- PILIH PRODUK --}}
                <div class="row">
                    <div class="col-md-6">
                        <label>Produk</label>
                        <select id="produk" class="form-control">
                            <option value="">-- Pilih Produk --</option>
                            @foreach ($produks as $p)
                                <option value="{{ $p->id }}" data-harga="{{ $p->harga }}">
                                    {{ $p->namaproduk }} - Rp{{ number_format($p->harga) }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-3">
                        <label>Harga (Rp)</label>
                        <input type="number" id="harga" class="form-control" readonly>
                    </div>

                    <div class="col-md-3">
                        <label>Jumlah</label>
                        <input type="number" id="jumlah" class="form-control" min="1" value="1">
                    </div>
                </div>

                <br>

                {{-- SUBTOTAL --}}
                <div class="row">
                    <div class="col-md-3">
                        <label>Subtotal (Rp)</label>
                        <input type="number" id="subtotal" class="form-control" readonly>
                    </div>

                    <div class="col-md-3">
                        <label>&nbsp;</label><br>
                        <button type="button" id="btnTambah" class="btn btn-success">
                            + Tambah Item
                        </button>
                    </div>
                </div>

                <hr>

                {{-- TABEL DETAIL --}}
                <h4>Daftar Item</h4>
                <table class="table table-bordered" id="tabelItem">
                    <thead>
                        <tr class="bg-primary text-white">
                            <th>Produk</th>
                            <th>Harga</th>
                            <th>Jumlah</th>
                            <th>Subtotal</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody></tbody>
                </table>

                {{-- INPUT HIDDEN UNTUK KIRIM DATA --}}
                <input type="hidden" name="items" id="itemsInput">

                {{-- TOTAL --}}
                <div class="text-right">
                    <h3>Total: <span id="totalText">Rp0</span></h3>
                </div>

            </div>

            <div class="card-footer text-right">
                <button class="btn btn-primary">Simpan Transaksi</button>
            </div>

        </form>
    </div>
</div>
@endsection

@section('scripts')
<script>
    let items = [];

    // Ketika memilih produk → autofill harga
    document.getElementById('produk').addEventListener('change', function () {
        let harga = this.options[this.selectedIndex].dataset.harga;
        document.getElementById('harga').value = harga || 0;
        hitungSubtotal();
    });

    // Hitung subtotal otomatis
    function hitungSubtotal() {
        let harga = parseInt(document.getElementById('harga').value || 0);
        let jumlah = parseInt(document.getElementById('jumlah').value || 0);
        document.getElementById('subtotal').value = harga * jumlah;
    }

    document.getElementById('jumlah').addEventListener('input', hitungSubtotal);

    // Tambah item ke tabel
    document.getElementById('btnTambah').addEventListener('click', function () {

        let produkSelect = document.getElementById('produk');
        let produkId = produkSelect.value;
        let namaProduk = produkSelect.options[produkSelect.selectedIndex].text;
        let harga = parseInt(document.getElementById('harga').value || 0);
        let jumlah = parseInt(document.getElementById('jumlah').value || 1);
        let subtotal = harga * jumlah;

        if (!produkId) return alert("Pilih produk!");

        items.push({
            produk_id: produkId,
            nama: namaProduk,
            harga: harga,
            jumlah: jumlah,
            subtotal: subtotal
        });

        renderTabel();
        updateTotal();
    });

    // Render tabel item
    function renderTabel() {
        let tbody = document.querySelector('#tabelItem tbody');
        tbody.innerHTML = '';

        items.forEach((item, i) => {
            tbody.innerHTML += `
                <tr>
                    <td>${item.nama}</td>
                    <td>Rp${item.harga.toLocaleString()}</td>
                    <td>${item.jumlah}</td>
                    <td>Rp${item.subtotal.toLocaleString()}</td>
                    <td>
                        <button type="button" onclick="hapusItem(${i})" class="btn btn-danger btn-sm">Hapus</button>
                    </td>
                </tr>
            `;
        });

        document.getElementById('itemsInput').value = JSON.stringify(items);
    }

    // Hapus item
    function hapusItem(i) {
        items.splice(i, 1);
        renderTabel();
        updateTotal();
    }

    // Hitung total keseluruhan
    function updateTotal() {
        let total = items.reduce((sum, item) => sum + item.subtotal, 0);
        document.getElementById('totalText').innerText = "Rp" + total.toLocaleString();
    }
</script>
@endsection
