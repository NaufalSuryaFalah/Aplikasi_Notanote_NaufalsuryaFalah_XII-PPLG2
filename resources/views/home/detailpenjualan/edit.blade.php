@extends('layouts.master')

@section('content')
<div class="container-fluid">

    <div class="card card-primary">
        <div class="card-header">
            <h3 class="card-title">Edit Item Penjualan</h3>
        </div>

        <form action="{{ route('detailpenjualan.update', $detail->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="card-body">

                {{-- PILIH PRODUK --}}
                <div class="form-group">
                    <label for="id_produk">Produk</label>
                    <select name="id_produk" id="id_produk" class="form-control" required>
                        @foreach ($produk as $p)
                            <option value="{{ $p->id }}"
                                data-harga="{{ $p->harga }}"
                                {{ $detail->id_produk == $p->id ? 'selected' : '' }}>
                                {{ $p->namaproduk }} - Rp{{ number_format($p->harga) }}
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- HARGA --}}
                <div class="form-group">
                    <label>Harga</label>
                    <input type="number" id="harga" class="form-control"
                           value="{{ $detail->harga }}" readonly>
                </div>

                {{-- JUMLAH --}}
                <div class="form-group">
                    <label>Jumlah</label>
                    <input type="number" name="jumlah" id="jumlah" class="form-control"
                           value="{{ $detail->jumlah }}" min="1" required>
                </div>

                {{-- SUBTOTAL --}}
                <div class="form-group">
                    <label>Subtotal</label>
                    <input type="number" id="subtotal" class="form-control"
                           value="{{ $detail->subtotal }}" readonly>
                </div>

            </div>

            <div class="card-footer text-right">
                <button class="btn btn-primary">Update Item</button>
            </div>

        </form>
    </div>
</div>
@endsection

@section('scripts')
<script>
    // Autofill harga ketika produk dipilih
    document.getElementById('id_produk').addEventListener('change', function () {
        let harga = this.options[this.selectedIndex].dataset.harga;
        document.getElementById('harga').value = harga || 0;
        hitungSubtotal();
    });

    // Hitung otomatis subtotal
    function hitungSubtotal() {
        let harga = parseInt(document.getElementById('harga').value || 0);
        let jumlah = parseInt(document.getElementById('jumlah').value || 0);
        document.getElementById('subtotal').value = harga * jumlah;
    }

    document.getElementById('jumlah').addEventListener('input', hitungSubtotal);
</script>
@endsection
