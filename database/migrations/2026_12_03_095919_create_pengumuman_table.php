<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
    Schema::create('pengumuman', function (Blueprint $table) {
        $table->id();
        $table->string('judul', 150);

        $table->enum('jenis_pengumuman', [
            'jadwal_audisi',
            'jadwal_wawancara',
            'hasil_seleksi',
            'informasi_umum'
        ]);

        $table->text('isi');

        $table->foreignId('jadwal_seleksi_id')
            ->nullable()
            ->constrained('jadwal_seleksi')
            ->nullOnDelete();

        $table->dateTime('tanggal_publikasi');

        $table->enum('status_publikasi', [
            'draft',
            'dipublikasikan'
        ])->default('draft');

        $table->timestamps();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
    Schema::dropIfExists('pengumuman');
    }
};