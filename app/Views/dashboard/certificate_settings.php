<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="bg-white border-bottom py-4">
    <div class="container">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-2">
            <div>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb mb-1 small">
                        <li class="breadcrumb-item"><a href="<?= base_url('dashboard') ?>" class="text-decoration-none">Dashboard</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Pengaturan Sertifikat</li>
                    </ol>
                </nav>
                <h3 class="fw-bold mb-0 text-dark">
                    <i class="fa-solid fa-award text-danger me-2"></i> Pengaturan Sertifikat Digital
                </h3>
                <small class="text-muted">Kelola data penandatangan tunggal, tanda tangan (PNG/digital), stempel resmi, dan format nomenklatur penomoran sertifikat.</small>
            </div>
            <div class="d-flex gap-2">
                <a href="<?= base_url('dashboard') ?>" class="btn btn-outline-secondary btn-sm">
                    <i class="fa-solid fa-arrow-left me-1"></i> Kembali ke Dashboard
                </a>
            </div>
        </div>
    </div>
</div>

<div class="container py-4">
    <!-- Navigasi Tab Pengaturan -->
    <ul class="nav nav-pills mb-4 bg-white p-2 rounded-4 shadow-sm border" id="certSettingsTab" role="tablist">
        <li class="nav-item" role="presentation">
            <button class="nav-link active fw-bold px-4 py-2" id="signer-tab" data-bs-toggle="tab" data-bs-target="#tabSigner" type="button" role="tab">
                <i class="fa-solid fa-signature text-danger me-2"></i> Penandatangan &amp; Stempel Resmi
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link fw-bold px-4 py-2" id="numbering-tab" data-bs-toggle="tab" data-bs-target="#tabNumbering" type="button" role="tab">
                <i class="fa-solid fa-sliders text-primary me-2"></i> Format Nomenklatur Global
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link fw-bold px-4 py-2" id="class-tab" data-bs-toggle="tab" data-bs-target="#tabClass" type="button" role="tab">
                <i class="fa-solid fa-graduation-cap text-success me-2"></i> Format Khusus per Kelas
            </button>
        </li>
    </ul>

    <div class="tab-content" id="certSettingsTabContent">
        <!-- ==================== TAB 1: PENANDATANGAN & STEMPEL ==================== -->
        <div class="tab-pane fade show active" id="tabSigner" role="tabpanel">
            <div class="row g-4">
                <!-- Kolom Kiri: Form Penandatangan, Tanda Tangan & Stempel -->
                <div class="col-lg-7">
                    <div class="card border-0 shadow-sm rounded-4">
                        <div class="card-header bg-white border-bottom py-3">
                            <h5 class="fw-bold mb-0 text-dark">
                                <i class="fa-solid fa-user-pen text-danger me-2"></i> Data Penandatangan Tunggal &amp; Stempel
                            </h5>
                            <small class="text-muted">Sertifikat kelulusan hanya akan ditandatangani oleh 1 (satu) orang pejabat yang berwenang disertai stempel dinas resmi.</small>
                        </div>
                        <div class="card-body p-4">
                            <form action="<?= base_url('dashboard/certificate-settings') ?>" method="post" enctype="multipart/form-data">
                                <?= csrf_field() ?>
                                <input type="hidden" name="action_type" value="update_signer">

                                <!-- Nama Penandatangan -->
                                <div class="mb-3">
                                    <label class="form-label fw-bold small text-dark">
                                        Nama Lengkap Penandatangan (beserta Gelar) <span class="text-danger">*</span>
                                    </label>
                                    <input type="text" 
                                           name="certificate_signer_name" 
                                           id="signerNameInput" 
                                           class="form-control form-control-lg fw-bold text-dark" 
                                           value="<?= esc($signerName ?? 'Dr. Budi Santoso, M.Si.') ?>" 
                                           placeholder="Contoh: Drs. Handi Tri Ujiono, S.Sos., M.Si." 
                                           required 
                                           oninput="updateSignerLivePreview()">
                                    <div class="form-text">Nama resmi pejabat yang akan dicantumkan pada garis penandatangan sertifikat.</div>
                                </div>

                                <!-- Jabatan Penandatangan (2 Baris) -->
                                <div class="row g-2 mb-3">
                                    <div class="col-md-6">
                                        <label class="form-label fw-bold small text-dark">
                                            Jabatan Resmi Penandatangan (Baris 1) <span class="text-danger">*</span>
                                        </label>
                                        <input type="text" 
                                               name="certificate_signer_position" 
                                               id="signerPositionInput" 
                                               class="form-control" 
                                               value="<?= esc($signerPosition ?? 'Ketua Komisi Pemilihan Umum') ?>" 
                                               placeholder="Contoh: Ketua Komisi Pemilihan Umum" 
                                               required 
                                               oninput="updateSignerLivePreview()">
                                        <div class="form-text">Baris pertama jabatan kedinasan resmi (wajib).</div>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label fw-bold small text-dark">
                                            Jabatan Resmi Penandatangan (Baris 2 - Opsional)
                                        </label>
                                        <input type="text" 
                                               name="certificate_signer_position_line2" 
                                               id="signerPosition2Input" 
                                               class="form-control" 
                                               value="<?= esc($signerPosition2 ?? 'Kabupaten Cilacap') ?>" 
                                               placeholder="Contoh: Kabupaten Cilacap" 
                                               oninput="updateSignerLivePreview()">
                                        <div class="form-text">Baris kedua jika ingin dipisah (opsional).</div>
                                    </div>
                                </div>

                                <div class="row g-3 mb-4">
                                    <div class="col-md-6">
                                        <label class="form-label fw-bold small text-dark">
                                            NIP / Nomor Identitas (Opsional)
                                        </label>
                                        <input type="text" 
                                               name="certificate_signer_nip" 
                                               id="signerNipInput" 
                                               class="form-control" 
                                               value="<?= esc($signerNip ?? '') ?>" 
                                               placeholder="Contoh: NIP. 19750812 200212 1 003" 
                                               oninput="updateSignerLivePreview()">
                                        <div class="form-text">Kosongkan jika tidak menggunakan NIP.</div>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label fw-bold small text-dark">
                                            Kota Penerbitan Sertifikat <span class="text-danger">*</span>
                                        </label>
                                        <input type="text" 
                                               name="certificate_city" 
                                               id="signerCityInput" 
                                               class="form-control" 
                                               value="<?= esc($signerCity ?? 'Cilacap') ?>" 
                                               placeholder="Contoh: Cilacap" 
                                               required 
                                               oninput="updateSignerLivePreview()">
                                        <div class="form-text">Nama kota pada tanggal terbit sertifikat.</div>
                                    </div>
                                </div>

                                <hr class="my-4">

                                <!-- Bagian Tanda Tangan: Pilihan PNG atau Digital -->
                                <div class="mb-4">
                                    <label class="form-label fw-bold small text-dark d-flex justify-content-between align-items-center">
                                        <span><i class="fa-solid fa-file-signature text-primary me-1"></i> Tanda Tangan (PNG atau Digital) <span class="text-danger">*</span></span>
                                        <span class="badge bg-light text-dark border">Pilih Salah Satu Metode</span>
                                    </label>

                                    <!-- Opsi Pilihan Tanda Tangan -->
                                    <div class="row g-2 mb-3">
                                        <div class="col-md-4">
                                            <input type="radio" class="btn-check" name="certificate_signature_type" id="sigTypeUpload" value="upload" <?= ($signatureType ?? 'upload') === 'upload' ? 'checked' : '' ?> onchange="toggleSigMethod('upload')">
                                            <label class="btn btn-outline-secondary w-100 text-center py-2 h-100" for="sigTypeUpload">
                                                <i class="fa-solid fa-file-arrow-up d-block fs-5 mb-1 text-primary"></i>
                                                <strong class="d-block small">Unggah Gambar (PNG)</strong>
                                                <small class="text-muted" style="font-size: 0.7rem;">Scan tanda tangan transparan</small>
                                            </label>
                                        </div>
                                        <div class="col-md-4">
                                            <input type="radio" class="btn-check" name="certificate_signature_type" id="sigTypeCanvas" value="digital_canvas" <?= ($signatureType ?? '') === 'digital_canvas' ? 'checked' : '' ?> onchange="toggleSigMethod('digital_canvas')">
                                            <label class="btn btn-outline-secondary w-100 text-center py-2 h-100" for="sigTypeCanvas">
                                                <i class="fa-solid fa-pen-nib d-block fs-5 mb-1 text-success"></i>
                                                <strong class="d-block small">Goresan Digital (Pad)</strong>
                                                <small class="text-muted" style="font-size: 0.7rem;">Tanda tangan via mouse/layar sentuh</small>
                                            </label>
                                        </div>
                                        <div class="col-md-4">
                                            <input type="radio" class="btn-check" name="certificate_signature_type" id="sigTypeFont" value="digital_font" <?= ($signatureType ?? '') === 'digital_font' ? 'checked' : '' ?> onchange="toggleSigMethod('digital_font')">
                                            <label class="btn btn-outline-secondary w-100 text-center py-2 h-100" for="sigTypeFont">
                                                <i class="fa-solid fa-font d-block fs-5 mb-1 text-danger"></i>
                                                <strong class="d-block small">Digital Kaligrafi</strong>
                                                <small class="text-muted" style="font-size: 0.7rem;">Otomatis dari font naskah resmi</small>
                                            </label>
                                        </div>
                                    </div>

                                    <!-- Panel Metode A: Unggah Berkas PNG -->
                                    <div id="panelSigUpload" class="p-3 border rounded-3 bg-light mb-3" style="<?= ($signatureType ?? 'upload') === 'upload' ? '' : 'display: none;' ?>">
                                        <label for="tandaTanganFile" class="form-label small fw-semibold text-dark">Pilih Berkas Gambar Tanda Tangan (PNG disarankan):</label>
                                        <input type="file" name="tanda_tangan" id="tandaTanganFile" class="form-control" accept="image/png,image/jpeg,image/webp" onchange="previewUploadedSig(this)">
                                        <div class="small text-muted mt-1">Disarankan format PNG latar transparan, rasio proporsional (ukuran disarankan maks. 2MB).</div>

                                        <?php if (!empty($signerSignature) && file_exists(FCPATH . $signerSignature)): ?>
                                            <div class="mt-3 p-2 bg-white border rounded d-flex align-items-center justify-content-between">
                                                <div class="d-flex align-items-center gap-2">
                                                    <img src="<?= base_url(esc($signerSignature)) ?>" alt="Tanda Tangan Aktif" style="max-height: 48px; max-width: 130px; object-fit: contain;">
                                                    <div>
                                                        <span class="badge bg-success small">Tanda Tangan PNG Aktif</span>
                                                        <div class="small text-muted font-monospace"><?= basename($signerSignature) ?></div>
                                                    </div>
                                                </div>
                                                <div class="form-check form-check-inline mb-0">
                                                    <input class="form-check-input" type="checkbox" name="delete_signature" value="1" id="delSigCheck">
                                                    <label class="form-check-label text-danger small fw-semibold" for="delSigCheck">
                                                        <i class="fa-solid fa-trash me-1"></i> Hapus
                                                    </label>
                                                </div>
                                            </div>
                                        <?php endif; ?>
                                    </div>

                                    <!-- Panel Metode B: Digital Canvas Pad -->
                                    <div id="panelSigCanvas" class="p-3 border rounded-3 bg-light mb-3" style="<?= ($signatureType ?? '') === 'digital_canvas' ? '' : 'display: none;' ?>">
                                        <div class="d-flex justify-content-between align-items-center mb-2">
                                            <label class="form-label small fw-semibold text-dark mb-0">
                                                <i class="fa-solid fa-pen-fancy me-1 text-success"></i> Goreskan Tanda Tangan pada Pad di Bawah:
                                            </label>
                                            <button type="button" class="btn btn-sm btn-outline-danger" id="btnClearPad">
                                                <i class="fa-solid fa-eraser me-1"></i> Bersihkan Pad
                                            </button>
                                        </div>
                                        <div class="border rounded bg-white p-1 text-center shadow-inner position-relative">
                                            <canvas id="sigCanvas" width="450" height="150" class="d-block w-100" style="cursor: crosshair; touch-action: none; background: #ffffff;"></canvas>
                                            <div class="position-absolute bottom-0 start-50 translate-middle-x pb-2 text-muted" style="font-size: 0.65rem; pointer-events: none;">
                                                --- Garis Tanda Tangan Digital ---
                                            </div>
                                        </div>
                                        <input type="hidden" name="digital_canvas_data" id="digitalCanvasData">
                                        <div class="small text-muted mt-2">
                                            <i class="fa-solid fa-circle-info text-primary me-1"></i> Gunakan mouse, stylus, atau jari Anda (di smartphone/tablet) untuk menandatangani pad di atas.
                                        </div>
                                    </div>

                                    <!-- Panel Metode C: Digital Font Kaligrafi -->
                                    <div id="panelSigFont" class="p-3 border rounded-3 bg-light mb-3" style="<?= ($signatureType ?? '') === 'digital_font' ? '' : 'display: none;' ?>">
                                        <div class="small fw-semibold text-dark mb-1">Pratinjau Tanda Tangan Kaligrafi Digital:</div>
                                        <div class="p-3 bg-white border rounded text-center">
                                            <div id="fontSigPreview" style="font-family: 'Pinyon Script', cursive; font-size: 2.8rem; color: #1e3a8a; line-height: 1;">
                                                <?= esc($signerName ?? 'Dr. Budi Santoso, M.Si.') ?>
                                            </div>
                                        </div>
                                        <div class="small text-muted mt-2">
                                            Sistem otomatis membentuk tanda tangan digital bergaya kaligrafi naskah resmi dari nama penandatangan.
                                        </div>
                                    </div>
                                </div>

                                <hr class="my-4">

                                <!-- Bagian Stempel Resmi (PNG) -->
                                <div class="mb-4">
                                    <label class="form-label fw-bold small text-dark d-flex justify-content-between align-items-center">
                                        <span><i class="fa-solid fa-stamp text-danger me-1"></i> Stempel Resmi Instansi (PNG Transparan)</span>
                                        <span class="badge bg-danger-subtle text-danger border border-danger-subtle">Disarankan Berkas PNG</span>
                                    </label>
                                    <input type="file" name="stempel" id="stempelFile" class="form-control" accept="image/png,image/jpeg,image/webp" onchange="previewUploadedStamp(this)">
                                    <div class="small text-muted mt-1">
                                        Unggah cap/stempel resmi instansi (KPU). Disarankan file PNG bulat/lonjong transparan dengan warna stempel asli (biru/ungu) agar menghasilkan tampilan tumpukan alami pada tanda tangan.
                                    </div>

                                    <?php if (!empty($signerStamp) && file_exists(FCPATH . $signerStamp)): ?>
                                        <div class="mt-3 p-2 bg-white border rounded d-flex align-items-center justify-content-between">
                                            <div class="d-flex align-items-center gap-2">
                                                <img src="<?= base_url(esc($signerStamp)) ?>" alt="Stempel Aktif" style="max-height: 52px; max-width: 52px; object-fit: contain;">
                                                <div>
                                                    <span class="badge bg-danger small">Stempel Aktif Terpasang</span>
                                                    <div class="small text-muted font-monospace"><?= basename($signerStamp) ?></div>
                                                </div>
                                            </div>
                                            <div class="form-check form-check-inline mb-0">
                                                <input class="form-check-input" type="checkbox" name="delete_stamp" value="1" id="delStampCheck">
                                                <label class="form-check-label text-danger small fw-semibold" for="delStampCheck">
                                                    <i class="fa-solid fa-trash me-1"></i> Hapus Stempel
                                                </label>
                                            </div>
                                        </div>
                                    <?php endif; ?>
                                </div>

                                <hr class="my-4">

                                <!-- Bagian Pengaturan Ukuran & Posisi Tanda Tangan serta Stempel -->
                                <div class="card border-0 bg-light p-3 rounded-3 mb-4">
                                    <div class="fw-bold text-dark small mb-2 d-flex justify-content-between align-items-center">
                                        <span><i class="fa-solid fa-up-right-and-down-left-from-center text-primary me-1"></i> Ukuran &amp; Posisi Tanda Tangan serta Stempel</span>
                                        <span class="badge bg-white text-secondary border">Presisi Tumpukan</span>
                                    </div>

                                    <div class="row g-3">
                                        <!-- Slider Ukuran Tanda Tangan -->
                                        <div class="col-md-4">
                                            <label class="form-label small fw-semibold text-dark mb-1 d-flex justify-content-between">
                                                <span>Ukuran Tanda Tangan</span>
                                                <span class="badge bg-primary-subtle text-primary border" id="badgeSigSize"><?= (int)($sigSize ?? 65) ?> px</span>
                                            </label>
                                            <input type="range" class="form-range" name="certificate_sig_size" id="inputSigSize" min="40" max="110" step="1" value="<?= (int)($sigSize ?? 65) ?>" oninput="updateSignerLivePreview()">
                                            <div class="small text-muted" style="font-size: 0.72rem;">Mengatur tinggi tanda tangan (40 - 110 px).</div>
                                        </div>

                                        <!-- Slider Ukuran Stempel -->
                                        <div class="col-md-4">
                                            <label class="form-label small fw-semibold text-dark mb-1 d-flex justify-content-between">
                                                <span>Ukuran Stempel Resmi</span>
                                                <span class="badge bg-danger-subtle text-danger border" id="badgeStampSize"><?= (int)($stampSize ?? 85) ?> px</span>
                                            </label>
                                            <input type="range" class="form-range" name="certificate_stamp_size" id="inputStampSize" min="50" max="130" step="1" value="<?= (int)($stampSize ?? 85) ?>" oninput="updateSignerLivePreview()">
                                            <div class="small text-muted" style="font-size: 0.72rem;">Mengatur diameter lingkaran stempel (50 - 130 px).</div>
                                        </div>

                                        <!-- Slider Posisi Horizontal Stempel (Geser Kiri/Kanan) -->
                                        <div class="col-md-4">
                                            <label class="form-label small fw-semibold text-dark mb-1 d-flex justify-content-between">
                                                <span>Posisi Stempel (Kiri/Kanan)</span>
                                                <span class="badge bg-dark-subtle text-dark border" id="badgeStampOffset"><?= (int)($stampOffsetX ?? 0) ?> px</span>
                                            </label>
                                            <input type="range" class="form-range" name="certificate_stamp_offset_x" id="inputStampOffset" min="-100" max="100" step="1" value="<?= (int)($stampOffsetX ?? 0) ?>" oninput="updateSignerLivePreview()">
                                            <div class="d-flex justify-content-between align-items-center mt-1">
                                                <span class="small text-muted" style="font-size: 0.72rem;">&larr; Lebih Kiri | Lebih Kanan &rarr;</span>
                                                <button type="button" class="btn btn-link btn-sm p-0 text-decoration-none" style="font-size: 0.72rem;" onclick="resetStampOffset()">Reset 0</button>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="small text-secondary mt-2 border-top pt-2" style="font-size: 0.75rem;">
                                        <i class="fa-solid fa-circle-info text-info me-1"></i> Geser slider <strong>Posisi Stempel (Kiri/Kanan)</strong> ke kanan (+) untuk membuat stempel resmi menimpa sisi kiri tanda tangan secara realistis sesuai standar tata naskah dinas. Perubahan langsung disimulasikan pada panel pratinjau di samping kanan.
                                    </div>
                                </div>

                                <button type="submit" class="btn btn-danger fw-bold px-4 py-2">
                                    <i class="fa-solid fa-save me-1"></i> Simpan Penandatangan &amp; Stempel
                                </button>
                            </form>
                        </div>
                    </div>
                </div>

                <!-- Kolom Kanan: Pratinjau Realtime Penandatangan & Stempel pada Sertifikat -->
                <div class="col-lg-5">
                    <div class="card border-0 shadow-sm rounded-4 sticky-top" style="top: 20px;">
                        <div class="card-header bg-white border-bottom py-3">
                            <h5 class="fw-bold mb-0 text-dark">
                                <i class="fa-solid fa-eye text-primary me-2"></i> Pratinjau di Sertifikat (Realtime)
                            </h5>
                            <small class="text-muted">Simulasi tampilan area tanda tangan tunggal dan stempel resmi.</small>
                        </div>
                        <div class="card-body p-4 bg-light">
                            <!-- Box Sertifikat Miniatur -->
                            <div class="p-4 bg-white border border-2 border-danger-subtle rounded-3 shadow-sm text-center position-relative overflow-hidden" style="min-height: 280px;">
                                <!-- Kota & Tanggal -->
                                <div class="text-dark small fw-semibold mb-1" id="previewCityDate">
                                    <?= esc($signerCity ?? 'Cilacap') ?>, <?= date('d F Y') ?>
                                </div>

                                <!-- Jabatan (Dukungan 2 Baris) -->
                                <div class="fw-bold text-dark small mb-2" id="previewPosition" style="line-height: 1.3;">
                                    <div><?= esc($signerPosition ?? 'Ketua Komisi Pemilihan Umum') ?></div>
                                    <?php if (!empty($signerPosition2)): ?>
                                        <div><?= esc($signerPosition2) ?></div>
                                    <?php endif; ?>
                                </div>

                                <!-- Area Tanda Tangan & Stempel Tumpuk Realistis -->
                                <div class="position-relative d-flex justify-content-center align-items-center my-2" id="previewSigArea" style="min-height: <?= max(85, (int)($sigSize ?? 65) + 15) ?>px;">
                                    <!-- Stempel -->
                                    <img src="<?= (!empty($signerStamp) && file_exists(FCPATH . $signerStamp)) ? base_url(esc($signerStamp)) : '' ?>" 
                                         id="previewStampImg" 
                                         alt="Stempel" 
                                         class="position-absolute" 
                                         style="left: calc(50% - 50px + <?= (int)($stampOffsetX ?? 0) ?>px); top: 50%; transform: translateY(-50%) rotate(-8deg); max-height: <?= (int)($stampSize ?? 85) ?>px; max-width: <?= (int)($stampSize ?? 85) ?>px; object-fit: contain; opacity: 0.88; mix-blend-mode: multiply; pointer-events: none; <?= (!empty($signerStamp) && file_exists(FCPATH . $signerStamp)) ? '' : 'display: none;' ?>">

                                    <!-- Tanda Tangan -->
                                    <div id="previewSigWrapper" class="position-relative" style="z-index: 2;">
                                        <!-- Image Sig -->
                                        <img src="<?= (!empty($signerSignature) && file_exists(FCPATH . $signerSignature)) ? base_url(esc($signerSignature)) : '' ?>" 
                                             id="previewSigImg" 
                                             alt="Tanda Tangan" 
                                             style="max-height: <?= (int)($sigSize ?? 65) ?>px; max-width: <?= (int)(($sigSize ?? 65) * 2.5) ?>px; object-fit: contain; <?= (!empty($signerSignature) && file_exists(FCPATH . $signerSignature) && ($signatureType ?? 'upload') !== 'digital_font') ? '' : 'display: none;' ?>">
                                        
                                        <!-- Font Sig -->
                                        <div id="previewFontSig" 
                                             style="font-family: 'Pinyon Script', cursive; font-size: <?= round(($sigSize ?? 65) * 0.4, 2) ?>rem; color: #1e3a8a; line-height: 1; <?= (($signatureType ?? '') === 'digital_font' || (empty($signerSignature) && ($signatureType ?? '') !== 'digital_canvas')) ? '' : 'display: none;' ?>">
                                            <?= esc($signerName ?? 'Dr. Budi Santoso, M.Si.') ?>
                                        </div>
                                    </div>
                                </div>

                                <!-- Garis Penandatangan -->
                                <div style="width: 75%; border-top: 1.5px solid #0f172a; margin: 3px auto 4px auto;"></div>

                                <!-- Nama Penandatangan -->
                                <div class="fw-bold text-dark fs-6" id="previewName" style="text-decoration: underline;">
                                    <?= esc($signerName ?? 'Dr. Budi Santoso, M.Si.') ?>
                                </div>

                                <!-- NIP -->
                                <div class="text-muted small" id="previewNip" style="font-size: 0.75rem;">
                                    <?= esc($signerNip ?? '') ?>
                                </div>
                            </div>

                            <!-- Petunjuk Format Resmi -->
                            <div class="mt-3 p-3 bg-white border rounded-3 small text-muted">
                                <div class="fw-bold text-dark mb-1">
                                    <i class="fa-solid fa-circle-check text-success me-1"></i> Standar Tata Naskah Sertifikat:
                                </div>
                                <ul class="mb-0 ps-3">
                                    <li>Sertifikat resmi hanya memuat <strong>1 (satu) orang penandatangan</strong>.</li>
                                    <li>Posisi stempel dinas diletakkan menindih sebagian sisi kiri tanda tangan secara proporsional.</li>
                                    <li>Verifikasi keaslian digital disediakan melalui kode QR terintegrasi.</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- ==================== TAB 2: NOMENKLATUR & NOMOR GLOBAL ==================== -->
        <div class="tab-pane fade" id="tabNumbering" role="tabpanel">
            <div class="row g-4">
                <!-- Kolom Kiri: Form Pengaturan Global & Live Preview -->
                <div class="col-lg-7">
                    <div class="card border-0 shadow-sm rounded-4 mb-4">
                        <div class="card-header bg-white border-bottom py-3">
                            <h5 class="fw-bold mb-0 text-dark">
                                <i class="fa-solid fa-sliders text-danger me-2"></i> Format Nomenklatur Utama (Default Global)
                            </h5>
                            <small class="text-muted">Format ini otomatis dipakai oleh semua kelas yang tidak memiliki format khusus.</small>
                        </div>
                        <div class="card-body p-4">
                            <form action="<?= base_url('dashboard/certificate-settings') ?>" method="post">
                                <?= csrf_field() ?>
                                <input type="hidden" name="action_type" value="update_format">

                                <div class="mb-3">
                                    <label class="form-label fw-bold small text-dark">
                                        Template Format Nomor Sertifikat <span class="text-danger">*</span>
                                    </label>
                                    <input type="text" 
                                           name="certificate_format_default" 
                                           id="inputFormatGlobal" 
                                           class="form-control font-monospace form-control-lg fw-bold text-danger border-2" 
                                           value="<?= esc($defaultFormat) ?>" 
                                           placeholder="Contoh: {NO_3}/PP.05.1-Pu/3301/{ROMAWI}/{TAHUN}" 
                                           required 
                                           oninput="updatePreview('global')">
                                    <div class="form-text">
                                        Gunakan kode tag otomatis di bawah untuk menyisipkan variabel dinamis.
                                    </div>
                                </div>

                                <!-- Tag Cepat -->
                                <div class="mb-4">
                                    <label class="form-label small fw-semibold text-muted d-block mb-2">
                                        <i class="fa-solid fa-tags me-1"></i> Klik tag untuk menyisipkan ke dalam format:
                                    </label>
                                    <div class="d-flex flex-wrap gap-1">
                                        <button type="button" class="btn btn-sm btn-outline-secondary font-monospace" onclick="insertTag('inputFormatGlobal', '{NO_3}')">{NO_3} <span class="badge bg-light text-dark">001</span></button>
                                        <button type="button" class="btn btn-sm btn-outline-secondary font-monospace" onclick="insertTag('inputFormatGlobal', '{NO_4}')">{NO_4} <span class="badge bg-light text-dark">0001</span></button>
                                        <button type="button" class="btn btn-sm btn-outline-secondary font-monospace" onclick="insertTag('inputFormatGlobal', '{NO}')">{NO} <span class="badge bg-light text-dark">1</span></button>
                                        <button type="button" class="btn btn-sm btn-outline-danger font-monospace fw-bold" onclick="insertTag('inputFormatGlobal', '{ROMAWI}')">{ROMAWI} <span class="badge bg-danger text-white"><?= ['I','II','III','IV','V','VI','VII','VIII','IX','X','XI','XII'][(int)date('n')-1] ?></span></button>
                                        <button type="button" class="btn btn-sm btn-outline-primary font-monospace" onclick="insertTag('inputFormatGlobal', '{BULAN}')">{BULAN} <span class="badge bg-primary text-white"><?= date('m') ?></span></button>
                                        <button type="button" class="btn btn-sm btn-outline-secondary font-monospace" onclick="insertTag('inputFormatGlobal', '{BULAN_ANGKA}')">{BULAN_ANGKA} <span class="badge bg-light text-dark"><?= date('n') ?></span></button>
                                        <button type="button" class="btn btn-sm btn-outline-success font-monospace fw-bold" onclick="insertTag('inputFormatGlobal', '{TAHUN}')">{TAHUN} <span class="badge bg-success text-white"><?= date('Y') ?></span></button>
                                        <button type="button" class="btn btn-sm btn-outline-secondary font-monospace" onclick="insertTag('inputFormatGlobal', '{YY}')">{YY} <span class="badge bg-light text-dark"><?= date('y') ?></span></button>
                                        <button type="button" class="btn btn-sm btn-outline-secondary font-monospace" onclick="insertTag('inputFormatGlobal', '{TANGGAL}')">{TANGGAL} <span class="badge bg-light text-dark"><?= date('d') ?></span></button>
                                        <button type="button" class="btn btn-sm btn-outline-secondary font-monospace" onclick="insertTag('inputFormatGlobal', '{KODE_KELAS}')">{KODE_KELAS}</button>
                                    </div>
                                </div>

                                <div class="row g-3 mb-4">
                                    <div class="col-md-6">
                                        <label class="form-label fw-bold small text-dark">
                                            Nomor Urut Awal Default <span class="text-danger">*</span>
                                        </label>
                                        <input type="number" 
                                               name="certificate_start_number_default" 
                                               id="inputStartNumberGlobal" 
                                               class="form-control" 
                                               value="<?= (int)$defaultStartNumber ?>" 
                                               min="1" 
                                               required 
                                               oninput="updatePreview('global')">
                                        <small class="text-muted">Nomor urutan awal (misal: 1, 101, atau 1001).</small>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label fw-bold small text-dark">
                                            Simulasi Bulan &amp; Tahun
                                        </label>
                                        <div class="p-2 border rounded bg-light small">
                                            <div>Bulan: <strong><?= date('F') ?> (<?= date('m') ?> / Romawi <?= ['I','II','III','IV','V','VI','VII','VIII','IX','X','XI','XII'][(int)date('n')-1] ?>)</strong></div>
                                            <div>Tahun: <strong><?= date('Y') ?></strong></div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Live Preview Box -->
                                <div class="p-3 bg-light border border-danger-subtle rounded-3 mb-4">
                                    <div class="d-flex justify-content-between align-items-center mb-1">
                                        <span class="badge bg-danger fw-bold"><i class="fa-solid fa-eye me-1"></i> SIMULASI REALTIME HASIL NOMOR:</span>
                                        <small class="text-muted">Hasil render otomatis</small>
                                    </div>
                                    <div class="fs-4 fw-bold text-dark font-monospace py-2" id="previewGlobalOutput">
                                        <!-- JS Preview -->
                                    </div>
                                    <small class="text-muted d-block">
                                        <i class="fa-solid fa-circle-info me-1"></i> Ini adalah contoh tampilan nomor yang akan tercetak di sertifikat peserta lulus berikutnya.
                                    </small>
                                </div>

                                <button type="submit" class="btn btn-danger fw-bold px-4">
                                    <i class="fa-solid fa-save me-1"></i> Simpan Format Default Global
                                </button>
                            </form>
                        </div>
                    </div>
                </div>

                <!-- Kolom Kanan: Panduan Variabel -->
                <div class="col-lg-5">
                    <div class="card border-0 shadow-sm rounded-4 mb-4">
                        <div class="card-header bg-white border-bottom py-3">
                            <h5 class="fw-bold mb-0 text-dark">
                                <i class="fa-solid fa-book-bookmark text-primary me-2"></i> Panduan Variabel Otomatis
                            </h5>
                            <small class="text-muted">Daftar kode tag yang dapat digunakan pada format nomor.</small>
                        </div>
                        <div class="card-body p-0">
                            <div class="table-responsive">
                                <table class="table table-sm align-middle mb-0">
                                    <thead class="table-light small">
                                        <tr>
                                            <th>Tag Variabel</th>
                                            <th>Keterangan</th>
                                            <th>Contoh Hasil</th>
                                        </tr>
                                    </thead>
                                    <tbody class="small font-monospace">
                                        <tr>
                                            <td><span class="badge bg-secondary">{NO_3}</span></td>
                                            <td class="font-sans">Nomor urut 3 digit (zero-padded)</td>
                                            <td class="text-success fw-bold">001, 002...</td>
                                        </tr>
                                        <tr>
                                            <td><span class="badge bg-secondary">{NO_4}</span></td>
                                            <td class="font-sans">Nomor urut 4 digit</td>
                                            <td class="text-success fw-bold">0001, 0002...</td>
                                        </tr>
                                        <tr>
                                            <td><span class="badge bg-secondary">{NO}</span></td>
                                            <td class="font-sans">Nomor urut tanpa awalan 0</td>
                                            <td class="text-success fw-bold">1, 2, 15...</td>
                                        </tr>
                                        <tr>
                                            <td><span class="badge bg-danger">{ROMAWI}</span></td>
                                            <td class="font-sans">Angka Bulan Romawi resmi TND</td>
                                            <td class="text-danger fw-bold"><?= ['I','II','III','IV','V','VI','VII','VIII','IX','X','XI','XII'][(int)date('n')-1] ?></td>
                                        </tr>
                                        <tr>
                                            <td><span class="badge bg-primary">{BULAN}</span></td>
                                            <td class="font-sans">Angka Bulan 2 digit (01-12)</td>
                                            <td class="text-primary fw-bold"><?= date('m') ?></td>
                                        </tr>
                                        <tr>
                                            <td><span class="badge bg-secondary">{BULAN_ANGKA}</span></td>
                                            <td class="font-sans">Angka Bulan biasa (1-12)</td>
                                            <td class="text-muted"><?= date('n') ?></td>
                                        </tr>
                                        <tr>
                                            <td><span class="badge bg-success">{TAHUN}</span></td>
                                            <td class="font-sans">Tahun penerbitan 4 digit</td>
                                            <td class="text-success fw-bold"><?= date('Y') ?></td>
                                        </tr>
                                        <tr>
                                            <td><span class="badge bg-secondary">{YY}</span></td>
                                            <td class="font-sans">Tahun penerbitan 2 digit</td>
                                            <td class="text-muted"><?= date('y') ?></td>
                                        </tr>
                                        <tr>
                                            <td><span class="badge bg-secondary">{TANGGAL}</span></td>
                                            <td class="font-sans">Tanggal hari terbit 2 digit</td>
                                            <td class="text-muted"><?= date('d') ?></td>
                                        </tr>
                                        <tr>
                                            <td><span class="badge bg-dark">{KODE_KELAS}</span></td>
                                            <td class="font-sans">Kode unik kelas kursus</td>
                                            <td class="text-dark fw-bold">KP-01</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        <div class="card-footer bg-light p-3 small text-muted">
                            <strong>Contoh Format Nomenklatur Umum:</strong><br>
                            &bull; <code>{NO_3}/PP.05.1-Pu/3301/{ROMAWI}/{TAHUN}</code> &rarr; <code>001/PP.05.1-Pu/3301/<?= ['I','II','III','IV','V','VI','VII','VIII','IX','X','XI','XII'][(int)date('n')-1] ?>/<?= date('Y') ?></code><br>
                            &bull; <code>KPU-CLP/{KODE_KELAS}/{NO_4}/{BULAN}/{TAHUN}</code> &rarr; <code>KPU-CLP/KP-01/0001/<?= date('m') ?>/<?= date('Y') ?></code><br>
                            &bull; <code>{NO}/SDM.02/KPU-KAB-3301/{ROMAWI}/{TAHUN}</code> &rarr; <code>1/SDM.02/KPU-KAB-3301/<?= ['I','II','III','IV','V','VI','VII','VIII','IX','X','XI','XII'][(int)date('n')-1] ?>/<?= date('Y') ?></code>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- ==================== TAB 3: FORMAT KHUSUS PER KELAS ==================== -->
        <div class="tab-pane fade" id="tabClass" role="tabpanel">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-header bg-white border-bottom py-3 d-flex justify-content-between align-items-center">
                    <div>
                        <h5 class="fw-bold mb-0 text-dark">
                            <i class="fa-solid fa-graduation-cap text-danger me-2"></i> Pengaturan Format Sertifikat per Kelas
                        </h5>
                        <small class="text-muted">Setiap kelas dapat memakai format nomor khusus atau otomatis mewarisi format global.</small>
                    </div>
                    <a href="<?= base_url('dashboard/add-class') ?>" class="btn btn-sm btn-outline-danger fw-semibold">
                        <i class="fa-solid fa-plus me-1"></i> Buat Kelas Baru
                    </a>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light small">
                                <tr>
                                    <th class="ps-3">Kelas &amp; Kode</th>
                                    <th>Status Format</th>
                                    <th>Format Nomenklatur Berlaku</th>
                                    <th class="text-center">No. Awal</th>
                                    <th class="text-center">Terbit</th>
                                    <th>Pratinjau No. Berikutnya</th>
                                    <th class="text-end pe-3">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (empty($classes)): ?>
                                    <tr>
                                        <td colspan="7" class="text-center py-4 text-muted">Belum ada kelas yang dibuat.</td>
                                    </tr>
                                <?php else: ?>
                                    <?php foreach ($classes as $c): ?>
                                        <tr>
                                            <td class="ps-3">
                                                <div class="fw-bold text-dark"><?= esc($c['judul']) ?></div>
                                                <span class="badge bg-light text-dark border"><?= esc($c['kode_kelas']) ?></span>
                                            </td>
                                            <td>
                                                <?php if (!empty($c['format_nomor_sertifikat'])): ?>
                                                    <span class="badge bg-success-subtle text-success border border-success-subtle fw-semibold">
                                                        <i class="fa-solid fa-check me-1"></i> Khusus Kelas
                                                    </span>
                                                <?php else: ?>
                                                    <span class="badge bg-secondary-subtle text-secondary border border-secondary-subtle fw-semibold">
                                                        Mewarisi Global
                                                    </span>
                                                <?php endif; ?>
                                            </td>
                                            <td>
                                                <code class="text-danger fw-bold small">
                                                    <?= esc(!empty($c['format_nomor_sertifikat']) ? $c['format_nomor_sertifikat'] : $defaultFormat) ?>
                                                </code>
                                            </td>
                                            <td class="text-center fw-semibold">
                                                <?= !empty($c['nomor_awal_sertifikat']) ? (int)$c['nomor_awal_sertifikat'] : (int)$defaultStartNumber ?>
                                            </td>
                                            <td class="text-center">
                                                <span class="badge bg-primary rounded-pill"><?= $c['total_issued'] ?> Sertifikat</span>
                                            </td>
                                            <td>
                                                <span class="badge bg-light text-dark font-monospace border px-2 py-1 fs-6">
                                                    <?= esc($c['preview_next_number']) ?>
                                                </span>
                                            </td>
                                            <td class="text-end pe-3">
                                                <button type="button" 
                                                        class="btn btn-sm btn-outline-primary fw-semibold" 
                                                        data-bs-toggle="modal" 
                                                        data-bs-target="#modalClassCert<?= $c['id'] ?>">
                                                    <i class="fa-solid fa-pen-to-square me-1"></i> Edit Format
                                                </button>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal Edit Format Nomenklatur Tiap Kelas -->
