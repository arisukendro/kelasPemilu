<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="bg-white border-bottom py-4">
    <div class="container">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
            <div>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb small mb-1">
                        <li class="breadcrumb-item"><a href="<?= base_url('dashboard') ?>" class="text-decoration-none">Dashboard</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Data Pengajar</li>
                    </ol>
                </nav>
                <h3 class="fw-bold text-dark mb-0">
                    <i class="fa-solid fa-chalkboard-user text-danger me-2"></i> Manajemen Data Pengajar &amp; Narasumber
                </h3>
                <small class="text-muted">Kelola profil pemateri, tanda tangan digital (PNG) untuk sertifikat, dan penugasan kelas.</small>
            </div>
            <div class="d-flex gap-2">
                <?php if (session()->get('user_role') === 'admin'): ?>
                    <button type="button" class="btn btn-danger btn-sm fw-bold" data-bs-toggle="modal" data-bs-target="#addInstructorModal">
                        <i class="fa-solid fa-user-plus me-1"></i> Tambah Narasumber Baru
                    </button>
                <?php endif; ?>
                <a href="<?= base_url('dashboard') ?>" class="btn btn-outline-secondary btn-sm">
                    <i class="fa-solid fa-arrow-left me-1"></i> Kembali ke Dashboard
                </a>
            </div>
        </div>
    </div>
</div>

