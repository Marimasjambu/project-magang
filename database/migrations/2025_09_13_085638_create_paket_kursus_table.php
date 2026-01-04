<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{

    public function up(): void
    {
        Schema::create('paket_kursus', function (Blueprint $table) {
            $table->id('id_pkt');
            $table->foreignId('kursus_id')
                ->constrained('kursus', 'id_kursus')
                ->onDelete('cascade');
            $table->foreignId('sistem_belajar_id')
                ->constrained('sistem_belajar', 'id')
                ->onDelete('cascade');
            $table->string('jenis_paket');
            $table->enum('level', ['basic', 'advance', 'professional'])->nullable();
            $table->unsignedSmallInteger('jml_pertemuan');
            $table->unsignedInteger('harga');
            $table->timestamps();
            $table->index(['kursus_id', 'sistem_belajar_id']);
        });
    }


    public function down(): void
    {
        Schema::dropIfExists('paket_kursus');
    }
};