<?php if (!empty($classes)): ?>
    <?php foreach ($classes as $c): ?>
        <div class="modal fade" id="modalClassCert<?= $c['id'] ?>" tabindex="-1" aria-labelledby="modalLabel<?= $c['id'] ?>" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content rounded-4 border-0 shadow">
                    <form action="<?= base_url('dashboard/update-class-cert-setting/' . $c['id']) ?>" method="post">
                        <?= csrf_field() ?>
                        <div class="modal-header border-bottom py-3">
                            <h5 class="modal-title fw-bold text-dark" id="modalLabel<?= $c['id'] ?>">
                                <i class="fa-solid fa-certificate text-danger me-2"></i> Format Khusus: <?= esc($c['judul']) ?>
                            </h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body p-4">
                            <div class="mb-3">
                                <label class="form-label fw-bold small text-dark">
                                    Template Format Nomor Sertifikat
                                </label>
                                <input type="text" 
                                       name="format_nomor_sertifikat" 
                                       id="formatClassInput<?= $c['id'] ?>" 
                                       class="form-control font-monospace fw-bold text-danger" 
                                       value="<?= esc($c['format_nomor_sertifikat'] ?? '') ?>" 
                                       placeholder="Kosongkan untuk mewarisi format global (<?= esc($defaultFormat) ?>)"
                                       oninput="updateClassModalPreview('<?= $c['id'] ?>', '<?= esc($c['kode_kelas']) ?>')">
                                <small class="text-muted d-block mt-1">
                                    Kosongkan kolom ini jika ingin kelas ini mengikuti format default global.
                                </small>
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-bold small text-dark">
                                    Nomor Urut Awal Kelas Ini
                                </label>
                                <input type="number" 
                                       name="nomor_awal_sertifikat" 
                                       id="startNumberClassInput<?= $c['id'] ?>" 
                                       class="form-control" 
                                       value="<?= (int)($c['nomor_awal_sertifikat'] ?? $defaultStartNumber) ?>" 
                                       min="1" 
                                       oninput="updateClassModalPreview('<?= $c['id'] ?>', '<?= esc($c['kode_kelas']) ?>')">
                                <small class="text-muted">Nomor urut pertama sertifikat kelas ini (misal: 1, 101, 501).</small>
                            </div>

                            <div class="p-3 bg-light border rounded-3 mb-2">
                                <div class="small fw-bold text-muted mb-1">Simulasi Pratinjau Nomor:</div>
                                <div class="font-monospace fw-bold text-dark fs-6" id="classModalPreview<?= $c['id'] ?>">
                                    <?= esc($c['preview_next_number']) ?>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer border-top py-2">
                            <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Batal</button>
                            <button type="submit" class="btn btn-danger btn-sm fw-bold">
                                <i class="fa-solid fa-save me-1"></i> Simpan Perubahan
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
<?php endif; ?>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
// Data Waktu untuk Simulasi Penomoran
const CURRENT_ROMAN     = "<?= ['I','II','III','IV','V','VI','VII','VIII','IX','X','XI','XII'][(int)date('n')-1] ?>";
const CURRENT_MONTH     = "<?= date('m') ?>";
const CURRENT_MONTH_NUM = "<?= date('n') ?>";
const CURRENT_YEAR      = "<?= date('Y') ?>";
const CURRENT_YY        = "<?= date('y') ?>";
const CURRENT_DAY       = "<?= date('d') ?>";

