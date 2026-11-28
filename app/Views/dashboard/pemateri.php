<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="bg-white border-bottom py-4">
    <div class="container">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-2">
            <div class="d-flex align-items-center gap-3">
                <?php if (!empty($user['foto_profil']) && file_exists(FCPATH . $user['foto_profil'])): ?>
                    <img src="<?= base_url(esc($user['foto_profil'])) ?>" alt="<?= esc($user['nama_lengkap']) ?>" class="rounded-circle object-fit-cover shadow-sm border border-2 border-danger" style="width: 58px; height: 58px;">
                <?php else: ?>
                    <div class="rounded-circle bg-danger bg-opacity-10 text-danger p-3 d-flex align-items-center justify-content-center" style="width: 58px; height: 58px; flex-shrink: 0;">
                        <i class="fa-solid fa-user-tie fs-2"></i>
                    </div>
                <?php endif; ?>
                <div>
                    <span class="badge bg-danger mb-1">Portal Narasumber / Pemateri</span>
                    <h3 class="fw-bold mb-0 text-dark"><?= esc($user['nama_lengkap']) ?></h3>
                    <small class="text-muted"><?= esc($user['instansi']) ?></small>
                </div>
            </div>
            <div class="d-flex flex-wrap gap-2">
                <a href="<?= base_url('auth/profile') ?>" class="btn btn-outline-secondary btn-sm fw-semibold">
                    <i class="fa-solid fa-user-pen me-1"></i> Profil
                </a>
                <a href="<?= base_url('dashboard/add-class') ?>" class="btn btn-danger btn-sm fw-bold">
                    <i class="fa-solid fa-folder-plus me-1"></i> Buat Kelas Baru
                </a>
                <a href="<?= base_url('dashboard/participants') ?>" class="btn btn-outline-primary btn-sm fw-semibold">
                    <i class="fa-solid fa-users me-1"></i> Data Peserta
                </a>
                <a href="<?= base_url('dashboard/tests') ?>" class="btn btn-outline-success btn-sm fw-semibold">
                    <i class="fa-solid fa-file-circle-check me-1"></i> Bank Soal &amp; Ujian
                </a>
                <a href="<?= base_url('dashboard/add-material') ?>" class="btn btn-primary btn-sm fw-semibold">
                    <i class="fa-solid fa-cloud-arrow-up me-1"></i> Tambah Materi
                </a>
            </div>
        </div>
    </div>
</div>

