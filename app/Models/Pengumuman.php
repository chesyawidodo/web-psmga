<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pengumuman extends Model
{
    protected $table = 'pengumuman';

    protected $fillable = [
        'judul',
        'jenis_pengumuman',
        'isi',
        'jadwal_seleksi_id',
        'tanggal_publikasi',
        'status_publikasi',
    ];

    public function jadwalSeleksi()
    {
        return $this->belongsTo(JadwalSeleksi::class, 'jadwal_seleksi_id');
    }
}