function renderTemplateJs(template, seq, classCode) {
    if (!template || !template.trim()) {
        template = "<?= esc($defaultFormat) ?>";
    }
    const s = parseInt(seq) || 1;
    const s2 = String(s).padStart(2, '0');
    const s3 = String(s).padStart(3, '0');
    const s4 = String(s).padStart(4, '0');
    const s5 = String(s).padStart(5, '0');
    const code = classCode || 'KP';

    return template
        .replaceAll('{NO_5}', s5).replaceAll('{NOMOR_5}', s5)
        .replaceAll('{NO_4}', s4).replaceAll('{NOMOR_4}', s4)
        .replaceAll('{NO_3}', s3).replaceAll('{NOMOR_3}', s3)
        .replaceAll('{NO_2}', s2).replaceAll('{NOMOR_2}', s2)
        .replaceAll('{NO}', s).replaceAll('{NOMOR}', s)
        .replaceAll('{ROMAWI}', CURRENT_ROMAN).replaceAll('{BULAN_ROMAWI}', CURRENT_ROMAN)
        .replaceAll('{BULAN}', CURRENT_MONTH).replaceAll('{MM}', CURRENT_MONTH)
        .replaceAll('{BULAN_ANGKA}', CURRENT_MONTH_NUM).replaceAll('{M}', CURRENT_MONTH_NUM)
        .replaceAll('{TAHUN}', CURRENT_YEAR).replaceAll('{YYYY}', CURRENT_YEAR)
        .replaceAll('{YY}', CURRENT_YY)
        .replaceAll('{TANGGAL}', CURRENT_DAY).replaceAll('{DD}', CURRENT_DAY)
        .replaceAll('{KODE_KELAS}', code);
}

