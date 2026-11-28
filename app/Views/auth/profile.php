<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8 col-xl-7">
            <!-- Breadcrumb Navigation -->
            <nav aria-label="breadcrumb" class="mb-3">
                <ol class="breadcrumb small">
                    <li class="breadcrumb-item"><a href="<?= base_url('dashboard') ?>" class="text-decoration-none">Dashboard</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Pengaturan Profil</li>
                </ol>
            </nav>

            <div class="card border-0 shadow-sm rounded-4 overflow-hidden mb-4">
                <!-- Header Profil -->
                <div class="card-header bg-white border-bottom p-4">
                    <div class="d-flex flex-column flex-sm-row align-items-center gap-3">
                        <div class="position-relative">
                            <?php if (!empty($user['foto_profil']) && file_exists(FCPATH . $user['foto_profil'])): ?>
                                <img src="<?= base_url(esc($user['foto_profil'])) ?>" 
                                     alt="<?= esc($user['nama_lengkap']) ?>" 
                                     id="avatarPreview"
                                     class="rounded-circle object-fit-cover shadow-sm border border-3 border-danger border-opacity-25" 
                                     style="width: 80px; height: 80px;">
                            <?php else: ?>
                                <div id="avatarFallback" class="rounded-circle bg-danger bg-opacity-10 text-danger d-flex align-items-center justify-content-center fw-bold fs-2 shadow-sm" style="width: 80px; height: 80px;">
                                    <i class="fa-solid fa-user"></i>
                                </div>
                                <img id="avatarPreview" src="" alt="Pratinjau" class="rounded-circle object-fit-cover shadow-sm border border-3 border-danger border-opacity-25 d-none" style="width: 80px; height: 80px;">
                            <?php endif; ?>
                        </div>
                        <div class="text-center text-sm-start flex-grow-1">
                            <div class="d-flex flex-wrap align-items-center justify-content-center justify-content-sm-start gap-2 mb-1">
                                <h4 class="fw-bold mb-0 text-dark"><?= esc($user['nama_lengkap']) ?></h4>
                                <span class="badge bg-danger text-uppercase" style="font-size: 0.7rem;"><?= esc($user['role']) ?></span>
                            </div>
                            <p class="text-muted small mb-0">
                                <i class="fa-solid fa-envelope me-1 text-secondary"></i> <?= esc($user['email']) ?>
                                <?php if (!empty($user['instansi'])): ?>
                                    &bull; <i class="fa-solid fa-building-columns me-1 text-secondary"></i> <?= esc($user['instansi']) ?>
                                <?php endif; ?>
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Form Edit Profil -->
                <div class="card-body p-4">
                    <?php if (session()->getFlashdata('errors')): ?>
                        <div class="alert alert-danger py-2 small mb-4 rounded-3 border-0 shadow-sm">
                            <div class="fw-bold mb-1"><i class="fa-solid fa-triangle-exclamation me-1"></i> Terdapat kesalahan pada pengisian form:</div>
                            <ul class="mb-0 ps-3">
                                <?php foreach (session()->getFlashdata('errors') as $err): ?>
                                    <li><?= esc($err) ?></li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    <?php endif; ?>

                    <?php if (session()->getFlashdata('success')): ?>
                        <div class="alert alert-success py-2 px-3 small mb-4 rounded-3 border-0 shadow-sm d-flex align-items-center gap-2">
                            <i class="fa-solid fa-circle-check fs-5"></i>
                            <div><?= session()->getFlashdata('success') ?></div>
                        </div>
                    <?php endif; ?>

                    <form action="<?= base_url('auth/profile') ?>" method="post" enctype="multipart/form-data">
                        <?= csrf_field() ?>

                        <!-- Bagian Identitas Utama -->
                        <h6 class="fw-bold text-dark border-bottom pb-2 mb-3">
                            <i class="fa-solid fa-id-card text-danger me-2"></i> Identitas &amp; Sertifikat
                        </h6>

                        <!-- Nama Lengkap -->
                        <div class="mb-3">
                            <label for="nama_lengkap" class="form-label small fw-bold">Nama Lengkap (Tercantum pada Sertifikat) <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text bg-light text-muted"><i class="fa-solid fa-user"></i></span>
                                <input type="text" name="nama_lengkap" id="nama_lengkap" class="form-control" 
                                       placeholder="Contoh: Masari Kendro, S.Kom" 
                                       value="<?= old('nama_lengkap', $user['nama_lengkap']) ?>" required>
                            </div>
                            <div class="form-text small text-muted">
                                <i class="fa-solid fa-circle-info text-primary me-1"></i>
                                Nama ini digunakan secara resmi pada <strong>sertifikat kelulusan digital</strong>. Pastikan ejaan nama dan penulisan gelar (jika ada) sudah tepat.
                            </div>
                        </div>

                        <!-- Alamat Email (Permanen / Tidak Dapat Diubah) -->
                        <div class="mb-3">
                            <label for="email_display" class="form-label small fw-bold d-flex justify-content-between align-items-center">
                                <span>Alamat Email</span>
                                <span class="badge bg-secondary bg-opacity-10 text-secondary border fw-medium" style="font-size: 0.7rem;">
                                    <i class="fa-solid fa-lock me-1"></i> Tidak Dapat Diubah
                                </span>
                            </label>
                            <div class="input-group">
                                <span class="input-group-text bg-light text-muted"><i class="fa-solid fa-envelope"></i></span>
                                <input type="email" id="email_display" class="form-control bg-light text-secondary" 
                                       value="<?= esc($user['email']) ?>" readonly disabled>
                            </div>
                            <div class="form-text small text-muted">
                                Alamat email bersifat permanen sebagai identitas login utama akun Anda dan tidak dapat diganti.
                            </div>
                        </div>

                        <!-- Kategori Peserta (Khusus Peserta) -->
                        <?php if ($user['role'] === 'peserta'): ?>
                            <div class="mb-3">
                                <label class="form-label small fw-bold">Kategori Peserta <span class="text-danger">*</span></label>
                                <div class="row g-2">
                                    <div class="col-6 col-md-3">
                                        <input type="radio" class="btn-check" name="kategori_peserta" id="kat_siswa" value="siswa" 
                                               <?= old('kategori_peserta', $user['kategori_peserta']) === 'siswa' ? 'checked' : '' ?>>
                                        <label class="btn btn-outline-danger w-100 text-center py-2 shadow-sm rounded-3 h-100 d-flex flex-column justify-content-center align-items-center" for="kat_siswa">
                                            <i class="fa-solid fa-school d-block mb-1 fs-5"></i>
                                            <small class="fw-semibold" style="font-size: 0.8rem;">Siswa Sekolah</small>
                                        </label>
                                    </div>
                                    <div class="col-6 col-md-3">
                                        <input type="radio" class="btn-check" name="kategori_peserta" id="kat_magang" value="mahasiswa_magang" 
                                               <?= old('kategori_peserta', $user['kategori_peserta']) === 'mahasiswa_magang' ? 'checked' : '' ?>>
                                        <label class="btn btn-outline-danger w-100 text-center py-2 shadow-sm rounded-3 h-100 d-flex flex-column justify-content-center align-items-center" for="kat_magang">
                                            <i class="fa-solid fa-user-graduate d-block mb-1 fs-5"></i>
                                            <small class="fw-semibold" style="font-size: 0.8rem;">Mahasiswa</small>
                                        </label>
                                    </div>
                                    <div class="col-6 col-md-3">
                                        <input type="radio" class="btn-check" name="kategori_peserta" id="kat_parpol" value="partai_politik" 
                                               <?= old('kategori_peserta', $user['kategori_peserta']) === 'partai_politik' ? 'checked' : '' ?>>
                                        <label class="btn btn-outline-danger w-100 text-center py-2 shadow-sm rounded-3 h-100 d-flex flex-column justify-content-center align-items-center" for="kat_parpol">
                                            <i class="fa-solid fa-landmark-flag d-block mb-1 fs-5"></i>
                                            <small class="fw-semibold" style="font-size: 0.8rem;">Partai Politik</small>
                                        </label>
                                    </div>
                                    <div class="col-6 col-md-3">
                                        <input type="radio" class="btn-check" name="kategori_peserta" id="kat_umum" value="umum" 
                                               <?= old('kategori_peserta', $user['kategori_peserta']) === 'umum' ? 'checked' : '' ?>>
                                        <label class="btn btn-outline-danger w-100 text-center py-2 shadow-sm rounded-3 h-100 d-flex flex-column justify-content-center align-items-center" for="kat_umum">
                                            <i class="fa-solid fa-users d-block mb-1 fs-5"></i>
                                            <small class="fw-semibold" style="font-size: 0.8rem;">Masyarakat</small>
                                        </label>
                                    </div>
                                </div>
                            </div>
                        <?php endif; ?>

                        <!-- Instansi & Nomor Identitas -->
                        <div class="row g-3 mb-3">
                            <div class="col-md-6">
                                <label for="instansi" id="label_instansi" class="form-label small fw-bold">
                                    <?= ($user['role'] === 'peserta') ? 'Nama Sekolah / Kampus / Lembaga' : 'Asal Lembaga / Instansi' ?>
                                </label>
                                <div id="instansi_input_container" class="input-group">
                                    <span class="input-group-text bg-light text-muted"><i class="fa-solid fa-building-columns"></i></span>
                                    <input type="text" name="instansi" id="instansi" class="form-control" 
                                           placeholder="Contoh: SMA Negeri 1 Cilacap / Universitas" 
                                           value="<?= old('instansi', $user['instansi']) ?>">
                                </div>

                                <!-- Container Khusus Dropdown Partai Politik di Edit Profil -->
                                <div id="parpol_select_container" class="d-none">
                                    <select name="nama_parpol_select" id="nama_parpol_select" class="form-select">
                                        <option value="">-- Pilih Partai Politik --</option>
                                        <?php
                                            $currentParpol = old('instansi', $user['instansi'] ?? '');
                                            $parpolList = [
                                                'PKB (Partai Kebangkitan Bangsa)',
                                                'Partai Gerindra',
                                                'PDI Perjuangan',
                                                'Partai Golkar',
                                                'Partai NasDem',
                                                'Partai Buruh',
                                                'Partai Gelora Indonesia',
                                                'PKS (Partai Keadilan Sejahtera)',
                                                'PKN (Partai Kebangkitan Nusantara)',
                                                'Partai Hanura',
                                                'Partai Garuda',
                                                'PAN (Partai Amanat Nasional)',
                                                'PBB (Partai Bulan Bintang)',
                                                'Partai Demokrat',
                                                'PSI (Partai Solidaritas Indonesia)',
                                                'Partai Perindo',
                                                'PPP (Partai Persatuan Pembangunan)',
                                                'Partai Ummat',
                                                'Partai Aceh',
                                                'Partai PAS Aceh',
                                                'Partai Gabthat',
                                                'PDA (Partai Darul Aceh)',
                                                'PNA (Partai Nanggroe Aceh)',
                                                'Partai SIRA',
                                            ];
                                            $isKnownParpol = in_array($currentParpol, $parpolList);
                                        ?>
                                        <?php foreach ($parpolList as $pItem): ?>
                                            <option value="<?= esc($pItem) ?>" <?= ($currentParpol === $pItem) ? 'selected' : '' ?>><?= esc($pItem) ?></option>
                                        <?php endforeach; ?>
                                        <option value="Lainnya" <?= (!$isKnownParpol && !empty($currentParpol)) ? 'selected' : '' ?>>-- Partai Politik Lainnya (Tulis Manual) --</option>
                                    </select>
                                    
                                    <div id="parpol_manual_container" class="mt-2 <?= (!$isKnownParpol && !empty($currentParpol)) ? '' : 'd-none' ?>">
                                        <input type="text" name="nama_parpol_manual" id="nama_parpol_manual" class="form-control" placeholder="Tuliskan nama partai politik..." value="<?= (!$isKnownParpol) ? esc($currentParpol) : '' ?>">
                                        <small class="text-muted" style="font-size: 0.78rem;">Tuliskan nama lengkap partai jika tidak tercantum di atas.</small>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <label for="identitas_nomor" id="label_identitas_nomor" class="form-label small fw-bold">
                                    <?= ($user['role'] === 'peserta') ? 'Nomor Induk Siswa/Mhs (NISN/NIM/NIK)' : 'Nomor Identitas (NIP / NIK)' ?>
                                </label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light text-muted"><i class="fa-solid fa-id-badge"></i></span>
                                    <input type="text" name="identitas_nomor" id="identitas_nomor" class="form-control" 
                                           placeholder="Contoh: 0051234567" 
                                           value="<?= old('identitas_nomor', $user['identitas_nomor']) ?>">
                                </div>
                            </div>
                        </div>

                        <!-- No Telepon / WhatsApp -->
                        <div class="mb-3">
                            <label for="no_telepon" class="form-label small fw-bold">Nomor WhatsApp / Kontak</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light text-muted"><i class="fa-brands fa-whatsapp text-success"></i></span>
                                <input type="text" name="no_telepon" id="no_telepon" class="form-control" 
                                       placeholder="Contoh: 081234567890" 
                                       value="<?= old('no_telepon', $user['no_telepon']) ?>">
                            </div>
                        </div>

                        <!-- Foto Profil & Bio -->
                        <h6 class="fw-bold text-dark border-bottom pb-2 mt-4 mb-3">
                            <i class="fa-solid fa-camera text-danger me-2"></i> Foto Profil &amp; Bio
                        </h6>

                        <!-- Unggah Foto Profil -->
                        <div class="mb-3">
                            <label for="foto_profil" class="form-label small fw-bold">Unggah Foto Profil Baru</label>
                            <input type="file" name="foto_profil" id="foto_profil" class="form-control" accept="image/png, image/jpeg, image/jpg, image/webp">
                            <div class="form-text small text-muted">Format gambar JPG, PNG, atau WEBP (Maksimal 2 MB).</div>
                        </div>

                        <!-- Bio / Keterangan Singkat -->
                        <div class="mb-4">
                            <label for="bio" class="form-label small fw-bold">Bio Singkat</label>
                            <textarea name="bio" id="bio" rows="3" class="form-control" 
                                      placeholder="Tuliskan ringkasan singkat profil atau minat Anda..."><?= old('bio', $user['bio']) ?></textarea>
                        </div>

                        <!-- Tombol Aksi -->
                        <div class="d-flex flex-column flex-sm-row justify-content-between align-items-center gap-3 pt-3 border-top">
                            <div class="d-flex gap-2 w-100 w-sm-auto">
                                <a href="<?= base_url('auth/change-password') ?>" class="btn btn-outline-secondary btn-sm fw-semibold">
                                    <i class="fa-solid fa-key me-1"></i> Ganti Kata Sandi
                                </a>
                                <a href="<?= base_url('dashboard') ?>" class="btn btn-light btn-sm text-secondary">
                                    <i class="fa-solid fa-arrow-left me-1"></i> Dashboard
                                </a>
                            </div>

                            <button type="submit" class="btn btn-danger fw-semibold px-4 py-2 shadow-sm w-100 w-sm-auto">
                                <i class="fa-solid fa-floppy-disk me-1"></i> Simpan Perubahan Profil
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const fileInput = document.getElementById('foto_profil');
    const avatarPreview = document.getElementById('avatarPreview');
    const avatarFallback = document.getElementById('avatarFallback');

    if (fileInput && avatarPreview) {
        fileInput.addEventListener('change', function () {
            const file = this.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function (e) {
                    avatarPreview.src = e.target.result;
                    avatarPreview.classList.remove('d-none');
                    if (avatarFallback) {
                        avatarFallback.classList.add('d-none');
                    }
                };
                reader.readAsDataURL(file);
            }
        });
    }

    function updateProfileCategoryFields() {
        const checkedRadio = document.querySelector('input[name="kategori_peserta"]:checked');
        if (!checkedRadio) return;
        const selected = checkedRadio.value;

        const labelInstansi = document.getElementById('label_instansi');
        const inputContainer = document.getElementById('instansi_input_container');
        const inputInstansi = document.getElementById('instansi');
        const parpolContainer = document.getElementById('parpol_select_container');
        const selectParpol = document.getElementById('nama_parpol_select');
        const manualParpolContainer = document.getElementById('parpol_manual_container');
        const labelIdentitas = document.getElementById('label_identitas_nomor');
        const inputIdentitas = document.getElementById('identitas_nomor');

        if (!labelInstansi || !inputInstansi || !labelIdentitas || !inputIdentitas) return;

        if (selected === 'partai_politik') {
            labelInstansi.innerHTML = '<i class="fa-solid fa-landmark-flag me-1 text-danger"></i> Nama Partai Politik <span class="text-danger">*</span>';
            if (inputContainer) inputContainer.classList.add('d-none');
            if (parpolContainer) parpolContainer.classList.remove('d-none');

            labelIdentitas.innerHTML = '<i class="fa-solid fa-id-card me-1 text-danger"></i> Nomor KTA (Kartu Tanda Anggota) <span class="text-danger">*</span>';
            inputIdentitas.placeholder = 'Contoh: 330101-12345678 / No. KTA';

            updateProfileParpolManual();
        } else {
            if (parpolContainer) parpolContainer.classList.add('d-none');
            if (manualParpolContainer) manualParpolContainer.classList.add('d-none');
            if (inputContainer) inputContainer.classList.remove('d-none');

            if (selected === 'siswa') {
                labelInstansi.innerHTML = '<i class="fa-solid fa-school me-1 text-danger"></i> Nama Sekolah';
                inputInstansi.placeholder = 'Contoh: SMA Negeri 1 Cilacap';
                labelIdentitas.innerHTML = '<i class="fa-solid fa-id-card me-1 text-danger"></i> Nomor Induk Siswa (NISN)';
                inputIdentitas.placeholder = 'Contoh: 0051234567';
            } else if (selected === 'mahasiswa_magang') {
                labelInstansi.innerHTML = '<i class="fa-solid fa-building-columns me-1 text-primary"></i> Nama Kampus';
                inputInstansi.placeholder = 'Contoh: Universitas Cilacap';
                labelIdentitas.innerHTML = '<i class="fa-solid fa-id-card me-1 text-primary"></i> Nomor Induk Mahasiswa (NIM)';
                inputIdentitas.placeholder = 'Contoh: H1D021001';
            } else if (selected === 'umum') {
                labelInstansi.innerHTML = '<i class="fa-solid fa-briefcase me-1 text-success"></i> Pekerjaan';
                inputInstansi.placeholder = 'Contoh: Wiraswasta / Karyawan Swasta / PNS';
                labelIdentitas.innerHTML = '<i class="fa-solid fa-id-card me-1 text-success"></i> Nomor Induk Kependudukan (NIK)';
                inputIdentitas.placeholder = 'Contoh: 3301xxxxxxxxxxxx (16 digit)';
            }
        }
    }

    function updateProfileParpolManual() {
        const selectParpol = document.getElementById('nama_parpol_select');
        const manualParpolContainer = document.getElementById('parpol_manual_container');
        if (!selectParpol || !manualParpolContainer) return;

        if (selectParpol.value === 'Lainnya') {
            manualParpolContainer.classList.remove('d-none');
        } else {
            manualParpolContainer.classList.add('d-none');
        }
    }

    const selectParpolElem = document.getElementById('nama_parpol_select');
    if (selectParpolElem) {
        selectParpolElem.addEventListener('change', updateProfileParpolManual);
    }

    document.querySelectorAll('input[name="kategori_peserta"]').forEach(function(radio) {
        radio.addEventListener('change', updateProfileCategoryFields);
    });

    const profForm = document.querySelector('form');
    if (profForm) {
        profForm.addEventListener('submit', function() {
            const checkedRadio = document.querySelector('input[name="kategori_peserta"]:checked');
            if (checkedRadio && checkedRadio.value === 'partai_politik') {
                const selectParpol = document.getElementById('nama_parpol_select');
                const manualParpolInput = document.getElementById('nama_parpol_manual');
                const inputInstansi = document.getElementById('instansi');
                if (selectParpol && inputInstansi) {
                    if (selectParpol.value === 'Lainnya' && manualParpolInput && manualParpolInput.value.trim() !== '') {
                        inputInstansi.value = manualParpolInput.value.trim();
                    } else if (selectParpol.value !== '' && selectParpol.value !== 'Lainnya') {
                        inputInstansi.value = selectParpol.value;
                    }
                }
            }
        });
    }

    updateProfileCategoryFields();
});
</script>
<?= $this->endSection() ?>