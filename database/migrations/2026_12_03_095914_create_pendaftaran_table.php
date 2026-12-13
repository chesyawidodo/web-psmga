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
    Schema::create('pendaftaran', function (Blueprint $table) {
        $table->id();

        $table->foreignId('pengguna_id')
            ->unique()
            ->constrained('pengguna')
            ->cascadeOnDelete();

        $table->string('nomor_whatsapp', 20);
        $table->string('pilihan_suara', 30);
        $table->text('minat_pengalaman')->nullable();
        $table->date('tanggal_daftar');

        $table->enum('status_pendaftaran', [
            'menunggu',
            'diverifikasi',
            'perlu_perbaikan',
            'ditolak'
        ])->default('menunggu');

        $table->timestamps();
});
    }   

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
    Schema::dropIfExists('pendaftaran');
    }
};