function updatePreview(type) {
    if (type === 'global') {
        const tpl = document.getElementById('inputFormatGlobal');
        const seq = document.getElementById('inputStartNumberGlobal');
        if (tpl && seq) {
            document.getElementById('previewGlobalOutput').innerText = renderTemplateJs(tpl.value, seq.value, 'KP-01');
        }
    }
}

function updateClassModalPreview(classId, classCode) {
    const inputTpl = document.getElementById('formatClassInput' + classId);
    const inputSeq = document.getElementById('startNumberClassInput' + classId);
    const previewEl = document.getElementById('classModalPreview' + classId);
    if (inputTpl && inputSeq && previewEl) {
        previewEl.innerText = renderTemplateJs(inputTpl.value, inputSeq.value, classCode);
    }
}

function insertTag(targetInputId, tag) {
    const input = document.getElementById(targetInputId);
    if (!input) return;

    const startPos = input.selectionStart || input.value.length;
    const endPos = input.selectionEnd || input.value.length;
    const oldVal = input.value;

    input.value = oldVal.substring(0, startPos) + tag + oldVal.substring(endPos, oldVal.length);
    input.focus();
    input.selectionStart = startPos + tag.length;
    input.selectionEnd = startPos + tag.length;

    updatePreview('global');
}

function resetStampOffset() {
    const input = document.getElementById('inputStampOffset');
    if (input) {
        input.value = 0;
        updateSignerLivePreview();
    }
}

