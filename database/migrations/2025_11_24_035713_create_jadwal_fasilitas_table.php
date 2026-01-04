<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('jadwal_fasilitas', function (Blueprint $t) {
            $t->id();
            $t->unsignedBigInteger('barang_id');  
            $t->date('tanggal');
            $t->time('jam_mulai')->nullable();
            $t->time('jam_selesai')->nullable();
            $t->string('judul');
            $t->text('keterangan')->nullable();
            $t->unsignedBigInteger('pendaftaran_id')->nullable();
            $t->unsignedBigInteger('instruktur_id')->nullable();
            $t->timestamps();

            
            $t->foreign('barang_id')->references('id_barang')->on('barang')->cascadeOnDelete();
            $t->foreign('pendaftaran_id')->references('id')->on('pendaftaran')->nullOnDelete();
            $t->foreign('instruktur_id')->references('id')->on('instrukturs')->nullOnDelete();

            $t->index(['barang_id', 'tanggal']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('jadwal_fasilitas');
    }
};
