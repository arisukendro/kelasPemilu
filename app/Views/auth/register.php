<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8 col-lg-6">
            <div class="card p-4 p-md-5 shadow-sm border-0">
                <div class="text-center mb-4">
                    <div class="d-inline-flex p-3 bg-danger bg-opacity-10 text-danger rounded-circle mb-2">
                        <i class="fa-solid fa-user-plus fs-3"></i>
                    </div>
                    <h3 class="fw-bold">Pendaftaran Peserta</h3>
                    <p class="text-muted small">Gabung ke platform Kelas Pemilu secara gratis</p>
                </div>

                <?php if (session()->getFlashdata('errors')): ?>
                    <div class="alert alert-danger py-2 small">
                        <ul class="mb-0 ps-3">
                            <?php foreach (session()->getFlashdata('errors') as $err): ?>
                                <li><?= esc($err) ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>

                <form action="<?= base_url('auth/register') ?>" method="post">
                    <?= csrf_field() ?>
                    <div class="mb-3">
                        <label for="nama_lengkap" class="form-label fw-semibold">Nama Lengkap (Tercantum di Sertifikat) *</label>
                        <input type="text" name="nama_lengkap" id="nama_lengkap" class="form-control" placeholder="Contoh: Masari Kendro" value="<?= old('nama_lengkap') ?>" required>
                    </div>

                    <div class="mb-3">
                        <label for="email" class="form-label fw-semibold">Alamat Email *</label>
                        <input type="email" name="email" id="email" class="form-control" placeholder="nama@email.com" value="<?= old('email') ?>" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Kategori Peserta *</label>
                        <div class="row g-2">
                            <div class="col-6 col-md-3">
                                <input type="radio" class="btn-check" name="kategori_peserta" id="kat_siswa" value="siswa" <?= old('kategori_peserta', 'siswa') === 'siswa' ? 'checked' : '' ?>>
                                <label class="btn btn-outline-danger w-100 text-center py-2 shadow-sm rounded-3 h-100 d-flex flex-column justify-content-center align-items-center" for="kat_siswa">
                                    <i class="fa-solid fa-school d-block mb-1 fs-5"></i>
                                    <small class="fw-semibold" style="font-size: 0.8rem;">Siswa Sekolah</small>
                                </label>
                            </div>
                            <div class="col-6 col-md-3">
                                <input type="radio" class="btn-check" name="kategori_peserta" id="kat_magang" value="mahasiswa_magang" <?= old('kategori_peserta') === 'mahasiswa_magang' ? 'checked' : '' ?>>
                                <label class="btn btn-outline-danger w-100 text-center py-2 shadow-sm rounded-3 h-100 d-flex flex-column justify-content-center align-items-center" for="kat_magang">
                                    <i class="fa-solid fa-user-graduate d-block mb-1 fs-5"></i>
                                    <small class="fw-semibold" style="font-size: 0.8rem;">Mahasiswa</small>
                                </label>
                            </div>
                            <div class="col-6 col-md-3">
                                <input type="radio" class="btn-check" name="kategori_peserta" id="kat_parpol" value="partai_politik" <?= old('kategori_peserta') === 'partai_politik' ? 'checked' : '' ?>>
                                <label class="btn btn-outline-danger w-100 text-center py-2 shadow-sm rounded-3 h-100 d-flex flex-column justify-content-center align-items-center" for="kat_parpol">
                                    <i class="fa-solid fa-landmark-flag d-block mb-1 fs-5"></i>
                                    <small class="fw-semibold" style="font-size: 0.8rem;">Partai Politik</small>
                                </label>
                            </div>
                            <div class="col-6 col-md-3">
                                <input type="radio" class="btn-check" name="kategori_peserta" id="kat_umum" value="umum" <?= old('kategori_peserta') === 'umum' ? 'checked' : '' ?>>
                                <label class="btn btn-outline-danger w-100 text-center py-2 shadow-sm rounded-3 h-100 d-flex flex-column justify-content-center align-items-center" for="kat_umum">
                                    <i class="fa-solid fa-users d-block mb-1 fs-5"></i>
                                    <small class="fw-semibold" style="font-size: 0.8rem;">Masyarakat</small>
                                </label>
                            </div>
                        </div>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label for="instansi" id="label_instansi" class="form-label fw-semibold">Nama Sekolah</label>
                            <input type="text" name="instansi" id="instansi" class="form-control" placeholder="Contoh: SMA Negeri 1 Cilacap" value="<?= old('instansi') ?>">
                            
                            <!-- Container Khusus Dropdown Partai Politik -->
                            <div id="parpol_select_container" class="d-none">
                                <select name="nama_parpol_select" id="nama_parpol_select" class="form-select">
                                    <option value="">-- Pilih Partai Politik --</option>
                                    <option value="PKB (Partai Kebangkitan Bangsa)" <?= old('nama_parpol_select') === 'PKB (Partai Kebangkitan Bangsa)' ? 'selected' : '' ?>>PKB (Partai Kebangkitan Bangsa)</option>
                                    <option value="Partai Gerindra" <?= old('nama_parpol_select') === 'Partai Gerindra' ? 'selected' : '' ?>>Partai Gerindra (Gerakan Indonesia Raya)</option>
                                    <option value="PDI Perjuangan" <?= old('nama_parpol_select') === 'PDI Perjuangan' ? 'selected' : '' ?>>PDI Perjuangan</option>
                                    <option value="Partai Golkar" <?= old('nama_parpol_select') === 'Partai Golkar' ? 'selected' : '' ?>>Partai Golkar (Golongan Karya)</option>
                                    <option value="Partai NasDem" <?= old('nama_parpol_select') === 'Partai NasDem' ? 'selected' : '' ?>>Partai NasDem</option>
                                    <option value="Partai Buruh" <?= old('nama_parpol_select') === 'Partai Buruh' ? 'selected' : '' ?>>Partai Buruh</option>
                                    <option value="Partai Gelora Indonesia" <?= old('nama_parpol_select') === 'Partai Gelora Indonesia' ? 'selected' : '' ?>>Partai Gelora (Gelombang Rakyat Indonesia)</option>
                                    <option value="PKS (Partai Keadilan Sejahtera)" <?= old('nama_parpol_select') === 'PKS (Partai Keadilan Sejahtera)' ? 'selected' : '' ?>>PKS (Partai Keadilan Sejahtera)</option>
                                    <option value="PKN (Partai Kebangkitan Nusantara)" <?= old('nama_parpol_select') === 'PKN (Partai Kebangkitan Nusantara)' ? 'selected' : '' ?>>PKN (Partai Kebangkitan Nusantara)</option>
                                    <option value="Partai Hanura" <?= old('nama_parpol_select') === 'Partai Hanura' ? 'selected' : '' ?>>Partai Hanura (Hati Nurani Rakyat)</option>
                                    <option value="Partai Garuda" <?= old('nama_parpol_select') === 'Partai Garuda' ? 'selected' : '' ?>>Partai Garuda (Garda Republik Indonesia)</option>
                                    <option value="PAN (Partai Amanat Nasional)" <?= old('nama_parpol_select') === 'PAN (Partai Amanat Nasional)' ? 'selected' : '' ?>>PAN (Partai Amanat Nasional)</option>
                                    <option value="PBB (Partai Bulan Bintang)" <?= old('nama_parpol_select') === 'PBB (Partai Bulan Bintang)' ? 'selected' : '' ?>>PBB (Partai Bulan Bintang)</option>
                                    <option value="Partai Demokrat" <?= old('nama_parpol_select') === 'Partai Demokrat' ? 'selected' : '' ?>>Partai Demokrat</option>
                                    <option value="PSI (Partai Solidaritas Indonesia)" <?= old('nama_parpol_select') === 'PSI (Partai Solidaritas Indonesia)' ? 'selected' : '' ?>>PSI (Partai Solidaritas Indonesia)</option>
                                    <option value="Partai Perindo" <?= old('nama_parpol_select') === 'Partai Perindo' ? 'selected' : '' ?>>Partai Perindo (Persatuan Indonesia)</option>
                                    <option value="PPP (Partai Persatuan Pembangunan)" <?= old('nama_parpol_select') === 'PPP (Partai Persatuan Pembangunan)' ? 'selected' : '' ?>>PPP (Partai Persatuan Pembangunan)</option>
                                    <option value="Partai Ummat" <?= old('nama_parpol_select') === 'Partai Ummat' ? 'selected' : '' ?>>Partai Ummat</option>
                                    <optgroup label="Partai Lokal">
                                        <option value="Partai Aceh" <?= old('nama_parpol_select') === 'Partai Aceh' ? 'selected' : '' ?>>Partai Aceh</option>
                                        <option value="Partai PAS Aceh" <?= old('nama_parpol_select') === 'Partai PAS Aceh' ? 'selected' : '' ?>>Partai PAS Aceh</option>
                                        <option value="Partai Gabthat" <?= old('nama_parpol_select') === 'Partai Gabthat' ? 'selected' : '' ?>>Partai Gabthat</option>
                                        <option value="PDA (Partai Darul Aceh)" <?= old('nama_parpol_select') === 'PDA (Partai Darul Aceh)' ? 'selected' : '' ?>>PDA (Partai Darul Aceh)</option>
                                        <option value="PNA (Partai Nanggroe Aceh)" <?= old('nama_parpol_select') === 'PNA (Partai Nanggroe Aceh)' ? 'selected' : '' ?>>PNA (Partai Nanggroe Aceh)</option>
                                        <option value="Partai SIRA" <?= old('nama_parpol_select') === 'Partai SIRA' ? 'selected' : '' ?>>Partai SIRA</option>
                                    </optgroup>
                                    <option value="Lainnya" <?= old('nama_parpol_select') === 'Lainnya' ? 'selected' : '' ?>>-- Partai Politik Lainnya (Tulis Manual) --</option>
                                </select>
                                
                                <div id="parpol_manual_container" class="mt-2 <?= old('nama_parpol_select') === 'Lainnya' ? '' : 'd-none' ?>">
                                    <input type="text" name="nama_parpol_manual" id="nama_parpol_manual" class="form-control" placeholder="Tuliskan nama partai politik..." value="<?= old('nama_parpol_manual') ?>">
                                    <small class="text-muted" style="font-size: 0.78rem;"><i class="fa-solid fa-pen-nib me-1"></i> Tuliskan nama lengkap partai jika tidak tercantum di atas.</small>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label for="identitas_nomor" id="label_identitas_nomor" class="form-label fw-semibold">Nomor Induk Siswa (NISN)</label>
                            <input type="text" name="identitas_nomor" id="identitas_nomor" class="form-control" placeholder="Contoh: 0051234567" value="<?= old('identitas_nomor') ?>">
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="no_telepon" class="form-label fw-semibold">No. WhatsApp / Telepon</label>
                        <input type="text" name="no_telepon" id="no_telepon" class="form-control" placeholder="08xxxxxxxxxx" value="<?= old('no_telepon') ?>">
                    </div>

                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <label for="password" class="form-label fw-semibold">Kata Sandi *</label>
                            <div class="input-group">
                                <input type="password" name="password" id="password" class="form-control" placeholder="Min. 6 karakter" required>
                                <button class="btn btn-toggle-password" type="button" data-toggle-password="password" aria-label="Tampilkan kata sandi" title="Tampilkan kata sandi">
                                    <i class="fa-solid fa-eye text-muted"></i>
                                </button>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label for="password_confirm" class="form-label fw-semibold">Konfirmasi Sandi *</label>
                            <div class="input-group">
                                <input type="password" name="password_confirm" id="password_confirm" class="form-control" placeholder="Ulangi sandi" required>
                                <button class="btn btn-toggle-password" type="button" data-toggle-password="password_confirm" aria-label="Tampilkan kata sandi" title="Tampilkan kata sandi">
                                    <i class="fa-solid fa-eye text-muted"></i>
                                </button>
                            </div>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary w-100 py-2 fw-semibold">
                        <i class="fa-solid fa-paper-plane me-2"></i> Buat Akun & Mulai Belajar
                    </button>
                </form>

                <div class="mt-4 pt-3 border-top text-center small text-muted">
                    Sudah memiliki akun? <a href="<?= base_url('auth/login') ?>" class="text-danger fw-semibold text-decoration-none">Masuk di sini</a>
                </div>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
    function updateRegisterCategoryFields() {
        const checkedRadio = document.querySelector('input[name="kategori_peserta"]:checked');
        const selected = checkedRadio ? checkedRadio.value : 'siswa';

        const labelInstansi = document.getElementById('label_instansi');
        const inputInstansi = document.getElementById('instansi');
        const parpolContainer = document.getElementById('parpol_select_container');
        const selectParpol = document.getElementById('nama_parpol_select');
        const manualParpolContainer = document.getElementById('parpol_manual_container');
        const labelIdentitas = document.getElementById('label_identitas_nomor');
        const inputIdentitas = document.getElementById('identitas_nomor');

        if (!labelInstansi || !inputInstansi || !labelIdentitas || !inputIdentitas) return;

        if (selected === 'partai_politik') {
            labelInstansi.innerHTML = '<i class="fa-solid fa-landmark-flag me-1 text-danger"></i> Nama Partai Politik <span class="text-danger">*</span>';
            inputInstansi.classList.add('d-none');
            if (parpolContainer) parpolContainer.classList.remove('d-none');

            labelIdentitas.innerHTML = '<i class="fa-solid fa-id-card me-1 text-danger"></i> Nomor KTA (Kartu Tanda Anggota) <span class="text-danger">*</span>';
            inputIdentitas.placeholder = 'Contoh: 330101-12345678 / No. KTA';

            updateParpolManualVisibility();
        } else {
            if (parpolContainer) parpolContainer.classList.add('d-none');
            if (manualParpolContainer) manualParpolContainer.classList.add('d-none');
            inputInstansi.classList.remove('d-none');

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

    function updateParpolManualVisibility() {
        const selectParpol = document.getElementById('nama_parpol_select');
        const manualParpolContainer = document.getElementById('parpol_manual_container');
        const manualParpolInput = document.getElementById('nama_parpol_manual');
        if (!selectParpol || !manualParpolContainer) return;

        if (selectParpol.value === 'Lainnya') {
            manualParpolContainer.classList.remove('d-none');
            if (manualParpolInput) {
                manualParpolInput.focus();
            }
        } else {
            manualParpolContainer.classList.add('d-none');
        }
    }

    const selectParpolElem = document.getElementById('nama_parpol_select');
    if (selectParpolElem) {
        selectParpolElem.addEventListener('change', updateParpolManualVisibility);
    }

    document.querySelectorAll('input[name="kategori_peserta"]').forEach(function(radio) {
        radio.addEventListener('change', updateRegisterCategoryFields);
    });

    // Sinkronisasi data parpol ke input instansi sebelum form submit
    const regForm = document.querySelector('form');
    if (regForm) {
        regForm.addEventListener('submit', function() {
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

    document.addEventListener('DOMContentLoaded', updateRegisterCategoryFields);
</script>
<?= $this->endSection() ?>