function escapeHtml(text) {
    if (!text) return '';
    const div = document.createElement('div');
    div.textContent = text;
    return div.innerHTML;
}

// ==================== LOGIKA PENANDATANGAN & STEMPEL ====================
function updateSignerLivePreview() {
    const name = document.getElementById('signerNameInput')?.value || 'Dr. Budi Santoso, M.Si.';
    const pos1 = document.getElementById('signerPositionInput')?.value || 'Ketua Komisi Pemilihan Umum';
    const pos2 = document.getElementById('signerPosition2Input')?.value || '';
    const nip = document.getElementById('signerNipInput')?.value || '';
    const city = document.getElementById('signerCityInput')?.value || 'Cilacap';

    const pName = document.getElementById('previewName');
    const pPos = document.getElementById('previewPosition');
    const pNip = document.getElementById('previewNip');
    const pCityDate = document.getElementById('previewCityDate');
    const pFontSig = document.getElementById('previewFontSig');
    const fontSigPreview = document.getElementById('fontSigPreview');

    if (pName) pName.innerText = name;
    if (pPos) {
        let html = '<div>' + escapeHtml(pos1) + '</div>';
        if (pos2.trim() !== '') {
            html += '<div>' + escapeHtml(pos2) + '</div>';
        }
        pPos.innerHTML = html;
    }
    if (pNip) pNip.innerText = nip ? (nip.startsWith('NIP') ? nip : 'NIP. ' + nip) : '';
    if (pCityDate) pCityDate.innerText = city + ', ' + "<?= date('d F Y') ?>";
    if (pFontSig) pFontSig.innerText = name;
    if (fontSigPreview) fontSigPreview.innerText = name;

    // Ukuran & Posisi Tanda Tangan dan Stempel
    const sigSize = parseInt(document.getElementById('inputSigSize')?.value || 65);
    const stampSize = parseInt(document.getElementById('inputStampSize')?.value || 85);
    const stampOffset = parseInt(document.getElementById('inputStampOffset')?.value || 0);

    const badgeSig = document.getElementById('badgeSigSize');
    if (badgeSig) badgeSig.innerText = sigSize + ' px';

    const badgeStamp = document.getElementById('badgeStampSize');
    if (badgeStamp) badgeStamp.innerText = stampSize + ' px';

    const badgeOffset = document.getElementById('badgeStampOffset');
    if (badgeOffset) badgeOffset.innerText = (stampOffset > 0 ? '+' : '') + stampOffset + ' px';

    const pStampImg = document.getElementById('previewStampImg');
    if (pStampImg) {
        pStampImg.style.maxHeight = stampSize + 'px';
        pStampImg.style.maxWidth = stampSize + 'px';
        pStampImg.style.left = 'calc(50% - 50px + ' + stampOffset + 'px)';
    }

    const pSigImg = document.getElementById('previewSigImg');
    if (pSigImg) {
        pSigImg.style.maxHeight = sigSize + 'px';
        pSigImg.style.maxWidth = (sigSize * 2.5) + 'px';
    }

    if (pFontSig) {
        pFontSig.style.fontSize = (sigSize * 0.04) + 'rem';
    }

    const pSigArea = document.getElementById('previewSigArea');
    if (pSigArea) {
        pSigArea.style.minHeight = Math.max(85, sigSize + 15) + 'px';
    }
}

