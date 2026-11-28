<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="bg-white border-bottom py-4">
    <div class="container">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-2">
            <div>
                <span class="badge bg-danger mb-1">Super Administrator</span>
                <h3 class="fw-bold mb-0 text-dark">Panel Manajemen Kelas Pemilu</h3>
                <small class="text-muted">Pantau data peserta, kelas, multi-narasumber, dan sertifikat</small>
            </div>
            <div class="d-flex flex-wrap gap-2">
                <a href="<?= base_url('dashboard/add-class') ?>" class="btn btn-danger btn-sm fw-bold">
                    <i class="fa-solid fa-folder-plus me-1"></i> Buat Kelas Baru
                </a>
                <a href="<?= base_url('dashboard/participants') ?>" class="btn btn-outline-primary btn-sm fw-semibold">
                    <i class="fa-solid fa-users me-1"></i> Data Peserta
                </a>
                <a href="<?= base_url('dashboard/instructors') ?>" class="btn btn-outline-dark btn-sm fw-semibold">
                    <i class="fa-solid fa-chalkboard-user me-1"></i> Data Pengajar
                </a>
                <a href="<?= base_url('dashboard/tests') ?>" class="btn btn-outline-success btn-sm fw-semibold">
                    <i class="fa-solid fa-file-circle-check me-1"></i> Bank Soal &amp; Ujian
                </a>
                <a href="<?= base_url('dashboard/certificate-settings') ?>" class="btn btn-outline-danger btn-sm fw-semibold">
                    <i class="fa-solid fa-award me-1"></i> Pengaturan Sertifikat
                </a>
                <a href="<?= base_url('dashboard/add-material') ?>" class="btn btn-outline-secondary btn-sm">
                    <i class="fa-solid fa-plus me-1"></i> Tambah Materi
                </a>
            </div>
        </div>
    </div>
</div>

