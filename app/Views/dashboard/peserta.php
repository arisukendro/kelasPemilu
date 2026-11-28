<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<?php
$indoMonths = [1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April', 5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus', 9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'];
$formatTglIndo = function ($dateStr) use ($indoMonths) {
    if (empty($dateStr)) return '-';
    $t = strtotime($dateStr);
    return date('j', $t) . ' ' . $indoMonths[(int)date('n', $t)] . ' ' . date('Y', $t);
};

$today = date('Y-m-d');
$activeEnrollments = [];
$endedEnrollments = [];
$certByClass = [];

if (!empty($certificates)) {
    foreach ($certificates as $c) {
        $certByClass[$c['class_id']] = $c;
    }
}

if (!empty($enrollments)) {
    foreach ($enrollments as $enr) {
        $tglSelesai = $enr['class_tgl_selesai'] ?? null;
        $isEnded = (!empty($tglSelesai) && strtotime($tglSelesai) < strtotime($today));
        if ($isEnded) {
            $endedEnrollments[] = $enr;
        } else {
            $activeEnrollments[] = $enr;
        }
    }
}
?>

<div class="bg-white border-bottom py-4">
    <div class="container">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-2">
            <div>
                <span class="badge badge-<?= esc($user['kategori_peserta']) ?> mb-1">
                    Peserta: <?= ($user['kategori_peserta'] === 'mahasiswa_magang') ? 'Mahasiswa' : (($user['kategori_peserta'] === 'siswa') ? 'Siswa Sekolah' : (($user['kategori_peserta'] === 'partai_politik') ? 'Partai Politik' : 'Masyarakat')) ?>
                </span>
                <h3 class="fw-bold mb-0 text-dark">Halo, <?= esc($user['nama_lengkap']) ?>!</h3>
                <small class="text-muted"><?= esc($user['instansi'] ?: 'Peserta Kelas Pemilu') ?></small>
            </div>
            <div class="d-flex flex-wrap gap-2">
                <a href="<?= base_url('auth/profile') ?>" class="btn btn-outline-secondary fw-semibold">
                    <i class="fa-solid fa-user-pen me-1"></i> Edit Profil
                </a>
                <a href="<?= base_url('classes') ?>" class="btn btn-primary fw-semibold">
                    <i class="fa-solid fa-graduation-cap me-1"></i> Tambah Kelas Baru
                </a>
            </div>
        </div>
    </div>
</div>

<div class="container py-4">
    <!-- Stats Cards -->
    <div class="row g-3 mb-4">
        <div class="col-6 col-md-3">
            <div class="card p-3 border-0 shadow-sm d-flex flex-row align-items-center gap-3">
                <div class="p-3 bg-primary bg-opacity-10 text-primary rounded-3">
                    <i class="fa-solid fa-book fs-3"></i>
                </div>
                <div>
                    <div class="small text-muted fw-semibold">Total Kelas</div>
                    <div class="fs-4 fw-bold text-dark"><?= count($enrollments) ?></div>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card p-3 border-0 shadow-sm d-flex flex-row align-items-center gap-3">
                <div class="p-3 bg-info bg-opacity-10 text-info rounded-3">
                    <i class="fa-solid fa-circle-play fs-3"></i>
                </div>
                <div>
                    <div class="small text-muted fw-semibold">Kelas Berlangsung</div>
                    <div class="fs-4 fw-bold text-info"><?= count($activeEnrollments) ?></div>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card p-3 border-0 shadow-sm d-flex flex-row align-items-center gap-3">
                <div class="p-3 bg-secondary bg-opacity-10 text-secondary rounded-3">
                    <i class="fa-solid fa-clock-rotate-left fs-3"></i>
                </div>
                <div>
                    <div class="small text-muted fw-semibold">Telah Berakhir</div>
                    <div class="fs-4 fw-bold text-secondary"><?= count($endedEnrollments) ?></div>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card p-3 border-0 shadow-sm d-flex flex-row align-items-center gap-3">
                <div class="p-3 bg-success bg-opacity-10 text-success rounded-3">
                    <i class="fa-solid fa-award fs-3"></i>
                </div>
                <div>
                    <div class="small text-muted fw-semibold">Sertifikat Diraih</div>
                    <div class="fs-4 fw-bold text-success"><?= count($certificates) ?></div>
                </div>
            </div>
        </div>
    </div>

    <!-- Kelas Saya with Tabs -->
    <div class="card p-4 border-0 shadow-sm mb-4">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-2 mb-3">
            <h5 class="fw-bold mb-0 d-flex align-items-center gap-2">
                <i class="fa-solid fa-chalkboard-user text-danger"></i> Kelas Pembelajaran Saya
            </h5>
            <ul class="nav nav-pills" id="classTabs" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link active py-1 px-3 small fw-semibold" id="all-tab" data-bs-toggle="pill" data-bs-target="#pills-all" type="button" role="tab">
                        Semua (<?= count($enrollments) ?>)
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link py-1 px-3 small fw-semibold" id="active-tab" data-bs-toggle="pill" data-bs-target="#pills-active" type="button" role="tab">
                        Berlangsung (<?= count($activeEnrollments) ?>)
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link py-1 px-3 small fw-semibold" id="ended-tab" data-bs-toggle="pill" data-bs-target="#pills-ended" type="button" role="tab">
                        Telah Berakhir (<?= count($endedEnrollments) ?>)
                    </button>
                </li>
            </ul>
        </div>

        <?php
        // Helper renderer card kelas
        $renderClassCard = function($enr) use ($today, $certByClass, $formatTglIndo) {
            $tglSelesai = $enr['class_tgl_selesai'] ?? null;
            $tglMulai = $enr['class_tgl_mulai'] ?? null;
            $diffDays = null;
            $statusMasaAktif = 'unlimited';
            
            if (!empty($tglSelesai)) {
                $diffDays = (int) round((strtotime($tglSelesai) - strtotime($today)) / 86400);
                if ($diffDays < 0) {
                    $statusMasaAktif = 'ended';
                } elseif ($diffDays <= 3) {
                    $statusMasaAktif = 'urgent';
                } elseif ($diffDays <= 7) {
                    $statusMasaAktif = 'warning';
                } else {
                    $statusMasaAktif = 'active';
                }
            }

            $cert = $certByClass[$enr['class_id']] ?? null;
            ?>
            <div class="col-md-6">
                <div class="p-3 border rounded-3 <?= ($statusMasaAktif === 'ended') ? 'bg-light bg-opacity-75 border-secondary border-opacity-25' : 'bg-light' ?> h-100 d-flex flex-column justify-content-between position-relative">
                    <div>
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="badge bg-danger"><?= strtoupper($enr['level']) ?></span>
                            <div>
                                <?php if ($statusMasaAktif === 'ended'): ?>
                                    <span class="badge bg-secondary me-1"><i class="fa-solid fa-lock me-1"></i> Berakhir</span>
                                <?php endif; ?>
                                <span class="badge bg-secondary"><?= ucfirst(str_replace('_', ' ', $enr['status_belajar'])) ?></span>
                            </div>
                        </div>
                        <h6 class="fw-bold text-dark mb-2"><?= esc($enr['judul']) ?></h6>
                        
                        <!-- Informasi Jadwal & Masa Aktif Kelas -->
                        <div class="mb-3 p-2 rounded-2 <?= ($statusMasaAktif === 'ended') ? 'bg-secondary bg-opacity-10 border border-secondary border-opacity-25' : (($statusMasaAktif === 'urgent' || $statusMasaAktif === 'warning') ? 'bg-warning bg-opacity-10 border border-warning border-opacity-50' : 'bg-white border') ?>">
                            <div class="d-flex align-items-center justify-content-between small">
                                <span class="text-muted fw-semibold">
                                    <i class="fa-regular fa-calendar-check <?= ($statusMasaAktif === 'ended') ? 'text-secondary' : (($statusMasaAktif === 'urgent') ? 'text-danger' : 'text-primary') ?> me-1"></i>
                                    Masa Aktif:
                                </span>
                                <?php if (!empty($tglSelesai)): ?>
                                    <?php if ($statusMasaAktif === 'ended'): ?>
                                        <span class="badge bg-secondary text-white">
                                            <i class="fa-solid fa-clock-rotate-left me-1"></i> Kelas Telah Berakhir
                                        </span>
                                    <?php elseif ($statusMasaAktif === 'urgent'): ?>
                                        <span class="badge bg-danger text-white">
                                            <i class="fa-solid fa-triangle-exclamation me-1"></i> Sisa <?= $diffDays ?> Hari Lagi!
                                        </span>
                                    <?php elseif ($statusMasaAktif === 'warning'): ?>
                                        <span class="badge bg-warning text-dark">
                                            <i class="fa-solid fa-clock me-1"></i> Sisa <?= $diffDays ?> Hari
                                        </span>
                                    <?php else: ?>
                                        <span class="badge bg-success bg-opacity-10 text-success border border-success">
                                            <i class="fa-solid fa-circle-check me-1"></i> Sisa <?= $diffDays ?> Hari
                                        </span>
                                    <?php endif; ?>
                                <?php else: ?>
                                    <span class="badge bg-secondary bg-opacity-10 text-secondary border">
                                        <i class="fa-solid fa-infinity me-1"></i> Belajar Mandiri
                                    </span>
                                <?php endif; ?>
                            </div>
                            <?php if (!empty($tglSelesai)): ?>
                                <div class="mt-1 d-flex justify-content-between text-muted" style="font-size: 0.75rem;">
                                    <span>Mulai: <?= !empty($tglMulai) ? $formatTglIndo($tglMulai) : $formatTglIndo($enr['tgl_enroll']) ?></span>
                                    <span>Batas Akhir: <strong class="<?= ($statusMasaAktif === 'urgent') ? 'text-danger' : (($statusMasaAktif === 'ended') ? 'text-secondary' : 'text-dark') ?>"><?= $formatTglIndo($tglSelesai) ?></strong></span>
                                </div>
                            <?php endif; ?>
                        </div>

                        <div class="mb-3">
                            <div class="d-flex justify-content-between small text-muted mb-1">
                                <span>Progres Belajar:</span>
                                <strong><?= $enr['progress_persen'] ?>%</strong>
                            </div>
                            <div class="progress" style="height: 8px;">
                                <div class="progress-bar <?= ($statusMasaAktif === 'ended') ? 'bg-secondary' : 'progress-bar-custom' ?>" style="width: <?= $enr['progress_persen'] ?>%;"></div>
                            </div>
                        </div>
                    </div>

                    <div class="d-flex flex-wrap justify-content-between align-items-center pt-2 border-top gap-2">
                        <span class="small text-muted">
                            <?php if ($enr['post_test_score'] !== null): ?>
                                Nilai Post-Test: <strong><?= $enr['post_test_score'] ?></strong>
                            <?php else: ?>
                                Belum Post-Test
                            <?php endif; ?>
                        </span>

                        <div class="d-flex gap-2">
                            <?php if ($cert): ?>
                                <a href="<?= base_url('certificate/view/' . $cert['id']) ?>" class="btn btn-sm btn-success fw-semibold" target="_blank" title="Buka Sertifikat Kelulusan">
                                    <i class="fa-solid fa-award me-1"></i> Sertifikat
                                </a>
                            <?php endif; ?>

                            <?php if ($statusMasaAktif === 'ended'): ?>
                                <a href="<?= base_url('classroom/' . $enr['class_id']) ?>" class="btn btn-sm btn-outline-secondary fw-semibold">
                                    <i class="fa-solid fa-box-archive me-1"></i> Arsip Materi
                                </a>
                            <?php else: ?>
                                <a href="<?= base_url('classroom/' . $enr['class_id']) ?>" class="btn btn-sm btn-primary fw-semibold">
                                    Lanjut Belajar <i class="fa-solid fa-arrow-right ms-1"></i>
                                </a>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
            <?php
        };
        ?>

        <?php if (!empty($enrollments)): ?>
            <div class="tab-content" id="classTabContent">
                <!-- Tab Semua Kelas -->
                <div class="tab-pane fade show active" id="pills-all" role="tabpanel">
                    <div class="row g-3">
                        <?php foreach ($enrollments as $enr) $renderClassCard($enr); ?>
                    </div>
                </div>

                <!-- Tab Kelas Berlangsung -->
                <div class="tab-pane fade" id="pills-active" role="tabpanel">
                    <?php if (!empty($activeEnrollments)): ?>
                        <div class="row g-3">
                            <?php foreach ($activeEnrollments as $enr) $renderClassCard($enr); ?>
                        </div>
                    <?php else: ?>
                        <div class="text-center py-4 text-muted">
                            <i class="fa-solid fa-circle-info fs-3 mb-2 d-block text-secondary"></i>
                            Tidak ada kelas yang sedang aktif. Silakan pilih kelas baru di katalog.
                        </div>
                    <?php endif; ?>
                </div>

                <!-- Tab Kelas Telah Berakhir -->
                <div class="tab-pane fade" id="pills-ended" role="tabpanel">
                    <?php if (!empty($endedEnrollments)): ?>
                        <div class="row g-3">
                            <?php foreach ($endedEnrollments as $enr) $renderClassCard($enr); ?>
                        </div>
                    <?php else: ?>
                        <div class="text-center py-4 text-muted">
                            <i class="fa-solid fa-circle-check fs-3 mb-2 d-block text-success"></i>
                            Tidak ada kelas yang telah berakhir. Semua kelas Anda masih dalam jadwal aktif.
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        <?php else: ?>
            <div class="text-center py-4">
                <p class="text-muted mb-3">Anda belum mengikuti kelas kepemiluan apa pun.</p>
                <a href="<?= base_url('classes') ?>" class="btn btn-outline-danger">Pilih Kelas Sekarang</a>
            </div>
        <?php endif; ?>
    </div>

    <!-- Sertifikat Saya -->
    <?php if (!empty($certificates)): ?>
        <div class="card p-4 border-0 shadow-sm">
            <h5 class="fw-bold mb-3 d-flex align-items-center gap-2">
                <i class="fa-solid fa-award text-warning"></i> Sertifikat Kelulusan
            </h5>
            <div class="list-group list-group-flush">
                <?php foreach ($certificates as $cert): ?>
                    <div class="list-group-item d-flex justify-content-between align-items-center px-0">
                        <div>
                            <h6 class="mb-1 fw-bold text-dark"><?= esc($cert['judul']) ?></h6>
                            <div class="small text-muted">
                                No: <strong><?= esc($cert['nomor_sertifikat']) ?></strong> &bull; Terbit: <?= $formatTglIndo($cert['tgl_terbit']) ?>
                            </div>
                        </div>
                        <a href="<?= base_url('certificate/view/' . $cert['id']) ?>" class="btn btn-sm btn-outline-success" target="_blank">
                            <i class="fa-solid fa-certificate me-1"></i> Buka Sertifikat
                        </a>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    <?php endif; ?>
</div>
<?= $this->endSection() ?>
