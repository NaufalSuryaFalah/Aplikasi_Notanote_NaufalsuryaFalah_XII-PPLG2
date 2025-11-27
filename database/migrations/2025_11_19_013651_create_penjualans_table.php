<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('penjualans', function (Blueprint $table) {
            $table->id('id_penjualan');
            $table->date('tanggalpenjualan');
            $table->unsignedBigInteger('id_pelanggan');
            $table->integer('totalharga')->default(0);
            $table->timestamps();

            // Foreign key relasi ke tabel pelanggans
            $table->foreign('id_pelanggan')
                ->references('id_pelanggan')
                ->on('pelanggans')
                ->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('penjualans');
    }
};