function toggleSigMethod(method) {
    const pUpload = document.getElementById('panelSigUpload');
    const pCanvas = document.getElementById('panelSigCanvas');
    const pFont = document.getElementById('panelSigFont');

    const previewSigImg = document.getElementById('previewSigImg');
    const previewFontSig = document.getElementById('previewFontSig');

    if (pUpload) pUpload.style.display = (method === 'upload') ? 'block' : 'none';
    if (pCanvas) pCanvas.style.display = (method === 'digital_canvas') ? 'block' : 'none';
    if (pFont) pFont.style.display = (method === 'digital_font') ? 'block' : 'none';

    if (method === 'digital_font') {
        if (previewSigImg) previewSigImg.style.display = 'none';
        if (previewFontSig) previewFontSig.style.display = 'block';
    } else {
        if (previewFontSig) previewFontSig.style.display = 'none';
        if (previewSigImg && previewSigImg.getAttribute('src')) {
            previewSigImg.style.display = 'block';
        }
    }
}

// Pratinjau Berkas Unggahan Tanda Tangan
function previewUploadedSig(input) {
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = function(e) {
            const previewSigImg = document.getElementById('previewSigImg');
            const previewFontSig = document.getElementById('previewFontSig');
            if (previewSigImg) {
                previewSigImg.src = e.target.result;
                previewSigImg.style.display = 'block';
            }
            if (previewFontSig) previewFontSig.style.display = 'none';
        };
        reader.readAsDataURL(input.files[0]);
    }
}

