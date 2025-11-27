@extends('layouts.master')

@section('title', 'Penjualan')

@section('content')
<!-- Content Header (Page header) -->
<div class="content-header">
  <div class="container-fluid">
    <div class="row mb-2">
      <div class="col-sm-6">
        <h1 class="m-0">Penjualan</h1>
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
          <div class="col-12">
            <div class="card">
              <div class="card-header">
                <h3 class="card-title">Data Penjualan</h3>
                <div class="card-tools">
                  <a href="{{ route('penjualan.create') }}" class="btn btn-primary btn-sm">
                    <i class="fa fa-plus"></i> Tambah Penjualan
                  </a>
                </div>
              </div>
              <!-- /.card-header -->
              <div class="card-body">
                @if (session('success'))
                  <div class="alert alert-success">{{ session('success') }}</div>
                @endif
                <table class="table table-bordered table-striped">
                  <thead>
                    <tr>
                      <th>ID</th>
                      <th>Tanggal</th>
                      <th>Pelanggan</th>
                      <th>Total Harga</th>
                      <th>Aksi</th>
                    </tr>
                  </thead>
                  <tbody>
                    @foreach ($penjualans as $p)
                      <tr>
                        <td>{{ $p->id_penjualan }}</td>
                        <td>{{ $p->tanggalpenjualan }}</td>
                        <td>{{ $p->pelanggan->nama_pelanggan }}</td>
                        <td>Rp {{ number_format($p->totalharga, 0, ',', '.') }}</td>
                        <td>
                          <a href="{{ route('detailpenjualan.show', $p->id_penjualan) }}" class="btn btn-info btn-sm">
                            <i class="fa fa-eye"></i> Detail
                          </a>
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
  </div>
@endsection
