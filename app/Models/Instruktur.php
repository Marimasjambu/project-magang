<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;

class Instruktur extends Model
{
    protected $fillable = [
        'nama',
        'jenis_kelamin',
        'email',
        'no_hp',
        'keahlian',
        'status',
        'foto',
        'user_id',
    ];

    public function kursus()
    {
        return $this->belongsToMany(Kursus::class, 'instruktur_kursus', 'instruktur_id', 'kursus_id');
    }

    public function siswa()
    {
        return $this->hasMany(DetailSiswa::class, 'instruktur_id', 'id');
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
