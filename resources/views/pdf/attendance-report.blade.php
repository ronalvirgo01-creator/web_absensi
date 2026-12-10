<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>{{ $title }} — SiPresensi</title>
    <style>
        @page {
            margin: 18mm 15mm 18mm 15mm;
        }
        body {
            font-family: DejaVu Sans, Arial, Helvetica, sans-serif;
            font-size: 10px;
            color: #1e293b;
            line-height: 1.4;
        }
        .header-box {
            border-bottom: 3px solid #1e3a8a;
            padding-bottom: 10px;
            margin-bottom: 14px;
        }
        .header-table {
            width: 100%;
            border-collapse: collapse;
        }
        .brand-badge {
            background-color: #1e3a8a;
            color: #ffffff;
            font-weight: bold;
            font-size: 16px;
            text-align: center;
            width: 56px;
            height: 56px;
            line-height: 56px;
            border-radius: 8px;
        }
        .univ-name {
            font-size: 13px;
            font-weight: bold;
            color: #1e3a8a;
            letter-spacing: 0.4px;
            margin: 0;
        }
        .app-title {
            font-size: 16px;
            font-weight: bold;
            color: #0f172a;
            margin: 2px 0;
        }
        .app-subtitle {
            font-size: 9.5px;
            color: #475569;
            margin: 0;
        }
        .meta-box {
            background-color: #f8fafc;
            border: 1px solid #cbd5e1;
            border-radius: 6px;
            padding: 8px 12px;
            margin-bottom: 12px;
        }
        .meta-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 9.5px;
        }
        .meta-table td {
            padding: 2px 4px;
            vertical-align: top;
        }
        .meta-label {
            color: #475569;
            font-weight: bold;
            width: 110px;
        }
        .summary-table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 6px 0;
            margin: 0 -6px 14px -6px;
        }
        .summary-card {
            border: 1px solid #cbd5e1;
            border-radius: 6px;
            padding: 7px 10px;
            text-align: center;
            background-color: #ffffff;
        }
        .summary-title {
            font-size: 8.5px;
            font-weight: bold;
            text-transform: uppercase;
            color: #475569;
        }
        .summary-val {
            font-size: 15px;
            font-weight: bold;
            margin-top: 2px;
            color: #0f172a;
        }
        .data-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 6px;
        }
        .data-table thead th {
            background-color: #1e3a8a;
            color: #ffffff;
            font-weight: bold;
            text-align: left;
            padding: 7px 6px;
            font-size: 9px;
            border: 1px solid #1e3a8a;
        }
        .data-table tbody td {
            padding: 6px;
            border: 1px solid #cbd5e1;
            font-size: 9px;
            vertical-align: top;
        }
        .data-table tbody tr:nth-child(even) {
            background-color: #f8fafc;
        }
        .badge {
            display: inline-block;
            padding: 2px 7px;
            border-radius: 10px;
            font-size: 8.5px;
            font-weight: bold;
            text-align: center;
        }
        .footer-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 22px;
        }
        .signature-box {
            width: 240px;
            text-align: center;
            font-size: 9.5px;
        }
        .signature-space {
            height: 52px;
        }
        .footnote {
            margin-top: 14px;
            padding-top: 6px;
            border-top: 1px solid #e2e8f0;
            font-size: 8px;
            color: #64748b;
            text-align: center;
        }
    </style>
