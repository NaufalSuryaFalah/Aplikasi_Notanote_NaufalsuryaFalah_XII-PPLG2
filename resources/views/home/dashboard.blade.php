@extends('layouts.master')

@section('title', 'Dashboard')

@section('content')
<!-- Content Header (Page header) -->
<div class="content-header">
  <div class="container-fluid">
    <div class="row mb-2">
      <div class="col-sm-6">
        <h1 class="m-0">Dashboard</h1>
      </div><!-- /.col -->
      <div class="col-sm-6">
        <ol class="breadcrumb float-sm-right">
          <li class="breadcrumb-item"><a href="#">Home</a></li>
          <li class="breadcrumb-item active">Dasboard</li>
        </ol>
      </div><!-- /.col -->
    </div><!-- /.row -->
  </div><!-- /.container-fluid -->
</div>
<!-- /.content-header -->

    <!-- Main content -->
    <section class="content">
      <div class="container-fluid">
        <!-- Small boxes (Stat box) -->
        <div class="row">
          <div class="col-lg-3 col-6">
            <!-- small box -->
            <div class="small-box bg-info">
              <div class="inner">
                <h3>{{ $totalProduk }}</h3>
                <p>Total Produk</p>
              </div>
              <div class="icon">
                <i class="fas fa-box"></i>
              </div>
              <a href="{{ route('produk.index') }}" class="small-box-footer">Lihat Produk <i class="fas fa-arrow-circle-right"></i></a>
            </div>
          </div>
          <!-- ./col -->
          <div class="col-lg-3 col-6">
            <!-- small box -->
            <div class="small-box bg-success">
              <div class="inner">
                <h3>{{ $totalPenjualan }}</h3>
                <p>Total Penjualan</p>
              </div>
              <div class="icon">
                <i class="fas fa-shopping-cart"></i>
              </div>
              <a href="{{ route('penjualan.index') }}" class="small-box-footer">Lihat Penjualan <i class="fas fa-arrow-circle-right"></i></a>
            </div>
          </div>
          <!-- ./col -->
          <div class="col-lg-3 col-6">
            <!-- small box -->
            <div class="small-box bg-warning">
              <div class="inner">
                <h3>{{ $totalPelanggan }}</h3>
                <p>Total Pelanggan</p>
              </div>
              <div class="icon">
                <i class="fas fa-users"></i>
              </div>
              <a href="{{ route('pelanggan.index') }}" class="small-box-footer">Lihat Pelanggan <i class="fas fa-arrow-circle-right"></i></a>
            </div>
          </div>
          <!-- ./col -->
          <div class="col-lg-3 col-6">
            <!-- small box -->
            <div class="small-box bg-danger">
              <div class="inner">
                <h3>{{ $totalStok }}</h3>
                <p>Total Stok</p>
              </div>
              <div class="icon">
                <i class="fas fa-warehouse"></i>
              </div>
              <a href="{{ route('produk.index') }}" class="small-box-footer">Lihat Stok <i class="fas fa-arrow-circle-right"></i></a>
            </div>
          </div>
          <!-- ./col -->
        </div>
        <!-- /.row -->
        <!-- Main row -->
        <div class="row justify-content-center">
          <!-- Left col -->
          <section class="col-lg-6 connectedSortable">
            <!-- Recent Penjualan -->
            <div class="card">
              <div class="card-header">
                <h3 class="card-title">
                  <i class="fas fa-shopping-cart mr-1"></i>
                  Penjualan Terbaru
                </h3>
                <div class="card-tools">
                  <a href="{{ route('penjualan.index') }}" class="btn btn-primary btn-sm">Lihat Semua</a>
                </div>
              </div><!-- /.card-header -->
              <div class="card-body p-0">
                <ul class="list-group list-group-flush">
                  @forelse($recentPenjualan ?? [] as $penjualan)
                    <li class="list-group-item">
                      <div class="d-flex justify-content-between">
                        <div>
                          <strong>{{ $penjualan->pelanggan->nama_pelanggan ?? 'N/A' }}</strong><br>
                          <small class="text-muted">{{ \Carbon\Carbon::parse($penjualan->tanggalpenjualan)->format('d M Y') }}</small>
                        </div>
                        <div class="text-right">
                          <strong>Rp {{ number_format($penjualan->totalharga, 0, ',', '.') }}</strong><br>
                          <small class="text-muted">Diskon: {{ $penjualan->diskon }}%</small>
                        </div>
                      </div>
                    </li>
                  @empty
                    <li class="list-group-item text-center text-muted">Belum ada penjualan</li>
                  @endforelse
                </ul>
              </div><!-- /.card-body -->
            </div>
            <!-- /.card -->

            <!-- Peringatan Stok Rendah -->
            <div class="card">
              <div class="card-header">
                <h3 class="card-title">
                  <i class="fas fa-exclamation-triangle mr-1"></i>
                  Peringatan Stok Rendah
                </h3>
              </div><!-- /.card-header -->
              <div class="card-body p-0">
                <ul class="list-group list-group-flush">
                  @forelse($lowStockProduks as $produk)
                    <li class="list-group-item">
                      <div class="d-flex justify-content-between">
                        <div>
                          <strong>{{ $produk->namaproduk }}</strong>
                        </div>
                        <div class="text-right">
                          <strong class="text-danger">{{ $produk->stok }}</strong><br>
                          <small class="text-muted">Stok Rendah</small>
                        </div>
                      </div>
                    </li>
                  @empty
                    <li class="list-group-item text-center text-muted">Semua produk memiliki stok cukup</li>
                  @endforelse
                </ul>
              </div><!-- /.card-body -->
            </div>
            <!-- /.card -->

            <!-- Daftar Produk dan Stok -->
            <div class="card">
              <div class="card-header">
                <h3 class="card-title">
                  <i class="fas fa-boxes mr-1"></i>
                  Daftar Produk dan Stok
                </h3>

                <div class="card-tools">
                  <a href="{{ route('produk.index') }}" class="btn btn-primary btn-sm">Lihat Semua</a>
                </div>
              </div>
              <!-- /.card-header -->
              <div class="card-body p-0">
                <ul class="list-group list-group-flush">
                  @forelse($produks as $produk)
                    <li class="list-group-item">
                      <div class="d-flex justify-content-between">
                        <div>
                          <strong>{{ $produk->namaproduk }}</strong>
                        </div>
                        <div class="text-right">
                          <strong>{{ $produk->stok }}</strong><br>
                          <small class="text-muted">Stok Tersedia</small>
                        </div>
                      </div>
                    </li>
                  @empty
                    <li class="list-group-item text-center text-muted">Belum ada produk</li>
                  @endforelse
                </ul>
              </div><!-- /.card-body -->
            </div>
            <!-- /.card -->
          </section>
          <!-- /.Left col -->
          <!-- right col (We are only adding the ID to make the widgets sortable)-->
          <section class="col-lg-6 connectedSortable">

            <!-- Stok Overview -->
            <div class="card bg-gradient-primary">
              <div class="card-header border-0">
                <h3 class="card-title">
                  <i class="fas fa-chart-pie mr-1"></i>
                  Overview Stok
                </h3>
                <!-- card tools -->
                <div class="card-tools">
                  <button type="button" class="btn btn-primary btn-sm" data-card-widget="collapse" title="Collapse">
                    <i class="fas fa-minus"></i>
                  </button>
                </div>
                <!-- /.card-tools -->
              </div>
              <div class="card-body">
                <canvas class="chart" id="pie-chart" style="min-height: 250px; height: 250px; max-height: 250px; max-width: 100%;"></canvas>
              </div>
              <!-- /.card-body-->
              <div class="card-footer bg-transparent">
                <div class="row">
                  <div class="col-4 text-center">
                    <div class="text-white">{{ $totalProduk }}</div>
                    <div class="text-white">Total Produk</div>
                  </div>
                  <!-- ./col -->
                  <div class="col-4 text-center">
                    <div class="text-white">{{ $totalStok }}</div>
                    <div class="text-white">Total Stok</div>
                  </div>
                  <!-- ./col -->
                  <div class="col-4 text-center">
                    <div class="text-white">{{ $lowStockProduks->count() }}</div>
                    <div class="text-white">Stok Rendah</div>
                  </div>
                  <!-- ./col -->
                </div>
                <!-- /.row -->
              </div>
            </div>
            <!-- /.card -->
              <!-- /.card-body -->
            </div>
            <!-- /.card -->
          </section>
          <!-- right col -->
        </div>
        <!-- /.row (main row) -->
      </div><!-- /.container-fluid -->
    </section>
    <!-- /.content -->
  </div>
@endsection
