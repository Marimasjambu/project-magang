<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Sertifikat extends Model
{
    use HasFactory;

    protected $table = 'sertifikats';

    protected $primaryKey = 'id_sertifikat'; 

    protected $fillable = ['no_sertif', 'status', 'detail_siswa_id'];

    public function siswa()
    {
        return $this->belongsTo(DetailSiswa::class, 'detail_siswa_id', 'id_siswa');
    }


    public function getPendaftaranAttribute()
    {
        return $this->siswa ? $this->siswa->pendaftaran : null;
    }


    public function getPaketAttribute()
    {
        return $this->pendaftaran ? $this->pendaftaran->paket : null;
    }
}
