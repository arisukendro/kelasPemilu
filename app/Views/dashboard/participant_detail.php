<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="bg-white border-bottom py-4">
    <div class="container">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
            <div>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb small mb-1">
                        <li class="breadcrumb-item"><a href="<?= base_url('dashboard') ?>" class="text-decoration-none">Dashboard</a></li>
                        <li class="breadcrumb-item"><a href="<?= base_url('dashboard/participants') ?>" class="text-decoration-none">Manajemen Peserta</a></li>
                        <li class="breadcrumb-item active" aria-current="page"><?= esc($student['nama_lengkap']) ?></li>
                    </ol>
                </nav>
                <h3 class="fw-bold text-dark mb-0">
                    <i class="fa-solid fa-id-card text-danger me-2"></i> Detail Informasi Peserta
                </h3>
                <small class="text-muted">Profil akun dan rekam jejak keikutsertaan kelas pembelajaran</small>
            </div>
            <div>
                <a href="<?= base_url('dashboard/participants') ?>" class="btn btn-outline-secondary btn-sm">
                    <i class="fa-solid fa-arrow-left me-1"></i> Kembali ke Daftar Peserta
                </a>
            </div>
        </div>
    </div>
</div>

<div class="container py-4">
    <!-- Profil & Kartu Statistik Peserta -->
    <div class="row g-4 mb-4">
        <!-- Kartu Identitas Peserta -->
        <div class="col-lg-5">
            <div class="card p-4 border-0 shadow-sm h-100 rounded-3">
                <div class="d-flex align-items-start gap-3 mb-3">
                    <div class="rounded-circle bg-danger bg-opacity-10 text-danger p-3 fs-2 d-flex align-items-center justify-content-center" style="width: 65px; height: 65px; flex-shrink: 0;">
                        <i class="fa-solid fa-user-graduate"></i>
                    </div>
                    <div>
                        <h5 class="fw-bold text-dark mb-1"><?= esc($student['nama_lengkap']) ?></h5>
                        <span class="badge badge-<?= esc($student['kategori_peserta']) ?> mb-2">
                            <?= ($student['kategori_peserta'] === 'mahasiswa_magang') ? 'Mahasiswa' : (($student['kategori_peserta'] === 'siswa') ? 'Siswa Sekolah' : (($student['kategori_peserta'] === 'partai_politik') ? 'Partai Politik' : 'Masyarakat Umum')) ?>
                        </span>
                        <div class="small text-muted"><i class="fa-solid fa-building me-1"></i> <?= esc($student['instansi'] ?: 'Instansi Belum Diisi') ?></div>
                    </div>
                </div>

                <hr class="my-2">

                <div class="small d-flex flex-column gap-2 mt-2">
                    <div class="d-flex justify-content-between">
                        <span class="text-muted"><i class="fa-solid fa-envelope me-1 text-secondary"></i> Alamat Email:</span>
                        <span class="fw-semibold text-dark"><?= esc($student['email']) ?></span>
                    </div>
                    <div class="d-flex justify-content-between">
                        <span class="text-muted"><i class="fa-solid fa-phone me-1 text-secondary"></i> Nomor Telepon / WA:</span>
                        <span class="fw-semibold text-dark"><?= esc($student['no_telepon'] ?: '-') ?></span>
                    </div>
                    <div class="d-flex justify-content-between">
                        <span class="text-muted"><i class="fa-solid fa-calendar-check me-1 text-secondary"></i> Terdaftar Sejak:</span>
                        <span class="fw-semibold text-dark"><?= !empty($student['created_at']) ? date('d F Y', strtotime($student['created_at'])) : '-' ?></span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Ringkasan Capaian Belajar -->
        <div class="col-lg-7">
            <div class="row g-3 h-100">
                <div class="col-sm-6">
                    <div class="card p-3 border-0 shadow-sm rounded-3 h-100 border-start border-4 border-primary d-flex flex-row align-items-center gap-3">
                        <div class="rounded-circle bg-primary bg-opacity-10 text-primary p-3 fs-3">
                            <i class="fa-solid fa-book-bookmark"></i>
                        </div>
                        <div>
                            <div class="small text-muted fw-semibold">Kelas yang Diikuti</div>
                            <div class="fs-4 fw-bold text-dark"><?= $totalClasses ?> Program</div>
                            <div class="text-secondary small" style="font-size: 0.75rem;">Total kelas aktif &amp; selesai</div>
                        </div>
                    </div>
                </div>

                <div class="col-sm-6">
                    <div class="card p-3 border-0 shadow-sm rounded-3 h-100 border-start border-4 border-success d-flex flex-row align-items-center gap-3">
                        <div class="rounded-circle bg-success bg-opacity-10 text-success p-3 fs-3">
                            <i class="fa-solid fa-award"></i>
                        </div>
                        <div>
                            <div class="small text-muted fw-semibold">Kelulusan Resmi</div>
                            <div class="fs-4 fw-bold text-success"><?= $totalGraduated ?> Kelas</div>
                            <div class="text-secondary small" style="font-size: 0.75rem;">Lulus post-test &amp; evaluasi</div>
                        </div>
                    </div>
                </div>

                <div class="col-sm-6">
                    <div class="card p-3 border-0 shadow-sm rounded-3 h-100 border-start border-4 border-warning d-flex flex-row align-items-center gap-3">
                        <div class="rounded-circle bg-warning bg-opacity-10 text-warning p-3 fs-3">
                            <i class="fa-solid fa-certificate"></i>
                        </div>
                        <div>
                            <div class="small text-muted fw-semibold">Sertifikat Diterbitkan</div>
                            <div class="fs-4 fw-bold text-dark"><?= $totalCertificates ?> Sertifikat</div>
                            <div class="text-secondary small" style="font-size: 0.75rem;">Dokumen digital sah ber-QR</div>
                        </div>
                    </div>
                </div>

                <div class="col-sm-6">
                    <div class="card p-3 border-0 shadow-sm rounded-3 h-100 border-start border-4 border-danger d-flex flex-row align-items-center gap-3">
                        <div class="rounded-circle bg-danger bg-opacity-10 text-danger p-3 fs-3">
                            <i class="fa-solid fa-chart-line"></i>
                        </div>
                        <div>
                            <div class="small text-muted fw-semibold">Rata-rata Post-Test</div>
                            <div class="fs-4 fw-bold text-danger"><?= ($avgPostScore !== null) ? number_format($avgPostScore, 1) : '-' ?></div>
                            <div class="text-secondary small" style="font-size: 0.75rem;">Skor evaluasi akhir peserta</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Tabel Daftar Kelas yang Diikuti Peserta -->
    <div class="card border-0 shadow-sm rounded-3">
        <div class="card-header bg-white py-3 border-bottom d-flex justify-content-between align-items-center">
            <div>
                <h5 class="fw-bold mb-0 text-dark">
                    <i class="fa-solid fa-graduation-cap text-danger me-2"></i> Kelas yang Diikuti Peserta
                </h5>
                <small class="text-muted">Pilih kelas di bawah untuk melakukan supervisi ruang belajar dan pemantauan capaian belajar peserta</small>
            </div>
            <span class="badge bg-light text-dark border"><?= $totalClasses ?> Kelas Terdaftar</span>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light small">
                    <tr>
                        <th style="width: 50px;">No</th>
                        <th>Program Pembelajaran</th>
                        <th>Tgl Bergabung</th>
                        <th>Progres Belajar</th>
                        <th class="text-center" style="min-width: 90px;">Pre-Test</th>
                        <th class="text-center" style="min-width: 95px;">Post-Test</th>
                        <th class="text-center" style="min-width: 80px;">Gain</th>
                        <th>Status Kelulusan</th>
                        <th>Sertifikat</th>
                        <th class="text-end" style="min-width: 170px;">Aksi Supervisi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($enrolledClasses)): ?>
                        <?php foreach ($enrolledClasses as $idx => $c): ?>
                            <?php
                                $pre = $c['pre_test_score'];
                                $post = $c['post_test_score'];
                                $gain = ($pre !== null && $post !== null) ? ((float)$post - (float)$pre) : null;
                                $isPass = (!empty($c['is_graduated']) || ($post !== null && (float)$post >= (float)($c['min_passing_grade'] ?? 70)));
                            ?>
                            <tr>
                                <td class="text-muted small"><?= $idx + 1 ?></td>
                                <td>
                                    <div class="fw-bold text-dark"><?= esc($c['class_title']) ?></div>
                                    <div class="d-flex align-items-center gap-1 mt-1">
                                        <span class="badge bg-light text-secondary border" style="font-size: 0.72rem;"><?= esc($c['kode_kelas']) ?></span>
                                        <span class="badge bg-secondary-subtle text-secondary" style="font-size: 0.72rem;"><?= esc(ucfirst($c['level'] ?? 'Umum')) ?></span>
                                    </div>
                                </td>
                                <td class="small text-muted">
                                    <?= !empty($c['tgl_enroll']) ? date('d/m/Y', strtotime($c['tgl_enroll'])) : '-' ?>
                                </td>
                                <td style="min-width: 130px;">
                                    <div class="d-flex align-items-center gap-2">
                                        <div class="progress flex-grow-1" style="height: 7px;">
                                            <div class="progress-bar <?= ($c['progress_persen'] ?? 0) == 100 ? 'bg-success' : 'bg-primary' ?>" role="progressbar" style="width: <?= $c['progress_persen'] ?? 0 ?>%"></div>
                                        </div>
                                        <span class="small fw-bold"><?= $c['progress_persen'] ?? 0 ?>%</span>
                                    </div>
                                    <small class="text-muted" style="font-size: 0.75rem;">Status: <?= esc($c['status_belajar'] ?? 'enrolled') ?></small>
                                </td>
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
                                    <?php if (!empty($c['is_graduated'])): ?>
                                        <span class="badge bg-success"><i class="fa-solid fa-circle-check me-1"></i> LULUS</span>
                                    <?php else: ?>
                                        <span class="badge bg-secondary"><i class="fa-solid fa-hourglass-half me-1"></i> Belum Lulus</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php if (!empty($c['certificate_id'])): ?>
                                        <a href="<?= base_url('certificate/view/' . $c['certificate_id']) ?>" target="_blank" class="btn btn-sm btn-outline-success fw-semibold" title="Lihat Sertifikat Digital">
                                            <i class="fa-solid fa-certificate me-1"></i> Sertifikat
                                        </a>
                                    <?php else: ?>
                                        <span class="text-muted small">Belum Terbit</span>
                                    <?php endif; ?>
                                </td>
                                <td class="text-end">
                                    <a href="<?= base_url('classroom/' . $c['class_id'] . '?user_id=' . $student['id']) ?>" class="btn btn-sm btn-primary fw-semibold shadow-sm" title="Supervisi Ruang Belajar untuk Peserta Ini">
                                        <i class="fa-solid fa-chalkboard-user me-1"></i> Buka Kelas (Supervisi)
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="10" class="text-center py-5 text-muted">
                                <i class="fa-solid fa-book-open-reader fs-2 d-block mb-2 text-secondary"></i>
                                Peserta ini belum mendaftar pada kelas pembelajaran manapun.
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?= $this->endSection() ?>