<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="bg-white border-bottom py-4">
    <div class="container">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
            <div>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb small mb-1">
                        <li class="breadcrumb-item"><a href="<?= base_url('dashboard') ?>" class="text-decoration-none">Dashboard</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Manajemen Peserta</li>
                    </ol>
                </nav>
                <h3 class="fw-bold text-dark mb-0">
                    <i class="fa-solid fa-users text-danger me-2"></i> Daftar Peserta Pembelajaran
                </h3>
                <small class="text-muted">
                    <?php if ($targetClass): ?>
                        Menampilkan peserta khusus untuk kelas: <strong><?= esc($targetClass['judul']) ?></strong>
                    <?php else: ?>
                        Data seluruh akun peserta terdaftar dan riwayat keikutsertaan kelas (Siswa Sekolah, Mahasiswa/Magang, dan Umum)
                    <?php endif; ?>
                </small>
            </div>
            <div class="d-flex gap-2">
                <?php if ($targetClass): ?>
                    <a href="<?= base_url('classroom/' . $targetClass['id']) ?>" class="btn btn-outline-primary btn-sm">
                        <i class="fa-solid fa-arrow-left me-1"></i> Kembali ke Ruang Belajar
                    </a>
                <?php endif; ?>
                <a href="<?= base_url('dashboard') ?>" class="btn btn-outline-secondary btn-sm">
                    <i class="fa-solid fa-gauge me-1"></i> Kembali ke Dashboard
                </a>
            </div>
        </div>
    </div>
</div>

