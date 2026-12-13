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
    Schema::create('hasil_seleksi', function (Blueprint $table) {
        $table->id();

        $table->foreignId('pendaftaran_id')
            ->constrained('pendaftaran')
            ->cascadeOnDelete();

        $table->enum('jenis_seleksi', [
            'audisi',
            'wawancara'
        ]);

        $table->foreignId('penilaian_id')
            ->unique()
            ->constrained('penilaian')
            ->cascadeOnDelete();

        $table->foreignId('pengumuman_id')
            ->nullable()
            ->constrained('pengumuman')
            ->nullOnDelete();

        $table->enum('status_hasil', [
            'lulus',
            'tidak_lulus'
        ]);

        $table->text('catatan')->nullable();
        $table->timestamps();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('hasil_seleksi');
    }
    
};