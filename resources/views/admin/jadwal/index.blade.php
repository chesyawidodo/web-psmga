@extends('layouts.dashboard')

@section('title', 'Jadwal Seleksi - PSM Gita Advayatva')
@section('page-title', 'Jadwal Seleksi')
@section('page-subtitle', 'Atur jadwal wawancara dan audisi calon anggota')

@section('content')
<!-- Form Tambah Jadwal -->
<div class="card-psmga">
    <h5 class="mb-3" style="color: #5C111E; font-weight: 700;">+ Tambah Jadwal Seleksi Baru</h5>
    <form action="{{ route('admin.jadwal.store') }}" method="POST">
        @csrf
        <div class="row g-3">
            <div class="col-md-3">
                <label class="form-label fw-semibold">Jenis Seleksi</label>
                <select name="jenis_seleksi" class="form-select" required>
                    <option value="Audisi Vokal">Audisi Vokal</option>
                    <option value="Audisi Instrumen">Audisi Instrumen</option>
                    <option value="Wawancara">Wawancara</option>
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label fw-semibold">Tanggal</label>
                <input type="date" name="tanggal" class="form-control" required>
            </div>
            <div class="col-md-2">
                <label class="form-label fw-semibold">Waktu Mulai</label>
                <input type="time" name="waktu_mulai" class="form-control" required>
            </div>
            <div class="col-md-2">
                <label class="form-label fw-semibold">Waktu Selesai</label>
                <input type="time" name="waktu_selesai" class="form-control" required>
            </div>
            <div class="col-md-3">
                <label class="form-label fw-semibold">Lokasi</label>
                <input type="text" name="lokasi" class="form-control" placeholder="Gedung B Lt. 3 / Ruang Musik" required>
            </div>
            <div class="col-md-3">
                <label class="form-label fw-semibold">Status Publikasi</label>
                <select name="status_publikasi" class="form-select" required>
                    <option value="draft">Draft (Disembunyikan)</option>
                    <option value="dipublikasikan">Dipublikasikan</option>
                </select>
            </div>
            <div class="col-md-3 d-flex align-items-end">
                <button type="submit" class="btn-maroon w-100">Simpan Jadwal</button>
            </div>
        </div>
    </form>
</div>

<!-- Tabel Daftar Jadwal -->
<div class="card-psmga">
    <h5 class="mb-3" style="color: #5C111E; font-weight: 700;">Daftar Jadwal Seleksi</h5>
    <div class="table-responsive">
        <table class="table-psmga">
            <thead>
                <tr>
                    <th>Jenis Seleksi</th>
                    <th>Tanggal</th>
                    <th>Waktu</th>
                    <th>Lokasi</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($jadwals as $j)
                    <tr>
                        <td class="fw-bold">{{ $j->jenis_seleksi }}</td>
                        <td>{{ \Carbon\Carbon::parse($j->tanggal)->translatedFormat('d F Y') }}</td>
                        <td>{{ substr($j->waktu_mulai, 0, 5) }} - {{ substr($j->waktu_selesai, 0, 5) }}</td>
                        <td>{{ $j->lokasi }}</td>
                        <td>
                            <span class="badge-status bg-{{ $j->status_publikasi }}">
                                {{ ucfirst($j->status_publikasi) }}
                            </span>
                        </td>
                        <td>
                            <div class="d-flex gap-2">
                                <form action="{{ route('admin.jadwal.update', $j->id) }}" method="POST">
                                    @csrf
                                    @method('PUT')
                                    <input type="hidden" name="jenis_seleksi" value="{{ $j->jenis_seleksi }}">
                                    <input type="hidden" name="tanggal" value="{{ $j->tanggal }}">
                                    <input type="hidden" name="waktu_mulai" value="{{ $j->waktu_mulai }}">
                                    <input type="hidden" name="waktu_selesai" value="{{ $j->waktu_selesai }}">
                                    <input type="hidden" name="lokasi" value="{{ $j->lokasi }}">
                                    <input type="hidden" name="status_publikasi" value="{{ $j->status_publikasi === 'draft' ? 'dipublikasikan' : 'draft' }}">
                                    <button type="submit" class="btn btn-sm btn-outline-success">
                                        {{ $j->status_publikasi === 'draft' ? 'Publikasikan' : 'Tarik ke Draft' }}
                                    </button>
                                </form>

                                <form action="{{ route('admin.jadwal.destroy', $j->id) }}" method="POST" onsubmit="return confirm('Hapus jadwal ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted py-4">Belum ada jadwal seleksi dibuat.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="p-3 rounded-3 mt-3" style="background: #FAF7F5; font-size: 13px; color: #6E5D60;">
        <strong>Catatan Publikasi:</strong> Jadwal berstatus <em>Draft</em> tidak akan terlihat oleh mahasiswa. Klik <strong>Publikasikan</strong> setelah panitia memastikan tanggal, waktu, dan lokasi sudah benar.
    </div>
</div>
@endsection