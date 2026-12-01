<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Resmi Penyaluran Air Bersih - BPBD Purbalingga</title>
    <style>
        @page {
            size: A4 landscape;
            margin: 14mm 14mm 16mm 14mm;
        }
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }
        body {
            font-family: 'DejaVu Sans', Arial, sans-serif;
            background-color: {{ !empty($isPdf) ? '#ffffff' : '#F8FAFC' }};
            color: #101828;
            font-size: 10px;
            line-height: 1.4;
            padding: {{ !empty($isPdf) ? '0' : '24px' }};
        }
        .container {
            max-width: 1080px;
            margin: 0 auto;
            background: #ffffff;
            padding: {{ !empty($isPdf) ? '0' : '28px 32px' }};
            border-radius: {{ !empty($isPdf) ? '0' : '12px' }};
            border: {{ !empty($isPdf) ? 'none' : '1px solid #E4E7EC' }};
        }

        .action-toolbar {
            max-width: 1080px;
            margin: 0 auto 16px auto;
            background: #ffffff;
            padding: 12px 20px;
            border-radius: 10px;
            border: 1px solid #E4E7EC;
        }
        .btn-print {
            background-color: #00629B;
            color: #ffffff;
            padding: 8px 16px;
            border-radius: 8px;
            font-weight: 600;
            font-size: 12px;
            cursor: pointer;
            border: none;
        }
        .btn-close {
            background-color: #F8FAFC;
            color: #344054;
            border: 1px solid #D0D5DD;
            padding: 8px 16px;
            border-radius: 8px;
            font-weight: 600;
            font-size: 12px;
            cursor: pointer;
        }

        /* Kop Surat Resmi (menggunakan tabel agar kompatibel penuh dengan DomPDF) */
        .kop-table {
            width: 100%;
            border-collapse: collapse;
            border-bottom: 3px double #101828;
            margin-bottom: 14px;
        }
        .kop-table td {
            border: none;
            padding-bottom: 10px;
            vertical-align: middle;
        }
        .kop-logo {
            width: 64px;
            height: auto;
        }
        .kop-text {
            text-align: center;
        }
        .kop-text h2 {
            font-size: 12px;
            font-weight: 700;
            color: #101828;
            text-transform: uppercase;
            letter-spacing: 0.4px;
        }
        .kop-text h1 {
            font-size: 14px;
            font-weight: 700;
            color: #00629B;
            text-transform: uppercase;
            letter-spacing: 0.4px;
            margin: 2px 0;
        }
        .kop-text p {
            font-size: 9px;
            color: #475467;
        }

        .doc-title {
            text-align: center;
            margin-bottom: 12px;
        }
        .doc-title h3 {
            font-size: 12px;
            font-weight: 700;
            text-transform: uppercase;
            color: #101828;
            letter-spacing: 0.4px;
        }
        .doc-title p {
            font-size: 9.5px;
            color: #667085;
            margin-top: 2px;
        }

        /* Parameter Filter Aktif */
        .meta-table {
            width: 100%;
            border-collapse: collapse;
            background: #F8FAFC;
            border: 1px solid #EAECF0;
            margin-bottom: 14px;
            font-size: 9.5px;
        }
        .meta-table td {
            padding: 5px 10px;
            border: none;
            vertical-align: top;
        }
        .meta-label {
            font-weight: 700;
            color: #475467;
            width: 115px;
        }
        .meta-val {
            color: #101828;
        }

        /* Tabel Data Resmi */
        table.report-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 9px;
            margin-bottom: 16px;
        }
        table.report-table th,
        table.report-table td {
            border: 1px solid #D0D5DD;
            padding: 5px 7px;
            vertical-align: middle;
        }
        table.report-table th {
            background-color: #EBF5FB;
            color: #00629B;
            font-weight: 700;
            text-align: left;
            text-transform: uppercase;
            font-size: 8.5px;
        }
        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .font-mono { font-family: 'DejaVu Sans Mono', monospace; }
        .font-bold { font-weight: 700; }

        .badge {
            display: inline-block;
            padding: 2px 6px;
            border-radius: 3px;
            font-size: 8px;
            font-weight: 700;
            text-align: center;
        }
        .badge-sukses { background: #ECFDF3; color: #027A48; border: 1px solid #A6F4C5; }
        .badge-proses { background: #EBF5FB; color: #00629B; border: 1px solid #BAE3F5; }
        .badge-jadwal { background: #FFFAEB; color: #B54708; border: 1px solid #FEDF89; }
        .badge-kendala { background: #FEF3F2; color: #B42318; border: 1px solid #FECDCA; }

        /* Tanda Tangan */
        .signature-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 18px;
        }
        .signature-table td {
            border: none;
            vertical-align: top;
        }
        .signature-box {
            width: 260px;
            text-align: center;
            font-size: 9.5px;
        }
        .signature-space {
            height: 52px;
        }

        @media print {
            body {
                background: #ffffff;
                padding: 0;
            }
            .action-toolbar {
                display: none !important;
            }
            .container {
                border: none;
                padding: 0;
                width: 100%;
                max-width: 100%;
            }
        }
    </style>
</head>
<body>
    @if(empty($isPdf))
        <div class="action-toolbar">
            <table style="width: 100%; border-collapse: collapse;">
                <tr>
                    <td style="border: none;">
                        <span style="font-weight: 700; color: #101828;">Pratinjau Cetak Dokumen Resmi</span>
                        <span style="color: #667085; font-size: 11px; margin-left: 8px;">Format Siap Cetak (A4 Landscape)</span>
                    </td>
                    <td style="border: none; text-align: right;">
                        <button onclick="window.print()" class="btn-print">Cetak / Simpan PDF</button>
                        <button onclick="window.close()" class="btn-close">Tutup</button>
                    </td>
                </tr>
            </table>
        </div>
    @endif

    @php
        $logoPath = public_path('images/logo-lingga.png');
        $logoSrc = !empty($isPdf)
            ? (file_exists($logoPath) ? $logoPath : null)
            : asset('images/logo-lingga.png');
    @endphp

    <div class="container">
        <!-- Kop Surat -->
        <table class="kop-table">
            <tr>
                @if($logoSrc)
                    <td style="width: 78px;">
                        <img src="{{ $logoSrc }}" alt="Logo Lingga Air" class="kop-logo">
                    </td>
                @endif
                <td class="kop-text">
                    <h2>Pemerintah Kabupaten Purbalingga</h2>
                    <h1>Badan Penanggulangan Bencana Daerah (BPBD)</h1>
                    <p>Jl. Mayjen Sungkono No. 37 Purbalingga, Jawa Tengah 53311 | Telp: (0281) 891011 | Email: bpbd@purbalinggakab.go.id</p>
                </td>
                @if($logoSrc)
                    <td style="width: 78px;"></td>
                @endif
            </tr>
        </table>

        <!-- Judul Laporan -->
        <div class="doc-title">
            <h3>Laporan Rekapitulasi Penyaluran Bantuan Air Bersih Darurat</h3>
            <p>Sistem Informasi Penyaluran Air Bersih Tanggap Darurat Kekeringan (Lingga Air) &bull; Dicetak: {{ $tanggalCetak }}</p>
        </div>

        <!-- Parameter Metadata Filter -->
        <table class="meta-table">
            <tr>
                <td class="meta-label">Periode Tanggal</td>
                <td class="meta-val">: {{ !empty($filters['start_date']) ? \Carbon\Carbon::parse($filters['start_date'])->translatedFormat('d M Y') : 'Semua Tanggal' }} s/d {{ !empty($filters['end_date']) ? \Carbon\Carbon::parse($filters['end_date'])->translatedFormat('d M Y') : 'Sekarang' }}</td>
                <td class="meta-label">Wilayah Kecamatan</td>
                <td class="meta-val">: {{ !empty($filters['kecamatan']) ? 'Kec. ' . $filters['kecamatan'] : 'Seluruh Kecamatan' }}</td>
            </tr>
            <tr>
                <td class="meta-label">Mitra Penyalur</td>
                <td class="meta-val">: {{ $penyalurAktif ? $penyalurAktif->nama_penyalur : ($isPenyalur ? 'Armada Penyalur' : 'Seluruh Mitra Penyalur (PMI/PDAM/BPBD)') }}</td>
                <td class="meta-label">Status Distribusi</td>
                <td class="meta-val">: {{ !empty($filters['status']) ? $filters['status'] : 'Seluruh Status Penyaluran' }}</td>
            </tr>
        </table>

        <!-- Tabel Data -->
        <table class="report-table">
            <thead>
                <tr>
                    <th class="text-center" style="width: 24px;">No</th>
                    <th style="width: 82px;">Kode Penyaluran</th>
                    <th style="width: 62px;">Tanggal</th>
                    <th>Desa &amp; Kecamatan</th>
                    <th>Titik Serah Terima</th>
                    <th>Mitra &amp; No Polisi</th>
                    <th class="text-right" style="width: 56px;">Volume</th>
                    <th class="text-center" style="width: 40px;">Tangki</th>
                    <th>Penerima</th>
                    <th class="text-center" style="width: 68px;">Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($data as $index => $row)
                    <tr>
                        <td class="text-center">{{ $index + 1 }}</td>
                        <td class="font-mono font-bold" style="color: #00629B;">{{ $row->kode_penyaluran }}</td>
                        <td>{{ $row->tanggal_penyaluran ? \Carbon\Carbon::parse($row->tanggal_penyaluran)->translatedFormat('d/m/Y') : '-' }}</td>
                        <td>
                            <strong>Desa {{ $row->desa->nama_desa ?? $row->kode_desa }}</strong><br>
                            <span style="color: #667085; font-size: 8px;">Kec. {{ $row->desa->kecamatan ?? '-' }}</span>
                        </td>
                        <td>{{ $row->titik_serah_terima ?? '-' }}</td>
                        <td>
                            {{ $row->penyalur->nama_penyalur ?? 'BPBD' }}<br>
                            <span class="font-mono" style="color: #667085; font-size: 8px;">{{ $row->armada_nopol ?? '-' }}</span>
                        </td>
                        <td class="text-right font-bold">{{ number_format($row->volume_air_liter, 0, ',', '.') }} L</td>
                        <td class="text-center">{{ $row->jumlah_tangki }}</td>
                        <td>
                            {{ $row->nama_penerima ?? '-' }}
                            @if($row->no_telepon_penerima)
                                <br><span style="color: #667085; font-size: 8px;">{{ $row->no_telepon_penerima }}</span>
                            @endif
                        </td>
                        <td class="text-center">
                            @if($row->status === 'Terkirim')
                                <span class="badge badge-sukses">Terkirim</span>
                            @elseif($row->status === 'Dalam Pengiriman')
                                <span class="badge badge-proses">Pengiriman</span>
                            @elseif($row->status === 'Dijadwalkan')
                                <span class="badge badge-jadwal">Dijadwalkan</span>
                            @else
                                <span class="badge badge-kendala">Kendala</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="10" class="text-center" style="padding: 20px; color: #667085;">
                            Tidak ada catatan penyaluran air bersih yang sesuai dengan filter yang dipilih.
                        </td>
                    </tr>
                @endforelse
            </tbody>
            @if($data->isNotEmpty())
                <tfoot>
                    <tr style="background-color: #F8FAFC; font-weight: bold;">
                        <td colspan="6" class="text-right">TOTAL AIR BERSIH SUKSES TERKIRIM:</td>
                        <td class="text-right" style="color: #00629B;">{{ number_format($totalVolume, 0, ',', '.') }} L</td>
                        <td class="text-center">{{ $totalTangki }}</td>
                        <td colspan="2"></td>
                    </tr>
                </tfoot>
            @endif
        </table>

        <!-- Lembar Tanda Tangan & Pengesahan -->
        <table class="signature-table">
            <tr>
                <td>&nbsp;</td>
                <td class="signature-box">
                    <p>Purbalingga, {{ \Carbon\Carbon::now()->translatedFormat('d F Y') }}</p>
                    <p style="font-weight: 700; margin-top: 3px;">
                        @if($isPenyalur && $penyalurAktif)
                            Koordinator Armada {{ $penyalurAktif->nama_penyalur }}
                        @else
                            a.n. Kepala Pelaksana BPBD Kab. Purbalingga<br>
                            Kabid Kedaruratan &amp; Logistik
                        @endif
                    </p>
                    <div class="signature-space"></div>
                    <p style="font-weight: 700; text-decoration: underline;">
                        @if($isPenyalur && $penyalurAktif)
                            ( {{ $user->username ?? 'Petugas Armada' }} )
                        @else
                            ( Raditya Wibowo, S.STP, M.Si )
                        @endif
                    </p>
                    <p style="color: #667085; font-size: 8.5px;">
                        @if($isPenyalur)
                            Petugas Operasional Terdaftar
                        @else
                            NIP. 19820412 200604 1 008
                        @endif
                    </p>
                </td>
            </tr>
        </table>
    </div>
</body>
</html>