// Pratinjau Berkas Unggahan Stempel
function previewUploadedStamp(input) {
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = function(e) {
            const previewStampImg = document.getElementById('previewStampImg');
            if (previewStampImg) {
                previewStampImg.src = e.target.result;
                previewStampImg.style.display = 'block';
            }
        };
        reader.readAsDataURL(input.files[0]);
    }
}

// ==================== HTML5 SIGNATURE CANVAS PAD ====================
let canvas, ctx, isDrawing = false, hasDrawn = false;

function initSignaturePad() {
    canvas = document.getElementById('sigCanvas');
    if (!canvas) return;

    ctx = canvas.getContext('2d');
    ctx.lineWidth = 2.5;
    ctx.lineCap = 'round';
    ctx.lineJoin = 'round';
    ctx.strokeStyle = '#1e3a8a'; // Deep Navy Signature Ink

    function getPos(e) {
        const rect = canvas.getBoundingClientRect();
        const scaleX = canvas.width / rect.width;
        const scaleY = canvas.height / rect.height;

        let clientX = e.clientX;
        let clientY = e.clientY;
        if (e.touches && e.touches.length > 0) {
            clientX = e.touches[0].clientX;
            clientY = e.touches[0].clientY;
        }

        return {
            x: (clientX - rect.left) * scaleX,
            y: (clientY - rect.top) * scaleY
        };
    }

    function startDraw(e) {
        isDrawing = true;
        const pos = getPos(e);
        ctx.beginPath();
        ctx.moveTo(pos.x, pos.y);
        e.preventDefault();
    }

    function draw(e) {
        if (!isDrawing) return;
        const pos = getPos(e);
        ctx.lineTo(pos.x, pos.y);
        ctx.stroke();
        hasDrawn = true;
        e.preventDefault();
    }

    function endDraw(e) {
        if (isDrawing) {
            isDrawing = false;
            syncCanvasToInput();
        }
    }

    canvas.addEventListener('mousedown', startDraw);
    canvas.addEventListener('mousemove', draw);
    window.addEventListener('mouseup', endDraw);

    canvas.addEventListener('touchstart', startDraw, { passive: false });
    canvas.addEventListener('touchmove', draw, { passive: false });
    window.addEventListener('touchend', endDraw);

    const btnClear = document.getElementById('btnClearPad');
    if (btnClear) {
        btnClear.addEventListener('click', function() {
            ctx.clearRect(0, 0, canvas.width, canvas.height);
            hasDrawn = false;
            document.getElementById('digitalCanvasData').value = '';
            const previewSigImg = document.getElementById('previewSigImg');
            if (previewSigImg) {
                previewSigImg.src = '';
                previewSigImg.style.display = 'none';
            }
        });
    }
}

