<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="bg-white border-bottom py-4">
    <div class="container">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb small mb-2">
                <li class="breadcrumb-item"><a href="<?= base_url('dashboard') ?>" class="text-decoration-none">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="<?= base_url('classroom/' . $class['id']) ?>" class="text-decoration-none"><?= esc($class['judul']) ?></a></li>
                <li class="breadcrumb-item active" aria-current="page">Pengaturan & Edit Kelas</li>
            </ol>
        </nav>
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h3 class="fw-bold text-dark mb-1">
                    <i class="fa-solid fa-pen-to-square text-warning me-2"></i> Edit Pengaturan Program Kelas
                </h3>
                <p class="text-muted small mb-0">Perbarui informasi kelas, periode tanggal pendaftaran, jadwal berlaku, dan tim narasumber.</p>
            </div>
            <div class="d-flex gap-2">
                <a href="<?= base_url('dashboard/class-participants/' . $class['id']) ?>" class="btn btn-outline-primary btn-sm fw-semibold">
                    <i class="fa-solid fa-users me-1"></i> Lihat Peserta Kelas
                </a>
                <a href="<?= base_url('classroom/' . $class['id']) ?>" class="btn btn-outline-secondary btn-sm">
                    <i class="fa-solid fa-arrow-left me-1"></i> Ke Ruang Belajar
                </a>
            </div>
        </div>
    </div>
</div>

<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-lg-10">
            <div class="card p-4 p-md-5 border-0 shadow-sm rounded-4">
                <form action="<?= base_url('dashboard/edit-class/' . $class['id']) ?>" method="post" enctype="multipart/form-data">
                    <?= csrf_field() ?>

                    <!-- Bagian 1: Identitas Kelas -->
                    <h5 class="fw-bold text-primary mb-3 pb-2 border-bottom">
                        <i class="fa-solid fa-circle-info me-2"></i> 1. Identitas & Informasi Utama Kelas
                    </h5>

                    <div class="row g-3 mb-4">
                        <div class="col-md-8">
                            <label class="form-label fw-bold small text-dark">Judul Program Kelas <span class="text-danger">*</span></label>
                            <input type="text" name="judul" class="form-control" value="<?= esc($class['judul']) ?>" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-bold small text-dark">Kode Kelas</label>
                            <input type="text" name="kode_kelas" class="form-control text-uppercase" value="<?= esc($class['kode_kelas']) ?>" required>
                        </div>

                        <div class="col-12">
                            <label class="form-label fw-bold small text-dark">Deskripsi & Tujuan Pembelajaran</label>
                            <textarea name="deskripsi" class="form-control" rows="4"><?= esc($class['deskripsi']) ?></textarea>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-bold small text-dark">Tipe Pembelajaran</label>
                            <select name="tipe_kelas" id="tipeKelasEditSelect" class="form-select" onchange="toggleTipeKelasEdit()">
                                <option value="self_paced" <?= $class['tipe_kelas'] === 'self_paced' ? 'selected' : '' ?>>Belajar Mandiri (Bebas Waktu)</option>
                                <option value="scheduled_cohort" <?= $class['tipe_kelas'] === 'scheduled_cohort' ? 'selected' : '' ?>>Kelas Terjadwal (Sesi Terjadwal)</option>
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-bold small text-dark">Tingkat Kesulitan / Jenjang</label>
                            <select name="level" class="form-select">
                                <option value="pemula" <?= $class['level'] === 'pemula' ? 'selected' : '' ?>>Tingkat Pemula (Siswa SMA/SMK &amp; Pemilih Pemula)</option>
                                <option value="menengah" <?= $class['level'] === 'menengah' ? 'selected' : '' ?>>Tingkat Menengah (Mahasiswa, Magang &amp; Kader)</option>
                                <option value="lanjutan" <?= $class['level'] === 'lanjutan' ? 'selected' : '' ?>>Tingkat Lanjutan (Akademisi, Riset &amp; Praktisi)</option>
                            </select>
                        </div>

                        <!-- Relasi Kelas Prasyarat -->
                        <div class="col-12">
                            <label class="form-label fw-bold small text-dark">
                                <i class="fa-solid fa-link text-warning me-1"></i> Kelas Prasyarat (Relasi Kelas)
                            </label>
                            <select name="prerequisite_class_id" class="form-select">
                                <option value="">-- Tanpa Prasyarat (Dapat Diikuti Langsung) --</option>
                                <?php if (!empty($allClasses)): ?>
                                    <?php foreach ($allClasses as $ac): ?>
                                        <option value="<?= $ac['id'] ?>" <?= ($class['prerequisite_class_id'] == $ac['id']) ? 'selected' : '' ?>>
                                            [<?= esc($ac['kode_kelas']) ?>] <?= esc($ac['judul']) ?> (<?= ucfirst($ac['level']) ?>)
                                        </option>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </select>
                            <small class="text-muted">Peserta wajib LULUS pada kelas prasyarat ini terlebih dahulu sebelum dapat mendaftar/mengikuti kelas ini.</small>
                        </div>
                    </div>

                    <!-- Bagian 2: Pengaturan Jadwal & Tanggal Berlaku -->
                    <h5 class="fw-bold text-primary mb-3 pb-2 border-bottom">
                        <i class="fa-solid fa-calendar-days me-2"></i> 2. Periode Pendaftaran &amp; Akses Kelas
                    </h5>

                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <label class="form-label fw-bold small text-dark">
                                <i class="fa-solid fa-calendar-check text-success me-1"></i> Tanggal Mulai Dibuka (Mulai Berlaku)
                            </label>
                            <input type="date" name="tgl_mulai" class="form-control" value="<?= esc($class['tgl_mulai'] ?? '') ?>">
                            <small class="text-muted">Tanggal awal kelas dibuka dan peserta dapat mulai mendaftar.</small>
                        </div>
                        <div class="col-md-6">
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <label class="form-label fw-bold small text-dark mb-0">
                                    <i class="fa-solid fa-calendar-xmark text-danger me-1"></i> Tanggal Selesai (Batas Akhir)
                                </label>
                                <div class="form-check form-switch mb-0">
                                    <input class="form-check-input" type="checkbox" role="switch" name="tgl_selesai_unlimited" id="tgl_selesai_unlimited" value="1" <?= empty($class['tgl_selesai']) ? 'checked' : '' ?> onchange="toggleEndDateUnlimited(this)">
                                    <label class="form-check-label small fw-bold text-success" for="tgl_selesai_unlimited">
                                        <i class="fa-solid fa-infinity me-1"></i> Berlaku Selamanya
                                    </label>
                                </div>
                            </div>
                            <input type="date" name="tgl_selesai" id="inputTglSelesai" class="form-control" value="<?= esc($class['tgl_selesai'] ?? '') ?>" <?= empty($class['tgl_selesai']) ? 'disabled' : '' ?>>
                            <div id="unlimitedEndDateNote" class="text-success small fw-semibold mt-1" style="<?= empty($class['tgl_selesai']) ? '' : 'display: none;' ?>">
                                <i class="fa-solid fa-circle-check me-1"></i> Kelas ini diatur berlaku selamanya tanpa batas waktu penutupan.
                            </div>
                            <small class="text-muted d-block" id="specificEndDateNote" style="<?= empty($class['tgl_selesai']) ? 'display: none;' : '' ?>">
                                Pendaftaran &amp; akses kelas akan ditutup otomatis setelah tanggal ini.
                            </small>
                        </div>
                        <div class="col-12">
                            <div class="alert alert-info py-2 px-3 small border-0 rounded-3 mb-0">
                                <i class="fa-solid fa-circle-question me-1"></i>
                                <em>Tips: Centang opsi <strong>"Berlaku Selamanya"</strong> di atas agar kelas dibuka fleksibel tanpa batas akhir periode. Atau nonaktifkan centang untuk menentukan tanggal penutupan tertentu.</em>
                            </div>
                        </div>
                    </div>

                    <!-- Bagian 3: Standar Kelulusan & Gambar Sampul -->
                    <h5 class="fw-bold text-primary mb-3 pb-2 border-bottom">
                        <i class="fa-solid fa-award me-2"></i> 3. Standar Kelulusan &amp; Gambar Sampul
                    </h5>

                    <div class="row g-3 mb-4">
                        <div class="col-md-4">
                            <label class="form-label fw-bold small text-dark">Batas Kelulusan Ujian Akhir</label>
                            <div class="input-group">
                                <input type="number" name="min_passing_grade" class="form-control" value="<?= $class['min_passing_grade'] ?>" min="0" max="100" required>
                                <span class="input-group-text">/ 100</span>
                            </div>
                            <small class="text-muted">Nilai minimal ujian post-test untuk dinyatakan lulus.</small>
                        </div>

                        <?php $isSelfPaced = ($class['tipe_kelas'] === 'self_paced'); ?>
                        <div class="col-md-4" id="wrapperMinKehadiranEdit" style="<?= $isSelfPaced ? 'display: none;' : '' ?>">
                            <label class="form-label fw-bold small text-dark">Min. Kehadiran Presensi</label>
                            <div class="input-group">
                                <input type="number" name="min_kehadiran_persen" id="inputMinKehadiranEdit" class="form-control" value="<?= $class['min_kehadiran_persen'] ?>" min="0" max="100">
                                <span class="input-group-text">%</span>
                            </div>
                            <small class="text-muted">Persentase sesi presensi yang wajib dipenuhi (khusus kelas terjadwal).</small>
                        </div>

                        <div class="col-md-4" id="wrapperMinKehadiranEditNotice" style="<?= !$isSelfPaced ? 'display: none;' : '' ?>">
                            <label class="form-label fw-bold small text-dark">Presensi Kehadiran</label>
                            <div class="alert alert-light border py-2 px-3 small text-muted mb-0">
                                <i class="fa-solid fa-clock-rotate-left text-success me-1"></i> <strong>100% Fleksibel</strong>. Kelas mandiri tidak membutuhkan presensi sesi.
                            </div>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label fw-bold small text-dark">Gambar Sampul Kelas (Banner)</label>
                            <input type="file" name="thumbnail" id="thumbnailEditInput" class="form-control" accept="image/*" onchange="previewThumbEdit(this)">
                            <?php if (!empty($class['thumbnail']) && file_exists(FCPATH . $class['thumbnail'])): ?>
                                <div id="currentThumbBox" class="mt-2 p-1 border rounded bg-light text-center">
                                    <img src="<?= base_url(esc($class['thumbnail'])) ?>" alt="Sampul Kelas" style="max-height: 90px; max-width: 100%; object-fit: cover;" class="rounded">
                                    <div class="small text-muted mt-1" style="font-size: 0.72rem;">Sampul Saat Ini Terpasang</div>
                                </div>
                            <?php endif; ?>
                            <div id="thumbEditPreviewBox" class="mt-2 text-center border rounded p-1 bg-light" style="display: none;">
                                <img id="thumbEditPreviewImg" src="" alt="Pratinjau Sampul Baru" style="max-height: 90px; max-width: 100%; object-fit: cover;" class="rounded">
                                <div class="small text-success mt-1" style="font-size: 0.72rem;">Pratinjau Sampul Baru</div>
                            </div>
                        </div>

                        <div class="col-12">
                            <div class="p-3 bg-light border rounded-3 mb-2">
                                <label class="form-label fw-bold small text-dark d-flex align-items-center gap-2 mb-1">
                                    <i class="fa-solid fa-list-check text-danger"></i> Syarat Pre-Test Sebelum Membuka Materi
                                </label>
                                <div class="form-check form-switch mt-2">
                                    <input type="hidden" name="wajib_pretest" value="0">
                                    <input class="form-check-input" type="checkbox" role="switch" name="wajib_pretest" id="wajib_pretest" value="1" <?= (!isset($class['wajib_pretest']) || $class['wajib_pretest'] == 1) ? 'checked' : '' ?>>
                                    <label class="form-check-label fw-semibold" for="wajib_pretest">
                                        Wajib mengikuti &amp; menyelesaikan Pre-Test sebelum modul materi dapat dibuka oleh peserta
                                    </label>
                                </div>
                                <small class="text-muted d-block mt-1">
                                    Jika diaktifkan, peserta kelas harus menyelesaikan Pre-Test terlebih dahulu sebelum materi pembelajaran terbuka. Jika dinonaktifkan, peserta dapat langsung mengakses materi tanpa syarat Pre-Test.
                                </small>
                            </div>
                        </div>

                        <div class="col-12">
                            <div class="form-check form-switch mt-2">
                                <input class="form-check-input" type="checkbox" name="is_published" value="1" id="publishSwitch" <?= $class['is_published'] ? 'checked' : '' ?>>
                                <label class="form-check-label fw-bold small text-dark" for="publishSwitch">
                                    Publikasikan ke Katalog Kelas (Terlihat oleh Peserta)
                                </label>
                            </div>
                            <small class="text-muted d-block mt-1">
                                <i class="fa-solid fa-circle-info text-primary me-1"></i>
                                Jika opsi ini <strong>dinonaktifkan (Draft)</strong>: Kelas tidak akan muncul di katalog umum peserta. Anda, admin, dan tim pengampu dapat tetap melihat dan mengedit pengaturan kelas serta menyusun materi di <strong>Dashboard</strong> atau <strong>Ruang Kelas</strong> sampai siap dirilis.
                            </small>
                        </div>
                    </div>

                    <!-- Bagian 4: Tim Narasumber & Pengampu -->
                    <?php if (session()->get('user_role') === 'admin'): ?>
                        <h5 class="fw-bold text-primary mb-3 pb-2 border-bottom">
                            <i class="fa-solid fa-users-rectangle me-2"></i> 4. Tim Narasumber / Pengajar Kolaboratif
                        </h5>

                        <p class="text-muted small mb-3">Tentukan narasumber yang ditugaskan untuk kelas ini:</p>

                        <?php if (!empty($instructorsList)): ?>
                            <div class="row g-3 mb-4">
                                <?php foreach ($instructorsList as $inst): ?>
                                    <?php $isAssigned = in_array($inst['id'], $currentInstructorIds); ?>
                                    <div class="col-md-6">
                                        <div class="p-3 border rounded-3 bg-light h-100">
                                            <div class="form-check d-flex align-items-center gap-2 mb-2">
                                                <input class="form-check-input fs-5 mt-0" type="checkbox" name="instructors[]" value="<?= $inst['id'] ?>" id="inst_<?= $inst['id'] ?>" <?= $isAssigned ? 'checked' : '' ?>>
                                                <?php if (!empty($inst['foto_profil']) && file_exists(FCPATH . $inst['foto_profil'])): ?>
                                                    <img src="<?= base_url(esc($inst['foto_profil'])) ?>" class="rounded-circle object-fit-cover border" style="width: 28px; height: 28px;" alt="">
                                                <?php else: ?>
                                                    <i class="fa-solid fa-user-tie text-danger"></i>
                                                <?php endif; ?>
                                                <label class="form-check-label fw-bold text-dark" for="inst_<?= $inst['id'] ?>">
                                                    <?= esc($inst['nama_lengkap']) ?>
                                                </label>
                                            </div>
                                            <div class="small text-muted mb-2 ms-4">
                                                <i class="fa-solid fa-building me-1"></i> <?= esc($inst['instansi']) ?>
                                            </div>
                                            <div class="ms-4">
                                                <input type="text" name="instructor_roles[<?= $inst['id'] ?>]" class="form-control form-control-sm" placeholder="Peran Narasumber" value="<?= esc($currentInstructorRoles[$inst['id']] ?? 'Narasumber Pengampu') ?>">
                                            </div>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>
                    <?php endif; ?>

                    <!-- Bagian 5: Pengaturan Nomenklatur & Penomoran Sertifikat (Hanya Admin) -->
                    <?php if (session()->get('user_role') === 'admin'): ?>
                        <h5 class="fw-bold text-danger mb-3 pb-2 border-bottom">
                            <i class="fa-solid fa-award me-2"></i> 5. Format Nomenklatur &amp; Nomor Sertifikat (Opsional)
                        </h5>

                        <p class="text-muted small mb-3">
                            Sesuaikan format penomoran sertifikat digital untuk kelas ini sesuai nomenklatur tata naskah dinas. Biarkan format kosong jika ingin otomatis menggunakan format default global.
                        </p>

                        <div class="row g-3 mb-4">
                            <div class="col-md-8">
                                <label class="form-label fw-bold small text-dark">Format Template Nomor Sertifikat</label>
                                <input type="text" 
                                       name="format_nomor_sertifikat" 
                                       id="inputFormatEditClass" 
                                       class="form-control font-monospace fw-bold text-danger" 
                                       value="<?= esc($class['format_nomor_sertifikat'] ?? '') ?>"
                                       placeholder="Contoh: {NO_3}/PP.05.1-Pu/3301/{ROMAWI}/{TAHUN}" 
                                       oninput="updateEditClassPreview()">
                                <small class="text-muted d-block mt-1">Kosongkan untuk otomatis mengikuti format default global.</small>

                                <!-- Quick Tag Buttons -->
                                <div class="d-flex flex-wrap gap-1 mt-2">
                                    <button type="button" class="btn btn-xs btn-outline-secondary btn-sm font-monospace" onclick="insertTag('inputFormatEditClass', '{NO_3}'); updateEditClassPreview();">{NO_3}</button>
                                    <button type="button" class="btn btn-xs btn-outline-secondary btn-sm font-monospace" onclick="insertTag('inputFormatEditClass', '{NO_4}'); updateEditClassPreview();">{NO_4}</button>
                                    <button type="button" class="btn btn-xs btn-outline-secondary btn-sm font-monospace" onclick="insertTag('inputFormatEditClass', '{NO}'); updateEditClassPreview();">{NO}</button>
                                    <button type="button" class="btn btn-xs btn-outline-danger btn-sm font-monospace fw-bold" onclick="insertTag('inputFormatEditClass', '{ROMAWI}'); updateEditClassPreview();">{ROMAWI}</button>
                                    <button type="button" class="btn btn-xs btn-outline-primary btn-sm font-monospace" onclick="insertTag('inputFormatEditClass', '{BULAN}'); updateEditClassPreview();">{BULAN}</button>
                                    <button type="button" class="btn btn-xs btn-outline-success btn-sm font-monospace fw-bold" onclick="insertTag('inputFormatEditClass', '{TAHUN}'); updateEditClassPreview();">{TAHUN}</button>
                                    <button type="button" class="btn btn-xs btn-outline-dark btn-sm font-monospace" onclick="insertTag('inputFormatEditClass', '{KODE_KELAS}'); updateEditClassPreview();">{KODE_KELAS}</button>
                                </div>
                            </div>

                            <div class="col-md-4">
                                <label class="form-label fw-bold small text-dark">Nomor Urut Awal</label>
                                <input type="number" 
                                       name="nomor_awal_sertifikat" 
                                       id="inputSeqEditClass" 
                                       class="form-control" 
                                       value="<?= !empty($class['nomor_awal_sertifikat']) ? (int)$class['nomor_awal_sertifikat'] : 1 ?>" 
                                       min="1" 
                                       oninput="updateEditClassPreview()">
                                <small class="text-muted">Nomor urut peserta pertama yang lulus di kelas ini.</small>
                            </div>

                            <div class="col-12">
                                <div class="p-3 bg-light border border-danger-subtle rounded-3">
                                    <small class="text-muted fw-bold d-block mb-1">
                                        <i class="fa-solid fa-eye me-1 text-danger"></i> Pratinjau Nomor Sertifikat:
                                    </small>
                                    <div class="fs-5 fw-bold text-dark font-monospace" id="previewEditClass">
                                        <!-- Rendered by JS -->
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endif; ?>

                    <!-- Tombol Aksi -->
                    <div class="d-flex justify-content-between align-items-center pt-3 border-top">
                        <div>
                            <?php if (session()->get('user_role') === 'admin'): ?>
                                <a href="<?= base_url('dashboard/delete-class/' . $class['id']) ?>" class="btn btn-outline-danger" onclick="return confirm('Apakah Anda yakin ingin menghapus kelas ini? Seluruh data modul dan materi terkait akan ikut terhapus.')">
                                    <i class="fa-solid fa-trash me-1"></i> Hapus Kelas
                                </a>
                            <?php endif; ?>
                        </div>
                        <div class="d-flex gap-2">
                            <a href="<?= base_url('classroom/' . $class['id']) ?>" class="btn btn-outline-secondary px-4">Batal</a>
                            <button type="submit" class="btn btn-warning fw-bold px-5 py-2 text-dark shadow-sm">
                                <i class="fa-solid fa-save me-2"></i> Simpan Perubahan Kelas
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
const ROMAN_MONTHS = ['I', 'II', 'III', 'IV', 'V', 'VI', 'VII', 'VIII', 'IX', 'X', 'XI', 'XII'];
const NOW = new Date();
const CURRENT_YEAR = NOW.getFullYear();
const CURRENT_YY = String(CURRENT_YEAR).slice(-2);
const CURRENT_MONTH = String(NOW.getMonth() + 1).padStart(2, '0');
const CURRENT_MONTH_NUM = String(NOW.getMonth() + 1);
const CURRENT_ROMAN = ROMAN_MONTHS[NOW.getMonth()];
const CURRENT_DAY = String(NOW.getDate()).padStart(2, '0');

function updateEditClassPreview() {
    let tpl = document.getElementById('inputFormatEditClass').value;
    if (!tpl || !tpl.trim()) {
        tpl = "{NO_3}/PP.05.1-Pu/3301/{ROMAWI}/{TAHUN}";
    }
    const seq = parseInt(document.getElementById('inputSeqEditClass').value) || 1;
    const s2 = String(seq).padStart(2, '0');
    const s3 = String(seq).padStart(3, '0');
    const s4 = String(seq).padStart(4, '0');
    const s5 = String(seq).padStart(5, '0');
    const code = document.querySelector('input[name="kode_kelas"]')?.value || '<?= esc($class['kode_kelas']) ?>';

    const rendered = tpl
        .replaceAll('{NO_5}', s5).replaceAll('{NOMOR_5}', s5)
        .replaceAll('{NO_4}', s4).replaceAll('{NOMOR_4}', s4)
        .replaceAll('{NO_3}', s3).replaceAll('{NOMOR_3}', s3)
        .replaceAll('{NO_2}', s2).replaceAll('{NOMOR_2}', s2)
        .replaceAll('{NO}', seq).replaceAll('{NOMOR}', seq)
        .replaceAll('{ROMAWI}', CURRENT_ROMAN).replaceAll('{BULAN_ROMAWI}', CURRENT_ROMAN)
        .replaceAll('{BULAN}', CURRENT_MONTH).replaceAll('{MM}', CURRENT_MONTH)
        .replaceAll('{BULAN_ANGKA}', CURRENT_MONTH_NUM).replaceAll('{M}', CURRENT_MONTH_NUM)
        .replaceAll('{TAHUN}', CURRENT_YEAR).replaceAll('{YYYY}', CURRENT_YEAR)
        .replaceAll('{YY}', CURRENT_YY)
        .replaceAll('{TANGGAL}', CURRENT_DAY).replaceAll('{DD}', CURRENT_DAY)
        .replaceAll('{KODE_KELAS}', code);

    document.getElementById('previewEditClass').innerText = rendered;
}

function toggleEndDateUnlimited(switchElem) {
    const input = document.getElementById('inputTglSelesai');
    const noteUnlimited = document.getElementById('unlimitedEndDateNote');
    const noteSpecific = document.getElementById('specificEndDateNote');
    if (!input) return;
    if (switchElem.checked) {
        input.disabled = true;
        input.value = '';
        if (noteUnlimited) noteUnlimited.style.display = 'block';
        if (noteSpecific) noteSpecific.style.display = 'none';
    } else {
        input.disabled = false;
        if (noteUnlimited) noteUnlimited.style.display = 'none';
        if (noteSpecific) noteSpecific.style.display = 'block';
        input.focus();
    }
}

function insertTag(targetId, tag) {
    const input = document.getElementById(targetId);
    if (!input) return;
    const start = input.selectionStart || input.value.length;
    const end = input.selectionEnd || input.value.length;
    input.value = input.value.substring(0, start) + tag + input.value.substring(end);
    input.focus();
    input.selectionStart = start + tag.length;
    input.selectionEnd = start + tag.length;
}

function previewThumbEdit(input) {
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = function(e) {
            const previewBox = document.getElementById('thumbEditPreviewBox');
            const previewImg = document.getElementById('thumbEditPreviewImg');
            if (previewBox && previewImg) {
                previewImg.src = e.target.result;
                previewBox.style.display = 'block';
            }
        };
        reader.readAsDataURL(input.files[0]);
    }
}

function toggleTipeKelasEdit() {
    const tipeSelect = document.getElementById('tipeKelasEditSelect');
    const wrapper = document.getElementById('wrapperMinKehadiranEdit');
    const notice = document.getElementById('wrapperMinKehadiranEditNotice');
    const input = document.getElementById('inputMinKehadiranEdit');
    if (!tipeSelect) return;
    if (tipeSelect.value === 'scheduled_cohort') {
        if (wrapper) wrapper.style.display = 'block';
        if (notice) notice.style.display = 'none';
        if (input && (input.value === '0' || !input.value)) input.value = '80';
    } else {
        if (wrapper) wrapper.style.display = 'none';
        if (notice) notice.style.display = 'block';
        if (input) input.value = '0';
    }
}

document.addEventListener('DOMContentLoaded', function() {
    updateEditClassPreview();
    toggleTipeKelasEdit();
});
</script>
<?= $this->endSection() ?>
