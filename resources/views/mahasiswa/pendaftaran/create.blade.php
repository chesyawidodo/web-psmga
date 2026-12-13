@extends('layouts.dashboard')

@section('title', 'Formulir Pendaftaran - PSM Gita Advayatva')
@section('page-title', 'Formulir Pendaftaran')
@section('page-subtitle', 'Lengkapi informasi untuk mengikuti seleksi anggota')

@section('content')
<div class="card-psmga">
    <h4 style="color: #5C111E; font-weight: 800;">Formulir Pendaftaran Calon Anggota</h4>
    <p class="text-muted">Isi data dengan benar. Data dapat diperiksa kembali pada tahap konfirmasi sebelum dikirim.</p>

    @if($pendaftaran && $pendaftaran->status_pendaftaran === 'perlu_perbaikan')
        <div class="alert alert-warning mb-4" style="border-left: 5px solid #D97706;">
            <h6 class="fw-bold mb-1" style="color: #92400E;">⚠ Formulir Anda Memerlukan Perbaikan</h6>
            <p class="mb-0" style="font-size: 14px; color: #78350F;">
                <strong>Catatan dari Admin:</strong> {{ $pendaftaran->catatan_admin ?? 'Silakan periksa kembali dan lengkapi data Anda.' }}
            </p>
        </div>
    @endif

    @if($pendaftaran && $pendaftaran->status_pendaftaran !== 'perlu_perbaikan')
        <div class="alert alert-success">
            <h5 class="fw-bold mb-1">Kamu Sudah Mengirimkan Formulir Pendaftaran</h5>
            <p class="mb-2">Status saat ini: <strong class="text-uppercase">{{ str_replace('_', ' ', $pendaftaran->status_pendaftaran) }}</strong></p>
            @if($pendaftaran->catatan_admin)
                <p class="mb-2"><strong>Catatan Admin:</strong> {{ $pendaftaran->catatan_admin }}</p>
            @endif
            <hr>
            <ul class="mb-0">
                <li><strong>Nama / NIM:</strong> {{ auth()->user()->nama }} ({{ auth()->user()->nim }})</li>
                <li><strong>Program Studi:</strong> {{ auth()->user()->program_studi }}</li>
                <li><strong>Nomor WhatsApp:</strong> {{ $pendaftaran->nomor_whatsapp }}</li>
                <li><strong>Minat & Pengalaman:</strong> {{ $pendaftaran->minat_pengalaman ?: '-' }}</li>
            </ul>
        </div>
    @else
        <div class="d-flex justify-content-between align-items-center mb-4 p-3 rounded-3" style="background: #FAF7F5; border: 1px solid #E8DCDD;">
            <span id="badge-step-1" class="fw-bold" style="color: #5C111E;">① Data Diri</span>
            <span class="text-muted">———</span>
            <span id="badge-step-2" class="text-muted fw-semibold">② Minat & Pengalaman</span>
            <span class="text-muted">———</span>
            <span id="badge-step-3" class="text-muted fw-semibold">③ Konfirmasi</span>
        </div>

        <form action="{{ route('mahasiswa.pendaftaran.store') }}" method="POST" id="formPendaftaran">
            @csrf

            <!-- STEP 1: DATA DIRI -->
            <div id="step-1">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Nama Lengkap</label>
                        <input type="text" class="form-control bg-light" value="{{ auth()->user()->nama }}" readonly>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">NIM</label>
                        <input type="text" class="form-control bg-light" value="{{ auth()->user()->nim }}" readonly>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Program Studi</label>
                        <input type="text" class="form-control bg-light" value="{{ auth()->user()->program_studi }}" readonly>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Email</label>
                        <input type="email" class="form-control bg-light" value="{{ auth()->user()->email }}" readonly>
                    </div>
                    <div class="col-md-12">
                        <label class="form-label fw-semibold">Nomor WhatsApp *</label>
                        <input type="text" name="nomor_whatsapp" id="input_wa" value="{{ old('nomor_whatsapp', $pendaftaran->nomor_whatsapp ?? '') }}" class="form-control" placeholder="08xxxxxxxxxx" required>
                    </div>
                </div>
                <div class="mt-4 text-end">
                    <button type="button" class="btn-maroon" onclick="keStep(2)">Selanjutnya →</button>
                </div>
            </div>

            <!-- STEP 2: MINAT & PENGALAMAN -->
            <div id="step-2" style="display: none;">
                <div class="mb-3">
                    <label class="form-label fw-semibold">Ceritakan Minat & Pengalaman Bermusik / Paduan Suara (Opsional)</label>
                    <textarea name="minat_pengalaman" id="input_minat" rows="5" class="form-control" placeholder="Contoh: Pernah mengikuti paduan suara SMA, bisa membaca not balok/angka, atau bermain piano/gitar...">{{ old('minat_pengalaman', $pendaftaran->minat_pengalaman ?? '') }}</textarea>
                </div>
                <div class="mt-4 d-flex justify-content-between">
                    <button type="button" class="btn-outline-maroon" onclick="keStep(1)">← Kembali</button>
                    <button type="button" class="btn-maroon" onclick="keStep(3)">Selanjutnya →</button>
                </div>
            </div>

            <!-- STEP 3: KONFIRMASI -->
            <div id="step-3" style="display: none;">
                <div class="p-3 rounded-3 mb-3" style="background: #FAF7F5; border: 1px solid #E8DCDD;">
                    <h6 class="fw-bold" style="color: #5C111E;">Ringkasan Data Pendaftaran Anda:</h6>
                    <p class="mb-1"><strong>Nama:</strong> {{ auth()->user()->nama }} ({{ auth()->user()->nim }})</p>
                    <p class="mb-1"><strong>Program Studi:</strong> {{ auth()->user()->program_studi }}</p>
                    <p class="mb-1"><strong>Nomor WhatsApp:</strong> <span id="prev_wa">-</span></p>
                    <p class="mb-0"><strong>Minat & Pengalaman:</strong> <span id="prev_minat">-</span></p>
                </div>
                <div class="mt-4 d-flex justify-content-between">
                    <button type="button" class="btn-outline-maroon" onclick="keStep(2)">← Kembali</button>
                    <button type="submit" class="btn-maroon">Kirim Formulir Pendaftaran</button>
                </div>
            </div>
        </form>
    @endif
</div>
@endsection

@push('scripts')
<script>
function keStep(step) {
    if (step === 2) {
        if (!document.getElementById('input_wa').value.trim()) {
            alert('Harap isi Nomor WhatsApp terlebih dahulu.');
            return;
        }
    }
    if (step === 3) {
        document.getElementById('prev_wa').innerText = document.getElementById('input_wa').value;
        document.getElementById('prev_minat').innerText = document.getElementById('input_minat').value || '-';
    }

    document.getElementById('step-1').style.display = (step === 1) ? 'block' : 'none';
    document.getElementById('step-2').style.display = (step === 2) ? 'block' : 'none';
    document.getElementById('step-3').style.display = (step === 3) ? 'block' : 'none';

    document.getElementById('badge-step-1').style.color = (step === 1) ? '#5C111E' : '#6c757d';
    document.getElementById('badge-step-2').style.color = (step === 2) ? '#5C111E' : '#6c757d';
    document.getElementById('badge-step-3').style.color = (step === 3) ? '#5C111E' : '#6c757d';
}
</script>
@endpush