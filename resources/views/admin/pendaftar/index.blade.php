@extends('layouts.dashboard')

@section('title', 'Data Pendaftar - PSM Gita Advayatva')
@section('page-title', 'Data Pendaftar')
@section('page-subtitle', 'Kelola dan verifikasi berkas pendaftaran calon anggota baru')

@section('content')
<div class="card-psmga">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">
        <h5 class="mb-0" style="color: #5C111E; font-weight: 700;">Daftar Calon Anggota</h5>

        <form action="{{ route('admin.pendaftar.index') }}" method="GET" class="d-flex gap-2 flex-wrap">
            <input type="text" name="search" value="{{ request('search') }}" class="form-control form-control-sm" placeholder="Cari nama / NIM..." style="width: 210px;">
            <select name="status" class="form-select form-select-sm" style="width: 190px;">
                <option value="">-- Semua Status --</option>
                <option value="menunggu" {{ request('status') === 'menunggu' ? 'selected' : '' }}>Menunggu Verifikasi</option>
                <option value="diverifikasi" {{ request('status') === 'diverifikasi' ? 'selected' : '' }}>Diverifikasi</option>
                <option value="perlu_perbaikan" {{ request('status') === 'perlu_perbaikan' ? 'selected' : '' }}>Perlu Perbaikan</option>
                <option value="ditolak" {{ request('status') === 'ditolak' ? 'selected' : '' }}>Ditolak</option>
            </select>
            <button type="submit" class="btn btn-sm btn-maroon">Filter</button>
            <a href="{{ route('admin.pendaftar.index') }}" class="btn btn-sm btn-outline-maroon">Reset</a>
        </form>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead style="background-color: #F7ECEE; color: #5C111E;">
                <tr>
                    <th>No</th>
                    <th>Nama Mahasiswa</th>
                    <th>NIM</th>
                    <th>Program Studi</th>
                    <th>Pilihan Suara</th>
                    <th>Tanggal Daftar</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($pendaftaran as $index => $item)
                    <tr>
                        <td>{{ $pendaftaran->firstItem() + $index }}</td>
                        <td class="fw-semibold">{{ $item->pengguna->nama ?? '-' }}</td>
                        <td>{{ $item->pengguna->nim ?? '-' }}</td>
                        <td>{{ $item->pengguna->program_studi ?? '-' }}</td>
                        <td>{{ $item->pilihan_suara }}</td>
                        <td>{{ $item->tanggal_daftar ?? $item->created_at->format('d M Y') }}</td>
                        <td>
                            <span class="badge-status bg-{{ $item->status_pendaftaran }}">
                                {{ $item->status_pendaftaran === 'menunggu' ? 'Menunggu Verifikasi' : ucfirst(str_replace('_', ' ', $item->status_pendaftaran)) }}
                            </span>
                        </td>
                        <td>
                            <a href="{{ route('admin.pendaftar.edit', $item->id) }}" class="btn btn-sm btn-maroon">Verifikasi</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="text-center text-muted py-4">Belum ada data pendaftar.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-3">
        {{ $pendaftaran->links() }}
    </div>
</div>
@endsection