function syncCanvasToInput() {
    if (!canvas || !hasDrawn) return;
    const dataUrl = canvas.toDataURL('image/png');
    const inputHidden = document.getElementById('digitalCanvasData');
    if (inputHidden) {
        inputHidden.value = dataUrl;
    }
    const previewSigImg = document.getElementById('previewSigImg');
    const previewFontSig = document.getElementById('previewFontSig');
    if (previewSigImg) {
        previewSigImg.src = dataUrl;
        previewSigImg.style.display = 'block';
    }
    if (previewFontSig) previewFontSig.style.display = 'none';
}

// Inisialisasi saat Halaman Dimuat
document.addEventListener('DOMContentLoaded', function() {
    updatePreview('global');
    updateSignerLivePreview();
    initSignaturePad();

    // Aktifkan tab sesuai hash di URL jika ada (e.g. #tabSigner, #tabNumbering, #tabClass)
    const hash = window.location.hash;
    if (hash) {
        if (hash === '#tabSigner') {
            new bootstrap.Tab(document.getElementById('signer-tab')).show();
        } else if (hash === '#tabNumbering') {
            new bootstrap.Tab(document.getElementById('numbering-tab')).show();
        } else if (hash === '#tabClass') {
            new bootstrap.Tab(document.getElementById('class-tab')).show();
        }
    }
});
</script>
<?= $this->endSection() ?>
