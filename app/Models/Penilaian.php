<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Penilaian extends Model
{
    protected $table = 'penilaian';

    protected $fillable = [
        'pendaftaran_id',
        'jadwal_seleksi_id',
        'penguji_id',
        'jenis_penilaian',
        'teknik_vokal',
        'ketepatan_nada',
        'ekspresi_musikalitas',
        'motivasi_bergabung',
        'komunikasi_sikap',
        'komitmen_waktu',
        'nilai_akhir',
        'catatan_penguji',
    ];

    public function pendaftaran()
    {
        return $this->belongsTo(Pendaftaran::class, 'pendaftaran_id');
    }

    public function jadwalSeleksi()
    {
        return $this->belongsTo(JadwalSeleksi::class, 'jadwal_seleksi_id');
    }

    public function penguji()
    {
        return $this->belongsTo(Pengguna::class, 'penguji_id');
    }
}