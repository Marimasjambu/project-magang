<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DetailSiswa extends Model
{
    protected $table = 'detail_siswa';
    protected $primaryKey = 'id_siswa';

    protected $fillable = [
        'pendaftaran_id',
        'nis',
        'nama_ortu',
        'ijasah',
        'status',
        'user_id',
        'instruktur_id',
        'nilai',
        'nilai_sikap',
        'nilai_tugas',
        'nilai_teori',
        'nilai_praktik',
    ];

    public function pendaftaran()
    {
        return $this->belongsTo(Pendaftaran::class, 'pendaftaran_id');
    }

    public function paketKursus()
    {
        return $this->belongsTo(PaketKursus::class, 'paket_kursus_id');
    }

    public function instruktur()
    {
        return $this->belongsTo(Instruktur::class, 'instruktur_id');
    }


    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function sertifikat()
    {
        return $this->hasOne(Sertifikat::class, 'detail_siswa_id', 'id_siswa');
    }

    public function getAuthIdentifierName()
    {
        return 'nis';
    }
}
