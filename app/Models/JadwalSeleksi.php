<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JadwalSeleksi extends Model
{
    protected $table = 'jadwal_seleksi';

    protected $fillable = [
        'jenis_seleksi',
        'tanggal',
        'waktu_mulai',
        'waktu_selesai',
        'lokasi',
        'status_publikasi',
    ];
}