<div class="container py-4">
    <!-- Filter Pencarian & Ringkasan Total Narasumber -->
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
        <form action="<?= base_url('dashboard/instructors') ?>" method="get" class="d-flex flex-wrap gap-2 align-items-center" style="max-width: 580px; width: 100%;">
            <div class="input-group shadow-sm flex-grow-1" style="min-width: 250px;">
                <span class="input-group-text bg-white border-end-0 text-muted"><i class="fa-solid fa-magnifying-glass"></i></span>
                <input type="text" name="q" class="form-control border-start-0 ps-0" placeholder="Cari narasumber berdasarkan nama, email, instansi..." value="<?= esc($search ?? '') ?>">
                <?php if (!empty($search)): ?>
                    <a href="<?= base_url('dashboard/instructors') ?>" class="btn btn-outline-secondary" title="Reset pencarian"><i class="fa-solid fa-xmark"></i></a>
                <?php endif; ?>
                <button class="btn btn-danger" type="submit">Cari</button>
            </div>
            <div class="d-flex align-items-center gap-1 bg-white border rounded px-2 py-1 shadow-sm">
                <span class="small text-muted text-nowrap" style="font-size: 0.8rem;">Tampilkan:</span>
                <select name="per_page" class="form-select form-select-sm border-0 py-0 ps-1 pe-4" onchange="this.form.submit()" style="font-size: 0.85rem; cursor: pointer;">
                    <option value="4" <?= (($perPage ?? 4) == 4) ? 'selected' : '' ?>>4 per hal</option>
                    <option value="6" <?= (($perPage ?? 4) == 6) ? 'selected' : '' ?>>6 per hal</option>
                    <option value="8" <?= (($perPage ?? 4) == 8) ? 'selected' : '' ?>>8 per hal</option>
                    <option value="12" <?= (($perPage ?? 4) == 12) ? 'selected' : '' ?>>12 per hal</option>
                </select>
            </div>
        </form>
        <div class="text-muted small">
            Total Narasumber: <strong><?= (int)($totalInstructors ?? count($instructors)) ?></strong> orang
        </div>
    </div>

    <!-- Grid Kartu Pengajar -->
    <div class="row g-4">
        <?php if (!empty($instructors)): ?>
            <?php foreach ($instructors as $inst): ?>
                <div class="col-lg-6">
                    <div class="card p-4 border-0 shadow-sm h-100 rounded-4">
                        <!-- Header Kartu: Profil & Tombol Aksi (Edit/Hapus) -->
                        <div class="d-flex justify-content-between align-items-start mb-3">
                            <div class="d-flex gap-3 align-items-start">
                                <?php if (!empty($inst['foto_profil']) && file_exists(FCPATH . $inst['foto_profil'])): ?>
                                    <img src="<?= base_url(esc($inst['foto_profil'])) ?>" alt="<?= esc($inst['nama_lengkap']) ?>" class="rounded-circle object-fit-cover shadow-sm border" style="width: 58px; height: 58px; flex-shrink: 0;">
                                <?php else: ?>
                                    <div class="rounded-circle bg-danger bg-opacity-10 text-danger p-3 d-flex align-items-center justify-content-center" style="width: 58px; height: 58px; flex-shrink: 0;">
                                        <i class="fa-solid fa-user-tie fs-2"></i>
                                    </div>
                                <?php endif; ?>
                                <div>
                                    <h5 class="fw-bold text-dark mb-1"><?= esc($inst['nama_lengkap']) ?></h5>
                                    <div class="d-flex align-items-center gap-1 mb-2">
                                        <span class="badge bg-danger bg-opacity-10 text-danger">Narasumber / Pemateri</span>
                                        <?php if (($inst['status'] ?? 'aktif') === 'aktif'): ?>
                                            <span class="badge bg-success bg-opacity-10 text-success"><i class="fa-solid fa-circle-check me-1"></i> Aktif</span>
                                        <?php else: ?>
                                            <span class="badge bg-secondary bg-opacity-10 text-secondary"><i class="fa-solid fa-circle-xmark me-1"></i> Non-Aktif</span>
                                        <?php endif; ?>
                                    </div>
                                    <div class="small text-muted mb-1">
                                        <i class="fa-solid fa-building me-1 text-secondary"></i> <?= esc($inst['instansi'] ?: 'Pakar / Praktisi Pemilu') ?>
                                    </div>
                                    <div class="small text-muted mb-1">
                                        <i class="fa-solid fa-envelope me-1 text-secondary"></i> <?= esc($inst['email']) ?>
                                        <?php if (!empty($inst['no_telepon'])): ?>
                                            &bull; <i class="fa-solid fa-phone me-1 text-secondary"></i> <?= esc($inst['no_telepon']) ?>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>

                            <!-- Tombol Aksi: Edit & Hapus -->
                            <div class="d-flex gap-1 flex-shrink-0">
                                <?php if (session()->get('user_role') === 'admin' || session()->get('user_id') == $inst['id']): ?>
                                    <button type="button" 
                                            class="btn btn-sm btn-outline-primary fw-semibold" 
                                            data-bs-toggle="modal" 
                                            data-bs-target="#editInstructorModal<?= $inst['id'] ?>"
                                            title="Edit Data Tenaga Pengajar">
                                        <i class="fa-solid fa-user-pen me-1"></i> Edit
                                    </button>
                                <?php endif; ?>

                                <?php if (session()->get('user_role') === 'admin' && session()->get('user_id') != $inst['id']): ?>
                                    <a href="<?= base_url('dashboard/delete-instructor/' . $inst['id']) ?>" 
                                       class="btn btn-sm btn-outline-danger" 
                                       title="Hapus Tenaga Pengajar"
                                       onclick="return confirm('Apakah Anda yakin ingin menghapus tenaga pengajar \'<?= esc($inst['nama_lengkap']) ?>\'? Tindakan ini akan melepaskan penugasannya dari seluruh kelas.')">
                                        <i class="fa-solid fa-trash"></i>
                                    </a>
                                <?php endif; ?>
                            </div>
                        </div>

                        <?php if (!empty($inst['bio'])): ?>
                            <p class="small text-secondary mb-3 bg-light p-3 rounded-3">
                                <?= nl2br(esc($inst['bio'])) ?>
                            </p>
                        <?php endif; ?>

                        <!-- Ringkasan Kelas yang Diampu & Tombol Menuju List Kelas -->
                        <div class="mt-auto pt-3 border-top d-flex flex-wrap justify-content-between align-items-center gap-2">
                            <div>
                                <a href="<?= base_url('dashboard/instructor-classes/' . $inst['id']) ?>" class="text-decoration-none" title="Klik untuk melihat daftar kelas yang diampu">
                                    <span class="badge bg-danger bg-opacity-10 text-danger border border-danger-subtle px-3 py-2 fs-6">
                                        <i class="fa-solid fa-graduation-cap me-1"></i>
                                        <strong><?= (int)($inst['total_classes'] ?? 0) ?></strong> Kelas Diampu
                                    </span>
                                </a>
                                <span class="text-muted small ms-2 d-none d-sm-inline">
                                    <i class="fa-solid fa-book-open text-secondary me-1"></i> <?= (int)($inst['total_materials'] ?? 0) ?> Materi
                                </span>
                            </div>
                            <a href="<?= base_url('dashboard/instructor-classes/' . $inst['id']) ?>" class="btn btn-sm btn-outline-danger fw-semibold px-3 shadow-sm">
                                <i class="fa-solid fa-layer-group me-1"></i> Lihat Daftar Kelas <i class="fa-solid fa-chevron-right ms-1 small"></i>
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Modal Edit Profil Tenaga Pengajar -->
                <div class="modal fade" id="editInstructorModal<?= $inst['id'] ?>" tabindex="-1" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered modal-lg">
                        <div class="modal-content border-0 shadow-lg rounded-4">
                            <div class="modal-header border-bottom">
                                <h5 class="modal-title fw-bold">
                                    <i class="fa-solid fa-user-pen text-danger me-2"></i> Edit Data Tenaga Pengajar: <?= esc($inst['nama_lengkap']) ?>
                                </h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                            </div>
                            <form action="<?= base_url('dashboard/edit-instructor/' . $inst['id']) ?>" method="post" enctype="multipart/form-data">
                                <?= csrf_field() ?>
                                <div class="modal-body p-4">
                                    <div class="row g-3">
                                        <div class="col-md-7">
                                            <label class="form-label small fw-bold">Nama Lengkap &amp; Gelar <span class="text-danger">*</span></label>
                                            <input type="text" name="nama_lengkap" class="form-control" value="<?= esc($inst['nama_lengkap']) ?>" required>
                                        </div>
                                        <div class="col-md-5">
                                            <label class="form-label small fw-bold">Status Akun</label>
                                            <select name="status" class="form-select">
                                                <option value="aktif" <?= ($inst['status'] ?? 'aktif') === 'aktif' ? 'selected' : '' ?>>Aktif (Dapat Login &amp; Mengampu)</option>
                                                <option value="nonaktif" <?= ($inst['status'] ?? '') === 'nonaktif' ? 'selected' : '' ?>>Non-Aktif (Ditangguhkan)</option>
                                            </select>
                                        </div>

                                        <div class="col-md-6">
                                            <label class="form-label small fw-bold">Email Login <span class="text-danger">*</span></label>
                                            <input type="email" name="email" class="form-control" value="<?= esc($inst['email']) ?>" required>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label small fw-bold">Ganti Password (Opsional)</label>
                                            <input type="password" name="password" class="form-control" placeholder="Kosongkan jika tidak ingin mengubah password">
                                            <small class="text-muted">Isi hanya jika ingin mengganti kata sandi pengajar.</small>
                                        </div>

                                        <div class="col-md-6">
                                            <label class="form-label small fw-bold">Instansi / Lembaga Asal</label>
                                            <input type="text" name="instansi" class="form-control" value="<?= esc($inst['instansi']) ?>" placeholder="Contoh: KPU Kab Cilacap / Akademisi Unsoed">
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label small fw-bold">Nomor Telepon / WhatsApp</label>
                                            <input type="text" name="no_telepon" class="form-control" value="<?= esc($inst['no_telepon']) ?>" placeholder="Contoh: 081234567890">
                                        </div>

                                        <div class="col-12">
                                            <label class="form-label small fw-bold">Biografi Singkat / Bidang Kepakaran</label>
                                            <textarea name="bio" class="form-control" rows="3" placeholder="Jelaskan bidang kepakaran, latar belakang kepemiluan..."><?= esc($inst['bio']) ?></textarea>
                                        </div>

                                        <div class="col-12">
                                            <label class="form-label small fw-bold">Foto Profil Pengajar (Format JPG/PNG/WEBP, Maks 2MB)</label>
                                            <?php if (!empty($inst['foto_profil']) && file_exists(FCPATH . $inst['foto_profil'])): ?>
                                                <div class="d-flex align-items-center gap-2 mb-2 p-2 bg-light border rounded">
                                                    <span class="small text-muted">Foto saat ini:</span>
                                                    <img src="<?= base_url(esc($inst['foto_profil'])) ?>" alt="Foto Profil" class="rounded-circle object-fit-cover border" style="width: 48px; height: 48px;">
                                                </div>
                                            <?php endif; ?>
                                            <input type="file" name="foto_profil" class="form-control" accept="image/png, image/jpeg, image/jpg, image/webp">
                                            <small class="text-muted">Pilih file foto formal baru jika ingin mengganti foto profil narasumber.</small>
                                        </div>
                                    </div>
                                </div>
                                <div class="modal-footer border-top">
                                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                                    <button type="submit" class="btn btn-primary fw-bold px-4">
                                        <i class="fa-solid fa-save me-1"></i> Simpan Perubahan Profil
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

            <?php endforeach; ?>
        <?php else: ?>
            <div class="col-12">
                <div class="text-center py-5 bg-white rounded-4 border">
                    <i class="fa-solid fa-user-slash text-muted fs-1 mb-3"></i>
                    <h5 class="fw-bold text-dark">Belum Ada Tenaga Pengajar</h5>
                    <p class="text-muted small">Klik tombol "Tambah Narasumber Baru" di atas untuk menambahkan pengajar atau pakar kepemiluan.</p>
                </div>
            </div>
        <?php endif; ?>
    </div>

    <!-- Navigasi Pagination -->
    <?php if (!empty($pager)): ?>
        <div class="mt-4">
            <?= $pager->links('instructors', 'bootstrap_full') ?>
        </div>
    <?php endif; ?>
