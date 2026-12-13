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
    Schema::create('pengguna', function (Blueprint $table) {
        $table->id();
        $table->string('nama', 100);
        $table->string('nim', 20)->nullable()->unique();
        $table->string('email', 100)->unique();
        $table->string('program_studi', 100)->nullable();
        $table->string('password', 255);
        $table->enum('peran', ['admin', 'mahasiswa', 'penguji']);
        $table->timestamps();
    });
}

public function down(): void
{
    Schema::dropIfExists('pengguna');
}

};