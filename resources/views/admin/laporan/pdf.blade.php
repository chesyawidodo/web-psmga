<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan_Penerimaan_Anggota.pdf</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            color: #2B1B1D;
            background: #F3F0F0;
            margin: 0;
            padding: 30px;
        }
        .paper {
            background: #FFFFFF;
            max-width: 800px;
            margin: 0 auto;
            padding: 50px 55px;
            box-shadow: 0 5px 25px rgba(0,0,0,0.1);
        }
        .kop {
            text-align: center;
            border-bottom: 3px solid #5C111E;
            padding-bottom: 18px;
            margin-bottom: 28px;
        }
        .kop img {
            width: 74px;
            height: 74px;
            border-radius: 10px;
            margin-bottom: 10px;
        }
        .kop h2 {
            margin: 0;
            color: #5C111E;
            letter-spacing: 0.5px;
        }
        .kop p {
            margin: 4px 0 0;
            font-size: 13px;
            font-weight: 700;
            color: #4A3B3D;
        }
        .judul-dokumen {
            text-align: center;
            margin-bottom: 28px;
        }
        .judul-dokumen h3 {
            margin: 0;
            color: #2B1B1D;
        }
        .judul-dokumen small {
            color: #6E5D60;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 26px;
            font-size: 14px;
        }
        th {
            background: #F7ECEE;
            color: #5C111E;
            text-align: left;
            padding: 11px 14px;
            border-bottom: 2px solid #E8DCDD;
        }
        td {
            padding: 11px 14px;
            border-bottom: 1px solid #E8DCDD;
        }
        .footer-note {
            font-size: 12px;
            color: #6E5D60;
            margin-top: 35px;
            border-top: 1px solid #E8DCDD;
            padding-top: 12px;
        }
        .no-print {
            text-align: center;
            margin-bottom: 20px;
        }
        .btn-print {
            background: #5C111E;
            color: #FFFFFF;
            border: none;
            padding: 10px 24px;
            border-radius: 8px;
            font-weight: 700;
            cursor: pointer;
        }
        @media print {
            body { background: #FFFFFF; padding: 0; }
            .paper { box-shadow: none; padding: 20px; }
            .no-print { display: none; }
        }
    </style>
</head>
<body>

<div class="no-print">
    <button class="btn-print" onclick="window.print()">Simpan sebagai PDF / Cetak Dokumen</button>
</div>

<div class="paper">
    <div class="kop">
        <img src="{{ asset('images/logo-psmga.jpeg') }}" alt="Logo PSMGA">
        <h2>PSM GITA ADVAYATVA</h2>
        <p>UPN "VETERAN" JAKARTA</p>
    </div>

    <div class="judul-dokumen">
        <h3>LAPORAN PENERIMAAN ANGGOTA BARU</h3>
        <small>Periode {{ \Carbon\Carbon::parse($awal)->translatedFormat('d F Y') }} – {{ \Carbon\Carbon::parse($akhir)->translatedFormat('d F Y') }}</small>
    </div>

    <h4 style="color: #5C111E; margin-bottom: 10px;">Ringkasan Penerimaan</h4>
    <table>
        <thead>
            <tr>
                <th>Indikator</th>
                <th style="width: 140px;">Jumlah</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>Total Pendaftar</td>
                <td><strong>{{ $totalPendaftar }}</strong></td>
            </tr>
            <tr>
                <td>Lolos Seleksi</td>
                <td><strong>{{ $lolosSeleksi }}</strong></td>
            </tr>
            <tr>
                <td>Tidak Lolos</td>
                <td><strong>{{ $tidakLolos }}</strong></td>
            </tr>
            <tr>
                <td>Menunggu Seleksi</td>
                <td><strong>{{ $menungguSeleksi }}</strong></td>
            </tr>
            <tr>
                <td>Rata-rata Nilai Peserta</td>
                <td><strong>{{ number_format($rataRataNilai, 2, ',', '.') }}</strong></td>
            </tr>
        </tbody>
    </table>

    <h4 style="color: #5C111E; margin-bottom: 10px;">Daftar Peserta Terdaftar</h4>
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Lengkap</th>
                <th>NIM</th>
                <th>Program Studi</th>
                <th>Pilihan Suara</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse($daftarPeserta as $idx => $p)
                <tr>
                    <td>{{ $idx + 1 }}</td>
                    <td>{{ $p->pengguna->nama ?? '-' }}</td>
                    <td>{{ $p->pengguna->nim ?? '-' }}</td>
                    <td>{{ $p->pengguna->program_studi ?? '-' }}</td>
                    <td>{{ $p->pilihan_suara }}</td>
                    <td>{{ ucfirst(str_replace('_', ' ', $p->status_pendaftaran)) }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" style="text-align: center; color: #6E5D60;">Tidak ada data peserta pada periode ini.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer-note">
        Dokumen dihasilkan otomatis oleh Sistem Informasi PSM Gita Advayatva · Dicetak pada {{ now()->translatedFormat('d F Y, H:i') }} WIB
    </div>
</div>

</body>
</html>