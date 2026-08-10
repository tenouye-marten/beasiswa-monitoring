<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Laporan Penggunaan Dana Beasiswa</title>
    <style>
        @page {
            margin: 1cm 1.2cm 1.2cm 1.2cm;
        }
        
        body {
            font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif;
            font-size: 8.5pt;
            color: #1e293b;
            line-height: 1.35;
        }

        /* Kop Surat */
        .kop-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 6px;
        }

        .logo-img {
            height: 65px;
            width: auto;
        }

        .instansi-header {
            text-align: center;
        }

        .instansi-header .pemkab {
            font-size: 11pt;
            font-weight: bold;
            letter-spacing: 0.5px;
            color: #0f172a;
            margin: 0;
            text-transform: uppercase;
        }

        .instansi-header .dinas {
            font-size: 14pt;
            font-weight: bold;
            letter-spacing: 1px;
            color: #1e3a8a;
            margin: 2px 0 0 0;
            text-transform: uppercase;
        }

        .instansi-header .subdinas {
            font-size: 9pt;
            font-weight: bold;
            color: #334155;
            margin: 2px 0 0 0;
        }

        .instansi-header .alamat {
            font-size: 7.5pt;
            color: #64748b;
            margin-top: 3px;
        }

        .line-double {
            border-top: 2.5px solid #1e3a8a;
            border-bottom: 0.8px solid #1e3a8a;
            height: 2px;
            margin-bottom: 12px;
        }

        /* Title */
        .doc-title {
            text-align: center;
            margin-bottom: 12px;
        }

        .doc-title h2 {
            font-size: 12pt;
            font-weight: bold;
            color: #0f172a;
            margin: 0;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .doc-title p {
            font-size: 8.5pt;
            color: #64748b;
            margin: 2px 0 0 0;
        }

        /* Information Box */
        .info-card {
            width: 100%;
            border-collapse: collapse;
            background-color: #f8fafc;
            border: 1px solid #cbd5e1;
            border-radius: 4px;
            margin-bottom: 14px;
        }

        .info-card td {
            padding: 6px 10px;
            vertical-align: top;
            font-size: 8pt;
        }

        .info-label {
            color: #64748b;
            font-weight: bold;
            width: 110px;
        }

        .info-value {
            color: #0f172a;
            font-weight: 500;
        }

        /* Data Table */
        table.data-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 14px;
        }

        table.data-table th {
            background-color: #1e293b;
            color: #ffffff;
            font-size: 7.5pt;
            font-weight: bold;
            text-transform: uppercase;
            padding: 6px 6px;
            border: 1px solid #0f172a;
            letter-spacing: 0.3px;
        }

        table.data-table td {
            border: 1px solid #cbd5e1;
            padding: 5px 6px;
            font-size: 8pt;
            vertical-align: middle;
        }

        .row-even {
            background-color: #ffffff;
        }

        .row-odd {
            background-color: #f8fafc;
        }

        .sub-info {
            font-size: 7pt;
            color: #64748b;
            margin-top: 1px;
        }

        .nominal-text {
            font-family: 'Courier', monospace;
            font-weight: bold;
            color: #0f172a;
        }

        /* Badges */
        .badge {
            display: inline-block;
            padding: 2px 6px;
            font-size: 7pt;
            font-weight: bold;
            border-radius: 3px;
            text-align: center;
        }

        .badge-success {
            background-color: #dcfce7;
            color: #15803d;
            border: 1px solid #bbf7d0;
        }

        .badge-warning {
            background-color: #fef3c7;
            color: #b45309;
            border: 1px solid #fde68a;
        }

        /* Total Row */
        .total-row td {
            background-color: #f1f5f9;
            border-top: 2px solid #0f172a;
            font-weight: bold;
            font-size: 8.5pt;
            padding: 7px 6px;
        }

        /* Signature Section */
        .ttd-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
            page-break-inside: avoid;
        }

        .ttd-table td {
            vertical-align: top;
            font-size: 8.5pt;
        }

        .ttd-box {
            text-align: center;
            width: 230px;
            float: right;
        }

        .ttd-space {
            height: 55px;
        }

        /* Footer Note */
        .footer-note {
            position: fixed;
            bottom: -0.5cm;
            left: 0;
            right: 0;
            text-align: center;
            font-size: 7pt;
            color: #94a3b8;
            border-top: 1px solid #e2e8f0;
            padding-top: 4px;
        }
    </style>