</div>

<!-- Modal Tambah Narasumber Baru -->
<?php if (session()->get('user_role') === 'admin'): ?>
<div class="modal fade" id="addInstructorModal" tabindex="-1" aria-labelledby="modalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <div class="modal-header border-bottom">
                <h5 class="modal-title fw-bold" id="modalLabel">
                    <i class="fa-solid fa-user-plus text-danger me-2"></i> Tambah Narasumber Baru
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="<?= base_url('dashboard/instructors') ?>" method="post" enctype="multipart/form-data">
                <?= csrf_field() ?>
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Nama Lengkap &amp; Gelar <span class="text-danger">*</span></label>
                        <input type="text" name="nama_lengkap" class="form-control" placeholder="Contoh: Dr. Budi Santoso, M.Si." required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Email Login <span class="text-danger">*</span></label>
                        <input type="email" name="email" class="form-control" placeholder="contoh: budi@kelaspemilu.id" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Kata Sandi Awal</label>
                        <input type="text" name="password" class="form-control" placeholder="Default: password123" value="password123">
                        <small class="text-muted">Dapat diubah oleh narasumber setelah masuk ke akun.</small>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Instansi / Lembaga / Jabatan</label>
                        <input type="text" name="instansi" class="form-control" placeholder="Contoh: KPU Kab Cilacap / Akademisi Unsoed">
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Nomor Telepon / WhatsApp</label>
                        <input type="text" name="no_telepon" class="form-control" placeholder="Contoh: 081234567890">
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Biografi Singkat / Keahlian</label>
                        <textarea name="bio" class="form-control" rows="2" placeholder="Jelaskan bidang kepakaran, latar belakang pengalaman dalam kepemiluan..."></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Foto Profil Pengajar (Format JPG/PNG/WEBP)</label>
                        <input type="file" name="foto_profil" class="form-control" accept="image/png, image/jpeg, image/jpg, image/webp">
                        <small class="text-muted">Foto resmi narasumber untuk ditampilkan di halaman profil dan materi kelas.</small>
                    </div>
                </div>
                <div class="modal-footer border-top">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-danger fw-bold px-4">
                        <i class="fa-solid fa-save me-1"></i> Simpan Narasumber
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Navigasi Pagination -->
    <?php if (!empty($pager)): ?>
        <div class="mt-4">
            <?= $pager->links('instructors', 'bootstrap_full') ?>
        </div>
    <?php endif; ?>
</div>
<?php endif; ?>

<?= $this->endSection() ?>
