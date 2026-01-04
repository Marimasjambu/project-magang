<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PaketKursus extends Model
{
    protected $table = 'paket_kursus';
    protected $primaryKey = 'id_pkt';

    protected $fillable = [
        'kursus_id',
        'sistem_belajar_id',
        'jenis_paket',
        'level',
        'jml_pertemuan',
        'harga',
    ];

    public function kursus()
    {
        return $this->belongsTo(Kursus::class, 'kursus_id', 'id_kursus');
    }

    public function sistemBelajar()
    {
        return $this->belongsTo(SistemBelajar::class, 'sistem_belajar_id', 'id');
    }

    public function pendaftarans()
    {
        return $this->hasMany(Pendaftaran::class, 'paket_kursus_id', 'id_pkt');
    }
}