</head>
<body>

    {{-- Kop Surat --}}
    <table class="kop-table">
        <tr>
            <td width="80" align="left" style="vertical-align: middle;">
                @if(file_exists(public_path('images/logo.png')))
                    <img src="{{ public_path('images/logo.png') }}" class="logo-img" alt="Logo">
                @endif
            </td>
            <td class="instansi-header" style="vertical-align: middle;">
                <div class="pemkab">Pemerintah Kabupaten Mamberamo Tengah</div>
                <div class="dinas">Dinas Pendidikan</div>
                <div class="subdinas">Sistem Monitoring Dana Bantuan Studi & Beasiswa</div>
                <div class="alamat">Alamat: Jl. Kobakma, Kabupaten Mamberamo Tengah, Provinsi Papua Pegunungan</div>
            </td>
            <td width="80"></td>
        </tr>
    </table>
    <div class="line-double"></div>

    {{-- Judul Dokumen --}}
    <div class="doc-title">
        <h2>Laporan Rekapitulasi Penggunaan Dana Beasiswa</h2>
        <p>Tahun Angkatan {{ $tahun }}</p>
    </div>

    {{-- Info Card Ringkasan & Filter --}}
    <table class="info-card">
        <tr>
            <td width="50%">
                <table width="100%">
                    <tr>
                        <td class="info-label">Tahun Angkatan</td>
                        <td width="10">:</td>
                        <td class="info-value">{{ $tahun }}</td>
                    </tr>
                    <tr>
                        <td class="info-label">Perguruan Tinggi</td>
                        <td>:</td>
                        <td class="info-value">{{ $perguruanTinggi ?: 'Semua Perguruan Tinggi' }}</td>
                    </tr>
                    <tr>
                        <td class="info-label">Jenis Beasiswa</td>
                        <td>:</td>
                        <td class="info-value">{{ $jenisBeasiswa ?: 'Semua Jenis Beasiswa' }}</td>
                    </tr>
                    <tr>
                        <td class="info-label">Kategori</td>
                        <td>:</td>
                        <td class="info-value">{{ $kategoriNama ?: 'Semua Kategori' }}</td>
                    </tr>
                </table>
            </td>
            <td width="50%">
                <table width="100%">
                    <tr>
                        <td class="info-label">Tanggal Cetak</td>
                        <td width="10">:</td>
                        <td class="info-value">{{ now()->translatedFormat('d F Y') }}</td>
                    </tr>
                    <tr>
                        <td class="info-label">Total Transaksi</td>
                        <td>:</td>
                        <td class="info-value">{{ number_format($totalPenggunaan) }} Laporan</td>
                    </tr>
                    <tr>
                        <td class="info-label">Total Dana Realisasi</td>
                        <td>:</td>
                        <td class="info-value" style="color: #059669; font-weight: bold;">
                            Rp {{ number_format($totalNominal, 0, ',', '.') }}
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>

    {{-- Data Tabel --}}
    <table class="data-table">
        <thead>
            <tr>
                <th width="24" align="center">NO</th>
                <th width="150">MAHASISWA</th>
                <th width="150">PERGURUAN TINGGI / PRODI</th>
                <th width="75">BEASISWA</th>
                <th width="100">KATEGORI</th>
                <th width="65" align="center">TANGGAL</th>
                <th width="90" align="right">NOMINAL</th>
                <th width="70" align="center">STATUS</th>
            </tr>
        </thead>
        <tbody>
            @forelse($laporans as $item)
                <tr class="{{ $loop->even ? 'row-even' : 'row-odd' }}">
                    <td align="center">{{ $loop->iteration }}</td>
                    <td>
                        <strong style="color: #0f172a;">{{ $item->mahasiswa->nama }}</strong>
                        <div class="sub-info">NIM: {{ $item->mahasiswa->nim }}</div>
                    </td>
                    <td>
                        {{ $item->mahasiswa->perguruan_tinggi }}
                        <div class="sub-info">{{ $item->mahasiswa->program_studi }}</div>
                    </td>
                    <td>{{ $item->mahasiswa->jenis_beasiswa }}</td>
                    <td>{{ $item->kategori?->nama ?? '-' }}</td>
                    <td align="center">{{ $item->tanggal->format('d/m/Y') }}</td>
                    <td align="right" class="nominal-text">
                        Rp {{ number_format($item->nominal, 0, ',', '.') }}
                    </td>
                    <td align="center">
                        @if($item->tanggal_monitoring)
                            <span class="badge badge-success">Sudah</span>
                        @else
                            <span class="badge badge-warning">Belum</span>
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" align="center" style="padding: 20px; color: #64748b;">
                        Tidak ditemukan data penggunaan dana beasiswa.
                    </td>
                </tr>
            @endforelse
        </tbody>
        @if($laporans->count() > 0)
            <tfoot>
                <tr class="total-row">
                    <td colspan="6" align="right" style="text-transform: uppercase;">
                        Total Realisasi Dana Beasiswa:
                    </td>
                    <td align="right" class="nominal-text" style="color: #059669; font-size: 9pt;">
                        Rp {{ number_format($totalNominal, 0, ',', '.') }}
                    </td>
                    <td></td>
                </tr>
            </tfoot>
        @endif
    </table>

    {{-- Tanda Tangan --}}
    <table class="ttd-table">
        <tr>
            <td width="60%"></td>
            <td width="40%">
                <div class="ttd-box">
                    <div>Kobakma, {{ now()->translatedFormat('d F Y') }}</div>
                    <div style="font-weight: bold; margin-top: 3px;">Kepala Dinas Pendidikan</div>
                    <div style="font-size: 8pt; color: #475569;">Kabupaten Mamberamo Tengah</div>
                    <div class="ttd-space"></div>
                    <div style="font-weight: bold; text-decoration: underline;">( .................................................... )</div>
                    <div style="font-size: 8pt; color: #64748b; margin-top: 2px;">NIP. ....................................................</div>
                </div>
            </td>
        </tr>
    </table>

    {{-- Footer --}}
    <div class="footer-note">
        Dokumen ini dicetak secara otomatis melalui Sistem Monitoring Dana Bantuan Studi Kabupaten Mamberamo Tengah pada {{ now()->translatedFormat('d F Y H:i') }} WIT.
    </div>

</body>
</html>