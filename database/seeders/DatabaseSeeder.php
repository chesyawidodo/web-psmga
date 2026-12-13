<?php

namespace Database\Seeders;

use App\Models\Pengguna;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        Pengguna::updateOrCreate(
            ['peran' => 'admin'],
            [
                'nama'          => 'Admin PSMGA',
                'email'         => 'admin@psmga',
                'nim'           => null,
                'program_studi' => null,
                'password'      => Hash::make('admin12345'),
            ]
        );

        Pengguna::updateOrCreate(
            ['peran' => 'penguji'],
            [
                'nama'          => 'Pelatih Vokal PSMGA',
                'email'         => 'penguji@psmga',
                'nim'           => null,
                'program_studi' => null,
                'password'      => Hash::make('penguji12345'),
            ]
        );

        Pengguna::updateOrCreate(
            ['nim' => '2510512003'],
            [
                'nama'          => 'Chesya Ramadhani Putri Widodo',
                'email'         => 'aulia@mahasiswa.test',
                'program_studi' => 'Sistem Informasi',
                'password'      => Hash::make('mahasiswa123'),
                'peran'         => 'mahasiswa',
            ]
        );
    }
}