<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="bg-white border-bottom py-4">
    <div class="container">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
            <div>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb small mb-1">
                        <li class="breadcrumb-item"><a href="<?= base_url('dashboard') ?>" class="text-decoration-none">Dashboard</a></li>
                        <li class="breadcrumb-item"><a href="<?= base_url('dashboard/instructors') ?>" class="text-decoration-none">Data Pengajar</a></li>
                        <li class="breadcrumb-item active" aria-current="page"><?= esc($instructor['nama_lengkap']) ?></li>
                    </ol>
                </nav>
                <h3 class="fw-bold text-dark mb-0">
                    <i class="fa-solid fa-layer-group text-danger me-2"></i> Daftar Kelas yang Diampu
                </h3>
                <small class="text-muted">Daftar penugasan kelas dan materi pembelajaran oleh <?= esc($instructor['nama_lengkap']) ?></small>
            </div>
            <div>
                <a href="<?= base_url('dashboard/instructors') ?>" class="btn btn-outline-secondary btn-sm">
                    <i class="fa-solid fa-arrow-left me-1"></i> Kembali ke Data Pengajar
                </a>
            </div>
        </div>
    </div>
</div>

<div class="container py-4">
    <!-- Profil Singkat & Statistik Narasumber -->
    <div class="row g-4 mb-4">
        <!-- Kartu Identitas Pengajar -->
        <div class="col-lg-5">
            <div class="card p-4 border-0 shadow-sm h-100 rounded-4">
                <div class="d-flex align-items-start gap-3 mb-3">
                    <?php if (!empty($instructor['foto_profil']) && file_exists(FCPATH . $instructor['foto_profil'])): ?>
                        <img src="<?= base_url(esc($instructor['foto_profil'])) ?>" alt="<?= esc($instructor['nama_lengkap']) ?>" class="rounded-circle object-fit-cover shadow-sm border" style="width: 64px; height: 64px; flex-shrink: 0;">
                    <?php else: ?>
                        <div class="rounded-circle bg-danger bg-opacity-10 text-danger p-3 d-flex align-items-center justify-content-center" style="width: 64px; height: 64px; flex-shrink: 0;">
                            <i class="fa-solid fa-user-tie fs-2"></i>
                        </div>
                    <?php endif; ?>
                    <div>
                        <h5 class="fw-bold text-dark mb-1"><?= esc($instructor['nama_lengkap']) ?></h5>
                        <div class="d-flex align-items-center gap-1 mb-2">
                            <span class="badge bg-danger bg-opacity-10 text-danger">Narasumber / Pemateri</span>
                            <?php if (($instructor['status'] ?? 'aktif') === 'aktif'): ?>
                                <span class="badge bg-success bg-opacity-10 text-success"><i class="fa-solid fa-circle-check me-1"></i> Aktif</span>
                            <?php else: ?>
                                <span class="badge bg-secondary bg-opacity-10 text-secondary"><i class="fa-solid fa-circle-xmark me-1"></i> Non-Aktif</span>
                            <?php endif; ?>
                        </div>
                        <div class="small text-muted"><i class="fa-solid fa-building me-1 text-secondary"></i> <?= esc($instructor['instansi'] ?: 'Pakar / Praktisi Kepemiluan') ?></div>
                    </div>
                </div>

                <hr class="my-2">

                <div class="small d-flex flex-column gap-2 mt-2">
                    <div class="d-flex justify-content-between">
                        <span class="text-muted"><i class="fa-solid fa-envelope me-1 text-secondary"></i> Alamat Email:</span>
                        <span class="fw-semibold text-dark"><?= esc($instructor['email']) ?></span>
                    </div>
                    <div class="d-flex justify-content-between">
                        <span class="text-muted"><i class="fa-solid fa-phone me-1 text-secondary"></i> Telepon / WA:</span>
                        <span class="fw-semibold text-dark"><?= esc($instructor['no_telepon'] ?: '-') ?></span>
                    </div>
                </div>

                <?php if (!empty($instructor['bio'])): ?>
                    <div class="mt-3 bg-light p-3 rounded-3 small text-secondary">
                        <strong class="text-dark d-block mb-1"><i class="fa-solid fa-quote-left me-1 text-danger"></i> Biografi Singkat:</strong>
                        <?= nl2br(esc($instructor['bio'])) ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Ringkasan Statistik Penugasan -->
        <div class="col-lg-7">
            <div class="row g-3 h-100">
                <div class="col-sm-6">
                    <div class="card p-3 border-0 shadow-sm rounded-4 h-100 border-start border-4 border-danger d-flex flex-row align-items-center gap-3">
                        <div class="rounded-circle bg-danger bg-opacity-10 text-danger p-3 fs-3">
                            <i class="fa-solid fa-chalkboard-user"></i>
                        </div>
                        <div>
                            <div class="small text-muted fw-semibold">Kelas yang Diampu</div>
                            <div class="fs-4 fw-bold text-dark"><?= (int)$totalClasses ?> Kelas</div>
                            <div class="text-secondary small" style="font-size: 0.75rem;">Total program pembelajaran</div>
                        </div>
                    </div>
                </div>

                <div class="col-sm-6">
                    <div class="card p-3 border-0 shadow-sm rounded-4 h-100 border-start border-4 border-primary d-flex flex-row align-items-center gap-3">
                        <div class="rounded-circle bg-primary bg-opacity-10 text-primary p-3 fs-3">
                            <i class="fa-solid fa-book-open"></i>
                        </div>
                        <div>
                            <div class="small text-muted fw-semibold">Materi Diterbitkan</div>
                            <div class="fs-4 fw-bold text-primary"><?= (int)$totalMaterialsAll ?> Modul</div>
                            <div class="text-secondary small" style="font-size: 0.75rem;">Total materi oleh pengajar ini</div>
                        </div>
                    </div>
                </div>

                <div class="col-12">
                    <div class="card p-3 border-0 shadow-sm rounded-4 bg-light">
                        <div class="d-flex align-items-center justify-content-between">
                            <div class="d-flex align-items-center gap-3">
                                <div class="rounded-circle bg-white text-secondary p-2 fs-4 shadow-sm">
                                    <i class="fa-solid fa-signature"></i>
                                </div>
                                <div>
                                    <div class="fw-semibold text-dark small">Tanda Tangan Digital Pengajar</div>
                                    <div class="text-muted small" style="font-size: 0.78rem;">
                                        <?php if (!empty($instructor['tanda_tangan']) && file_exists(FCPATH . $instructor['tanda_tangan'])): ?>
                                            <span class="text-success"><i class="fa-solid fa-circle-check me-1"></i> Format PNG Transparan telah terpasang untuk sertifikat</span>
                                        <?php else: ?>
                                            <span class="text-warning"><i class="fa-solid fa-triangle-exclamation me-1"></i> Belum ada tanda tangan digital yang diunggah</span>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                            <?php if (!empty($instructor['tanda_tangan']) && file_exists(FCPATH . $instructor['tanda_tangan'])): ?>
                                <img src="<?= base_url(esc($instructor['tanda_tangan'])) ?>" alt="Tanda Tangan" class="bg-white p-1 rounded border shadow-sm" style="max-height: 48px; max-width: 120px; object-fit: contain;">
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Tabel Daftar Kelas yang Diampu -->
    <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
        <div class="card-header bg-white py-3 border-bottom d-flex justify-content-between align-items-center">
            <div>
                <h5 class="fw-bold mb-0 text-dark">
                    <i class="fa-solid fa-graduation-cap text-danger me-2"></i> Daftar Kelas Pembelajaran
                </h5>
                <small class="text-muted">Klik "Buka Kelas" untuk masuk ke ruang belajar atau "Lihat Sertifikat" untuk mencetak sertifikat narasumber</small>
            </div>
            <span class="badge bg-light text-dark border px-3 py-2 fs-6">
                <strong><?= (int)$totalClasses ?></strong> Kelas Diampu
            </span>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light small">
                    <tr>
                        <th style="width: 50px;" class="text-center">No</th>
                        <th>Program Kelas</th>
                        <th>Peran Narasumber</th>
                        <th>Jadwal Pelaksanaan</th>
                        <th class="text-center">Materi Pengajar</th>
                        <th class="text-center">Peserta</th>
                        <th class="text-center" style="min-width: 140px;">Sertifikat Pengajar</th>
                        <th class="text-end" style="min-width: 150px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($classes)): ?>
                        <?php foreach ($classes as $idx => $cls): ?>
                            <tr>
                                <td class="text-center fw-semibold text-muted"><?= $idx + 1 ?></td>
                                <td>
                                    <div class="fw-bold text-dark mb-1">
                                        <a href="<?= base_url('classroom/' . $cls['id']) ?>" class="text-dark text-decoration-none">
                                            <?= esc($cls['judul']) ?>
                                        </a>
                                    </div>
                                    <div class="d-flex align-items-center gap-1 flex-wrap">
                                        <?php if (!empty($cls['kode_kelas'])): ?>
                                            <span class="badge bg-light text-muted border font-monospace"><?= esc($cls['kode_kelas']) ?></span>
                                        <?php endif; ?>
                                        <span class="badge bg-primary bg-opacity-10 text-primary text-capitalize">
                                            <?= esc($cls['level']) ?>
                                        </span>
                                        <span class="badge bg-info bg-opacity-10 text-info text-capitalize">
                                            <?= esc($cls['tipe_kelas']) ?>
                                        </span>
                                        <?php if ((int)$cls['is_published'] === 1): ?>
                                            <span class="badge bg-success bg-opacity-10 text-success"><i class="fa-solid fa-circle-check me-1"></i> Terbit</span>
                                        <?php else: ?>
                                            <span class="badge bg-secondary bg-opacity-10 text-secondary"><i class="fa-solid fa-clock me-1"></i> Draft</span>
                                        <?php endif; ?>
                                    </div>
                                </td>
                                <td>
                                    <span class="badge bg-danger bg-opacity-10 text-danger border border-danger-subtle px-2 py-1">
                                        <i class="fa-solid fa-chalkboard-user me-1"></i>
                                        <?= esc($cls['peran_narasumber'] ?: 'Pemateri') ?>
                                    </span>
                                </td>
                                <td>
                                    <?php if (!empty($cls['tgl_mulai']) && !empty($cls['tgl_selesai'])): ?>
                                        <div class="small text-dark fw-semibold">
                                            <?= date('d M Y', strtotime($cls['tgl_mulai'])) ?> - <?= date('d M Y', strtotime($cls['tgl_selesai'])) ?>
                                        </div>
                                    <?php elseif (!empty($cls['tgl_mulai'])): ?>
                                        <div class="small text-dark fw-semibold">
                                            Mulai <?= date('d M Y', strtotime($cls['tgl_mulai'])) ?>
                                        </div>
                                    <?php else: ?>
                                        <span class="badge bg-light text-muted border">Akses Fleksibel</span>
                                    <?php endif; ?>
                                </td>
                                <td class="text-center">
                                    <span class="badge bg-light text-dark border px-2 py-1" title="<?= (int)$cls['instructor_materials_count'] ?> materi ditulis oleh narasumber ini dari total <?= (int)$cls['total_materials_count'] ?> materi di kelas">
                                        <i class="fa-solid fa-book me-1 text-primary"></i>
                                        <strong><?= (int)$cls['instructor_materials_count'] ?></strong> / <?= (int)$cls['total_materials_count'] ?> Materi
                                    </span>
                                </td>
                                <td class="text-center">
                                    <span class="badge bg-light text-dark border px-2 py-1">
                                        <i class="fa-solid fa-users me-1 text-success"></i>
                                        <?= (int)$cls['total_students_count'] ?>
                                    </span>
                                </td>
                                <td class="text-center">
                                    <a href="<?= base_url('certificate/instructor/' . $cls['id'] . '/' . $instructor['id']) ?>" 
                                       target="_blank" 
                                       class="btn btn-sm btn-outline-success fw-semibold"
                                       title="Lihat / Cetak Sertifikat Narasumber">
                                        <i class="fa-solid fa-award me-1"></i> Sertifikat
                                    </a>
                                </td>
                                <td class="text-end">
                                    <a href="<?= base_url('classroom/' . $cls['id']) ?>" 
                                       class="btn btn-sm btn-outline-danger fw-semibold px-3 shadow-sm">
                                        <i class="fa-solid fa-door-open me-1"></i> Buka Kelas
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="8" class="text-center py-5">
                                <i class="fa-solid fa-chalkboard text-muted fs-1 mb-3 d-block"></i>
                                <h6 class="fw-bold text-dark">Belum Ada Kelas yang Diampu</h6>
                                <p class="text-muted small mb-0">Narasumber ini belum ditugaskan ke kelas pembelajaran manapun.</p>
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
