@extends('layouts.master')

@section('content')
<div class="container-fluid">

    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Tambah Penjualan</h3>
        </div>
        <div class="card-body">
            @if (session('error'))
                <div class="alert alert-danger">{{ session('error') }}</div>
            @endif
            <form action="{{ route('penjualan.store') }}" method="POST">
                @csrf
                <div class="form-group">
                    <label>Tanggal Penjualan</label>
                    <input type="date" name="tanggal_penjualan" class="form-control" value="{{ date('Y-m-d') }}" required>
                </div>
                <div class="form-group mt-3">
                    <label>Pilih Pelanggan</label>
                    <select name="id_pelanggan" class="form-control" required>
                        <option value="">-- Pilih Pelanggan --</option>
                        @foreach ($pelanggans as $p)
                            <option value="{{ $p->id_pelanggan }}">{{ $p->nama_pelanggan }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group mt-3">
                    <label>Produk yang Dibeli</label>
                    <table class="table table-bordered" id="produk-table">
                        <thead>
                            <tr>
                                <th>Produk</th>
                                <th>Jumlah</th>
                                <th>Harga Satuan</th>
                                <th>Subtotal</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody id="produk-body">
                            <tr class="produk-row">
                                <td>
                                    <select name="produks[0][id_produk]" class="form-control produk-select" required>
                                        <option value="">-- Pilih Produk --</option>
                                        @foreach ($produks as $pr)
                                            <option value="{{ $pr->id_produk }}" data-harga="{{ $pr->harga }}" data-stok="{{ $pr->stok }}">{{ $pr->namaproduk }} (Stok: {{ $pr->stok }})</option>
                                        @endforeach
                                    </select>
                                </td>
                                <td>
                                    <input type="number" name="produks[0][jumlah]" class="form-control jumlah-input" min="1" required>
                                </td>
                                <td>
                                    <input type="number" class="form-control harga-input" readonly>
                                </td>
                                <td>
                                    <input type="number" class="form-control subtotal-input" readonly>
                                </td>
                                <td>
                                    <button type="button" class="btn btn-danger remove-row"><i class="fas fa-trash"></i> Hapus</button>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                    <button type="button" class="btn btn-success" id="add-row"><i class="fas fa-plus"></i>Tambah Produk</button>
                </div>
                <div class="form-group mt-3">
                    <label>Total Harga</label>
                    <input type="number" name="total_harga" id="total-harga" class="form-control" readonly>
                </div>
                <div class="form-group mt-3">
                    <label>Diskon (%)</label>
                    <input type="number" name="diskon" id="diskon" class="form-control" min="0" max="90" step="0.01" required>
                </div>
                <button type="submit" class="btn btn-primary mt-4">
                    <i class="fa fa-save"></i> Simpan
                </button>
                <a href="{{ route('penjualan.index') }}" class="btn btn-secondary mt-4">
                    Kembali
                </a>
            </form>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    let rowIndex = 1;

    // Function to calculate subtotal and total
    function calculateTotals() {
        let total = 0;
        document.querySelectorAll('.produk-row').forEach(row => {
            const select = row.querySelector('.produk-select');
            const jumlahInput = row.querySelector('.jumlah-input');
            const hargaInput = row.querySelector('.harga-input');
            const subtotalInput = row.querySelector('.subtotal-input');

            const selectedOption = select.options[select.selectedIndex];
            const harga = selectedOption ? parseFloat(selectedOption.getAttribute('data-harga')) || 0 : 0;
            const jumlah = parseInt(jumlahInput.value) || 0;

            hargaInput.value = harga;
            subtotalInput.value = harga * jumlah;
            total += harga * jumlah;
        });
        const diskon = parseFloat(document.getElementById('diskon').value) || 0;
        const totalAfterDiskon = total * (1 - diskon / 100);
        document.getElementById('total-harga').value = totalAfterDiskon;
    }

    // Add row button
    document.getElementById('add-row').addEventListener('click', function() {
        const tbody = document.getElementById('produk-body');
        const newRow = document.createElement('tr');
        newRow.className = 'produk-row';
        newRow.innerHTML = `
            <td>
                <select name="produks[${rowIndex}][id_produk]" class="form-control produk-select" required>
                    <option value="">-- Pilih Produk --</option>
                    @foreach ($produks as $pr)
                        <option value="{{ $pr->id_produk }}" data-harga="{{ $pr->harga }}" data-stok="{{ $pr->stok }}">{{ $pr->namaproduk }} (Stok: {{ $pr->stok }})</option>
                    @endforeach
                </select>
            </td>
            <td>
                <input type="number" name="produks[${rowIndex}][jumlah]" class="form-control jumlah-input" min="1" required>
            </td>
            <td>
                <input type="number" class="form-control harga-input" readonly>
            </td>
            <td>
                <input type="number" class="form-control subtotal-input" readonly>
            </td>
            <td>
                <button type="button" class="btn btn-danger remove-row"><i class="fas fa-trash"></i> Hapus</button>
            </td>
        `;
        tbody.appendChild(newRow);
        rowIndex++;
        attachEvents(newRow);
    });

    // Attach events to row
    function attachEvents(row) {
        const select = row.querySelector('.produk-select');
        const jumlahInput = row.querySelector('.jumlah-input');
        const removeBtn = row.querySelector('.remove-row');

        select.addEventListener('change', calculateTotals);
        jumlahInput.addEventListener('input', calculateTotals);
        removeBtn.addEventListener('click', function() {
            row.remove();
            calculateTotals();
        });
    }

    // Attach events to initial row
    document.querySelectorAll('.produk-row').forEach(attachEvents);

    // Attach event to diskon input
    document.getElementById('diskon').addEventListener('input', calculateTotals);
});
</script>
@endsection
