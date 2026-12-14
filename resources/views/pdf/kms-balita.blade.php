<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kartu KMS Digital - {{ $balita->nama_balita }}</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 11px;
            color: #1e293b;
            line-height: 1.4;
        }
        .kop {
            border-bottom: 3px double #0f172a;
            padding-bottom: 10px;
            margin-bottom: 16px;
            text-align: center;
        }
        .kop h1 {
            margin: 0;
            font-size: 16px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        .kop p {
            margin: 2px 0 0;
            font-size: 10px;
            color: #475569;
        }
        .judul {
            text-align: center;
            font-size: 13px;
            font-weight: bold;
            margin-bottom: 14px;
            text-transform: uppercase;
        }
        .section-title {
            font-size: 11px;
            font-weight: bold;
            background-color: #f1f5f9;
            padding: 5px 8px;
            border-left: 3px solid #059669;
            margin: 14px 0 8px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 10px;
        }
        table.biodata td {
            padding: 3px 6px;
            vertical-align: top;
        }
        table.data th, table.data td {
            border: 1px solid #cbd5e1;
            padding: 5px 6px;
            text-align: left;
            font-size: 10px;
        }
        table.data th {
            background-color: #f8fafc;
            font-weight: bold;
        }
        .badge {
            display: inline-block;
            padding: 2px 6px;
            border-radius: 4px;
            font-size: 9px;
            font-weight: bold;
        }
        .badge-normal { background: #d1fae5; color: #065f46; }
        .badge-kurang { background: #fef3c7; color: #92400e; }
        .badge-sangat-kurang { background: #fee2e2; color: #991b1b; }
        .badge-lebih { background: #e0e7ff; color: #3730a3; }
        .footer {
            margin-top: 24px;
            text-align: right;
            font-size: 10px;
        }
        .ttd {
            margin-top: 45px;
            font-weight: bold;
        }
    </style>
</head>
<body>
    <div class="kop">
        <h1>POSYANDU MELATI — POSYANDU DIGITAL</h1>
        <p>Kementerian Kesehatan RI &bull; Standar Antropometri Permenkes No. 2 Tahun 2020</p>
        <p>Dicetak pada: {{ now()->translatedFormat('d F Y, H:i') }} WIB</p>
    </div>

    <div class="judul">Kartu Tumbuh Kembang &amp; Imunisasi Balita (KMS)</div>

    <div class="section-title">A. Biodata Balita</div>
    <table class="biodata">
        <tr>
            <td style="width: 22%;"><strong>NIK</strong></td>
            <td style="width: 28%;">: {{ $balita->nik }}</td>
            <td style="width: 22%;"><strong>Nama Ibu</strong></td>
            <td style="width: 28%;">: {{ $balita->nama_ibu }}</td>
        </tr>
        <tr>
            <td><strong>Nama Balita</strong></td>
            <td>: {{ $balita->nama_balita }}</td>
            <td><strong>Nama Ayah</strong></td>
            <td>: {{ $balita->nama_ayah ?? '-' }}</td>
        </tr>
        <tr>
            <td><strong>Jenis Kelamin</strong></td>
            <td>: {{ $balita->jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan' }}</td>
            <td><strong>No. WA Orang Tua</strong></td>
            <td>: {{ $balita->no_wa_ortu }}</td>
        </tr>
        <tr>
            <td><strong>Tanggal Lahir</strong></td>
            <td>: {{ $balita->tanggal_lahir->translatedFormat('d F Y') }}</td>
            <td><strong>Berat / Panjang Lahir</strong></td>
            <td>: {{ $balita->berat_lahir }} kg / {{ $balita->panjang_lahir }} cm</td>
        </tr>
        <tr>
            <td><strong>Usia Saat Ini</strong></td>
            <td>: {{ $balita->usia_format }}</td>
            <td><strong>Alamat</strong></td>
            <td>: {{ $balita->alamat }}</td>
        </tr>
    </table>

    <div class="section-title">B. Riwayat Penimbangan &amp; Status Gizi (BB/U)</div>
    <table class="data">
        <thead>
            <tr>
                <th style="width: 5%;">No</th>
                <th style="width: 15%;">Tanggal</th>
                <th style="width: 10%;">Usia</th>
                <th style="width: 11%;">BB (kg)</th>
                <th style="width: 11%;">TB (cm)</th>
                <th style="width: 11%;">LK (cm)</th>
                <th style="width: 22%;">Status Gizi</th>
                <th style="width: 15%;">Catatan</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($balita->penimbangan as $index => $p)
                @php
                    $badgeClass = match($p->status_gizi) {
                        'Berat Badan Sangat Kurang' => 'badge-sangat-kurang',
                        'Berat Badan Kurang' => 'badge-kurang',
                        'Risiko Berat Badan Lebih' => 'badge-lebih',
                        default => 'badge-normal',
                    };
                @endphp
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $p->tgl_timbang->translatedFormat('d/m/Y') }}</td>
                    <td>{{ $p->umur_bulan }} bln</td>
                    <td>{{ number_format((float) $p->berat_badan, 2) }}</td>
                    <td>{{ number_format((float) $p->tinggi_badan, 1) }}</td>
                    <td>{{ $p->lingkar_kepala !== null ? number_format((float) $p->lingkar_kepala, 1) : '-' }}</td>
                    <td><span class="badge {{ $badgeClass }}">{{ $p->status_gizi }}</span></td>
                    <td>{{ $p->catatan_kader ?? '-' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" style="text-align: center;">Belum ada riwayat penimbangan.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="section-title">C. Status Kelengkapan Imunisasi Dasar</div>
    <table class="data">
        <thead>
            <tr>
                <th style="width: 5%;">No</th>
                <th style="width: 30%;">Jenis Imunisasi</th>
                <th style="width: 12%;">Usia Wajib</th>
                <th style="width: 16%;">Tgl Rencana</th>
                <th style="width: 15%;">Status</th>
                <th style="width: 22%;">Tgl Pelaksanaan</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($balita->riwayatImunisasi as $index => $imun)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $imun->jenisImunisasi->nama_imunisasi }}</td>
                    <td>{{ $imun->jenisImunisasi->usia_wajib_bulan }} bln</td>
                    <td>{{ $imun->tgl_rencana->translatedFormat('d/m/Y') }}</td>
                    <td>{{ $imun->status === 'sudah' ? 'Sudah' : 'Dijadwalkan' }}</td>
                    <td>{{ $imun->tgl_pelaksanaan ? $imun->tgl_pelaksanaan->translatedFormat('d/m/Y') : '-' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" style="text-align: center;">Belum ada data jadwal imunisasi.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        <p>Mengetahui, Kader Posyandu</p>
        <div class="ttd">{{ auth()->user()->name ?? 'Kader Posyandu' }}</div>
    </div>
</body>
</html>
