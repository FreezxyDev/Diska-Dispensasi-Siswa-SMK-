<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Surat Keterangan Izin / Dispensasi</title>
    <style>
        /* ── Reset & Base ─────────────────────────────────────────────── */
        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'Times New Roman', Times, serif;
            font-size: 11pt;
            color: #1a1a1a;
            background: #fff;
            width: 100%;
        }

        /* ── Wrapper utama ─────────────────────────────────────────────── */
        .page {
            width: 100%;
            max-width: 700px;
            margin: 0 auto;
            padding: 24px 40px 32px;
        }

        /* ── HEADER / KOP SURAT ──────────────────────────────────────── */
        .header {
            display: table;
            width: 100%;
            border-bottom: 3px solid #1a1a1a;
            padding-bottom: 10px;
            margin-bottom: 14px;
        }

        .header-logo {
            display: table-cell;
            width: 70px;
            vertical-align: middle;
            text-align: center;
        }

        .header-logo img {
            width: 60px;
            height: 60px;
            object-fit: contain;
        }

        .header-text {
            display: table-cell;
            vertical-align: middle;
            text-align: center;
            padding: 0 8px;
        }

        .header-text .instansi-atas {
            font-size: 9.5pt;
            letter-spacing: 0.5px;
            color: #333;
        }

        .header-text .instansi-nama {
            font-size: 17pt;
            font-weight: bold;
            letter-spacing: 1px;
            line-height: 1.1;
        }

        .header-text .instansi-alamat {
            font-size: 8.5pt;
            color: #444;
            margin-top: 2px;
        }

        .header-right-logo {
            display: table-cell;
            width: 70px;
            vertical-align: middle;
            text-align: center;
        }

        .header-right-logo img {
            width: 55px;
            height: 55px;
            object-fit: contain;
        }

        /* ── JUDUL SURAT ─────────────────────────────────────────────── */
        .judul-surat {
            text-align: center;
            margin: 14px 0 4px;
        }

        .judul-surat h2 {
            font-size: 12pt;
            font-weight: bold;
            text-decoration: underline;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .nomor-surat {
            text-align: center;
            font-size: 9.5pt;
            color: #555;
            margin-bottom: 16px;
        }

        /* ── INTRO PARAGRAF ──────────────────────────────────────────── */
        .intro {
            font-size: 10.5pt;
            line-height: 1.6;
            text-align: justify;
            margin-bottom: 12px;
        }

        /* ── TABEL DATA SISWA ─────────────────────────────────────────── */
        .data-siswa {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 14px;
        }

        .data-siswa td {
            padding: 3px 4px;
            font-size: 10.5pt;
            vertical-align: top;
        }

        .data-siswa .label { width: 130px; }
        .data-siswa .sep   { width: 12px;  text-align: center; }

        /* ── KOTAK JENIS PERMOHONAN ───────────────────────────────────── */
        .box-jenis {
            border: 1px solid #aaa;
            border-radius: 3px;
            padding: 10px 14px;
            margin-bottom: 14px;
            background: #fafafa;
        }

        .box-jenis table {
            width: 100%;
            border-collapse: collapse;
        }

        .box-jenis td {
            padding: 2px 0;
            font-size: 10.5pt;
            vertical-align: top;
        }

        .box-jenis .label  { width: 130px; font-weight: bold; }
        .box-jenis .sep    { width: 12px; text-align: center; }

        .badge-jenis {
            display: inline-block;
            background: #4CAF50;
            color: #fff;
            padding: 1px 10px;
            border-radius: 12px;
            font-size: 9.5pt;
            font-weight: bold;
            text-transform: capitalize;
        }

        /* ── ALASAN ──────────────────────────────────────────────────── */
        .section-title {
            font-size: 8.5pt;
            font-weight: bold;
            letter-spacing: 1px;
            text-transform: uppercase;
            color: #777;
            border-top: 1px solid #ddd;
            padding-top: 8px;
            margin-top: 6px;
            margin-bottom: 5px;
        }

        .alasan-box {
            font-size: 10.5pt;
            font-style: italic;
            color: #333;
            padding: 6px 10px;
            border-left: 3px solid #888;
            margin-bottom: 12px;
            background: #f9f9f9;
        }

        /* ── LAMPIRAN ─────────────────────────────────────────────────── */
        .lampiran-row {
            font-size: 10.5pt;
            margin-bottom: 16px;
        }

        /* ── PERSETUJUAN ──────────────────────────────────────────────── */
        .section-title-persetujuan {
            font-size: 8.5pt;
            font-weight: bold;
            letter-spacing: 1px;
            text-transform: uppercase;
            color: #777;
            border-top: 1px solid #ddd;
            padding-top: 8px;
            margin-bottom: 10px;
        }

        .approval-table {
            width: 100%;
            border-collapse: collapse;
        }

        .approval-table td {
            width: 50%;
            text-align: center;
            vertical-align: top;
            padding: 8px 10px;
        }

        .approval-box {
            border: 1px solid #ccc;
            border-radius: 4px;
            padding: 10px 12px;
            min-height: 110px;
        }

        .approval-box .role-title {
            font-weight: bold;
            font-size: 10.5pt;
            margin-bottom: 4px;
        }

        .approval-box .status-badge {
            display: inline-block;
            padding: 1px 10px;
            border-radius: 12px;
            font-size: 9pt;
            font-weight: bold;
            margin-bottom: 4px;
        }

        .status-disetujui { background: #e8f5e9; color: #2e7d32; border: 1px solid #a5d6a7; }
        .status-ditolak   { background: #ffebee; color: #c62828; border: 1px solid #ef9a9a; }
        .status-pending   { background: #fff8e1; color: #f57f17; border: 1px solid #ffe082; }

        .approval-box .tanggal {
            font-size: 9pt;
            color: #666;
            margin-bottom: 24px; /* ruang tanda tangan */
        }

        .approval-box .ttd-line {
            border-top: 1px solid #555;
            margin: 0 10px 4px;
        }

        .approval-box .ttd-jabatan {
            font-size: 9.5pt;
            font-weight: bold;
        }

        .approval-box .ttd-nama {
            font-size: 10pt;
            font-weight: bold;
            margin-top: 2px;
        }

        .approval-box .ttd-nip {
            font-size: 8.5pt;
            color: #555;
        }

        /* ── PENUTUP ─────────────────────────────────────────────────── */
        .penutup {
            margin-top: 18px;
            font-size: 10.5pt;
            text-align: justify;
            line-height: 1.6;
            border-top: 1px solid #ddd;
            padding-top: 14px;
        }

        /* ── FOOTER LOGO PROGRAM ─────────────────────────────────────── */
        .footer-logo {
            margin-top: 20px;
            text-align: center;
            padding-top: 10px;
            border-top: 1px solid #eee;
        }

        .footer-logo img {
            width: 38px;
            height: 38px;
            object-fit: contain;
            opacity: 0.65;
        }

        .footer-logo .footer-text {
            font-size: 7.5pt;
            color: #aaa;
            margin-top: 3px;
            letter-spacing: 0.5px;
        }
    </style>
</head>
<body>
<div class="page">

    {{-- ═══════════════════ KOP SURAT ═══════════════════ --}}
    <div class="header">
        {{-- Logo kiri (logo sekolah/dinas) --}}
        <div class="header-logo">
            @php $logoPath = public_path('logo.ico'); @endphp
            @if(file_exists($logoPath))
                <img src="{{ $logoPath }}" alt="Logo">
            @else
                {{-- Placeholder lingkaran jika logo belum ada --}}
                <div style="width:56px;height:56px;border:2px solid #333;border-radius:50%;margin:auto;"></div>
            @endif
        </div>

        {{-- Teks kop --}}
        <div class="header-text">
            <div class="instansi-atas">PEMERINTAH DAERAH &mdash; DINAS PENDIDIKAN</div>
            <div class="instansi-nama">SMK NEGERI 11 CIMAHI</div>
            <div class="instansi-alamat">
                Jl. Budi Cilember, Kel. Sadariya, Kec. Cimahi, Kota Bandung, Jawa Barat<br>
                NPSN: 20219175
            </div>
        </div>

        {{-- Logo kanan (logo program RPL / sekolah) --}}
        <div class="header-right-logo">
            @if(file_exists($logoPath))
                <img src="{{ $logoPath }}" alt="Logo Program">
            @endif
        </div>
    </div>

    {{-- ═══════════════════ JUDUL ═══════════════════════ --}}
    <div class="judul-surat">
        <h2>Surat Keterangan Izin / Dispensasi</h2>
    </div>
    <div class="nomor-surat">
        Nomor: DISCA/{{ str_pad($izin->id, 4, '0', STR_PAD_LEFT) }}/{{ date('Y', strtotime($izin->created_at)) }}
    </div>

    {{-- ═══════════════════ INTRO ════════════════════════ --}}
    <p class="intro">
        Yang bertanda tangan di bawah ini menerangkan bahwa siswa yang namanya tercantum di bawah ini
        telah mengajukan izin/dispensasi dan telah mendapat persetujuan dari pihak yang berwenang
        di lingkungan SMK Negeri 11 Cimahi.
    </p>

    {{-- ═══════════════════ DATA SISWA ════════════════════ --}}
    <table class="data-siswa">
        <tr>
            <td class="label">Nama Siswa</td>
            <td class="sep">:</td>
            <td>{{ $izin->siswa->nama }}</td>
        </tr>
        <tr>
            <td class="label">NIS</td>
            <td class="sep">:</td>
            <td>{{ $izin->siswa->nis }}</td>
        </tr>
        <tr>
            <td class="label">Kelas / Program</td>
            <td class="sep">:</td>
            <td>{{ $izin->siswa->kelas }}</td>
        </tr>
    </table>

    {{-- ═══════════════════ JENIS & TANGGAL ══════════════ --}}
    <div class="box-jenis">
        <table>
            <tr>
                <td class="label">Jenis Permohonan</td>
                <td class="sep">:</td>
                <td>
                    <span class="badge-jenis">{{ ucfirst($izin->jenis) }}</span>
                </td>
            </tr>
            <tr>
                <td class="label">Tanggal Mulai</td>
                <td class="sep">:</td>
                <td>{{ \Carbon\Carbon::parse($izin->tanggal_mulai)->translatedFormat('l, d F Y') }}</td>
            </tr>
            <tr>
                <td class="label">Tanggal Selesai</td>
                <td class="sep">:</td>
                <td>{{ \Carbon\Carbon::parse($izin->tanggal_selesai)->translatedFormat('l, d F Y') }}</td>
            </tr>
            <tr>
                <td class="label">Lama Izin</td>
                <td class="sep">:</td>
                <td>
                    @php
                        $mulai    = \Carbon\Carbon::parse($izin->tanggal_mulai);
                        $selesai  = \Carbon\Carbon::parse($izin->tanggal_selesai);
                        $lamaHari = $mulai->diffInDays($selesai) + 1;
                    @endphp
                    {{ $lamaHari }} hari kalender
                </td>
            </tr>
        </table>
    </div>

    {{-- ═══════════════════ ALASAN ════════════════════════ --}}
    <div class="section-title">Alasan / Keterangan</div>
    <div class="alasan-box">
        &ldquo;{{ $izin->alasan }}&rdquo;
    </div>

    {{-- ═══════════════════ LAMPIRAN ═════════════════════ --}}
    <div class="lampiran-row">
        <strong>Lampiran</strong> :
        @if($izin->surat_pendukung)
            Surat pendukung terlampir
        @elseif($izin->surat_dokter)
            Surat dokter terlampir
        @else
            &mdash; (tidak ada lampiran)
        @endif
    </div>

    {{-- ═══════════════════ PERSETUJUAN ══════════════════ --}}
    <div class="section-title-persetujuan">Persetujuan</div>

    <table class="approval-table">
        <tr>
            {{-- WALI KELAS --}}
            <td>
                <div class="approval-box">
                    <div class="role-title">Wali Kelas {{ $izin->siswa->kelas }}</div>

                    @if($izin->status_wali === 'disetujui')
                        <span class="status-badge status-disetujui">&#10003; Disetujui</span>
                    @elseif($izin->status_wali === 'ditolak')
                        <span class="status-badge status-ditolak">&#10005; Ditolak</span>
                    @else
                        <span class="status-badge status-pending">&#8987; Menunggu</span>
                    @endif

                    <div class="tanggal">
                        {{ $izin->updated_at ? \Carbon\Carbon::parse($izin->updated_at)->format('d M Y') : '' }}
                    </div>

                    <div class="ttd-line"></div>
                    <div class="ttd-jabatan">Wali Kelas</div>

                    @if($izin->waliGuru)
                        <div class="ttd-nama">{{ $izin->waliGuru->nama }}</div>
                        <div class="ttd-nip">NIP. {{ $izin->waliGuru->nip ?? '—' }}</div>
                    @else
                        <div class="ttd-nama">&nbsp;</div>
                        <div class="ttd-nip">NIP. —</div>
                    @endif
                </div>
            </td>

            {{-- KESISWAAN --}}
            <td>
                <div class="approval-box">
                    <div class="role-title">Bagian Kesiswaan</div>

                    @if($izin->status_kesiswaan === 'disetujui')
                        <span class="status-badge status-disetujui">&#10003; Disetujui</span>
                    @elseif($izin->status_kesiswaan === 'ditolak')
                        <span class="status-badge status-ditolak">&#10005; Ditolak</span>
                    @else
                        <span class="status-badge status-pending">&#8987; Menunggu</span>
                    @endif

                    <div class="tanggal">
                        {{ $izin->updated_at ? \Carbon\Carbon::parse($izin->updated_at)->format('d M Y') : '' }}
                    </div>

                    <div class="ttd-line"></div>
                    <div class="ttd-jabatan">Kepala Kesiswaan</div>

                    @if($izin->kesiswaanGuru)
                        <div class="ttd-nama">{{ $izin->kesiswaanGuru->nama }}</div>
                        <div class="ttd-nip">NIP. {{ $izin->kesiswaanGuru->nip ?? '—' }}</div>
                    @else
                        <div class="ttd-nama">&nbsp;</div>
                        <div class="ttd-nip">NIP. —</div>
                    @endif
                </div>
            </td>
        </tr>
    </table>

    {{-- ═══════════════════ PENUTUP ═══════════════════════ --}}
    <p class="penutup">
        Demikian surat keterangan ini dibuat dengan sebenar-benarnya untuk dapat dipergunakan
        sebagaimana mestinya.
    </p>

    {{-- ═══════════════════ FOOTER LOGO PROGRAM ═══════════ --}}
    <div class="footer-logo">
        @if(file_exists($logoPath))
            <img src="{{ $logoPath }}" alt="Logo Program">
        @endif
        <div class="footer-text">Sistem Dispensasi &mdash; SMK Negeri 11 Cimahi</div>
    </div>

</div>
</body>
</html>