<div class="container py-4">
    <div class="row g-4">
        <!-- Kelas yang Diampu -->
        <div class="col-lg-7">
            <div class="card p-4 border-0 shadow-sm mb-4">
                <h5 class="fw-bold mb-3 d-flex align-items-center gap-2">
                    <i class="fa-solid fa-chalkboard-user text-primary"></i> Kelas yang Diampu
                </h5>
                <?php if (!empty($myClasses)): ?>
                    <div class="list-group list-group-flush">
                        <?php foreach ($myClasses as $cls): ?>
                            <div class="list-group-item px-0 py-3">
                                <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-2 mb-2">
                                    <div>
                                        <div class="d-flex align-items-center gap-2 mb-1">
                                            <h6 class="mb-0 fw-bold text-dark"><?= esc($cls['judul']) ?></h6>
                                            <?php if (!empty($cls['is_published'])): ?>
                                                <span class="badge bg-success bg-opacity-10 text-success border border-success">
                                                    <i class="fa-solid fa-globe me-1"></i> Publik
                                                </span>
                                            <?php else: ?>
                                                <span class="badge bg-warning bg-opacity-25 text-dark border border-warning">
                                                    <i class="fa-solid fa-file-pen me-1"></i> Draft (Belum Tayang)
                                                </span>
                                            <?php endif; ?>
                                        </div>
                                        <div class="small text-muted d-flex flex-wrap gap-2 align-items-center">
                                            <span>Peran: <span class="badge bg-danger bg-opacity-10 text-danger"><?= esc($cls['peran_narasumber']) ?></span></span>
                                            <?php if (!empty($cls['tgl_mulai']) && !empty($cls['tgl_selesai'])): ?>
                                                &bull; <span><i class="fa-regular fa-calendar me-1"></i> <?= date('d M Y', strtotime($cls['tgl_mulai'])) ?> s.d. <?= date('d M Y', strtotime($cls['tgl_selesai'])) ?></span>
                                            <?php elseif (!empty($cls['tgl_mulai'])): ?>
                                                &bull; <span><i class="fa-regular fa-calendar me-1"></i> Mulai: <?= date('d M Y', strtotime($cls['tgl_mulai'])) ?> &bull; <i class="fa-solid fa-infinity text-success"></i> Berlaku Selamanya</span>
                                            <?php else: ?>
                                                &bull; <span><i class="fa-solid fa-infinity text-success me-1"></i> Berlaku Selamanya</span>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                    <div class="d-flex flex-wrap gap-1">
                                        <a href="<?= base_url('dashboard/class-participants/' . $cls['class_id']) ?>" class="btn btn-sm btn-outline-primary" title="Lihat Peserta Kelas Ini">
                                            <i class="fa-solid fa-users me-1"></i> Peserta
                                        </a>
                                        <a href="<?= base_url('dashboard/edit-class/' . $cls['class_id']) ?>" class="btn btn-sm btn-outline-warning text-dark" title="Edit Pengaturan Kelas">
                                            <i class="fa-solid fa-pen"></i> Edit
                                        </a>
                                        <a href="<?= base_url('classroom/' . $cls['class_id']) ?>" class="btn btn-sm btn-primary">
                                            <i class="fa-solid fa-door-open me-1"></i> Buka Kelas
                                        </a>
                                    </div>
                                </div>

                                <!-- Baris Status Sertifikat Pengajar -->
                                <div class="pt-2 mt-1 border-top d-flex justify-content-between align-items-center">
                                    <div class="small text-muted">
                                        <i class="fa-solid fa-award text-warning me-1"></i> <strong>Sertifikat Narasumber:</strong>
                                    </div>
                                    <div>
                                        <?php if (!empty($cls['instructor_cert'])): ?>
                                            <a href="<?= base_url('certificate/view/' . $cls['instructor_cert']['id']) ?>" target="_blank" class="btn btn-sm btn-success fw-bold py-1 px-3">
                                                <i class="fa-solid fa-award me-1"></i> Unduh / Cetak Sertifikat
                                            </a>
                                        <?php elseif (!empty($cls['is_started'])): ?>
                                            <a href="<?= base_url('certificate/instructor/' . $cls['class_id']) ?>" class="btn btn-sm btn-outline-success fw-bold py-1 px-3">
                                                <i class="fa-solid fa-certificate me-1"></i> Klaim Sertifikat Pengajar
                                            </a>
                                        <?php else: ?>
                                            <span class="badge bg-light text-secondary border small py-2 px-3" title="Sertifikat otomatis dapat diklaim setelah kelas dibuka (<?= !empty($cls['tgl_mulai']) ? date('d M Y', strtotime($cls['tgl_mulai'])) : 'Hari Pembukaan' ?>)">
                                                <i class="fa-solid fa-clock me-1 text-warning"></i> Tersedia Setelah Kelas Dibuka (<?= !empty($cls['tgl_mulai']) ? date('d M Y', strtotime($cls['tgl_mulai'])) : '-' ?>)
                                            </span>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <p class="text-muted small">Anda belum ditugaskan ke kelas manapun.</p>
                <?php endif; ?>
            </div>
        </div>

        <!-- Materi Terakhir yang Diunggah -->
        <div class="col-lg-5">
            <div class="card p-4 border-0 shadow-sm">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 class="fw-bold mb-0"><i class="fa-solid fa-layer-group text-danger me-2"></i> Materi Terbaru</h5>
                    <a href="<?= base_url('dashboard/add-material') ?>" class="btn btn-sm btn-outline-danger">Tambah</a>
                </div>

                <?php if (!empty($myMaterials)): ?>
                    <div class="list-group list-group-flush">
                        <?php foreach ($myMaterials as $mat): ?>
                            <div class="list-group-item px-0 py-3 d-flex justify-content-between align-items-center">
                                <div>
                                    <div class="d-flex align-items-center gap-2 mb-1">
                                        <h6 class="mb-0 fw-semibold text-dark"><?= esc($mat['judul_materi']) ?></h6>
                                        <span class="badge bg-light text-dark border text-uppercase" style="font-size: 0.65rem;">
                                            <?= str_replace('_', ' ', $mat['tipe_media']) ?>
                                        </span>
                                    </div>
                                    <small class="text-muted"><i class="fa-solid fa-clock"></i> <?= $mat['durasi_menit'] ?> Menit</small>
                                </div>
                                <div class="d-flex gap-1">
                                    <a href="<?= base_url('learning/material/' . $mat['id']) ?>" class="btn btn-sm btn-outline-primary" title="Tinjau">
                                        <i class="fa-solid fa-eye"></i>
                                    </a>
                                    <a href="<?= base_url('dashboard/edit-material/' . $mat['id']) ?>" class="btn btn-sm btn-outline-warning text-dark" title="Edit">
                                        <i class="fa-solid fa-pen-to-square"></i>
                                    </a>
                                    <a href="<?= base_url('dashboard/delete-material/' . $mat['id']) ?>" class="btn btn-sm btn-outline-danger" title="Hapus" onclick="return confirm('Apakah Anda yakin ingin menghapus materi ini?')">
                                        <i class="fa-solid fa-trash"></i>
                                    </a>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <p class="text-muted small">Belum ada materi yang Anda unggah.</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
