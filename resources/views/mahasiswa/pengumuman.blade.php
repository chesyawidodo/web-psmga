@extends('layouts.dashboard')

@section('title', 'Pengumuman - PSM Gita Advayatva')
@section('page-title', 'Pengumuman')
@section('page-subtitle', 'Informasi resmi dari panitia PSM Gita Advayatva')

@section('content')
@php
    $user = auth()->user();
    $keputusan = $hasilSeleksi->first();
    $jenisSuara = ($pendaftaran && in_array($pendaftaran->pilihan_suara, ['Sopran', 'Alto', 'Tenor', 'Bass']))
        ? $pendaftaran->pilihan_suara
        : null;
@endphp

@forelse($pengumumans as $item)
    @php
        $waktuBuka = \Carbon\Carbon::parse($item->tanggal_publikasi);
        $sudahBuka = now()->greaterThanOrEqualTo($waktuBuka);
    @endphp

    <div class="card-psmga text-center p-4">
        <img src="{{ asset('images/logo-psmga.jpeg') }}" alt="Logo" style="width: 64px; border-radius: 10px; margin-bottom: 12px;">
        <h4 class="text-uppercase fw-bold" style="color: #5C111E;">{{ $item->judul }}</h4>

        @if(!$sudahBuka)
            <p class="text-muted">Akan dibuka dalam:</p>
            <div class="d-flex justify-content-center gap-3 my-3 countdown-box" data-target="{{ $waktuBuka->toIso8601String() }}">
                <div class="p-3 rounded-3" style="background: #F7ECEE; min-width: 75px;">
                    <div class="fs-3 fw-bold cd-hari" style="color: #5C111E;">00</div>
                    <small class="text-muted">Hari</small>
                </div>
                <div class="p-3 rounded-3" style="background: #F7ECEE; min-width: 75px;">
                    <div class="fs-3 fw-bold cd-jam" style="color: #5C111E;">00</div>
                    <small class="text-muted">Jam</small>
                </div>
                <div class="p-3 rounded-3" style="background: #F7ECEE; min-width: 75px;">
                    <div class="fs-3 fw-bold cd-menit" style="color: #5C111E;">00</div>
                    <small class="text-muted">Menit</small>
                </div>
                <div class="p-3 rounded-3" style="background: #F7ECEE; min-width: 75px;">
                    <div class="fs-3 fw-bold cd-detik" style="color: #5C111E;">00</div>
                    <small class="text-muted">Detik</small>
                </div>
            </div>
            <div class="alert alert-warning d-inline-block mt-2 mb-0" style="font-size: 13.5px;">
                Pengumuman belum dapat diakses. Silakan kembali saat countdown berakhir ({{ $waktuBuka->format('d M Y H:i') }} WIB).
            </div>
        @else
            <div class="text-start mt-3 p-4 rounded-3" style="background: #FAF7F5; border: 1px solid #E8DCDD;">
                @if($item->jenis_pengumuman === 'hasil_seleksi')
                    @if($keputusan)
                        <div class="p-4 rounded-3 mb-3 text-center {{ $keputusan->status_hasil === 'lulus' ? 'bg-success text-white' : 'bg-danger text-white' }}">
                            <div class="text-uppercase mb-1" style="font-size: 12px; letter-spacing: 1px; opacity: 0.9;">
                                Hasil Seleksi Anggota Baru PSM Gita Advayatva
                            </div>
                            <h4 class="fw-bold mb-1">{{ $user->nama }}</h4>
                            <div class="{{ ($keputusan->status_hasil === 'lulus' && $jenisSuara) ? 'mb-1' : 'mb-3' }}" style="font-size: 14px; opacity: 0.95;">
                                NIM: {{ $user->nim }} · {{ $user->program_studi }}
                            </div>

                            @if($keputusan->status_hasil === 'lulus' && $jenisSuara)
                                <div class="mb-3" style="font-size: 14px; opacity: 0.95;">
                                    Jenis Suara: <strong>{{ $jenisSuara }}</strong>
                                </div>
                            @endif

                            <div class="d-inline-block px-4 py-2 rounded-pill fw-bold" style="background: rgba(255,255,255,0.2); font-size: 15px;">
                                {{ $keputusan->status_hasil === 'lulus' ? 'SELAMAT! ANDA DINYATAKAN LULUS SELEKSI' : 'MOHON MAAF, ANDA DINYATAKAN BELUM LULUS SELEKSI' }}
                            </div>
                            @if($keputusan->catatan)
                                <div class="mt-3 pt-2 border-top border-light border-opacity-25">
                                    <small><strong>Catatan Panitia:</strong> {{ $keputusan->catatan }}</small>
                                </div>
                            @endif
                        </div>
                    @else
                        <div class="alert alert-secondary mb-3 text-center">
                            Hasil seleksi atas nama <strong>{{ $user->nama }} ({{ $user->nim }})</strong> sedang dalam proses finalisasi oleh panitia.
                        </div>
                    @endif
                @endif

                <div class="mt-2">
                    <h6 class="fw-bold mb-1" style="color: #5C111E;">Informasi Panitia:</h6>
                    <p class="mb-0" style="white-space: pre-line;">{{ $item->isi }}</p>
                </div>
            </div>
        @endif
    </div>
@empty
    <div class="card-psmga text-center p-5">
        <h5 style="color: #5C111E; font-weight: 700;">Belum Ada Pengumuman</h5>
        <p class="text-muted mb-0">Panitia belum mempublikasikan pengumuman saat ini.</p>
    </div>
@endforelse
@endsection

@push('scripts')
<script>
document.querySelectorAll('.countdown-box').forEach(box => {
    const target = new Date(box.dataset.target).getTime();
    const timer = setInterval(() => {
        const now = new Date().getTime();
        const diff = target - now;
        if (diff <= 0) {
            clearInterval(timer);
            location.reload();
            return;
        }
        box.querySelector('.cd-hari').innerText = String(Math.floor(diff / (1000 * 60 * 60 * 24))).padStart(2, '0');
        box.querySelector('.cd-jam').innerText = String(Math.floor((diff / (1000 * 60 * 60)) % 24)).padStart(2, '0');
        box.querySelector('.cd-menit').innerText = String(Math.floor((diff / 1000 / 60) % 60)).padStart(2, '0');
        box.querySelector('.cd-detik').innerText = String(Math.floor((diff / 1000) % 60)).padStart(2, '0');
    }, 1000);
});
</script>
@endpush