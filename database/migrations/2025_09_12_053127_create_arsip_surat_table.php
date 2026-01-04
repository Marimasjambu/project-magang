<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{

    public function up(): void
    {
        Schema::create('arsip_surat', function (Blueprint $table) {
            $table->id();
            $table->string('no_surat');
            $table->enum('kategori_surat', ['masuk', 'keluar']);
            $table->date('tanggal_surat');
            $table->string('pengirim')->nullable();
            $table->string('penerima')->nullable();
            $table->string('dari')->nullable();
            $table->string('kepada')->nullable();
            $table->string('perihal');
            $table->text('deskripsi_surat')->nullable();
            $table->date('tanggal_diterima')->nullable();
            $table->string('file_surat')->nullable();
            $table->timestamps();
        });
    }


    public function down(): void
    {
        Schema::dropIfExists('arsip_surat');
    }
};
