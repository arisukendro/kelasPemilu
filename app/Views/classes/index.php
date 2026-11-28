<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="container py-5">
    <div class="row align-items-center mb-4">
        <div class="col-md-6">
            <h2 class="fw-bold mb-1">Katalog Kelas Pemilu</h2>
            <p class="text-muted">Pilih kelas kepemiluan yang sesuai dengan minat dan jenjang Anda.</p>
        </div>
        <div class="col-md-6 d-flex flex-column flex-sm-row justify-content-md-end gap-2">
            <form action="<?= base_url('classes') ?>" method="get" class="d-flex gap-2 flex-grow-1" style="max-width: 380px;">
                <input type="text" name="q" class="form-control" placeholder="Cari judul kelas..." value="<?= esc($keyword ?? '') ?>">
                <button type="submit" class="btn btn-primary"><i class="fa-solid fa-search"></i></button>
            </form>
            <?php if (in_array(session()->get('user_role'), ['admin', 'pemateri'])): ?>
                <a href="<?= base_url('dashboard/add-class') ?>" class="btn btn-danger fw-bold text-nowrap shadow-sm">
                    <i class="fa-solid fa-plus me-1"></i> Tambah Kelas
                </a>
            <?php endif; ?>
        </div>
    </div>

    <!-- Filter Buttons -->
    <div class="d-flex flex-wrap gap-2 mb-4">
        <a href="<?= base_url('classes') ?>" class="btn btn-sm <?= empty($level) && empty($tipe) ? 'btn-danger' : 'btn-outline-secondary' ?>">Semua</a>
        <a href="<?= base_url('classes?level=pemula') ?>" class="btn btn-sm <?= ($level ?? '') === 'pemula' ? 'btn-danger' : 'btn-outline-secondary' ?>">Tingkat Pemula</a>
        <a href="<?= base_url('classes?level=menengah') ?>" class="btn btn-sm <?= ($level ?? '') === 'menengah' ? 'btn-danger' : 'btn-outline-secondary' ?>">Tingkat Menengah</a>
        <a href="<?= base_url('classes?tipe=self_paced') ?>" class="btn btn-sm <?= ($tipe ?? '') === 'self_paced' ? 'btn-danger' : 'btn-outline-secondary' ?>">Belajar Mandiri</a>
        <a href="<?= base_url('classes?tipe=scheduled_cohort') ?>" class="btn btn-sm <?= ($tipe ?? '') === 'scheduled_cohort' ? 'btn-danger' : 'btn-outline-secondary' ?>">Kelas Terjadwal</a>
    </div>

    <!-- Classes Grid -->
    <div class="row g-4">
        <?php if (!empty($classes)): ?>
            <?php 
                $today = date('Y-m-d');
                foreach ($classes as $c): 
                    $isUpcoming = (!empty($c['tgl_mulai']) && $today < $c['tgl_mulai']);
                    $isClosed = (!empty($c['tgl_selesai']) && $today > $c['tgl_selesai']);
                    $isOpen = (!$isUpcoming && !$isClosed);
            ?>
                <div class="col-lg-4 col-md-6">
                    <div class="card h-100 card-hover overflow-hidden shadow-sm border-0">
                        <!-- Sampul Kelas (Thumbnail Gambar atau Fallback Gradient) -->
                        <div class="position-relative overflow-hidden" style="height: 180px; background-color: #0f172a;">
                            <?php if (!empty($c['thumbnail']) && file_exists(FCPATH . $c['thumbnail'])): ?>
                                <img src="<?= base_url(esc($c['thumbnail'])) ?>" alt="<?= esc($c['judul']) ?>" class="w-100 h-100" style="object-fit: cover;">
                            <?php else: ?>
                                <div class="w-100 h-100 d-flex flex-column align-items-center justify-content-center text-white" style="background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);">
                                    <i class="fa-solid fa-graduation-cap fs-1 opacity-75 mb-2"></i>
                                </div>
                            <?php endif; ?>
                            <div class="badge bg-danger position-absolute top-0 end-0 m-3 shadow-sm"><?= strtoupper($c['level']) ?></div>
                            <div class="badge bg-dark bg-opacity-75 position-absolute top-0 start-0 m-3 shadow-sm">
                                <?= ($c['tipe_kelas'] === 'self_paced') ? 'Belajar Mandiri' : 'Kelas Terjadwal' ?>
                            </div>
                        </div>

                        <div class="card-body d-flex flex-column p-4">
                            <!-- Status Periode & Jumlah Peserta -->
                            <div class="d-flex flex-wrap align-items-center justify-content-between gap-1 mb-2">
                                <div>
                                    <?php if ($isUpcoming): ?>
                                        <span class="badge bg-warning text-dark"><i class="fa-solid fa-clock me-1"></i> Buka <?= date('d M Y', strtotime($c['tgl_mulai'])) ?></span>
                                    <?php elseif ($isClosed): ?>
                                        <span class="badge bg-secondary"><i class="fa-solid fa-lock me-1"></i> Ditutup <?= date('d M Y', strtotime($c['tgl_selesai'])) ?></span>
                                    <?php else: ?>
                                        <span class="badge bg-success bg-opacity-10 text-success border border-success">
                                            <i class="fa-solid fa-circle-check me-1"></i> Pendaftaran Buka
                                        </span>
                                    <?php endif; ?>
                                </div>
                                <span class="badge bg-light text-dark border">
                                    <i class="fa-solid fa-users text-primary me-1"></i> <?= (int)($c['total_peserta'] ?? 0) ?> Peserta
                                </span>
                            </div>

                            <!-- Tanggal Berlaku Kelas -->
                            <div class="small text-muted mb-2">
                                <?php if (!empty($c['tgl_mulai']) && !empty($c['tgl_selesai'])): ?>
                                    <i class="fa-solid fa-calendar-days text-danger me-1"></i> <strong>Berlaku:</strong> <?= date('d M Y', strtotime($c['tgl_mulai'])) ?> &ndash; <?= date('d M Y', strtotime($c['tgl_selesai'])) ?>
                                <?php elseif (!empty($c['tgl_mulai'])): ?>
                                    <i class="fa-solid fa-calendar-days text-success me-1"></i> <strong>Mulai:</strong> <?= date('d M Y', strtotime($c['tgl_mulai'])) ?> &bull; <span class="text-success fw-semibold"><i class="fa-solid fa-infinity me-1"></i>Berlaku Selamanya</span>
                                <?php else: ?>
                                    <i class="fa-solid fa-infinity text-success me-1"></i> <strong>Berlaku:</strong> Selamanya (Bebas Waktu)
                                <?php endif; ?>
                            </div>

                            <!-- Relasi Kelas Prasyarat jika ada -->
                            <?php if (!empty($c['prerequisite_judul'])): ?>
                                <div class="mb-2">
                                    <span class="badge bg-warning-subtle text-dark border border-warning-subtle d-inline-block text-truncate" style="max-width: 100%;" title="Prasyarat: <?= esc($c['prerequisite_judul']) ?>">
                                        <i class="fa-solid fa-link text-warning me-1"></i> Wajib Lulus: <?= esc($c['prerequisite_judul']) ?>
                                    </span>
                                </div>
                            <?php endif; ?>

                            <h5 class="card-title fw-bold text-dark mb-2"><?= esc($c['judul']) ?></h5>
                            <p class="card-text text-muted small mb-3">
                                <?= character_limiter(esc($c['deskripsi']), 110) ?>
                            </p>

                            <!-- Instructors -->
                            <div class="mb-3">
                                <small class="text-muted d-block mb-1 fw-semibold">Narasumber Pengajar:</small>
                                <div class="d-flex flex-wrap gap-1">
                                    <?php if (!empty($c['instructors'])): ?>
                                        <?php foreach ($c['instructors'] as $ins): ?>
                                            <a href="<?= base_url('instructors/detail/' . ($ins['user_id'] ?? $ins['id'])) ?>" class="badge bg-light text-dark border text-decoration-none d-inline-flex align-items-center py-1 px-2 hover-shadow" title="Lihat profil <?= esc(format_nama_gelar($ins['nama_lengkap'])) ?>">
                                                <?php if (!empty($ins['foto_profil']) && file_exists(FCPATH . $ins['foto_profil'])): ?>
                                                    <img src="<?= base_url(esc($ins['foto_profil'])) ?>" alt="<?= esc($ins['nama_lengkap']) ?>" class="rounded-circle me-1 object-fit-cover shadow-xs" style="width: 18px; height: 18px;">
                                                <?php else: ?>
                                                    <i class="fa-solid fa-chalkboard-user text-primary me-1"></i>
                                                <?php endif; ?>
                                                <?= esc(format_nama_gelar($ins['nama_lengkap'])) ?>
                                            </a>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <span class="badge bg-light text-muted border">Tim Narasumber</span>
                                    <?php endif; ?>
                                </div>
                            </div>

                            <div class="mt-auto pt-3 border-top d-flex align-items-center justify-content-between">
                                <span class="small text-muted"><i class="fa-solid fa-award text-warning me-1"></i> Batas Lulus: <?= $c['min_passing_grade'] ?></span>
                                <div class="d-flex gap-1">
                                    <?php if (in_array(session()->get('user_role'), ['admin', 'pemateri'])): ?>
                                        <a href="<?= base_url('dashboard/edit-class/' . $c['id']) ?>" class="btn btn-sm btn-outline-warning text-dark" title="Edit Pengaturan Kelas">
                                            <i class="fa-solid fa-pen"></i>
                                        </a>
                                    <?php endif; ?>
                                    <a href="<?= base_url('classes/detail/' . $c['slug']) ?>" class="btn btn-sm btn-primary">
                                        Detail Kelas <i class="fa-solid fa-arrow-right ms-1"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="col-12 text-center py-5">
                <div class="text-muted fs-4 mb-2"><i class="fa-solid fa-circle-question fs-1"></i></div>
                <h5>Tidak ada kelas yang cocok</h5>
                <p class="text-muted">Coba kata kunci pencarian atau filter lainnya.</p>
                <a href="<?= base_url('classes') ?>" class="btn btn-outline-danger">Reset Pencarian</a>
            </div>
        <?php endif; ?>
    </div>
</div>
<?= $this->endSection() ?>
