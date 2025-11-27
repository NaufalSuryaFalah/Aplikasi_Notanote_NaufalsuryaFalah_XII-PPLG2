@extends('layouts.master')

@section('title', 'Tambah Detail Penjualan')

@section('content')
<!-- Content Header (Page header) -->
<div class="content-header">
  <div class="container-fluid">
    <div class="row mb-2">
      <div class="col-sm-6">
        <h1 class="m-0">Tambah Detail Penjualan</h1>
      </div><!-- /.col -->
      <div class="col-sm-6">
        <ol class="breadcrumb float-sm-right">
          <li class="breadcrumb-item"><a href="{{ route('detailpenjualan.index') }}">Detail Penjualan</a></li>
          <li class="breadcrumb-item active">Tambah</li>
        </ol>
      </div><!-- /.col -->
    </div><!-- /.row -->
  </div><!-- /.container-fluid -->
</div>
<!-- /.content-header -->

<!-- Main content -->
<section class="content">
  <div class="container-fluid">
    <div class="row">
      <div class="col-md-12">
        <div class="card card-primary">
          <div class="card-header">
            <h3 class="card-title">Form Tambah Detail Penjualan</h3>
          </div>
          <!-- /.card-header -->
          <!-- form start -->
          <form method="POST" action="{{ route('detailpenjualan.store') }}">
            @csrf
            <div class="card-body">
              <div class="form-group">
                <label for="id_penjualan">Penjualan</label>
                <select class="form-control" id="id_penjualan" name="id_penjualan" required>
                  <option value="">Pilih Penjualan</option>
                  @foreach($penjualans as $penjualan)
                  <option value="{{ $penjualan->id }}">{{ $penjualan->id }} - {{ $penjualan->pelanggan->nama ?? 'N/A' }}</option>
                  @endforeach
                </select>
              </div>
              <div class="form-group">
                <label for="id_produk">Produk</label>
                <select class="form-control" id="produk_id" name="id_produk" required>
                  <option value="">Pilih Produk</option>
                  @foreach($produks as $produk)
                  <option value="{{ $produk->id }}" data-harga="{{ $produk->harga }}">{{ $produk->namaproduk }}</option>
                  @endforeach
                </select>
              </div>
              <div class="form-group">
                <label for="jumlah">Jumlah</label>
                <input type="number" class="form-control" id="jumlah" name="jumlah" placeholder="Masukkan jumlah" required>
              </div>
            </div>
            <!-- /.card-body -->

            <div class="card-footer">
              <button type="submit" class="btn btn-primary">Simpan</button>
              <a href="{{ route('detailpenjualan.index') }}" class="btn btn-secondary">Batal</a>
            </div>
          </form>
        </div>
        <!-- /.card -->
      </div>
      <!-- /.col -->
    </div>
    <!-- /.row -->
  </div><!-- /.container-fluid -->
</section>
<!-- /.content -->
@endsection

@section('scripts')
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(document).ready(function() {
    // Set harga saat produk dipilih
    $('#produk_id').change(function() {
        var selectedOption = $(this).find('option:selected');
        var harga = selectedOption.data('harga');
        $('#harga').val(harga);
        calculateSubtotal();
    });

    // Hitung subtotal saat jumlah atau diskon berubah
    $('#jumlah, #diskon').on('input', function() {
        calculateSubtotal();
    });

    // Fungsi hitung subtotal
    function calculateSubtotal() {
        var harga = parseFloat($('#harga').val()) || 0;
        var jumlah = parseInt($('#jumlah').val()) || 0;
        var diskonPersen = parseFloat($('#diskon').val()) || 0;
        var subtotalSebelumDiskon = harga * jumlah;
        var diskonNominal = subtotalSebelumDiskon * (diskonPersen / 100);
        var subtotal = subtotalSebelumDiskon - diskonNominal;
        $('#subtotal').val(subtotal.toFixed(2));
    }
});
</script>
@endsection
