<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Kursus extends Model
{
    use HasFactory;
    protected $table = 'kursus';
    protected $primaryKey = 'id_kursus'; 
    protected $fillable = ['nama_kursus'];

    
    public function pendaftarans()
    {
        return $this->hasMany(Pendaftaran::class, 'kursus_id', 'id_kursus');
    }

    public function getRouteKeyName()
    {
        return 'nama_kursus'; 
    }

    public function kursus()
    {
        return $this->belongsTo(Kursus::class, 'kursus_id', 'id_kursus');
    }

    public function paketKursus()
    {
        return $this->hasMany(PaketKursus::class, 'kursus_id', 'id_kursus');
    }

    public function instrukturs()
    {
        return $this->belongsToMany(Instruktur::class, 'instruktur_kursus', 'kursus_id', 'instruktur_id');
    }
}