<div class="container py-4">
    <!-- Stat Cards -->
    <div class="row g-3 mb-4">
        <div class="col-md-3 col-6">
            <div class="card p-3 border-0 shadow-sm">
                <div class="small text-muted fw-semibold">Total Kelas</div>
                <div class="fs-3 fw-bold text-dark"><?= $totalClasses ?></div>
                <div class="small text-success mt-1"><i class="fa-solid fa-book-open me-1"></i> Aktif Berjalan</div>
            </div>
        </div>
        <div class="col-md-3 col-6">
            <div class="card p-3 border-0 shadow-sm">
                <div class="small text-muted fw-semibold">Total Peserta</div>
                <div class="fs-3 fw-bold text-primary"><?= $totalStudents ?></div>
                <div class="small text-muted mt-1"><i class="fa-solid fa-users me-1"></i> Terdaftar</div>
            </div>
        </div>
        <div class="col-md-3 col-6">
            <a href="<?= base_url('dashboard/instructors') ?>" class="text-decoration-none">
                <div class="card p-3 border-0 shadow-sm card-hover">
                    <div class="small text-muted fw-semibold">Narasumber / Pakar</div>
                    <div class="fs-3 fw-bold text-warning"><?= $totalInstructors ?></div>
                    <div class="small text-muted mt-1"><i class="fa-solid fa-chalkboard-user me-1"></i> Kelola Pengajar &rarr;</div>
                </div>
            </a>
        </div>
        <div class="col-md-3 col-6">
            <a href="<?= base_url('dashboard/certificate-settings') ?>" class="text-decoration-none">
                <div class="card p-3 border-0 shadow-sm card-hover">
                    <div class="small text-muted fw-semibold">Sertifikat Terbit</div>
                    <div class="fs-3 fw-bold text-success"><?= $totalCerts ?></div>
                    <div class="small text-muted mt-1"><i class="fa-solid fa-award me-1"></i> Pengaturan Format &rarr;</div>
                </div>
            </a>
        </div>
    </div>

    <!-- Segmentasi Peserta -->
    <div class="card p-4 border-0 shadow-sm mb-4">
        <h5 class="fw-bold mb-3 d-flex align-items-center gap-2">
            <i class="fa-solid fa-chart-pie text-danger"></i> Komposisi Segmentasi Peserta
        </h5>
        <div class="row g-3 text-center">
            <div class="col-md-4">
                <div class="p-3 bg-light rounded-3 border">
                    <div class="fs-2 fw-bold text-primary"><?= $siswaCount ?></div>
                    <div class="fw-semibold text-dark">Siswa Sekolah (SMA/SMK)</div>
                    <small class="text-muted">Pemilih pemula & pelajar</small>
                </div>
            </div>
            <div class="col-md-4">
                <div class="p-3 bg-light rounded-3 border">
                    <div class="fs-2 fw-bold text-warning"><?= $magangCount ?></div>
                    <div class="fw-semibold text-dark">Mahasiswa / Magang</div>
                    <small class="text-muted">Peserta magang kepemiluan & riset</small>
                </div>
            </div>
            <div class="col-md-4">
                <div class="p-3 bg-light rounded-3 border">
                    <div class="fs-2 fw-bold text-success"><?= $umumCount ?></div>
                    <div class="fw-semibold text-dark">Masyarakat Umum</div>
                    <small class="text-muted">Komunitas & pengawas partisipatif</small>
                </div>
            </div>
        </div>
    </div>

    <!-- Daftar Kelas & Log Pendaftaran Terbaru -->
    <div class="row g-4 mb-4">
        <div class="col-lg-6">
            <div class="card p-4 border-0 shadow-sm h-100">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 class="fw-bold mb-0 d-flex align-items-center gap-2">
                        <i class="fa-solid fa-graduation-cap text-primary"></i> Daftar Program Kelas
                    </h5>
                    <div class="d-flex gap-2">
                        <a href="<?= base_url('dashboard/classes') ?>" class="btn btn-sm btn-outline-primary fw-semibold">
                            <i class="fa-solid fa-list me-1"></i> Data Kelas
                        </a>
                        <a href="<?= base_url('dashboard/add-class') ?>" class="btn btn-sm btn-outline-danger fw-semibold">
                            <i class="fa-solid fa-plus me-1"></i> Tambah
                        </a>
                    </div>
                </div>
                <div class="list-group list-group-flush">
                    <?php if (!empty($classes)): ?>
                        <?php foreach ($classes as $c): ?>
                            <div class="list-group-item d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-2 px-0 py-3 border-bottom">
                                <div>
                                    <div class="d-flex align-items-center gap-2 mb-1">
                                        <h6 class="mb-0 fw-bold text-dark small"><?= esc($c['judul']) ?></h6>
                                        <?php if (!empty($c['is_published'])): ?>
                                            <span class="badge bg-success bg-opacity-10 text-success border border-success" style="font-size: 0.7rem;">
                                                <i class="fa-solid fa-globe me-1"></i> Publik
                                            </span>
                                        <?php else: ?>
                                            <span class="badge bg-warning bg-opacity-25 text-dark border border-warning" style="font-size: 0.7rem;">
                                                <i class="fa-solid fa-file-pen me-1"></i> Draft (Belum Tayang)
                                            </span>
                                        <?php endif; ?>
                                    </div>
                                    <div class="d-flex flex-wrap gap-1 align-items-center">
                                        <span class="badge bg-light text-dark border">Passing: <?= $c['min_passing_grade'] ?></span>
                                        <span class="badge bg-secondary"><?= strtoupper($c['level']) ?></span>
                                        <?php if (!empty($c['tgl_mulai']) && !empty($c['tgl_selesai'])): ?>
                                            <span class="badge bg-info bg-opacity-10 text-primary border border-primary">
                                                <i class="fa-solid fa-calendar me-1"></i> <?= date('d/m/y', strtotime($c['tgl_mulai'])) ?> - <?= date('d/m/y', strtotime($c['tgl_selesai'])) ?>
                                            </span>
                                        <?php elseif (!empty($c['tgl_mulai'])): ?>
                                            <span class="badge bg-info bg-opacity-10 text-primary border border-primary">
                                                <i class="fa-solid fa-calendar me-1"></i> Mulai <?= date('d/m/y', strtotime($c['tgl_mulai'])) ?> &bull; <i class="fa-solid fa-infinity text-success"></i> Selamanya
                                            </span>
                                        <?php else: ?>
                                            <span class="badge bg-success bg-opacity-10 text-success border border-success">
                                                <i class="fa-solid fa-infinity me-1"></i> Berlaku Selamanya
                                            </span>
                                        <?php endif; ?>
                                    </div>
                                </div>
                                <div class="d-flex gap-1">
                                    <a href="<?= base_url('dashboard/class-participants/' . $c['id']) ?>" class="btn btn-sm btn-outline-primary" title="Lihat Peserta Kelas">
                                        <i class="fa-solid fa-users me-1"></i> Peserta
                                    </a>
                                    <a href="<?= base_url('dashboard/edit-class/' . $c['id']) ?>" class="btn btn-sm btn-outline-warning text-dark" title="Edit Pengaturan Kelas">
                                        <i class="fa-solid fa-pen"></i>
                                    </a>
                                    <a href="<?= base_url('classroom/' . $c['id']) ?>" class="btn btn-sm btn-primary" title="Buka Ruang Belajar">
                                        <i class="fa-solid fa-door-open"></i>
                                    </a>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="card p-4 border-0 shadow-sm h-100">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 class="fw-bold mb-0 d-flex align-items-center gap-2">
                        <i class="fa-solid fa-user-plus text-success"></i> Aktivitas Pendaftaran Terbaru
                    </h5>
                    <a href="<?= base_url('dashboard/participants') ?>" class="btn btn-sm btn-outline-primary fw-semibold">
                        <i class="fa-solid fa-users me-1"></i> Semua Peserta
                    </a>
                </div>
                <div class="list-group list-group-flush">
                    <?php if (!empty($recentEnrollments)): ?>
                        <?php foreach ($recentEnrollments as $re): ?>
                            <div class="list-group-item d-flex justify-content-between align-items-center px-0 py-2">
                                <div>
                                    <h6 class="mb-0 fw-semibold text-dark small"><?= esc($re['nama_lengkap']) ?></h6>
                                    <small class="text-muted"><?= esc($re['judul']) ?></small>
                                </div>
                                <span class="badge badge-<?= esc($re['kategori_peserta']) ?> small">
                                    <?= ($re['kategori_peserta'] === 'mahasiswa_magang') ? 'Mahasiswa' : (($re['kategori_peserta'] === 'siswa') ? 'Siswa Sekolah' : (($re['kategori_peserta'] === 'partai_politik') ? 'Partai Politik' : 'Masyarakat')) ?>
                                </span>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <p class="text-muted small">Belum ada aktivitas pendaftaran.</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <!-- Manajemen Materi Seluruh Kelas (Admin Mode) -->
    <div class="card p-4 border-0 shadow-sm">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-2 mb-3">
            <div>
                <h5 class="fw-bold mb-1 d-flex align-items-center gap-2">
                    <i class="fa-solid fa-layer-group text-danger"></i> Manajemen Seluruh Materi Pembelajaran
                </h5>
                <small class="text-muted">Kelola, sunting, atau hapus materi multimedia dari semua narasumber dan modul kelas</small>
            </div>
            <a href="<?= base_url('dashboard/add-material') ?>" class="btn btn-sm btn-danger fw-semibold">
                <i class="fa-solid fa-cloud-arrow-up me-1"></i> Tambah Materi Baru
            </a>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Judul Materi</th>
                        <th>Program Kelas &amp; Modul</th>
                        <th>Tipe Media</th>
                        <th>Narasumber</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($allMaterials)): ?>
                        <?php foreach ($allMaterials as $m): ?>
                            <tr>
                                <td>
                                    <div class="fw-bold text-dark"><?= esc($m['judul_materi']) ?></div>
                                    <small class="text-muted"><i class="fa-solid fa-clock me-1"></i> <?= $m['durasi_menit'] ?> Menit</small>
                                </td>
                                <td>
                                    <div class="small fw-semibold"><?= esc($m['class_title']) ?></div>
                                    <small class="text-muted"><?= esc($m['judul_modul']) ?></small>
                                </td>
                                <td>
                                    <span class="badge bg-light text-dark border text-uppercase" style="font-size: 0.7rem;">
                                        <?= str_replace('_', ' ', $m['tipe_media']) ?>
                                    </span>
                                </td>
                                <td>
                                    <small class="text-secondary"><?= esc($m['instructor_name'] ?: 'Tim Narasumber') ?></small>
                                </td>
                                <td class="text-end">
                                    <a href="<?= base_url('learning/material/' . $m['id']) ?>" class="btn btn-sm btn-outline-primary" title="Lihat Tampilan">
                                        <i class="fa-solid fa-eye"></i>
                                    </a>
                                    <a href="<?= base_url('dashboard/edit-material/' . $m['id']) ?>" class="btn btn-sm btn-outline-warning text-dark" title="Edit Materi">
                                        <i class="fa-solid fa-pen-to-square"></i> Edit
                                    </a>
                                    <a href="<?= base_url('dashboard/delete-material/' . $m['id']) ?>" class="btn btn-sm btn-outline-danger" title="Hapus Materi" onclick="return confirm('Apakah Anda yakin ingin menghapus materi ini?')">
                                        <i class="fa-solid fa-trash"></i>
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="5" class="text-center py-3 text-muted">Belum ada materi pembelajaran.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
