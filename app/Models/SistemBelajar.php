<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SistemBelajar extends Model
{
    protected $table = 'sistem_belajar';

    protected $fillable = [
        'jenis',
    ];

    public function paketKursuses()
    {
        return $this->hasMany(PaketKursus::class, 'sistem_belajar_id', 'id');
    }
}
