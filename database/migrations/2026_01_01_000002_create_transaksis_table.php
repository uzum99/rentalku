<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('transaksis', function (Blueprint $table) {
            $table->id();
            $table->foreignId('barang_id')->constrained('barangs')->restrictOnDelete();
            $table->string('nama_penyewa');
            $table->unsignedInteger('jumlah');
            $table->unsignedInteger('durasi'); // jumlah hari
            $table->unsignedBigInteger('total_biaya');
            $table->date('tanggal_sewa');
            $table->date('tanggal_kembali')->nullable();
            $table->enum('status', ['disewa', 'dikembalikan'])->default('disewa');
            $table->timestamps();
            $table->index(['status', 'tanggal_sewa']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('transaksis');
    }
};
