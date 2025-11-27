@extends('layouts.master')

@section('title', 'Edit Penjualan')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Edit Penjualan</h3>
            </div>
            <div class="card-body">
                <form action="{{ route('penjualan.update', $penjualan) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="form-group">
                        <label for="id_pelanggan">Pelanggan</label>
                        <select name="id_pelanggan" id="id_pelanggan" class="form-control" required>
                            <option value="">Pilih Pelanggan</option>
                            @foreach($pelanggans as $pelanggan)
                                <option value="{{ $pelanggan->id }}" {{ $penjualan->id_pelanggan == $pelanggan->id ? 'selected' : '' }}>{{ $pelanggan->nama_pelanggan }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="tanggalpenjualan">Tanggal Penjualan</label>
                        <input type="date" name="tanggalpenjualan" id="tanggalpenjualan" class="form-control" value="{{ $penjualan->tanggalpenjualan }}" required>
                    </div>
                    <div class="form-group">
                        <label for="totalharga">Total Harga</label>
                        <input type="number" name="totalharga" id="totalharga" class="form-control" step="0.01" value="{{ $penjualan->totalharga }}" required>
                    </div>
                    <button type="submit" class="btn btn-primary">Update</button>
                    <a href="{{ route('penjualan.index') }}" class="btn btn-secondary">Kembali</a>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
