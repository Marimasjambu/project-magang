<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     *
     * @return void
     */
    public function up(): void
    {
        Schema::create('barang', function (Blueprint $table) {
            $table->id('id_barang');
            $table->string('nama_barang');
            $table->integer('jumlah');
            $table->enum('kategori_barang', ['ATK', 'elektronik', 'konsumsi', 'kebersihan', 'lainnya']);
            $table->enum('status_kepemilikan', ['pinjam', 'sewa', 'pribadi']);
            $table->enum('kondisi', ['rusak', 'layak']);
            $table->date('tanggal_beli');
            $table->text('spesifikasi')->nullable();
            $table->string('foto')->nullable();
            $table->text('keterangan')->nullable();
            $table->timestamps();
        });
    }

    /**
     *
     * @return void
     */
    public function down(): void
    {
        Schema::dropIfExists('barang');
    }
};
