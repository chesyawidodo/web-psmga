<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pendaftaran extends Model
{
    protected $table = 'pendaftaran';

    protected $fillable = [
        'pengguna_id',
        'nomor_whatsapp',
        'pilihan_suara',
        'minat_pengalaman',
        'tanggal_daftar',
        'status_pendaftaran',
        'catatan_admin',
    ];

    public function pengguna()
    {
        return $this->belongsTo(Pengguna::class, 'pengguna_id');
    }

    public function penilaian()
    {
        return $this->hasMany(Penilaian::class, 'pendaftaran_id');
    }

    public function hasilSeleksi()
    {
        return $this->hasMany(HasilSeleksi::class, 'pendaftaran_id');
    }
}