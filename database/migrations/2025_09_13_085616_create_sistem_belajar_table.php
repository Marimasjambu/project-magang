<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{

    public function up(): void
    {
        Schema::create('sistem_belajar', function (Blueprint $table) {
            $table->id();
            $table->enum('jenis', ['regular', 'semiprivate', 'private']);
            $table->timestamps();
        });
    }


    public function down(): void
    {
        Schema::dropIfExists('sistem_belajar');
    }
};
