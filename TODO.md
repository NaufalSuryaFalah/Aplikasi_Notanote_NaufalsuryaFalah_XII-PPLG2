# TODO: Tambahkan Diskon di Form Tambah Penjualan

## Langkah-langkah:
- [x] Tambahkan form-group untuk input diskon di `resources/views/home/penjualan/create.blade.php` setelah total harga.
- [x] Perbarui JavaScript `calculateTotals` untuk menghitung total harga setelah diskon (total = subtotal * (1 - diskon/100)).
- [x] Test form untuk memastikan diskon diterapkan dengan benar dan tidak melebihi 90%.
