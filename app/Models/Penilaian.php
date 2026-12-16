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

    protected static function booted(): void
    {
        static::saved(function (Penilaian $penilaian) {
            $nilai = $penilaian->nilai_akhir ?? 0;

            // Tentukan kelulusan (sesuaikan batas KKM jika berbeda dari 75)
            $statusHasil = $nilai >= 75 ? 'lulus' : 'tidak_lulus';

            HasilSeleksi::updateOrCreate(
                [
                    'penilaian_id' => $penilaian->id,
                ],
                [
                    'pendaftaran_id' => $penilaian->pendaftaran_id,
                    'jenis_seleksi'  => $penilaian->jenis_penilaian,
                    'status_hasil'   => $statusHasil,
                    'catatan'        => $penilaian->catatan_penguji ?? 'Otomatis dari hasil penilaian',
                ]
            );
        });
    }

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