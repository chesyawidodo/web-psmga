<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Pengguna;
use Illuminate\Support\Facades\Hash;

class PenggunaSeeder extends Seeder
{
    public function run(): void
    {
        Pengguna::create([
            'nama' => 'Administrator PSMGA',
            'email' => 'admin@psmga.test',
            'password' => Hash::make('admin12345'),
            'peran' => 'admin'
        ]);

        Pengguna::create([
            'nama' => 'Penguji PSMGA',
            'email' => 'penguji@psmga.test',
            'password' => Hash::make('penguji12345'),
            'peran' => 'penguji'
        ]);
    }
}