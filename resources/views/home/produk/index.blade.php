@extends('layouts.master')

@section('title', 'Produk')

@section('content')
<!-- Content Header (Page header) -->
<div class="content-header">
  <div class="container-fluid">
    <div class="row mb-2">
      <div class="col-sm-6">
        <h1 class="m-0">Produk</h1>
      </div><!-- /.col -->
      <div class="col-sm-6">
        <ol class="breadcrumb float-sm-right">
          <li class="breadcrumb-item"><a href="#">Home</a></li>
          <li class="breadcrumb-item active">Produk</li>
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
      <div class="col-md-10 offset-md-1">
        <div class="card">
          <div class="card-header">
            <h3 class="card-title">Data Produk</h3>
            <div class="card-tools">
              <a href="{{ route('produk.create') }}" class="btn btn-primary btn-sm">
                <i class="fas fa-plus"></i> Tambah Produk
              </a>
            </div>
          </div>
          <!-- /.card-header -->
          <div class="card-body">
            <table id="example1" class="table table-bordered table-striped">
              <thead>
                <tr>
                  <th>ID</th>
                  <th>Nama Produk</th>
                  <th>Harga</th>
                  <th>Stok</th>
                  <th>Aksi</th>
                </tr>
              </thead>
<tbody>
    @foreach($produk as $p)
    <tr>
      <td>{{ $p->id_produk }}</td>
      <td>{{ $p->namaproduk }}</td>
      <td>Rp {{ number_format($p->harga, 0, ',', '.') }}</td>
      <td>{{ $p->stok }}</td>
      <td>
        <a href="{{ route('produk.edit', $p->id_produk) }}" class="btn btn-warning btn-sm"><i class="fas fa-pen to square"></i> Edit</a>
        <form method="POST" action="{{ route('produk.destroy', $p->id_produk) }}" style="display: inline;">
          @csrf
          @method('DELETE')
          <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Apakah Anda yakin?')">
           <i class="fas fa-trash"></i> Hapus
          </button>
        </form>
      </td>
    </tr>
    @endforeach
</tbody>

            </table>
          </div>
          <!-- /.card-body -->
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
