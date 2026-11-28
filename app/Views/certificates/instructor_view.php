<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sertifikat Penghargaan Narasumber - <?= esc($instructor['nama_lengkap']) ?> - A4 Landscape</title>
    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@600;700;800;900&family=Playfair+Display:ital,wght@0,600;0,700;0,800;1,600;1,700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Pinyon+Script&display=swap" rel="stylesheet">

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            background-color: #334155;
            font-family: 'Plus Jakarta Sans', sans-serif;
            margin: 0;
            padding: 0;
            color: #0f172a;
        }

        /* Screen Wrapper */
        .screen-wrapper {
            padding: 30px 15px;
            display: flex;
            flex-direction: column;
            gap: 30px;
            justify-content: center;
            align-items: center;
        }

        /* A4 Landscape Canvas (297mm x 210mm -> 1.414 : 1 Ratio) */
        .cert-page {
            width: 100%;
            max-width: 1060px;
            aspect-ratio: 297 / 210;
            background: #ffffff;
            position: relative;
            box-shadow: 0 20px 45px rgba(0, 0, 0, 0.4);
            border-radius: 6px;
            padding: 24px;
            overflow: hidden;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        /* Ornate Double Borders (Gold & Deep Red) */
        .cert-outer-border {
            border: 4px solid #b91c1c;
            padding: 6px;
            height: 100%;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            position: relative;
        }

        .cert-inner-border {
            border: 2px solid #b45309;
            height: 100%;
            padding: 24px 35px 20px 35px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            position: relative;
            background: radial-gradient(circle at center, #ffffff 60%, #fffbeb 100%);
        }

        /* Corner Filigrees */
        .corner-flourish {
            position: absolute;
            width: 28px;
            height: 28px;
            border-color: #b91c1c;
            border-style: solid;
        }
        .corner-tl { top: 4px; left: 4px; border-width: 4px 0 0 4px; }
        .corner-tr { top: 4px; right: 4px; border-width: 4px 4px 0 0; }
        .corner-bl { bottom: 4px; left: 4px; border-width: 0 0 4px 4px; }
        .corner-br { bottom: 4px; right: 4px; border-width: 0 4px 4px 0; }

        /* Central Watermark */
        .cert-watermark {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            opacity: 0.04;
            font-size: 26rem;
            color: #b91c1c;
            pointer-events: none;
            z-index: 1;
        }

        .cert-content {
            position: relative;
            z-index: 2;
            height: 100%;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            text-align: center;
        }

        .kpu-header-title {
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-weight: 800;
            letter-spacing: 2px;
            color: #1e293b;
            font-size: 0.85rem;
            text-transform: uppercase;
        }

        .cert-main-title {
            font-family: 'Cinzel', serif;
            font-weight: 900;
            color: #991b1b;
            font-size: 2.1rem;
            letter-spacing: 4px;
            margin: 2px 0;
            text-shadow: 1px 1px 2px rgba(0, 0, 0, 0.08);
        }

        .cert-number {
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 0.82rem;
            color: #64748b;
            letter-spacing: 2px;
            font-weight: 600;
        }

        .cert-name {
            font-family: 'Playfair Display', Georgia, 'Times New Roman', serif;
            font-size: 2.15rem;
            font-weight: 700;
            color: #0f172a;
            margin: 4px 0 2px 0;
            letter-spacing: 0.5px;
            line-height: 1.15;
        }

        .cert-course-title {
            font-weight: 800;
            color: #b91c1c;
            font-size: 1.18rem;
            letter-spacing: 0.5px;
            margin: 6px 0 2px 0;
        }

        /* Signatory block */
        .sig-block {
            position: relative;
            max-width: 320px;
            margin-left: auto;
        }

        /* Single Signatory & Stamp Stacking Area */
        .single-sig-wrapper {
            position: relative;
            min-height: <?= max(75, (int)($sigSize ?? 65) + 10) ?>px;
            margin: 2px 0;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .sig-image-container {
            position: relative;
            min-height: <?= max(75, (int)($sigSize ?? 65) + 10) ?>px;
            margin: 2px 0;
            display: flex;
            align-items: center;
            justify-content: center;
            width: 100%;
        }

        .stamp-overlay,
        .stamp-img-overlay {
            position: absolute;
            left: calc(50% - 50px + <?= (int)($stampOffsetX ?? 0) ?>px);
            top: 50%;
            transform: translateY(-50%) rotate(-8deg);
            max-height: <?= (int)($stampSize ?? 85) ?>px;
            max-width: <?= (int)($stampSize ?? 85) ?>px;
            object-fit: contain;
            opacity: 0.88;
            z-index: 1;
            mix-blend-mode: multiply;
            pointer-events: none;
        }

        .sig-img {
            position: relative;
            z-index: 2;
            max-height: <?= (int)($sigSize ?? 65) ?>px;
            max-width: <?= (int)(($sigSize ?? 65) * 2.5) ?>px;
            object-fit: contain;
            margin-bottom: 2px;
        }

        .sig-font {
            position: relative;
            z-index: 2;
            font-family: 'Pinyon Script', cursive;
            font-size: <?= round(($sigSize ?? 65) * 0.4, 2) ?>rem;
            color: #1e3a8a;
            line-height: 1;
            margin-bottom: 2px;
        }

        /* QR verification box */
        .qr-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            padding: 6px;
            border-radius: 8px;
            display: inline-block;
            box-shadow: 0 2px 5px rgba(0,0,0,0.05);
        }

        /* PRINT SETTINGS (True A4 Landscape) */
        @page {
            size: A4 landscape;
            margin: 0;
        }

        @media print {
            html, body {
                width: 297mm !important;
                height: 210mm !important;
                margin: 0 !important;
                padding: 0 !important;
                background: #ffffff !important;
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
            }

            .no-print {
                display: none !important;
            }

            .screen-wrapper {
                padding: 0 !important;
                margin: 0 !important;
                width: 297mm !important;
                display: block !important;
                gap: 0 !important;
            }

            .cert-page {
                width: 297mm !important;
                height: 210mm !important;
                max-width: 297mm !important;
                max-height: 210mm !important;
                margin: 0 !important;
                border-radius: 0 !important;
                box-shadow: none !important;
                padding: 10mm !important;
                page-break-inside: avoid !important;
                page-break-after: avoid !important;
            }

            .cert-page-break {
                page-break-before: always !important;
                break-before: page !important;
            }

            .cert-inner-border {
                padding: 12mm 16mm 10mm 16mm !important;
            }
        }
    </style>
</head>
<body>
    <?php
    $indoMonths = [1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April', 5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus', 9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'];
    $formatTglIndo = function ($dateStr) use ($indoMonths) {
        if (empty($dateStr)) return '';
        $t = strtotime($dateStr);
        return date('j', $t) . ' ' . $indoMonths[(int)date('n', $t)] . ' ' . date('Y', $t);
    };
    $tglTerbitIndo = $formatTglIndo($certificate['tgl_terbit']);
    ?>

    <!-- Bar Kontrol Atas (Hanya Tampil di Layar / Tidak Dicetak) -->
    <div class="no-print bg-dark text-white py-2 sticky-top shadow">
        <div class="container d-flex flex-wrap justify-content-between align-items-center gap-2">
            <div>
                <a href="<?= base_url('dashboard') ?>" class="btn btn-sm btn-outline-light">
                    <i class="fa-solid fa-arrow-left me-1"></i> Kembali ke Dashboard
                </a>
            </div>
            <div class="small fw-semibold">
                <i class="fa-solid fa-certificate text-warning me-1"></i> Dokumen 2 Halaman: <strong>Halaman 1 (Sertifikat) &bull; Halaman 2 (Kurikulum &amp; Materi)</strong>
            </div>
            <div class="d-flex flex-wrap gap-2">
                <a href="<?= base_url('verifikasi?nomor=' . urlencode($certificate['nomor_sertifikat'])) ?>" target="_blank" class="btn btn-sm btn-outline-info text-white">
                    <i class="fa-solid fa-qrcode me-1"></i> Cek Verifikasi
                </a>
                <a href="<?= base_url('certificate/download/' . $certificate['id']) ?>" class="btn btn-sm btn-success fw-bold shadow-sm">
                    <i class="fa-solid fa-file-pdf me-1"></i> Unduh PDF Arsip Resmi
                </a>
                <button onclick="window.print()" class="btn btn-sm btn-danger fw-bold shadow-sm">
                    <i class="fa-solid fa-print me-1"></i> Cetak Dokumen Asli
                </button>
            </div>
        </div>
    </div>

    <!-- Container Sertifikat -->
    <div class="screen-wrapper">
        <!-- ==================== HALAMAN 1: SERTIFIKAT UTAMA ==================== -->
        <div class="cert-page" id="page-1">
            <div class="cert-outer-border">
                <div class="corner-flourish corner-tl"></div>
                <div class="corner-flourish corner-tr"></div>
                <div class="corner-flourish corner-bl"></div>
                <div class="corner-flourish corner-br"></div>

                <div class="cert-inner-border">
                    <!-- Watermark Logo -->
                    <div class="cert-watermark">
                        <i class="fa-solid fa-award"></i>
                    </div>

                    <div class="cert-content">
                        <!-- 1. Header Lembaga & Judul Dokumen -->
                        <div>
                            <div class="d-flex align-items-center justify-content-center gap-2 mb-1">
                                <i class="fa-solid fa-check-to-slot text-danger fs-3"></i>
                                <span class="kpu-header-title">KOMISI PEMILIHAN UMUM KABUPATEN CILACAP</span>
                            </div>
                            <h1 class="cert-main-title">SERTIFIKAT PENGHARGAAN</h1>
                            <div class="cert-number">NOMOR: <?= esc($certificate['nomor_sertifikat']) ?></div>
                        </div>

                        <!-- 2. Penerima Sertifikat Pengajar -->
                        <div class="my-auto py-1">
                            <div class="small text-secondary fw-semibold text-uppercase" style="letter-spacing: 1.5px;">Diberikan dengan penuh apresiasi dan kehormatan kepada:</div>
                            <div class="cert-name"><?= esc(format_nama_gelar($instructor['nama_lengkap'])) ?></div>
                            
                            <?php if (!empty($instructor['instansi'])): ?>
                                <div class="text-secondary small fw-semibold mt-1">
                                    <span><?= esc($instructor['instansi']) ?></span>
                                </div>
                            <?php endif; ?>

                            <div class="text-secondary mx-auto mt-2" style="max-width: 800px; font-size: 0.88rem; line-height: 1.45;">
                                Atas dedikasi, integritas, dan kontribusi keilmuannya sebagai <strong class="text-danger"><?= esc($peranPengajar) ?></strong> dalam menyelenggarakan dan memfasilitasi program pembelajaran kelas daring:
                            </div>

                            <div class="cert-course-title">
                                "<?= esc($class['judul']) ?>"
                            </div>

                            <?php if (!empty($class['tgl_mulai']) && !empty($class['tgl_selesai'])): ?>
                                <div class="small text-muted mt-1" style="font-size: 0.82rem;">
                                    Periode Pelaksanaan <?= $formatTglIndo($class['tgl_mulai']) ?> s.d. <?= $formatTglIndo($class['tgl_selesai']) ?>
                                </div>
                            <?php elseif (!empty($class['tgl_mulai'])): ?>
                                <div class="small text-muted mt-1" style="font-size: 0.82rem;">
                                    Dimulai pada tanggal <?= $formatTglIndo($class['tgl_mulai']) ?>
                                </div>
                            <?php endif; ?>
                        </div>

                        <!-- 3. Footer: Verifikasi QR & Penandatangan Tunggal -->
                        <div class="cert-footer">
                            <div class="d-flex justify-content-between align-items-end px-3">
                                
                                <!-- Sisi Kiri: QR Code Verifikasi -->
                                <div class="text-start" style="max-width: 280px;">
                                    <div class="d-flex align-items-center gap-2">
                                        <div class="qr-card">
                                            <img src="https://api.qrserver.com/v1/create-qr-code/?size=110x110&margin=0&data=<?= urlencode(base_url('verifikasi?nomor=' . urlencode($certificate['nomor_sertifikat']))) ?>" 
                                                 alt="QR Verifikasi" 
                                                 style="width: 70px; height: 70px; display: block;">
                                        </div>
                                        <div>
                                            <div class="badge bg-success mb-1" style="font-size: 0.65rem;">
                                                <i class="fa-solid fa-shield-check me-1"></i> Dokumen Sah &amp; Asli
                                            </div>
                                            <div class="fw-bold text-dark" style="font-size: 0.75rem;">Verifikasi Digital KPU</div>
                                            <div class="text-muted" style="font-size: 0.68rem; word-break: break-all; line-height: 1.2;">
                                                Scan QR untuk memverifikasi keabsahan sertifikat pengajar ini.
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Sisi Kanan: Tempat/Tanggal di atas Jabatan, Tanda Tangan & Stempel Resmi KPU -->
                                <div class="sig-block text-center pe-2">
                                    <!-- Tempat dan Tanggal diletakkan kembali ke atas jabatan penandatangan -->
                                    <div class="text-dark small mb-1" style="font-size: 0.82rem;">
                                        <?= esc($signerCity ?? 'Cilacap') ?>, <?= $tglTerbitIndo ?>
                                    </div>

                                    <div class="fw-bold text-dark mb-1" style="font-size: 0.85rem; line-height: 1.25;">
                                        <div><?= esc($signerPosition ?? 'Ketua Komisi Pemilihan Umum') ?></div>
                                        <?php if (!empty($signerPosition2)): ?>
                                            <div><?= esc($signerPosition2) ?></div>
                                        <?php endif; ?>
                                    </div>

                                    <!-- Area Tanda Tangan & Stempel Resmi Bertumpuk -->
                                    <div class="single-sig-wrapper">
                                        <!-- Stempel Resmi KPU (Jika ada) -->
                                        <?php if (!empty($signerStamp) && file_exists(FCPATH . $signerStamp)): ?>
                                            <img src="<?= base_url(esc($signerStamp)) ?>" alt="Stempel Resmi" class="stamp-overlay">
                                        <?php endif; ?>

                                        <!-- Tanda Tangan (Upload PNG atau Digital Generator) -->
                                        <div class="sig-image-container">
                                            <?php if ($signatureType === 'upload' && !empty($signerSignature) && file_exists(FCPATH . $signerSignature)): ?>
                                                <img src="<?= base_url(esc($signerSignature)) ?>" alt="Tanda Tangan" class="sig-img">
                                            <?php else: ?>
                                                <div class="sig-font"><?= esc($signerName ?? 'Budi Santoso') ?></div>
                                            <?php endif; ?>
                                        </div>
                                    </div>

                                    <!-- Nama Penandatangan & NIP (Tanpa Garis / Underline) -->
                                    <div class="fw-bold text-dark" style="font-size: 0.95rem;"><?= esc($signerName ?? 'Dr. Budi Santoso, M.Si.') ?></div>
                                    <?php if (!empty($signerNip)): ?>
                                        <div class="text-muted" style="font-size: 0.75rem;"><?= esc(str_starts_with($signerNip, 'NIP') ? $signerNip : 'NIP. ' . $signerNip) ?></div>
                                    <?php endif; ?>
                                </div>

                            </div>
                        </div>

                        <!-- Footer Legal Halaman 1 -->
                        <div class="mt-1 pt-1 text-center" style="font-size: 0.6rem; color: #94a3b8;">
                            Halaman 1 dari 2 &bull; Dokumen resmi penghargaan narasumber diterbitkan secara elektronik oleh Komisi Pemilihan Umum Kabupaten Cilacap.
                        </div>

                    </div>
                </div>
            </div>
        </div>

        <!-- ==================== HALAMAN 2: STRUKTUR KURIKULUM & MATERI ==================== -->
        <div class="cert-page cert-page-break" id="page-2">
            <div class="cert-outer-border">
                <div class="corner-flourish corner-tl"></div>
                <div class="corner-flourish corner-tr"></div>
                <div class="corner-flourish corner-bl"></div>
                <div class="corner-flourish corner-br"></div>

                <div class="cert-inner-border">
                    <!-- Watermark Logo -->
                    <div class="cert-watermark">
                        <i class="fa-solid fa-list-check"></i>
                    </div>

                    <div class="cert-content">
                        <!-- Header Halaman 2 -->
                        <div>
                            <div class="d-flex align-items-center justify-content-center gap-2 mb-1">
                                <i class="fa-solid fa-check-to-slot text-danger fs-4"></i>
                                <span class="kpu-header-title">KOMISI PEMILIHAN UMUM KABUPATEN CILACAP</span>
                            </div>
                            <h2 class="cert-main-title" style="font-size: 1.5rem; letter-spacing: 2px;">STRUKTUR KURIKULUM &amp; MATERI KELAS</h2>
                            <div class="cert-number mb-2">LAMPIRAN PENGHARGAAN NOMOR: <?= esc($certificate['nomor_sertifikat']) ?></div>

                            <!-- Meta Pengajar & Kelas -->
                            <div class="row text-start bg-light p-2 rounded-2 border mb-2 mx-0 align-items-center" style="font-size: 0.78rem;">
                                <div class="col-7">
                                    <div>Narasumber / Pengampu: <strong class="text-dark"><?= esc(format_nama_gelar($instructor['nama_lengkap'])) ?></strong></div>
                                    <div>Peran: <span class="text-danger fw-semibold"><?= esc($peranPengajar) ?></span> &bull; Instansi: <?= esc($instructor['instansi'] ?: 'KPU Kab. Cilacap') ?></div>
                                </div>
                                <div class="col-5 text-end">
                                    <div>Program: <strong class="text-dark">"<?= esc($class['judul']) ?>"</strong></div>
                                    <div>Tingkat / Level: <span class="badge bg-danger" style="font-size: 0.68rem;"><?= strtoupper($class['level'] ?? 'SEMUA') ?></span></div>
                                </div>
                            </div>
                        </div>

                        <!-- Tabel Materi Pembelajaran & Pengampu -->
                        <div class="table-responsive my-auto" style="max-height: 290px;">
                            <table class="table table-sm table-bordered align-middle mb-0" style="font-size: 0.75rem;">
                                <thead class="table-light text-center border-secondary fw-bold" style="background-color: #f1f5f9;">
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
                                    $hasMaterials = false;
                                    ?>
                                    <?php if (!empty($modules)): ?>
                                        <?php foreach ($modules as $mod): ?>
                                            <?php if (!empty($mod['materials'])): ?>
                                                <?php foreach ($mod['materials'] as $mat): ?>
                                                    <?php 
                                                    $hasMaterials = true;
                                                    $durasi = (int) ($mat['durasi_menit'] ?? 0);
                                                    $totalDurasi += $durasi;
                                                    ?>
                                                    <tr>
                                                        <td class="text-center"><?= $no++ ?></td>
                                                        <td class="text-secondary text-start"><?= esc($mod['judul_modul']) ?></td>
                                                        <td class="text-dark text-start"><?= esc($mat['judul_materi']) ?></td>
                                                        <td class="text-center"><?= $durasi > 0 ? $durasi . ' Menit' : '-' ?></td>
                                                        <td class="text-start"><?= esc($mat['instructor_name'] ?? 'Tim KPU Kab. Cilacap') ?></td>
                                                    </tr>
                                                <?php endforeach; ?>
                                            <?php else: ?>
                                                <?php $hasMaterials = true; ?>
                                                <tr>
                                                    <td class="text-center"><?= $no++ ?></td>
                                                    <td class="text-secondary text-start"><?= esc($mod['judul_modul']) ?></td>
                                                    <td class="text-dark text-start fst-italic">Pokok Bahasan &amp; Silabus Modul</td>
                                                    <td class="text-center">-</td>
                                                    <td class="text-start">Tim Narasumber KPU</td>
                                                </tr>
                                            <?php endif; ?>
                                        <?php endforeach; ?>
                                    <?php endif; ?>

                                    <?php if (!$hasMaterials): ?>
                                        <tr>
                                            <td colspan="5" class="text-center py-3 text-muted">
                                                Kurikulum mencakup seluruh materi kompetensi kepemiluan terstruktur KPU Kabupaten Cilacap.
                                            </td>
                                        </tr>
                                    <?php endif; ?>
                                </tbody>
                                <tfoot class="table-light fw-bold">
                                    <tr>
                                        <td colspan="3" class="text-end pe-3">TOTAL ALOKASI DURASI :</td>
                                        <td class="text-center text-danger"><?= $totalDurasi > 0 ? $totalDurasi . ' Menit' : '-' ?></td>
                                        <td class="text-start text-muted" style="font-size: 0.7rem;">KPU Kab. Cilacap</td>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>

                        <!-- Footer Halaman 2: Pengesahan & QR Code Verifikasi -->
                        <div class="row align-items-center pt-2 border-top mt-auto">
                            <div class="col-6 text-start d-flex align-items-center gap-3 ps-3">
                                <div class="qr-card shadow-sm flex-shrink-0">
                                    <img src="https://api.qrserver.com/v1/create-qr-code/?size=95x95&data=<?= urlencode(base_url('verifikasi?nomor=' . urlencode($certificate['nomor_sertifikat']))) ?>" alt="QR Verifikasi" width="75" height="75">
                                </div>
                                <div class="text-start">
                                    <div class="fw-bold text-dark" style="font-size: 0.75rem;">
                                        Verifikasi Kurikulum Sertifikat
                                    </div>
                                    <div class="text-secondary small mt-1" style="font-size: 0.65rem;">
                                        Platform Kelas Pemilu KPU Kab. Cilacap
                                    </div>
                                </div>
                            </div>

                            <div class="col-6 text-center pe-3">
                                <div class="sig-block text-center" style="max-width: 320px; margin-left: auto;">
                                    <div class="text-dark small mb-1" style="font-size: 0.8rem;">
                                        <?= esc($signerCity ?? 'Cilacap') ?>, <?= $tglTerbitIndo ?>
                                    </div>
                                    <div class="fw-bold text-dark mb-1" style="font-size: 0.82rem; line-height: 1.25;">
                                        <div><?= esc($signerPosition ?? 'Ketua Komisi Pemilihan Umum') ?></div>
                                        <?php if (!empty($signerPosition2)): ?>
                                            <div><?= esc($signerPosition2) ?></div>
                                        <?php endif; ?>
                                    </div>

                                    <div class="single-sig-wrapper" style="position: relative; min-height: <?= max(65, (int)(($sigSize ?? 65) * 0.85) + 10) ?>px;">
                                        <?php if (!empty($signerStamp) && file_exists(FCPATH . $signerStamp)): ?>
                                            <img src="<?= base_url(esc($signerStamp)) ?>" alt="Stempel Resmi" class="stamp-overlay" style="left: calc(50% - 42px + <?= (int)(($stampOffsetX ?? 0) * 0.85) ?>px); max-height: <?= (int)(($stampSize ?? 85) * 0.85) ?>px; max-width: <?= (int)(($stampSize ?? 85) * 0.85) ?>px;">
                                        <?php endif; ?>

                                        <div class="sig-image-container" style="min-height: <?= (int)(($sigSize ?? 65) * 0.85) ?>px;">
                                            <?php if ($signatureType === 'upload' && !empty($signerSignature) && file_exists(FCPATH . $signerSignature)): ?>
                                                <img src="<?= base_url(esc($signerSignature)) ?>" alt="Tanda Tangan" class="sig-img" style="max-height: <?= (int)(($sigSize ?? 65) * 0.85) ?>px; max-width: <?= (int)(($sigSize ?? 65) * 2.2) ?>px;">
                                            <?php else: ?>
                                                <div class="sig-font" style="font-size: <?= round(($sigSize ?? 65) * 0.35, 2) ?>rem;"><?= esc($signerName ?? 'Budi Santoso') ?></div>
                                            <?php endif; ?>
                                        </div>
                                    </div>

                                    <div class="fw-bold text-dark" style="font-size: 0.9rem;">
                                        <?= esc($signerName ?? 'Dr. Budi Santoso, M.Si.') ?>
                                    </div>
                                    <?php if (!empty($signerNip)): ?>
                                        <div class="text-muted" style="font-size: 0.72rem;">
                                            <?= esc(str_starts_with($signerNip, 'NIP') ? $signerNip : 'NIP. ' . $signerNip) ?>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>

                        <!-- Footer Legal Halaman 2 -->
                        <div class="mt-1 pt-1 text-center" style="font-size: 0.6rem; color: #94a3b8;">
                            Halaman 2 dari 2 &bull; Dokumen silabus kurikulum ini merupakan bagian tidak terpisahkan dari Sertifikat Penghargaan Narasumber Resmi.
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
