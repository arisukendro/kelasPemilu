<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title><?= esc($title ?? 'Sertifikat Resmi') ?></title>
    <style>
        @page {
            size: 297mm 210mm;
            margin: 6mm 8mm 5mm 8mm;
        }

        * {
            box-sizing: border-box;
        }

        body {
            font-family: 'Helvetica', 'Arial', sans-serif;
            margin: 0;
            padding: 0;
            color: #1e293b;
            background-color: #ffffff;
            font-size: 9pt;
            line-height: 1.3;
        }

        .cert-sheet {
            width: 100%;
            height: 194mm;
            border: 3.5px solid #b91c1c;
            padding: 3px;
            position: relative;
            background-color: #ffffff;
        }

        .page2 {
            page-break-before: always;
        }

        .cert-inner {
            border: 1.5px solid #d97706;
            height: 186mm;
            padding: 4mm 7mm 3mm 7mm;
            background-color: #fffefb;
            position: relative;
        }

        /* Ornate Corner Flourishes (L-shaped) */
        .corner-flourish {
            position: absolute;
            width: 22px;
            height: 22px;
            border-color: #b91c1c;
            border-style: solid;
            z-index: 2;
        }
        .corner-tl { top: 3px; left: 3px; border-width: 3.5px 0 0 3.5px; }
        .corner-tr { top: 3px; right: 3px; border-width: 3.5px 3.5px 0 0; }
        .corner-bl { bottom: 3px; left: 3px; border-width: 0 0 3.5px 3.5px; }
        .corner-br { bottom: 3px; right: 3px; border-width: 0 3.5px 3.5px 0; }

        /* Central Watermark Background */
        .cert-watermark {
            position: absolute;
            top: 50%;
            left: 50%;
            margin-left: -90px;
            margin-top: -90px;
            width: 180px;
            height: 180px;
            z-index: 0;
            text-align: center;
        }

        .cert-watermark img {
            width: 180px;
            height: 180px;
            display: block;
        }

        table.page-table {
            width: 100%;
            border-collapse: collapse;
            position: relative;
            z-index: 1;
        }

        /* Typography disesuaikan dengan view.php */
        .kpu-header-title {
            font-family: 'Helvetica', 'Arial', sans-serif;
            font-size: 9pt;
            font-weight: bold;
            letter-spacing: 2px;
            color: #1e293b;
            text-transform: uppercase;
        }

        .cert-main-title {
            font-family: 'Georgia', 'DejaVu Serif', 'Times New Roman', serif;
            font-size: 24pt;
            font-weight: bold;
            color: #991b1c;
            letter-spacing: 3.5px;
            margin: 2px 0 1px 0;
            text-transform: uppercase;
            text-align: center;
        }

        .cert-number {
            font-size: 9pt;
            color: #64748b;
            letter-spacing: 1.8px;
            font-weight: 600;
            text-align: center;
        }

        .recipient-intro {
            font-size: 9pt;
            color: #475569;
            letter-spacing: 1.5px;
            font-weight: bold;
            text-transform: uppercase;
            margin-bottom: 2px;
            text-align: center;
        }

        .recipient-name {
            font-family: 'Georgia', 'DejaVu Serif', 'Times New Roman', serif;
            font-size: 25pt;
            font-weight: bold;
            color: #0f172a;
            letter-spacing: 0.5px;
            margin: 2px 0;
            text-align: center;
        }

        .recipient-sub {
            font-size: 9.5pt;
            font-weight: 600;
            color: #475569;
            margin-bottom: 4px;
            text-align: center;
        }

        .cert-desc {
            font-size: 9.8pt;
            color: #334155;
            max-width: 790px;
            margin: 0 auto;
            line-height: 1.45;
            text-align: center;
        }

        .course-title {
            font-size: 14pt;
            font-weight: bold;
            color: #b91c1c;
            letter-spacing: 0.5px;
            margin: 5px 0 2px 0;
            text-align: center;
        }

        .course-period {
            font-size: 9pt;
            color: #64748b;
            margin-top: 2px;
            text-align: center;
        }

        /* Signatory Box */
        .sig-box {
            width: 260px;
            text-align: center;
            float: right;
            margin-right: 15px;
            position: relative;
        }

        .sig-city-date {
            font-size: 8.5pt;
            color: #0f172a;
            margin-bottom: 1px;
        }

        .sig-position {
            font-size: 8.8pt;
            font-weight: bold;
            color: #0f172a;
            line-height: 1.25;
            margin-bottom: 1px;
        }

        .sig-stack {
            position: relative;
            height: 48px;
            margin: 1px auto;
            width: 220px;
            text-align: center;
        }

        .sig-stamp {
            position: absolute;
            left: 15px;
            top: 50%;
            margin-top: -28px;
            width: 58px;
            height: 58px;
            opacity: 0.88;
            z-index: 1;
        }

        .sig-image {
            position: relative;
            z-index: 2;
            max-height: 46px;
            max-width: 140px;
            display: inline-block;
            vertical-align: middle;
            margin-top: 1px;
        }

        .sig-script {
            position: relative;
            z-index: 2;
            font-family: 'Georgia', serif;
            font-style: italic;
            font-size: 16pt;
            color: #1e3a8a;
            line-height: 48px;
        }

        .sig-name {
            font-size: 9.8pt;
            font-weight: bold;
            color: #0f172a;
            margin-top: 1px;
        }

        .sig-nip {
            font-size: 7.5pt;
            color: #64748b;
        }

        .legal-note {
            font-size: 6.5pt;
            color: #94a3b8;
            text-align: center;
            margin-top: 2px;
        }

        /* Halaman 2: Tabel Kurikulum */
        .syllabus-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 8.2pt;
            margin-top: 4px;
            margin-bottom: 4px;
        }

        .syllabus-table th,
        .syllabus-table td {
            border: 1px solid #cbd5e1;
            padding: 4px 6px;
            text-align: left;
            line-height: 1.25;
        }

        .syllabus-table th {
            background-color: #f1f5f9;
            color: #334155;
            font-weight: bold;
            text-align: center;
        }

        .syllabus-table tfoot td {
            background-color: #f8fafc;
            font-weight: bold;
        }
    </style>