</head>
<body>
    <!-- Kop Laporan -->
    <div class="header-box">
        <table class="header-table">
            <tr>
                <td style="width: 68px; vertical-align: middle;">
                    <div class="brand-badge">SP</div>
                </td>
                <td style="vertical-align: middle;">
                    <p class="univ-name">UNIVERSITAS PAMULANG — PROGRAM STUDI S1 TEKNIK INFORMATIKA</p>
                    <p class="app-title">SISTEM PRESENSI MAHASISWA (SiPresensi)</p>
                    <p class="app-subtitle">{{ $title }} • {{ $subtitle }}</p>
                </td>
                <td style="width: 180px; text-align: right; vertical-align: middle; font-size: 9px; color: #475569;">
                    <strong>Tanggal Cetak:</strong><br>
                    {{ $printedAt->format('d M Y, H:i') }} WIB
                </td>
            </tr>
        </table>
    </div>

    <!-- Metadata Filter -->
    <div class="meta-box">
        <table class="meta-table">
            <tr>
                <td class="meta-label">Periode Tanggal</td>
                <td>: {{ $filters['tanggal_mulai'] ?: 'Awal' }} s/d {{ $filters['tanggal_selesai'] ?: 'Sekarang' }}</td>
                <td class="meta-label">Kelas</td>
                <td>: {{ $filters['kelas'] ?: 'Semua Kelas' }}</td>
            </tr>
            <tr>
                <td class="meta-label">Mata Kuliah</td>
                <td>: {{ $filters['mata_kuliah'] }}</td>
                <td class="meta-label">Filter Status</td>
                <td>: {{ $filters['status'] }}</td>
            </tr>
        </table>
    </div>

    <!-- Ringkasan Statistik -->
    <table class="summary-table">
        <tr>
            <td class="summary-card" style="border-color: #1e3a8a; background-color: #eff6ff;">
                <div class="summary-title" style="color: #1e3a8a;">Total Data</div>
                <div class="summary-val" style="color: #1e3a8a;">{{ $summary['Total'] }}</div>
            </td>
            <td class="summary-card" style="border-color: #bbf7d0; background-color: #dcfce7;">
                <div class="summary-title" style="color: #166534;">Hadir</div>
                <div class="summary-val" style="color: #166534;">{{ $summary['Hadir'] }}</div>
            </td>
            <td class="summary-card" style="border-color: #fde68a; background-color: #fef3c7;">
                <div class="summary-title" style="color: #92400e;">Terlambat</div>
                <div class="summary-val" style="color: #92400e;">{{ $summary['Terlambat'] }}</div>
            </td>
            <td class="summary-card" style="border-color: #bae6fd; background-color: #e0f2fe;">
                <div class="summary-title" style="color: #075985;">Izin</div>
                <div class="summary-val" style="color: #075985;">{{ $summary['Izin'] }}</div>
            </td>
            <td class="summary-card" style="border-color: #e9d5ff; background-color: #f3e8ff;">
                <div class="summary-title" style="color: #6b21a8;">Sakit</div>
                <div class="summary-val" style="color: #6b21a8;">{{ $summary['Sakit'] }}</div>
            </td>
            <td class="summary-card" style="border-color: #fecaca; background-color: #fee2e2;">
                <div class="summary-title" style="color: #991b1b;">Alpha</div>
                <div class="summary-val" style="color: #991b1b;">{{ $summary['Alpha'] }}</div>
            </td>
        </tr>
    </table>

    <!-- Tabel Data Presensi -->
    <table class="data-table">
        <thead>
            <tr>
                <th style="width: 24px; text-align: center;">No</th>
                <th style="width: 68px;">Tanggal</th>
                <th style="width: 82px;">NIM</th>
                <th>Nama Mahasiswa</th>
                <th style="width: 66px;">Kelas</th>
                <th>Mata Kuliah</th>
                <th>Dosen Pengampu</th>
                <th style="width: 58px; text-align: center;">Waktu</th>
                <th style="width: 64px; text-align: center;">Status</th>
                <th>Keterangan</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($attendances as $index => $att)
                <tr>
                    <td style="text-align: center;">{{ $index + 1 }}</td>
                    <td>{{ $att->tanggal->format('d/m/Y') }}</td>
                    <td>{{ $att->user?->nim_nidn ?? '-' }}</td>
                    <td><strong>{{ $att->user?->name ?? '-' }}</strong></td>
                    <td>{{ $att->schedule?->kelas ?? '-' }}</td>
                    <td>{{ $att->schedule?->kode_mk }} - {{ $att->schedule?->nama_mk ?? '-' }}</td>
                    <td>{{ $att->schedule?->dosen?->name ?? '-' }}</td>
                    <td style="text-align: center;">{{ $att->waktu_presensi ? substr((string) $att->waktu_presensi, 0, 5) : '-' }}</td>
                    <td style="text-align: center;">
                        <span class="badge" style="{{ \App\Models\Attendance::pdfBadgeStyle($att->status) }}">
                            {{ $att->status }}
                        </span>
                    </td>
                    <td>{{ $att->keterangan ?? '-' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="10" style="text-align: center; padding: 16px; color: #64748b;">
                        Tidak ada data presensi untuk kriteria filter yang dipilih.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <!-- Blok Tanda Tangan -->
    <table class="footer-table">
        <tr>
            <td></td>
            <td class="signature-box">
                Tangerang Selatan, {{ $printedAt->format('d F Y') }}<br>
                {{ $printedBy->isDosen() ? 'Dosen Pengampu,' : 'Administrator Sistem,' }}
                <div class="signature-space"></div>
                <strong>{{ $printedBy->name }}</strong><br>
                <span style="color: #475569;">{{ $printedBy->isDosen() ? 'NIDN: ' : 'ID: ' }}{{ $printedBy->nim_nidn }}</span>
            </td>
        </tr>
    </table>

    <div class="footnote">
        Dokumen ini digenerate otomatis oleh Sistem Presensi Mahasiswa (SiPresensi) — Universitas Pamulang • Pembuat: Leonardo Hardi Virgo (231011402704 | 07TPLP023)
    </div>
</body>
</html>
