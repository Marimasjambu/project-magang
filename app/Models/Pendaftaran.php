<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pendaftaran extends Model
{
    use HasFactory;

    protected $table = 'pendaftaran';

    protected $fillable = [
        'kursus_id',
        'paket_kursus_id',
        'nama',
        'email',
        'no_hp',
        'tanggal_lahir',
        'alamat',
        'jumlah_pertemuan',
        'tanggal_mulai',
        'hari',
        'jam',
        'fasilitas',
        'metode_pembayaran',
        'jumlah_cicilan',
        'status_pembayaran'
    ];

    protected $casts = [
        'hari'           => 'array',
        'fasilitas'      => 'array',
        'tanggal_mulai'  => 'date',
        'tanggal_lahir'  => 'date',
    ];

    
    public function kursus()
    {
        return $this->belongsTo(Kursus::class, 'kursus_id', 'id_kursus');
    }


    public function paket()
    {
        return $this->belongsTo(PaketKursus::class, 'paket_kursus_id', 'id_pkt');
    }

    public function sesi()
    {
        return $this->hasMany(SesiLes::class, 'pendaftaran_id');
    }

    public function detailSiswa()
    {
        return $this->hasOne(DetailSiswa::class, 'pendaftaran_id');
    }

    public function paketKursus()
    {
        return $this->belongsTo(PaketKursus::class, 'paket_kursus_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
