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
    Schema::create('penilaian', function (Blueprint $table) {
        $table->id();

        $table->foreignId('pendaftaran_id')
            ->constrained('pendaftaran')
            ->cascadeOnDelete();

        $table->foreignId('jadwal_seleksi_id')
            ->constrained('jadwal_seleksi')
            ->cascadeOnDelete();

        $table->foreignId('penguji_id')
            ->constrained('pengguna')
            ->cascadeOnDelete();

        $table->enum('jenis_penilaian', [
            'audisi',
            'wawancara'
        ]);

        $table->decimal('teknik_vokal', 5, 2)->nullable();
        $table->decimal('ketepatan_nada', 5, 2)->nullable();
        $table->decimal('ekspresi_musikalitas', 5, 2)->nullable();

        $table->decimal('motivasi_bergabung', 5, 2)->nullable();
        $table->decimal('komunikasi_sikap', 5, 2)->nullable();
        $table->decimal('komitmen_waktu', 5, 2)->nullable();

        $table->decimal('nilai_akhir', 5, 2);
        $table->text('catatan_penguji')->nullable();

        $table->timestamps();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
    Schema::dropIfExists('penilaian');
    }
};