</head>
<body>

    <!-- ==================== HALAMAN 1: SERTIFIKAT UTAMA ==================== -->
    <div class="cert-sheet">
        <div class="corner-flourish corner-tl"></div>
        <div class="corner-flourish corner-tr"></div>
        <div class="corner-flourish corner-bl"></div>
        <div class="corner-flourish corner-br"></div>

        <div class="cert-inner">
            <!-- Central Watermark Background -->
            <?php if (!empty($watermarkBase64)): ?>
                <div class="cert-watermark">
                    <img src="<?= $watermarkBase64 ?>" alt="Watermark">
                </div>
            <?php endif; ?>

            <table class="page-table">
                <!-- Baris 1: Header Lembaga & Judul Dokumen (25mm) -->
                <tr>
                    <td style="vertical-align: top; height: 25mm; text-align: center;">
                        <table style="margin: 0 auto; border-collapse: collapse;">
                            <tr>
                                <?php if (!empty($appIconBase64)): ?>
                                    <td style="vertical-align: middle; padding-right: 6px;">
                                        <img src="<?= $appIconBase64 ?>" width="18" height="18" alt="Logo" style="display: block;">
                                    </td>
                                <?php endif; ?>
                                <td style="vertical-align: middle;">
                                    <span class="kpu-header-title">AKADEMI KELAS PEMILU &bull; KPU KABUPATEN CILACAP</span>
                                </td>
                            </tr>
                        </table>
                        <div class="cert-main-title">
                            <?= $isInstructor ? 'SERTIFIKAT PENGHARGAAN' : 'SERTIFIKAT KELULUSAN' ?>
                        </div>
                        <div class="cert-number">NOMOR: <?= esc($certificate['nomor_sertifikat']) ?></div>
                    </td>
                </tr>

                <!-- Baris 2: Badan Sertifikat (Penerima, Narasi, Judul Kelas) (102mm) -->
                <tr>
                    <td style="vertical-align: middle; height: 102mm; text-align: center;">
                        <div class="recipient-intro">
                            <?= $isInstructor ? 'DIBERIKAN DENGAN PENUH APRESIASI DAN PENGHORMATAN KEPADA:' : 'DIBERIKAN DENGAN BANGGA KEPADA:' ?>
                        </div>

                        <div class="recipient-name">
                            <?= esc(format_nama_gelar($recipientName)) ?>
                        </div>

                        <!-- Subtitle Instansi & Kategori / Peran -->
                        <div class="recipient-sub">
                            <?php if ($isInstructor): ?>
                                <span><?= esc($recipientInstansi ?: 'Pakar &amp; Praktisi Kepemiluan') ?></span> &bull; 
                                <span style="color: #dc2626;">Peran: <?= esc($peranPengajar) ?></span>
                            <?php else: ?>
                                <?php if (!empty($recipientInstansi)): ?>
                                    <span><?= esc($recipientInstansi) ?></span> &bull; 
                                <?php endif; ?>
                                <span style="color: #dc2626;">Kategori: <?= ucfirst(str_replace('_', ' ', $recipientKategori ?: 'Umum')) ?></span>
                            <?php endif; ?>
                        </div>

                        <div class="cert-desc">
                            <?php if ($isInstructor): ?>
                                Atas dedikasi, integritas, dan kontribusi keilmuannya sebagai <strong style="color: #b91c1c;"><?= esc($peranPengajar) ?></strong> dalam menyelenggarakan dan memfasilitasi program pembelajaran kelas daring:
                            <?php else: ?>
                                Atas keberhasilannya menyelesaikan seluruh rangkaian modul materi pembelajaran kepemiluan, memenuhi presensi kehadiran, serta dinyatakan <strong>LULUS</strong> evaluasi akhir pada program:
                            <?php endif; ?>
                        </div>

                        <div class="course-title">"<?= esc($class['judul'] ?? 'Kelas Kepemiluan') ?>"</div>

                        <div class="course-period">
                            <?php if (!empty($class['tgl_mulai']) && !empty($class['tgl_selesai'])): ?>
                                Periode Pelaksanaan <?= $formatTglIndo($class['tgl_mulai']) ?> s.d. <?= $formatTglIndo($class['tgl_selesai']) ?>
                            <?php elseif (!empty($class['tgl_mulai'])): ?>
                                Dimulai pada tanggal <?= $formatTglIndo($class['tgl_mulai']) ?>
                            <?php else: ?>
                                Platform Edukasi Demokrasi &amp; Kepemiluan KPU Kabupaten Cilacap
                            <?php endif; ?>
                        </div>
                    </td>
                </tr>

                <!-- Baris 3: Area Verifikasi QR Code & Penandatangan Tunggal (44mm) -->
                <tr>
                    <td style="vertical-align: bottom; height: 44mm; padding-top: 3px; border-top: 1px solid #e2e8f0;">
                        <table style="width: 100%; border-collapse: collapse;">
                            <tr>
                                <!-- Kolom Kiri: QR Code & Keamanan Elektronik Resmi (Tanpa Hash) -->
                                <td style="width: 50%; vertical-align: middle; text-align: left; padding-left: 6px;">
                                    <table style="border-collapse: collapse;">
                                        <tr>
                                            <td style="vertical-align: middle; padding-right: 8px;">
                                                <div style="background: #ffffff; border: 1px solid #e2e8f0; padding: 3px; display: inline-block;">
                                                    <?php if (!empty($qrBase64)): ?>
                                                        <img src="<?= $qrBase64 ?>" width="68" height="68" alt="QR Verifikasi" style="display: block;">
                                                    <?php endif; ?>
                                                </div>
                                            </td>
                                            <td style="vertical-align: middle;">
                                                <div style="display: inline-block; background-color: #fee2e2; color: #dc2626; border: 1px solid #fecaca; font-size: 6.8pt; font-weight: bold; padding: 2px 6px; border-radius: 3px; margin-bottom: 2px;">
                                                    <?php if (!empty($shieldIconBase64)): ?>
                                                        <img src="<?= $shieldIconBase64 ?>" width="10" height="10" alt="Shield" style="vertical-align: middle; margin-right: 2px;">
                                                    <?php endif; ?>
                                                    DOKUMEN RESMI TERVERIFIKASI
                                                </div>
                                                <div style="font-size: 8.2pt; font-weight: bold; color: #0f172a; margin-top: 2px;">
                                                    Pindai QR untuk Cek Keaslian Sertifikat
                                                </div>
                                                <div style="font-size: 7.2pt; color: #475569; margin-top: 2px;">
                                                    Akademi Kelas Pemilu &bull; KPU Kab. Cilacap
                                                </div>
                                            </td>
                                        </tr>
                                    </table>
                                </td>

                                <!-- Kolom Kanan: Tempat/Tanggal, Penandatangan & Stempel Resmi -->
                                <td style="width: 50%; vertical-align: top; text-align: right; padding-right: 6px;">
                                    <div class="sig-box">
                                        <div class="sig-city-date">
                                            <?= esc($signerCity ?? 'Cilacap') ?>, <?= $tglTerbitIndo ?>
                                        </div>
                                        <div class="sig-position">
                                            <div><?= esc($signerPosition ?? 'Ketua Komisi Pemilihan Umum') ?></div>
                                            <?php if (!empty($signerPosition2)): ?>
                                                <div><?= esc($signerPosition2) ?></div>
                                            <?php endif; ?>
                                        </div>

                                        <!-- Area Stempel & Tanda Tangan Bertumpuk -->
                                        <div class="sig-stack">
                                            <?php if (!empty($stampBase64)): ?>
                                                <img src="<?= $stampBase64 ?>" class="sig-stamp" style="left: <?= 15 + (int)(($stampOffsetX ?? 0) * 0.35) ?>px;" alt="Stempel">
                                            <?php endif; ?>

                                            <?php if ($signatureType === 'upload' && !empty($sigBase64)): ?>
                                                <img src="<?= $sigBase64 ?>" class="sig-image" alt="Tanda Tangan">
                                            <?php else: ?>
                                                <div class="sig-script"><?= esc($signerName ?? 'Budi Santoso') ?></div>
                                            <?php endif; ?>
                                        </div>

                                        <div class="sig-name"><?= esc($signerName ?? 'Dr. Budi Santoso, M.Si.') ?></div>
                                        <?php if (!empty($signerNip)): ?>
                                            <div class="sig-nip"><?= esc(str_starts_with($signerNip, 'NIP') ? $signerNip : 'NIP. ' . $signerNip) ?></div>
                                        <?php endif; ?>
                                    </div>
                                </td>
                            </tr>
                        </table>

                        <!-- Disclaimer Bawah Halaman 1 (5mm) -->
                        <div class="legal-note">
                            Halaman 1 dari 2 &bull; Sertifikat digital ini sah &amp; diterbitkan secara elektronik oleh Platform Kelas Pemilu KPU Kabupaten Cilacap.
                        </div>
                    </td>
                </tr>
            </table>
        </div>
    </div>

    <!-- ==================== HALAMAN 2: TRANSKRIP KURIKULUM & MATERI ==================== -->
    <div class="cert-sheet page2">
        <div class="corner-flourish corner-tl"></div>
        <div class="corner-flourish corner-tr"></div>
        <div class="corner-flourish corner-bl"></div>
        <div class="corner-flourish corner-br"></div>

        <div class="cert-inner">
            <!-- Central Watermark Background -->
            <?php if (!empty($watermarkBase64)): ?>
                <div class="cert-watermark">
                    <img src="<?= $watermarkBase64 ?>" alt="Watermark">
                </div>
            <?php endif; ?>

            <table class="page-table">
                <!-- Baris 1: Header Halaman 2 & Meta Peserta/Kelas (28mm) -->
                <tr>
                    <td style="vertical-align: top; height: 28mm;">
                        <table style="margin: 0 auto; border-collapse: collapse;">
                            <tr>
                                <?php if (!empty($appIconBase64)): ?>
                                    <td style="vertical-align: middle; padding-right: 6px;">
                                        <img src="<?= $appIconBase64 ?>" width="16" height="16" alt="Logo" style="display: block;">
                                    </td>
                                <?php endif; ?>
                                <td style="vertical-align: middle;">
                                    <span class="kpu-header-title">AKADEMI KELAS PEMILU &bull; KPU KABUPATEN CILACAP</span>
                                </td>
                            </tr>
                        </table>
                        <div class="cert-main-title" style="font-size: 16pt; letter-spacing: 2px;">
                            TRANSKRIP KURIKULUM &amp; MATERI PEMBELAJARAN
                        </div>
                        <div class="cert-number" style="margin-bottom: 3px;">
                            LAMPIRAN SERTIFIKAT NOMOR: <?= esc($certificate['nomor_sertifikat']) ?>
                        </div>

                        <!-- Meta Box 2 Kolom (Sama Persis dengan View) -->
                        <table style="width: 100%; border-collapse: collapse; font-size: 8pt; background-color: #f8fafc; border: 1px solid #e2e8f0; padding: 4px 8px; border-radius: 4px;">
                            <tr>
                                <td style="width: 58%; text-align: left; padding: 4px 8px;">
                                    <div>
                                        <?= $isInstructor ? 'Narasumber / Pengampu:' : 'Nama Peserta:' ?> 
                                        <strong style="color: #0f172a;"><?= esc(format_nama_gelar($recipientName)) ?></strong>
                                    </div>
                                    <div style="color: #475569; margin-top: 1px;">
                                        <?php if ($isInstructor): ?>
                                            Instansi / Peran: <?= esc($recipientInstansi ?: 'KPU Kab. Cilacap') ?> (<?= esc($peranPengajar) ?>)
                                        <?php else: ?>
                                            Instansi / Kategori: <?= esc($recipientInstansi ?: 'Peserta Kelas Pemilu') ?> (<?= ucfirst(str_replace('_', ' ', $recipientKategori ?: 'Umum')) ?>)
                                        <?php endif; ?>
                                    </div>
                                </td>
                                <td style="width: 42%; text-align: right; padding: 4px 8px;">
                                    <div>
                                        Program: <strong style="color: #b91c1c;">"<?= esc($class['judul'] ?? 'Kelas Kepemiluan') ?>"</strong>
                                    </div>
                                    <div style="margin-top: 1px;">
                                        <?php if ($isInstructor): ?>
                                            Status: <span style="background-color: #2563eb; color: #ffffff; padding: 1px 6px; font-weight: bold; font-size: 6.5pt; border-radius: 3px;">PENGAJAR TERVERIFIKASI</span>
                                        <?php else: ?>
                                            Hasil Evaluasi: <span style="background-color: #16a34a; color: #ffffff; padding: 1px 6px; font-weight: bold; font-size: 6.5pt; border-radius: 3px;">LULUS LENGKAP</span>
                                        <?php endif; ?>
                                    </div>
                                </td>
                            </tr>
                        </table>
                    </td>
                </tr>

                <!-- Baris 2: Tabel Kurikulum Materi Pembelajaran (98mm) -->
                <tr>
                    <td style="vertical-align: top; height: 98mm;">
                        <table class="syllabus-table">
                            <thead>
                                <tr>
                                    <th style="width: 5%;">NO</th>
                                    <th style="width: 25%;">POKOK BAHASAN (MODUL)</th>
                                    <th style="width: 40%;">MATERI PEMBELAJARAN</th>
                                    <th style="width: 12%;">DURASI</th>
                                    <th style="width: 18%;">PENGAMPU / NARASUMBER</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $no = 1;
                                $totalDurasi = 0;
                                $hasRows = false;
                                ?>
                                <?php if (!empty($modules)): ?>
                                    <?php foreach ($modules as $mod): ?>
                                        <?php if (!empty($mod['materials'])): ?>
                                            <?php foreach ($mod['materials'] as $mat): ?>
                                                <?php
                                                $hasRows = true;
                                                $durasi = (int)($mat['durasi_menit'] ?? 0);
                                                $totalDurasi += $durasi;
                                                ?>
                                                <tr>
                                                    <td style="text-align: center;"><?= $no++ ?></td>
                                                    <td style="color: #475569;"><?= esc($mod['judul_modul']) ?></td>
                                                    <td style="color: #0f172a;"><?= esc($mat['judul_materi']) ?></td>
                                                    <td style="text-align: center;"><?= $durasi > 0 ? $durasi . ' Menit' : '-' ?></td>
                                                    <td><?= esc($mat['instructor_name'] ?? 'Tim KPU Kab. Cilacap') ?></td>
                                                </tr>
                                            <?php endforeach; ?>
                                        <?php else: ?>
                                            <?php $hasRows = true; ?>
                                            <tr>
                                                <td style="text-align: center;"><?= $no++ ?></td>
                                                <td style="color: #475569;"><?= esc($mod['judul_modul']) ?></td>
                                                <td style="color: #0f172a; font-style: italic;">Pokok Bahasan &amp; Rangkuman Modul</td>
                                                <td style="text-align: center;">-</td>
                                                <td>Tim Narasumber KPU</td>
                                            </tr>
                                        <?php endif; ?>
                                    <?php endforeach; ?>
                                <?php endif; ?>

                                <?php if (!$hasRows): ?>
                                    <tr>
                                        <td colspan="5" style="text-align: center; padding: 10px; color: #64748b;">
                                            Kurikulum mencakup seluruh materi kompetensi kepemiluan terstruktur KPU Kabupaten Cilacap.
                                        </td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                            <tfoot>
                                <tr>
                                    <td colspan="3" style="text-align: right; padding-right: 12px; font-weight: bold;">TOTAL DURASI PEMBELAJARAN :</td>
                                    <td style="text-align: center; color: #dc2626; font-weight: bold;"><?= $totalDurasi > 0 ? $totalDurasi . ' Menit' : '-' ?></td>
                                    <td style="color: #64748b; font-size: 7.5pt;">KPU Kab. Cilacap</td>
                                </tr>
                            </tfoot>
                        </table>
                    </td>
                </tr>

                <!-- Baris 3: Area Verifikasi QR Code Transkrip & Penandatangan Tunggal (44mm, Tanpa Hash) -->
                <tr>
                    <td style="vertical-align: bottom; height: 44mm; padding-top: 3px; border-top: 1px solid #e2e8f0;">
                        <table style="width: 100%; border-collapse: collapse;">
                            <tr>
                                <td style="width: 50%; vertical-align: middle; text-align: left; padding-left: 6px;">
                                    <table style="border-collapse: collapse;">
                                        <tr>
                                            <td style="vertical-align: middle; padding-right: 8px;">
                                                <div style="background: #ffffff; border: 1px solid #e2e8f0; padding: 3px; display: inline-block;">
                                                    <?php if (!empty($qrBase64)): ?>
                                                        <img src="<?= $qrBase64 ?>" width="64" height="64" alt="QR Verifikasi" style="display: block;">
                                                    <?php endif; ?>
                                                </div>
                                            </td>
                                            <td style="vertical-align: middle;">
                                                <div style="font-size: 8pt; font-weight: bold; color: #0f172a;">
                                                    Verifikasi Digital Transkrip Nilai
                                                </div>
                                                <div style="font-size: 7.2pt; color: #475569; margin-top: 2px;">
                                                    Platform Kelas Pemilu KPU Kab. Cilacap
                                                </div>
                                            </td>
                                        </tr>
                                    </table>
                                </td>

                                <td style="width: 50%; vertical-align: top; text-align: right; padding-right: 6px;">
                                    <div class="sig-box">
                                        <div class="sig-city-date">
                                            <?= esc($signerCity ?? 'Cilacap') ?>, <?= $tglTerbitIndo ?>
                                        </div>
                                        <div class="sig-position">
                                            <div><?= esc($signerPosition ?? 'Ketua Komisi Pemilihan Umum') ?></div>
                                            <?php if (!empty($signerPosition2)): ?>
                                                <div><?= esc($signerPosition2) ?></div>
                                            <?php endif; ?>
                                        </div>

                                        <div class="sig-stack">
                                            <?php if (!empty($stampBase64)): ?>
                                                <img src="<?= $stampBase64 ?>" class="sig-stamp" style="left: <?= 15 + (int)(($stampOffsetX ?? 0) * 0.35) ?>px;" alt="Stempel">
                                            <?php endif; ?>

                                            <?php if ($signatureType === 'upload' && !empty($sigBase64)): ?>
                                                <img src="<?= $sigBase64 ?>" class="sig-image" alt="Tanda Tangan">
                                            <?php else: ?>
                                                <div class="sig-script"><?= esc($signerName ?? 'Budi Santoso') ?></div>
                                            <?php endif; ?>
                                        </div>

                                        <div class="sig-name"><?= esc($signerName ?? 'Dr. Budi Santoso, M.Si.') ?></div>
                                        <?php if (!empty($signerNip)): ?>
                                            <div class="sig-nip"><?= esc(str_starts_with($signerNip, 'NIP') ? $signerNip : 'NIP. ' . $signerNip) ?></div>
                                        <?php endif; ?>
                                    </div>
                                </td>
                            </tr>
                        </table>

                        <!-- Disclaimer Bawah Halaman 2 (5mm) -->
                        <div class="legal-note">
                            Halaman 2 dari 2 &bull; Dokumen transkrip kurikulum ini merupakan bagian tidak terpisahkan dari <?= $isInstructor ? 'Sertifikat Penghargaan Resmi' : 'Sertifikat Kelulusan Resmi' ?>.
                        </div>
                    </td>
                </tr>
            </table>
        </div>
    </div>

</body>
</html>
