<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JadwalFasilitas extends Model
{
    protected $table = 'jadwal_fasilitas';
    protected $guarded = [];

    protected $fillable = [
        'barang_id',
        'tanggal',
        'jam_mulai',
        'jam_selesai',
        'judul',
        'keterangan',
        'pendaftaran_id',
        'instruktur_id'
    ];

    public function barang()
    {
        
        return $this->belongsTo(Barang::class, 'barang_id', 'id_barang');
    }

    public function pendaftaran()
    {
        return $this->belongsTo(Pendaftaran::class, 'pendaftaran_id');
    }

    public function instruktur()
    {
        return $this->belongsTo(Instruktur::class, 'instruktur_id');
    }
}
