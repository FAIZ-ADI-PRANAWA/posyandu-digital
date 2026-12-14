<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Bulanan Posyandu - {{ $namaBulan }} {{ $tahun }}</title>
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
        <p>Laporan Kegiatan Penimbangan &amp; Pemantauan Status Gizi Balita</p>
        <p>Dicetak pada: {{ now()->translatedFormat('d F Y, H:i') }} WIB</p>
    </div>

    <div class="judul">Laporan Bulanan Posyandu — Periode {{ $namaBulan }} {{ $tahun }}</div>

    <div class="section-title">A. Rekapitulasi Partisipasi &amp; Status Gizi</div>
    <table class="data">
        <tr>
            <td style="width: 35%;"><strong>Total Sasaran Balita (S)</strong></td>
            <td style="width: 15%;">{{ $totalSasaran }} anak</td>
            <td style="width: 35%;"><strong>Berat Badan Sangat Kurang</strong></td>
            <td style="width: 15%;">{{ $rekapStatusGizi['Berat Badan Sangat Kurang'] }} anak</td>
        </tr>
        <tr>
            <td><strong>Jumlah Balita Ditimbang (D)</strong></td>
            <td>{{ $jumlahDitimbang }} anak</td>
            <td><strong>Berat Badan Kurang</strong></td>
            <td>{{ $rekapStatusGizi['Berat Badan Kurang'] }} anak</td>
        </tr>
        <tr>
            <td><strong>Persentase Partisipasi (D/S)</strong></td>
            <td>{{ $persentasePartisipasi }}%</td>
            <td><strong>Berat Badan Normal</strong></td>
            <td>{{ $rekapStatusGizi['Berat Badan Normal'] }} anak</td>
        </tr>
        <tr>
            <td><strong>Periode Laporan</strong></td>
            <td>{{ $namaBulan }} {{ $tahun }}</td>
            <td><strong>Risiko Berat Badan Lebih</strong></td>
            <td>{{ $rekapStatusGizi['Risiko Berat Badan Lebih'] }} anak</td>
        </tr>
    </table>

    <div class="section-title">B. Detail Hasil Penimbangan Balita</div>
    <table class="data">
        <thead>
            <tr>
                <th style="width: 5%;">No</th>
                <th style="width: 14%;">Tanggal</th>
                <th style="width: 24%;">Nama Balita</th>
                <th style="width: 6%;">L/P</th>
                <th style="width: 10%;">Usia</th>
                <th style="width: 10%;">BB (kg)</th>
                <th style="width: 10%;">TB (cm)</th>
                <th style="width: 21%;">Status Gizi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($daftarPenimbangan as $index => $item)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $item->tgl_timbang->translatedFormat('d/m/Y') }}</td>
                    <td>{{ $item->balita->nama_balita }}</td>
                    <td>{{ $item->balita->jenis_kelamin }}</td>
                    <td>{{ $item->umur_bulan }} bln</td>
                    <td>{{ number_format((float) $item->berat_badan, 2) }}</td>
                    <td>{{ number_format((float) $item->tinggi_badan, 1) }}</td>
                    <td>{{ $item->status_gizi }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" style="text-align: center;">Tidak ada data penimbangan pada periode ini.</td>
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
