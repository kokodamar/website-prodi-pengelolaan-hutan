<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Dosen extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama',
        'nip',
        'foto',
        'email',
        'bidang',
    ];

    // Relasi dengan Riwayat Pendidikan
    public function riwayatPendidikan()
    {
        return $this->hasMany(RiwayatPendidikan::class);
    }

    // Relasi dengan Publikasi
    public function publikasi()
    {
        return $this->hasMany(Publikasi::class);
    }
}
