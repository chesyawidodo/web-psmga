@extends('layouts.dashboard')

@section('title', 'Kelola Pengumuman - PSM Gita Advayatva')
@section('page-title', 'Pengumuman')
@section('page-subtitle', 'Kelola informasi dan waktu pembukaan pengumuman')

@section('content')
<!-- Form Buat Pengumuman -->
<div class="card-psmga">
    <h5 class="mb-3" style="color: #5C111E; font-weight: 700;">+ Buat Pengumuman Baru</h5>
    <form action="{{ route('admin.pengumuman.store') }}" method="POST">
        @csrf
        <div class="row g-3">
            <div class="col-md-5">
                <label class="form-label fw-semibold">Judul Pengumuman</label>
                <input type="text" name="judul" class="form-control" placeholder="Contoh: Pengumuman Hasil Seleksi Tahap Akhir" required>
            </div>
            <div class="col-md-3">
                <label class="form-label fw-semibold">Jenis Pengumuman</label>
                <select name="jenis_pengumuman" class="form-select" required>
                    <option value="hasil_seleksi">Hasil Seleksi</option>
                    <option value="jadwal_audisi">Jadwal Audisi</option>
                    <option value="jadwal_wawancara">Jadwal Wawancara</option>
                    <option value="informasi_umum">Informasi Umum</option>
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label fw-semibold">Waktu Buka (Countdown)</label>
                <input type="datetime-local" name="tanggal_publikasi" class="form-control" required>
            </div>
            <div class="col-md-2">
                <label class="form-label fw-semibold">Status</label>
                <select name="status_publikasi" class="form-select" required>
                    <option value="dipublikasikan">Dipublikasikan</option>
                    <option value="draft">Draft</option>
                </select>
            </div>
            <div class="col-12">
                <label class="form-label fw-semibold">Isi Pengumuman</label>
                <textarea name="isi" rows="3" class="form-control" placeholder="Tulis isi informasi tambahan untuk mahasiswa (misal: instruksi bergabung grup WA bagi yang lulus)..." required></textarea>
            </div>
            <div class="col-12 text-end">
                <button type="submit" class="btn-maroon">Simpan Pengumuman</button>
            </div>
        </div>
    </form>
</div>

<!-- Riwayat Pengumuman -->
<div class="card-psmga">
    <h5 class="mb-3" style="color: #5C111E; font-weight: 700;">Riwayat Pengumuman</h5>
    <div class="table-responsive">
        <table class="table-psmga">
            <thead>
                <tr>
                    <th>Judul</th>
                    <th>Jenis</th>
                    <th>Tanggal Buka</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($pengumumans as $p)
                    <tr>
                        <td class="fw-bold">{{ $p->judul }}</td>
                        <td>{{ ucfirst(str_replace('_', ' ', $p->jenis_pengumuman)) }}</td>
                        <td>{{ \Carbon\Carbon::parse($p->tanggal_publikasi)->format('d M Y H:i') }} WIB</td>
                        <td>
                            <span class="badge-status bg-{{ $p->status_publikasi }}">
                                {{ ucfirst($p->status_publikasi) }}
                            </span>
                        </td>
                        <td>
                            <div class="d-flex gap-2">
                                <form action="{{ route('admin.pengumuman.update', $p->id) }}" method="POST">
                                    @csrf
                                    @method('PUT')
                                    <input type="hidden" name="status_publikasi" value="{{ $p->status_publikasi === 'dipublikasikan' ? 'draft' : 'dipublikasikan' }}">
                                    <button type="submit" class="btn btn-sm {{ $p->status_publikasi === 'dipublikasikan' ? 'btn-outline-secondary' : 'btn-outline-success' }}">
                                        {{ $p->status_publikasi === 'dipublikasikan' ? 'Jadikan Draft' : 'Publish Sekarang' }}
                                    </button>
                                </form>

                                <form action="{{ route('admin.pengumuman.destroy', $p->id) }}" method="POST" onsubmit="return confirm('Hapus pengumuman ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center text-muted py-4">Belum ada pengumuman dibuat.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection