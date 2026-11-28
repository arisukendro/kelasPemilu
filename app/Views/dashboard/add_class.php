<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="bg-white border-bottom py-4">
    <div class="container">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb small mb-2">
                <li class="breadcrumb-item"><a href="<?= base_url('dashboard') ?>" class="text-decoration-none">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="<?= base_url('classes') ?>" class="text-decoration-none">Katalog Kelas</a></li>
                <li class="breadcrumb-item active" aria-current="page">Tambah Kelas Baru</li>
            </ol>
        </nav>
        <h3 class="fw-bold text-dark mb-1">
            <i class="fa-solid fa-folder-plus text-danger me-2"></i> Tambah Program Kelas Baru
        </h3>
        <p class="text-muted small mb-0">Buat program kelas kepemiluan baru lengkap dengan jadwal berlaku, multi-narasumber, dan syarat kelulusan.</p>
    </div>
</div>

<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-lg-10">
            <div class="card p-4 p-md-5 border-0 shadow-sm rounded-4">
                <form action="<?= base_url('dashboard/add-class') ?>" method="post" enctype="multipart/form-data">
                    <?= csrf_field() ?>

                    <!-- Bagian 1: Identitas Kelas -->
                    <h5 class="fw-bold text-primary mb-3 pb-2 border-bottom">
                        <i class="fa-solid fa-circle-info me-2"></i> 1. Identitas & Informasi Utama Kelas
                    </h5>

                    <div class="row g-3 mb-4">
                        <div class="col-md-8">
                            <label class="form-label fw-bold small text-dark">Judul Program Kelas <span class="text-danger">*</span></label>
                            <input type="text" name="judul" class="form-control" placeholder="Contoh: Tata Kelola Pemilu & Partisipasi Pemilih Pemula" required>
                            <small class="text-muted">Nama program pembelajaran yang jelas dan menarik bagi peserta.</small>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-bold small text-dark">Kode Kelas (Opsional)</label>
                            <input type="text" name="kode_kelas" class="form-control text-uppercase" placeholder="Contoh: KP-2026-02">
                            <small class="text-muted">Biarkan kosong untuk kode otomatis.</small>
                        </div>

                        <div class="col-12">
                            <label class="form-label fw-bold small text-dark">Deskripsi & Tujuan Pembelajaran</label>
                            <textarea name="deskripsi" class="form-control" rows="4" placeholder="Jelaskan gambaran umum materi, kompetensi yang akan dicapai, dan target peserta kelas ini..."></textarea>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-bold small text-dark">Tipe Pembelajaran</label>
                            <select name="tipe_kelas" id="tipeKelasSelect" class="form-select" onchange="toggleTipeKelas()">
                                <option value="self_paced">Belajar Mandiri (Bebas Waktu)</option>
                                <option value="scheduled_cohort">Kelas Terjadwal (Sesi Terjadwal)</option>
                            </select>
                            <small class="text-muted">Belajar mandiri dapat diakses kapan saja oleh peserta.</small>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-bold small text-dark">Tingkat Kesulitan / Jenjang</label>
                            <select name="level" class="form-select">
                                <option value="pemula">Tingkat Pemula (Siswa SMA/SMK &amp; Pemilih Pemula)</option>
                                <option value="menengah">Tingkat Menengah (Mahasiswa, Magang &amp; Kader)</option>
                                <option value="lanjutan">Tingkat Lanjutan (Akademisi, Riset &amp; Praktisi)</option>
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
                                        <option value="<?= $ac['id'] ?>">[<?= esc($ac['kode_kelas']) ?>] <?= esc($ac['judul']) ?> (<?= ucfirst($ac['level']) ?>)</option>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </select>
                            <small class="text-muted">Peserta wajib dinyatakan LULUS pada kelas prasyarat ini terlebih dahulu sebelum dapat mendaftar/mengikuti kelas ini.</small>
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
                            <input type="date" name="tgl_mulai" class="form-control" value="<?= date('Y-m-d') ?>">
                            <small class="text-muted">Tanggal awal kelas dibuka dan peserta dapat mulai mendaftar.</small>
                        </div>
                        <div class="col-md-6">
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <label class="form-label fw-bold small text-dark mb-0">
                                    <i class="fa-solid fa-calendar-xmark text-danger me-1"></i> Tanggal Selesai (Batas Akhir)
                                </label>
                                <div class="form-check form-switch mb-0">
                                    <input class="form-check-input" type="checkbox" role="switch" name="tgl_selesai_unlimited" id="tgl_selesai_unlimited" value="1" checked onchange="toggleEndDateUnlimited(this)">
                                    <label class="form-check-label small fw-bold text-success" for="tgl_selesai_unlimited">
                                        <i class="fa-solid fa-infinity me-1"></i> Berlaku Selamanya
                                    </label>
                                </div>
                            </div>
                            <input type="date" name="tgl_selesai" id="inputTglSelesai" class="form-control" value="" disabled>
                            <div id="unlimitedEndDateNote" class="text-success small fw-semibold mt-1">
                                <i class="fa-solid fa-circle-check me-1"></i> Kelas akan terus dibuka dan berlaku selamanya tanpa batas waktu penutupan.
                            </div>
                            <small class="text-muted d-block" id="specificEndDateNote" style="display: none;">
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
                                <input type="number" name="min_passing_grade" class="form-control" value="70" min="0" max="100" required>
                                <span class="input-group-text">/ 100</span>
                            </div>
                            <small class="text-muted">Nilai minimal ujian post-test untuk dinyatakan lulus.</small>
                        </div>

                        <div class="col-md-4" id="wrapperMinKehadiran" style="display: none;">
                            <label class="form-label fw-bold small text-dark">Min. Kehadiran Presensi</label>
                            <div class="input-group">
                                <input type="number" name="min_kehadiran_persen" id="inputMinKehadiran" class="form-control" value="0" min="0" max="100">
                                <span class="input-group-text">%</span>
                            </div>
                            <small class="text-muted">Persentase sesi presensi yang wajib dipenuhi (khusus kelas terjadwal).</small>
                        </div>

                        <div class="col-md-4" id="wrapperMinKehadiranNotice">
                            <label class="form-label fw-bold small text-dark">Presensi Kehadiran</label>
                            <div class="alert alert-light border py-2 px-3 small text-muted mb-0">
                                <i class="fa-solid fa-clock-rotate-left text-success me-1"></i> <strong>100% Fleksibel</strong>. Kelas mandiri tidak membutuhkan presensi sesi.
                            </div>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label fw-bold small text-dark">Gambar Sampul Kelas (Banner)</label>
                            <input type="file" name="thumbnail" id="thumbnailInput" class="form-control" accept="image/*" onchange="previewThumb(this)">
                            <small class="text-muted">Format JPG/PNG/WebP, maks 3MB.</small>
                            <div id="thumbPreviewBox" class="mt-2 text-center border rounded p-1 bg-light" style="display: none;">
                                <img id="thumbPreviewImg" src="" alt="Pratinjau Sampul" style="max-height: 90px; max-width: 100%; object-fit: cover;" class="rounded">
                            </div>
                        </div>

                        <div class="col-12">
                            <div class="p-3 bg-light border rounded-3 mb-2">
                                <label class="form-label fw-bold small text-dark d-flex align-items-center gap-2 mb-1">
                                    <i class="fa-solid fa-list-check text-danger"></i> Syarat Pre-Test Sebelum Membuka Materi
                                </label>
                                <div class="form-check form-switch mt-2">
                                    <input type="hidden" name="wajib_pretest" value="0">
                                    <input class="form-check-input" type="checkbox" role="switch" name="wajib_pretest" id="wajib_pretest" value="1" checked>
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
                                <input class="form-check-input" type="checkbox" name="is_published" value="1" id="publishSwitch" checked>
                                <label class="form-check-label fw-bold small text-dark" for="publishSwitch">
                                    Publikasikan Sekarang ke Katalog Kelas (Terlihat oleh Peserta)
                                </label>
                            </div>
                            <small class="text-muted d-block mt-1">
                                <i class="fa-solid fa-circle-info text-primary me-1"></i>
                                Jika opsi ini <strong>dinonaktifkan (Draft)</strong>: Kelas tidak akan ditampilkan di katalog publik peserta. Anda, admin, dan tim pengampu tetap dapat melihat dan mengedit kelas serta menyusun modul &amp; materi di <strong>Dashboard</strong> atau <strong>Ruang Kelas</strong> sampai siap dirilis.
                            </small>
                        </div>
                    </div>

                    <!-- Bagian 4: Tim Narasumber & Pengampu -->
                    <h5 class="fw-bold text-primary mb-3 pb-2 border-bottom">
                        <i class="fa-solid fa-users-rectangle me-2"></i> 4. Tim Narasumber / Pengajar Kolaboratif
                    </h5>

                    <p class="text-muted small mb-3">Pilih satu atau beberapa narasumber yang akan mengampu materi pada kelas ini:</p>

                    <?php if (!empty($instructorsList)): ?>
                        <div class="row g-3 mb-4">
                            <?php foreach ($instructorsList as $inst): ?>
                                <div class="col-md-6">
                                    <div class="p-3 border rounded-3 bg-light h-100">
                                        <div class="form-check d-flex align-items-center gap-2 mb-2">
                                            <input class="form-check-input fs-5 mt-0" type="checkbox" name="instructors[]" value="<?= $inst['id'] ?>" id="inst_<?= $inst['id'] ?>">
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
                                            <input type="text" name="instructor_roles[<?= $inst['id'] ?>]" class="form-control form-control-sm" placeholder="Peran (misal: Narasumber Utama / Pakar Pemilu)" value="Narasumber Pengampu">
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php else: ?>
                        <div class="alert alert-warning small mb-4">
                            <i class="fa-solid fa-triangle-exclamation me-1"></i> Belum ada akun narasumber/pemateri yang terdaftar. Anda dapat menambahkannya nanti.
                        </div>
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
                                       id="inputFormatAddClass" 
                                       class="form-control font-monospace fw-bold text-danger" 
                                       placeholder="Contoh: {NO_3}/PP.05.1-Pu/3301/{ROMAWI}/{TAHUN}" 
                                       oninput="updateAddClassPreview()">
                                <small class="text-muted d-block mt-1">Kosongkan untuk otomatis mengikuti format default global.</small>

                                <!-- Quick Tag Buttons -->
                                <div class="d-flex flex-wrap gap-1 mt-2">
                                    <button type="button" class="btn btn-xs btn-outline-secondary btn-sm font-monospace" onclick="insertTag('inputFormatAddClass', '{NO_3}'); updateAddClassPreview();">{NO_3}</button>
                                    <button type="button" class="btn btn-xs btn-outline-secondary btn-sm font-monospace" onclick="insertTag('inputFormatAddClass', '{NO_4}'); updateAddClassPreview();">{NO_4}</button>
                                    <button type="button" class="btn btn-xs btn-outline-secondary btn-sm font-monospace" onclick="insertTag('inputFormatAddClass', '{NO}'); updateAddClassPreview();">{NO}</button>
                                    <button type="button" class="btn btn-xs btn-outline-danger btn-sm font-monospace fw-bold" onclick="insertTag('inputFormatAddClass', '{ROMAWI}'); updateAddClassPreview();">{ROMAWI}</button>
                                    <button type="button" class="btn btn-xs btn-outline-primary btn-sm font-monospace" onclick="insertTag('inputFormatAddClass', '{BULAN}'); updateAddClassPreview();">{BULAN}</button>
                                    <button type="button" class="btn btn-xs btn-outline-success btn-sm font-monospace fw-bold" onclick="insertTag('inputFormatAddClass', '{TAHUN}'); updateAddClassPreview();">{TAHUN}</button>
                                    <button type="button" class="btn btn-xs btn-outline-dark btn-sm font-monospace" onclick="insertTag('inputFormatAddClass', '{KODE_KELAS}'); updateAddClassPreview();">{KODE_KELAS}</button>
                                </div>
                            </div>

                            <div class="col-md-4">
                                <label class="form-label fw-bold small text-dark">Nomor Urut Awal</label>
                                <input type="number" 
                                       name="nomor_awal_sertifikat" 
                                       id="inputSeqAddClass" 
                                       class="form-control" 
                                       value="1" 
                                       min="1" 
                                       oninput="updateAddClassPreview()">
                                <small class="text-muted">Nomor urut peserta pertama yang lulus di kelas ini.</small>
                            </div>

                            <div class="col-12">
                                <div class="p-3 bg-light border border-danger-subtle rounded-3">
                                    <small class="text-muted fw-bold d-block mb-1">
                                        <i class="fa-solid fa-eye me-1 text-danger"></i> Pratinjau Nomor Sertifikat Pertama:
                                    </small>
                                    <div class="fs-5 fw-bold text-dark font-monospace" id="previewAddClass">
                                        001/PP.05.1-Pu/3301/<?= ['I','II','III','IV','V','VI','VII','VIII','IX','X','XI','XII'][(int)date('n')-1] ?>/<?= date('Y') ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endif; ?>

                    <!-- Tombol Aksi -->
                    <div class="d-flex justify-content-between align-items-center pt-3 border-top">
                        <a href="<?= base_url('dashboard') ?>" class="btn btn-outline-secondary px-4">
                            <i class="fa-solid fa-arrow-left me-1"></i> Batal
                        </a>
                        <button type="submit" class="btn btn-primary fw-bold px-5 py-2 shadow-sm">
                            <i class="fa-solid fa-save me-2"></i> Simpan &amp; Buat Kelas Baru
                        </button>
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

function updateAddClassPreview() {
    let tpl = document.getElementById('inputFormatAddClass').value;
    if (!tpl || !tpl.trim()) {
        tpl = "{NO_3}/PP.05.1-Pu/3301/{ROMAWI}/{TAHUN}";
    }
    const seq = parseInt(document.getElementById('inputSeqAddClass').value) || 1;
    const s2 = String(seq).padStart(2, '0');
    const s3 = String(seq).padStart(3, '0');
    const s4 = String(seq).padStart(4, '0');
    const s5 = String(seq).padStart(5, '0');
    const code = document.querySelector('input[name="kode_kelas"]')?.value || 'KP';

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

    document.getElementById('previewAddClass').innerText = rendered;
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

function previewThumb(input) {
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = function(e) {
            const previewBox = document.getElementById('thumbPreviewBox');
            const previewImg = document.getElementById('thumbPreviewImg');
            if (previewBox && previewImg) {
                previewImg.src = e.target.result;
                previewBox.style.display = 'block';
            }
        };
        reader.readAsDataURL(input.files[0]);
    }
}

function toggleTipeKelas() {
    const tipeSelect = document.getElementById('tipeKelasSelect');
    const wrapper = document.getElementById('wrapperMinKehadiran');
    const notice = document.getElementById('wrapperMinKehadiranNotice');
    const input = document.getElementById('inputMinKehadiran');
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
    updateAddClassPreview();
    toggleTipeKelas();
});
</script>
<?= $this->endSection() ?>
