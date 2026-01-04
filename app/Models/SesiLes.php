<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SesiLes extends Model
{
    protected $table = 'sesi_les';
    protected $fillable = ['pendaftaran_id', 'tanggal', 'jam_mulai', 'jam_selesai', 'status'];
    protected $casts = ['tanggal' => 'datetime',];
    public function pendaftaran()
    {
        return $this->belongsTo(Pendaftaran::class);
    }

    public function detailSiswa()
    {
        return $this->belongsTo(DetailSiswa::class, 'pendaftaran_id', 'pendaftaran_id');
    }
}
