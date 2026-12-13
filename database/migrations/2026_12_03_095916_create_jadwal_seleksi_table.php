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
    Schema::create('jadwal_seleksi', function (Blueprint $table) {
        $table->id();
        $table->string('jenis_seleksi', 50);
        $table->date('tanggal');
        $table->time('waktu_mulai');
        $table->time('waktu_selesai');
        $table->string('lokasi', 150);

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
    Schema::dropIfExists('jadwal_seleksi');
    }
};