<div class="container py-4">
    <!-- Filter Bar -->
    <div class="card p-3 border-0 shadow-sm mb-4">
        <form action="<?= base_url('dashboard/participants') ?>" method="get" class="row g-3 align-items-center">
            <div class="col-md-5">
                <label class="form-label small fw-bold text-muted mb-1">Pilih Program Kelas:</label>
                <select name="class_id" class="form-select form-select-sm" onchange="this.form.submit()">
                    <option value="">-- Semua Kelas Pembelajaran --</option>
                    <?php foreach ($classes as $c): ?>
                        <option value="<?= $c['id'] ?>" <?= ($selectedClassId == $c['id']) ? 'selected' : '' ?>>
                            <?= esc($c['judul']) ?> (<?= esc($c['kode_kelas']) ?>)
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="col-md-4">
                <label class="form-label small fw-bold text-muted mb-1">Kategori Peserta:</label>
                <select name="kategori" class="form-select form-select-sm" onchange="this.form.submit()">
                    <option value="">-- Semua Segmentasi Kategori --</option>
                    <option value="siswa" <?= ($selectedKategori === 'siswa') ? 'selected' : '' ?>>Siswa Sekolah</option>
                    <option value="mahasiswa_magang" <?= ($selectedKategori === 'mahasiswa_magang') ? 'selected' : '' ?>>Mahasiswa</option>
                    <option value="partai_politik" <?= ($selectedKategori === 'partai_politik') ? 'selected' : '' ?>>Partai Politik</option>
                    <option value="umum" <?= ($selectedKategori === 'umum') ? 'selected' : '' ?>>Masyarakat</option>
                </select>
            </div>

            <div class="col-md-3 d-flex align-items-end gap-2">
                <button type="submit" class="btn btn-primary btn-sm w-100 fw-semibold">
                    <i class="fa-solid fa-filter me-1"></i> Terapkan Filter
                </button>
                <a href="<?= base_url('dashboard/participants') ?>" class="btn btn-outline-secondary btn-sm" title="Reset Filter">
                    <i class="fa-solid fa-rotate-left"></i>
                </a>
            </div>
        </form>
    </div>

    <!-- Ringkasan Statistik Peserta -->
    <?php
        $totalP = count($participants);
        $graduatedP = 0;
        $inProgressP = 0;
        foreach ($participants as $p) {
            if (!empty($p['is_graduated'])) $graduatedP++;
            else $inProgressP++;
        }
    ?>
    <div class="row g-3 mb-4">
        <div class="col-md-4 col-sm-6">
            <div class="card p-3 border-0 shadow-sm d-flex flex-row align-items-center gap-3">
                <div class="rounded-circle bg-primary bg-opacity-10 text-primary p-3 fs-3">
                    <i class="fa-solid fa-user-graduate"></i>
                </div>
                <div>
                    <div class="small text-muted fw-semibold"><?= $targetClass ? 'Peserta di Kelas Ini' : 'Total Akun Peserta Terdaftar' ?></div>
                    <div class="fs-4 fw-bold text-dark"><?= $targetClass ? $totalP : ($totalRegisteredStudents ?? $totalP) ?> Peserta</div>
                </div>
            </div>
        </div>
        <div class="col-md-4 col-sm-6">
            <div class="card p-3 border-0 shadow-sm d-flex flex-row align-items-center gap-3">
                <div class="rounded-circle bg-warning bg-opacity-10 text-warning p-3 fs-3">
                    <i class="fa-solid fa-book-open-reader"></i>
                </div>
                <div>
                    <div class="small text-muted fw-semibold"><?= $targetClass ? 'Sedang Mengikuti Kelas' : 'Total Partisipasi Kelas' ?></div>
                    <div class="fs-4 fw-bold text-dark"><?= $targetClass ? $inProgressP . ' Peserta' : ($totalEnrollments ?? $totalP) . ' Pendaftaran' ?></div>
                </div>
            </div>
        </div>
        <div class="col-md-4 col-sm-12">
            <div class="card p-3 border-0 shadow-sm d-flex flex-row align-items-center gap-3">
                <div class="rounded-circle bg-success bg-opacity-10 text-success p-3 fs-3">
                    <i class="fa-solid fa-award"></i>
                </div>
                <div>
                    <div class="small text-muted fw-semibold">Telah Lulus Sertifikasi</div>
                    <div class="fs-4 fw-bold text-success"><?= $targetClass ? $graduatedP : ($totalGraduated ?? $graduatedP) ?> Peserta</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Ringkasan Statistik Ujian Khusus Kelas Tertentu -->
    <?php if ($targetClass && !empty($examStats)): ?>
        <div class="row g-3 mb-4">
            <div class="col-lg-3 col-sm-6">
                <div class="card h-100 p-3 border-0 shadow-sm rounded-3 border-start border-4 border-danger">
                    <div class="d-flex align-items-center justify-content-between mb-1">
                        <span class="small text-muted fw-bold text-uppercase">Pre-Test Kelas</span>
                        <span class="badge bg-danger bg-opacity-10 text-danger"><i class="fa-solid fa-clipboard-question"></i></span>
                    </div>
                    <div class="d-flex align-items-baseline gap-2 mb-1">
                        <span class="fs-4 fw-bold text-dark"><?= ($examStats['pre_avg'] !== null) ? number_format($examStats['pre_avg'], 1) : '-' ?></span>
                        <small class="text-muted">/ 100 Rata-rata</small>
                    </div>
                    <div class="small text-muted" style="font-size: 0.75rem;">
                        <div>Diikuti: <strong><?= $examStats['pre_count'] ?></strong> &bull; Max: <strong><?= $examStats['pre_max'] !== null ? number_format($examStats['pre_max'], 0) : '-' ?></strong> &bull; Min: <strong><?= $examStats['pre_min'] !== null ? number_format($examStats['pre_min'], 0) : '-' ?></strong></div>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-sm-6">
                <div class="card h-100 p-3 border-0 shadow-sm rounded-3 border-start border-4 border-success">
                    <div class="d-flex align-items-center justify-content-between mb-1">
                        <span class="small text-muted fw-bold text-uppercase">Post-Test Kelas</span>
                        <span class="badge bg-success bg-opacity-10 text-success"><i class="fa-solid fa-award"></i></span>
                    </div>
                    <div class="d-flex align-items-baseline gap-2 mb-1">
                        <span class="fs-4 fw-bold text-success"><?= ($examStats['post_avg'] !== null) ? number_format($examStats['post_avg'], 1) : '-' ?></span>
                        <small class="text-muted">/ 100 Rata-rata</small>
                    </div>
                    <div class="small text-muted" style="font-size: 0.75rem;">
                        <div>Diikuti: <strong><?= $examStats['post_count'] ?></strong> &bull; Max: <strong><?= $examStats['post_max'] !== null ? number_format($examStats['post_max'], 0) : '-' ?></strong> &bull; Min: <strong><?= $examStats['post_min'] !== null ? number_format($examStats['post_min'], 0) : '-' ?></strong></div>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-sm-6">
                <div class="card h-100 p-3 border-0 shadow-sm rounded-3 border-start border-4 border-primary">
                    <div class="d-flex align-items-center justify-content-between mb-1">
                        <span class="small text-muted fw-bold text-uppercase">Tingkat Kelulusan</span>
                        <span class="badge bg-primary bg-opacity-10 text-primary"><i class="fa-solid fa-graduation-cap"></i></span>
                    </div>
                    <div class="d-flex align-items-baseline gap-2 mb-1">
                        <span class="fs-4 fw-bold text-primary"><?= number_format($examStats['pass_rate'] ?? 0, 1) ?>%</span>
                        <small class="text-muted">Lulus Post-Test</small>
                    </div>
                    <div class="small text-muted" style="font-size: 0.75rem;">
                        <div>Lulus: <strong class="text-success"><?= $examStats['graduated_count'] ?></strong> &bull; Belum: <strong><?= max(0, $examStats['total_enrolled'] - $examStats['graduated_count']) ?></strong></div>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-sm-6">
                <div class="card h-100 p-3 border-0 shadow-sm rounded-3 border-start border-4 border-warning">
                    <div class="d-flex align-items-center justify-content-between mb-1">
                        <span class="small text-muted fw-bold text-uppercase">Peningkatan (Gain)</span>
                        <span class="badge bg-warning bg-opacity-10 text-dark"><i class="fa-solid fa-arrow-trend-up"></i></span>
                    </div>
                    <div class="d-flex align-items-baseline gap-2 mb-1">
                        <span class="fs-4 fw-bold text-dark"><?= ($examStats['avg_gain'] !== null) ? (($examStats['avg_gain'] > 0 ? '+' : '') . number_format($examStats['avg_gain'], 1)) : '-' ?></span>
                        <small class="text-muted">Poin Rata-rata</small>
                    </div>
                    <div class="small text-muted" style="font-size: 0.75rem;">
                        <div>Evaluasi kenaikan pemahaman dari Pre ke Post.</div>
                    </div>
                </div>
            </div>
        </div>
    <?php endif; ?>

    <!-- Tabel Daftar Peserta -->
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white py-3 border-bottom d-flex justify-content-between align-items-center">
            <h6 class="fw-bold mb-0 text-dark">
                <i class="fa-solid fa-table-list text-primary me-2"></i> Rincian Data Peserta &amp; Riwayat Belajar
            </h6>
            <span class="badge bg-light text-dark border"><?= $totalP ?> Data Ditemukan</span>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light small">
                    <tr>
                        <th style="width: 50px;">No</th>
                        <th>Data Peserta</th>
                        <th>Segmentasi &amp; Asal Instansi</th>
                        <th><?= $targetClass ? 'Tgl Bergabung' : 'Tgl Registrasi' ?></th>
                        <?php if ($targetClass): ?>
                            <th>Progres Belajar</th>
                            <th class="text-center" style="min-width: 95px;">Pre-Test</th>
                            <th class="text-center" style="min-width: 105px;">Post-Test</th>
                            <th class="text-center" style="min-width: 85px;">Gain</th>
                        <?php else: ?>
                            <th>Partisipasi Kelas</th>
                        <?php endif; ?>
                        <th>Status Kelulusan</th>
                        <th class="text-end" style="min-width: 100px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($participants)): ?>
                        <?php foreach ($participants as $idx => $row): ?>
                            <tr>
                                <td class="text-muted small"><?= $idx + 1 ?></td>
                                <td>
                                    <div class="fw-bold text-dark"><?= esc($row['nama_lengkap']) ?></div>
                                    <small class="text-muted"><i class="fa-solid fa-envelope me-1"></i> <?= esc($row['email']) ?></small>
                                    <?php if (!empty($row['no_telepon'])): ?>
                                        <small class="text-muted d-block"><i class="fa-solid fa-phone me-1"></i> <?= esc($row['no_telepon']) ?></small>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <span class="badge badge-<?= esc($row['kategori_peserta']) ?> mb-1">
                                        <?= ($row['kategori_peserta'] === 'mahasiswa_magang') ? 'Mahasiswa' : (($row['kategori_peserta'] === 'siswa') ? 'Siswa Sekolah' : (($row['kategori_peserta'] === 'partai_politik') ? 'Partai Politik' : 'Masyarakat')) ?>
                                    </span>
                                    <div class="small text-secondary"><?= esc($row['instansi'] ?: '-') ?></div>
                                </td>

                                <td class="small text-muted">
                                    <?php if ($targetClass && !empty($row['tgl_enroll'])): ?>
                                        <?= date('d/m/Y', strtotime($row['tgl_enroll'])) ?>
                                    <?php elseif (!empty($row['tgl_daftar_akun'])): ?>
                                        <?= date('d/m/Y', strtotime($row['tgl_daftar_akun'])) ?>
                                    <?php else: ?>
                                        -
                                    <?php endif; ?>
                                </td>

                                <?php if ($targetClass): ?>
                                    <td style="min-width: 130px;">
                                        <div class="d-flex align-items-center gap-2">
                                            <div class="progress flex-grow-1" style="height: 7px;">
                                                <div class="progress-bar <?= ($row['progress_persen'] ?? 0) == 100 ? 'bg-success' : 'bg-primary' ?>" role="progressbar" style="width: <?= $row['progress_persen'] ?? 0 ?>%"></div>
                                            </div>
                                            <span class="small fw-bold"><?= $row['progress_persen'] ?? 0 ?>%</span>
                                        </div>
                                        <small class="text-muted" style="font-size: 0.75rem;">Status: <?= esc($row['status_belajar'] ?? 'enrolled') ?></small>
                                    </td>

                                    <?php
                                        $pre = $row['pre_test_score'];
                                        $post = $row['post_test_score'];
                                        $gain = ($pre !== null && $post !== null) ? ((float)$post - (float)$pre) : null;
                                        $isPass = (!empty($row['is_graduated']) || ($post !== null && (float)$post >= (float)($targetClass['min_passing_grade'] ?? 70)));
                                    ?>
                                    <td class="text-center">
                                        <?php if ($pre !== null): ?>
                                            <span class="badge bg-light text-dark border fw-bold fs-6"><?= number_format($pre, 0) ?></span>
                                        <?php else: ?>
                                            <span class="badge bg-secondary bg-opacity-10 text-muted border">Belum</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="text-center">
                                        <?php if ($post !== null): ?>
                                            <span class="badge <?= $isPass ? 'bg-success' : 'bg-danger' ?> fw-bold fs-6"><?= number_format($post, 0) ?></span>
                                        <?php else: ?>
                                            <span class="badge bg-secondary bg-opacity-10 text-muted border">Belum</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="text-center">
                                        <?php if ($gain !== null): ?>
                                            <span class="badge <?= $gain >= 0 ? 'bg-success-subtle text-success border border-success' : 'bg-danger-subtle text-danger border border-danger' ?> fw-bold">
                                                <?= ($gain > 0 ? '+' : '') . number_format($gain, 0) ?>
                                            </span>
                                        <?php else: ?>
                                            <span class="text-muted small">-</span>
                                        <?php endif; ?>
                                    </td>

                                    <td>
                                        <?php if (!empty($row['is_graduated'])): ?>
                                            <span class="badge bg-success"><i class="fa-solid fa-circle-check me-1"></i> LULUS</span>
                                        <?php else: ?>
                                            <span class="badge bg-secondary"><i class="fa-solid fa-hourglass-half me-1"></i> Belum Lulus</span>
                                        <?php endif; ?>
                                    </td>
                                <?php else: ?>
                                    <td>
                                        <?php if (!empty($row['total_kelas']) && $row['total_kelas'] > 0): ?>
                                            <span class="badge bg-primary-subtle text-primary border border-primary-subtle fw-semibold">
                                                <i class="fa-solid fa-book-bookmark me-1"></i> <?= $row['total_kelas'] ?> Kelas Diikuti
                                            </span>
                                        <?php else: ?>
                                            <span class="badge bg-light text-muted border">
                                                <i class="fa-solid fa-clock me-1"></i> Belum Mengikuti Kelas
                                            </span>
                                        <?php endif; ?>
                                    </td>

                                    <td>
                                        <?php if (!empty($row['total_lulus']) && $row['total_lulus'] > 0): ?>
                                            <span class="badge bg-success-subtle text-success border border-success fw-semibold">
                                                <i class="fa-solid fa-certificate me-1"></i> <?= $row['total_lulus'] ?> Kelas Lulus
                                            </span>
                                        <?php elseif (!empty($row['total_kelas']) && $row['total_kelas'] > 0): ?>
                                            <span class="badge bg-warning-subtle text-warning border border-warning fw-semibold">
                                                <i class="fa-solid fa-hourglass-half me-1"></i> Sedang Belajar
                                            </span>
                                        <?php else: ?>
                                            <span class="badge bg-light text-muted border">Akun Baru</span>
                                        <?php endif; ?>
                                    </td>
                                <?php endif; ?>

                                <td class="text-end">
                                    <a href="<?= base_url('dashboard/participant-detail/' . $row['user_id']) ?>" class="btn btn-sm btn-outline-primary fw-semibold px-3" title="Lihat Profil &amp; Riwayat Kelas Peserta">
                                        <i class="fa-solid fa-circle-info me-1"></i> Detail
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="<?= $targetClass ? 10 : 7 ?>" class="text-center py-4 text-muted">
                                <i class="fa-solid fa-users-slash fs-3 d-block mb-2 text-secondary"></i>
                                Belum ada peserta terdaftar dengan kriteria filter yang dipilih.
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
