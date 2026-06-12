<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Alumni extends Model
{
    use HasFactory;

    protected $table = 'alumnis';
    protected $fillable = [
        'nama',
        'tahun_lulus',
        'pekerjaan',
        'alamat',
        'kontak',
        'foto',
    ];
}
