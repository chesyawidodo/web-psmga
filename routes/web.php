<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\MahasiswaController;
use App\Http\Controllers\PengujiController;
use App\Http\Controllers\PendaftaranController;
use App\Http\Controllers\JadwalSeleksiController;
use App\Http\Controllers\PenilaianController;
use App\Http\Controllers\PengumumanController;
use App\Http\Controllers\LaporanController;

// ==================== HALAMAN PUBLIK ====================
Route::get('/', function () {
    return view('welcome-psmga');
})->name('home');

Route::get('/tentang', function () {
    return view('tentang');
})->name('tentang');

// ==================== AUTENTIKASI ====================
Route::get('/login', [AuthController::class, 'formLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'formRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

// ==================== AREA MAHASISWA ====================
Route::middleware(['auth', 'peran:mahasiswa'])
    ->prefix('mahasiswa')
    ->name('mahasiswa.')
    ->group(function () {
        Route::get('/dashboard', [MahasiswaController::class, 'index'])->name('dashboard');
        Route::get('/profil', [MahasiswaController::class, 'editProfil'])->name('profil.edit');
        Route::put('/profil', [MahasiswaController::class, 'updateProfil'])->name('profil.update');
        Route::get('/pendaftaran', [PendaftaranController::class, 'create'])->name('pendaftaran.create');
        Route::post('/pendaftaran', [PendaftaranController::class, 'store'])->name('pendaftaran.store');
        Route::get('/jadwal', [MahasiswaController::class, 'jadwal'])->name('jadwal');
        Route::get('/pengumuman', [MahasiswaController::class, 'pengumuman'])->name('pengumuman');
    });

// ==================== AREA ADMIN ====================
Route::middleware(['auth', 'peran:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/dashboard', [AdminController::class, 'index'])->name('dashboard');

        // Kelola Data Pendaftar
        Route::get('/pendaftar', [PendaftaranController::class, 'index'])->name('pendaftar.index');
        Route::get('/pendaftar/{pendaftaran}/edit', [PendaftaranController::class, 'edit'])->name('pendaftar.edit');
        Route::put('/pendaftar/{pendaftaran}', [PendaftaranController::class, 'update'])->name('pendaftar.update');
        Route::delete('/pendaftar/{pendaftaran}', [PendaftaranController::class, 'destroy'])->name('pendaftar.destroy');

        // Kelola Jadwal Seleksi
        Route::get('/jadwal', [JadwalSeleksiController::class, 'index'])->name('jadwal.index');
        Route::post('/jadwal', [JadwalSeleksiController::class, 'store'])->name('jadwal.store');
        Route::put('/jadwal/{jadwal}', [JadwalSeleksiController::class, 'update'])->name('jadwal.update');
        Route::delete('/jadwal/{jadwal}', [JadwalSeleksiController::class, 'destroy'])->name('jadwal.destroy');

        // Kelola Pengumuman
        Route::get('/pengumuman', [PengumumanController::class, 'index'])->name('pengumuman.index');
        Route::post('/pengumuman', [PengumumanController::class, 'store'])->name('pengumuman.store');
        Route::put('/pengumuman/{pengumuman}', [PengumumanController::class, 'update'])->name('pengumuman.update');
        Route::delete('/pengumuman/{pengumuman}', [PengumumanController::class, 'destroy'])->name('pengumuman.destroy');

        // Rekap Penilaian & Penetapan Hasil Seleksi
        Route::get('/penilaian', [PenilaianController::class, 'rekapAdmin'])->name('penilaian.index');
        Route::post('/hasil-seleksi', [PenilaianController::class, 'simpanHasil'])->name('hasil.store');

        // Laporan Analitik & PDF
        Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan.index');
        Route::get('/laporan/pdf', [LaporanController::class, 'cetakPdf'])->name('laporan.pdf');
    });

// ==================== AREA PENGUJI ====================
Route::middleware(['auth', 'peran:penguji'])
    ->prefix('penguji')
    ->name('penguji.')
    ->group(function () {
        Route::get('/dashboard', [PengujiController::class, 'index'])->name('dashboard');
        Route::get('/penilaian', [PenilaianController::class, 'index'])->name('penilaian.index');
        Route::post('/penilaian', [PenilaianController::class, 'store'])->name('penilaian.store');
    });