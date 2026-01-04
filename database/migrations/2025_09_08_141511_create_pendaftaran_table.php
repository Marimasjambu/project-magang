<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePendaftaranTable extends Migration
{
    /**
     *
     * @return void
     */
    public function up()
    {
        Schema::create('pendaftaran', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('kursus_id');

            $table->string('nama');
            $table->string('email');
            $table->string('no_hp');
            $table->date('tanggal_lahir');
            $table->text('alamat');

            $table->integer('jumlah_pertemuan');
            $table->date('tanggal_mulai');
            $table->json('hari'); 
            $table->time('jam');

            $table->json('fasilitas'); 

            $table->string('metode_pembayaran'); 
            $table->integer('jumlah_cicilan')->nullable();

            $table->string('status_pembayaran');

            $table->timestamps();
        });
    }

    /**
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('pendaftaran');
    }
}
