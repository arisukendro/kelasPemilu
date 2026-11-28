<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="bg-white border-bottom py-4">
    <div class="container">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
            <div>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb small mb-1">
                        <li class="breadcrumb-item"><a href="<?= base_url('dashboard') ?>" class="text-decoration-none">Dashboard</a></li>
                        <?php if (!empty($hasUserIdParam) && !empty($viewingStudent)): ?>
                            <li class="breadcrumb-item"><a href="<?= base_url('dashboard/participants') ?>" class="text-decoration-none">Manajemen Peserta</a></li>
                            <li class="breadcrumb-item"><a href="<?= base_url('dashboard/participant-detail/' . $viewingStudent['id']) ?>" class="text-decoration-none"><?= esc($viewingStudent['nama_lengkap']) ?></a></li>
                        <?php endif; ?>
                        <li class="breadcrumb-item active"><?= esc($class['judul']) ?></li>
                    </ol>
                </nav>
                <h3 class="fw-bold mb-0 text-dark"><?= esc($class['judul']) ?></h3>
            </div>
            <div>
                <?php if (!empty($hasUserIdParam) && !empty($viewingStudent)): ?>
                    <a href="<?= base_url('dashboard/participant-detail/' . $viewingStudent['id']) ?>" class="btn btn-outline-secondary btn-sm">
                        <i class="fa-solid fa-arrow-left me-1"></i> Kembali ke Detail Peserta
                    </a>
                <?php else: ?>
                    <a href="<?= base_url('dashboard') ?>" class="btn btn-outline-secondary btn-sm">
                        <i class="fa-solid fa-arrow-left me-1"></i> Kembali ke Dashboard
                    </a>
                <?php endif; ?>
            </div>
        </div>

        <!-- Progress Bar -->
        <?php if ($enrollment): ?>
            <div class="mt-4 p-3 bg-light rounded-3 border">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <span class="fw-semibold small">
                        <i class="fa-solid fa-chart-line text-danger me-1"></i> 
                        <?= (!empty($isAdminSupervisor) && !empty($viewingStudent)) ? 'Progres Belajar Peserta (' . esc($viewingStudent['nama_lengkap']) . '):' : 'Progres Belajar Anda:' ?>
                    </span>
                    <span class="fw-bold fs-6 text-danger"><?= $enrollment['progress_persen'] ?>% Selesai</span>
                </div>
                <div class="progress" style="height: 10px;">
                    <div class="progress-bar progress-bar-custom" role="progressbar" style="width: <?= $enrollment['progress_persen'] ?>%;" aria-valuenow="<?= $enrollment['progress_persen'] ?>" aria-valuemin="0" aria-valuemax="100"></div>
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>

<div class="container py-4">
    <!-- Banner Pemberitahuan Status Draft untuk Pengelola -->
    <?php if (in_array(session()->get('user_role'), ['admin', 'pemateri']) && empty($class['is_published']) && empty($hasUserIdParam)): ?>
        <div class="alert alert-warning border-0 shadow-sm d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3 mb-4 py-3 px-4 rounded-3">
            <div class="d-flex align-items-center gap-3">
                <i class="fa-solid fa-file-pen fs-2 text-warning"></i>
                <div>
                    <div class="fw-bold text-dark">Status Kelas: Draft (Belum Dipublikasikan ke Katalog)</div>
                    <small class="text-secondary">Kelas ini masih berstatus draft, sehingga belum muncul di katalog umum dan belum bisa didaftar oleh peserta. Anda dapat leluasa melengkapi modul, materi, dan kuis terlebih dahulu.</small>
                </div>
            </div>
            <a href="<?= base_url('dashboard/edit-class/' . $class['id']) ?>" class="btn btn-warning btn-sm fw-bold px-3 text-dark text-nowrap">
                <i class="fa-solid fa-globe me-1"></i> Publikasikan Sekarang
            </a>
        </div>
    <?php endif; ?>

    <!-- Panel Supervisi Progres Peserta (Khusus Admin & Pemateri) -->
    <?php if (!empty($isAdminSupervisor)): ?>
        <?php if (!empty($allClassParticipants)): ?>
            <div class="card p-3 mb-4 border-0 shadow-sm border-start border-4 border-primary bg-primary bg-opacity-10 rounded-3">
                <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
                    <div class="d-flex align-items-center gap-3">
                        <div class="p-2 rounded bg-primary text-white">
                            <i class="fa-solid fa-user-graduate fs-4"></i>
                        </div>
                        <div>
                            <div class="d-flex align-items-center gap-2 mb-1">
                                <span class="badge bg-primary">Mode Supervisi Peserta</span>
                                <?php if (!empty($viewingStudent)): ?>
                                    <span class="fw-bold text-dark fs-6"><?= esc($viewingStudent['nama_lengkap']) ?></span>
                                    <span class="text-muted small">(<?= esc($viewingStudent['email']) ?>)</span>
                                <?php endif; ?>
                            </div>
                            <small class="text-secondary d-block">
                                Menampilkan progres materi, kuis, dan skor evaluasi resmi peserta. Nilai uji coba/preview mandiri oleh pengelola tidak mengubah data peserta.
                            </small>
                        </div>
                    </div>
                    <?php if (empty($hasUserIdParam) && count($allClassParticipants) > 1): ?>
                        <div class="d-flex align-items-center gap-2 flex-shrink-0">
                            <label class="small fw-bold text-nowrap mb-0 text-dark">Pilih Peserta:</label>
                            <select class="form-select form-select-sm" style="min-width: 230px;" onchange="window.location.href = this.value">
                                <?php foreach ($allClassParticipants as $cp): ?>
                                    <option value="<?= base_url('classroom/' . $class['id'] . '?user_id=' . $cp['user_id']) ?>" <?= (!empty($viewingStudent) && $viewingStudent['id'] == $cp['user_id']) ? 'selected' : '' ?>>
                                        <?= esc($cp['nama_lengkap']) ?> (Post: <?= $cp['post_test_score'] !== null ? $cp['post_test_score'] : '-' ?>)
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    <?php elseif (!empty($hasUserIdParam) && !empty($viewingStudent)): ?>
                        <div class="d-flex align-items-center gap-2 flex-shrink-0">
                            <a href="<?= base_url('dashboard/participant-detail/' . $viewingStudent['id']) ?>" class="btn btn-sm btn-outline-primary fw-semibold shadow-sm">
                                <i class="fa-solid fa-arrow-left me-1"></i> Kembali ke Detail Peserta
                            </a>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        <?php endif; ?>
    <?php endif; ?>

    <!-- Panel Kontrol Pengelola (Admin & Pemateri) -->
    <?php if (in_array(session()->get('user_role'), ['admin', 'pemateri']) && empty($hasUserIdParam)): ?>
        <div class="card p-3 mb-4 border-0 shadow-sm bg-dark text-white rounded-3">
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
                <div class="d-flex align-items-center gap-3">
                    <div class="p-2 rounded bg-danger text-white">
                        <i class="fa-solid fa-screwdriver-wrench fs-4"></i>
                    </div>
                    <div>
                        <h6 class="fw-bold mb-0">Mode Pengelolaan Materi (<?= strtoupper(session()->get('user_role')) ?>)</h6>
                        <small class="text-white text-opacity-75">Anda memiliki hak akses untuk menambah, mengubah, dan menghapus materi pada kelas ini.</small>
                    </div>
                </div>
                <div class="d-flex flex-wrap gap-2">
                    <a href="<?= base_url('dashboard/class-participants/' . $class['id']) ?>" class="btn btn-outline-light btn-sm fw-semibold">
                        <i class="fa-solid fa-users me-1"></i> Daftar Peserta
                    </a>
                    <a href="<?= base_url('dashboard/edit-class/' . $class['id']) ?>" class="btn btn-outline-warning text-white btn-sm fw-semibold">
                        <i class="fa-solid fa-pen-to-square me-1"></i> Edit Kelas &amp; Jadwal
                    </a>
                    <a href="<?= base_url('dashboard/add-material') ?>" class="btn btn-danger btn-sm fw-bold">
                        <i class="fa-solid fa-cloud-arrow-up me-1"></i> Tambah Materi Baru
                    </a>
                </div>
            </div>
        </div>
    <?php endif; ?>

    <!-- Banner Kelulusan & Sertifikat -->
    <?php if ($certificate): ?>
        <div class="card bg-success text-white p-4 mb-4 border-0 shadow">
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
                <div class="d-flex align-items-center gap-3">
                    <div class="p-3 bg-white text-success rounded-circle">
                        <i class="fa-solid fa-trophy fs-2"></i>
                    </div>
                    <div>
                        <h4 class="fw-bold mb-1">
                            <?= (!empty($isAdminSupervisor) && !empty($viewingStudent)) ? 'Peserta Dinyatakan LULUS: ' . esc($viewingStudent['nama_lengkap']) : 'Selamat! Anda Dinyatakan LULUS' ?>
                        </h4>
                        <p class="mb-0 small text-white text-opacity-75">
                            Sertifikat digital telah terbit dengan Nomor: <strong><?= esc($certificate['nomor_sertifikat']) ?></strong>
                        </p>
                    </div>
                </div>
                <div>
                    <a href="<?= base_url('certificate/view/' . $certificate['id']) ?>" class="btn btn-light fw-bold text-success px-4 py-2" target="_blank">
                        <i class="fa-solid fa-certificate me-1"></i> Lihat & Cetak Sertifikat
                    </a>
                </div>
            </div>
        </div>
    <?php endif; ?>

    <div class="row g-4">
        <!-- Kolom Utama: Alur Modul & Ujian -->
        <div class="col-lg-8">

            <!-- 1. Sesi Presensi Kehadiran (Khusus Kelas Terjadwal) -->
            <?php if (!empty($attendances) && ($class['tipe_kelas'] ?? '') === 'scheduled_cohort'): ?>
                <div class="card p-4 mb-4 border-0 shadow-sm">
                    <h5 class="fw-bold mb-3 d-flex align-items-center gap-2">
                        <i class="fa-solid fa-user-check text-success"></i> Presensi Kehadiran Sesi
                    </h5>
                    <?php foreach ($attendances as $att): ?>
                        <div class="p-3 border rounded-3 mb-2 bg-light d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-2">
                            <div>
                                <h6 class="fw-bold mb-1"><?= esc($att['judul_pertemuan']) ?></h6>
                                <div class="small text-muted">
                                    <i class="fa-solid fa-calendar me-1"></i> <?= date('d M Y', strtotime($att['tanggal'])) ?> &bull; 
                                    <i class="fa-solid fa-clock me-1"></i> <?= substr($att['jam_mulai'], 0, 5) ?> - <?= substr($att['jam_selesai'], 0, 5) ?> WIB
                                </div>
                            </div>

                            <div>
                                <?php if (!empty($att['log'])): ?>
                                    <span class="badge bg-success py-2 px-3"><i class="fa-solid fa-circle-check me-1"></i> Sudah Hadir (<?= date('H:i', strtotime($att['log']['waktu_presensi'])) ?>)</span>
                                <?php else: ?>
                                    <form action="<?= base_url('attendance/checkin/' . $att['id']) ?>" method="post" class="d-flex gap-2">
                                        <?= csrf_field() ?>
                                        <?php if (!empty($att['kode_presensi'])): ?>
                                            <input type="text" name="kode_presensi" class="form-control form-control-sm" placeholder="Kode Presensi" required style="width: 130px;">
                                        <?php endif; ?>
                                        <button type="submit" class="btn btn-sm btn-success fw-semibold text-nowrap">
                                            <i class="fa-solid fa-check me-1"></i> Isi Kehadiran
                                        </button>
                                    </form>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

            <!-- 2. Pre-Test Gate -->
            <?php if ($preTest): ?>
                <div class="card p-4 mb-4 border-0 shadow-sm border-start border-4 <?= !empty($wajibPretest) ? 'border-danger' : 'border-secondary' ?>">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <?php if (!empty($wajibPretest)): ?>
                                <span class="badge bg-danger mb-2"><i class="fa-solid fa-lock me-1"></i> Tahap 1: Pre-Test (Wajib)</span>
                            <?php else: ?>
                                <span class="badge bg-secondary mb-2"><i class="fa-solid fa-circle-info me-1"></i> Evaluasi Awal (Opsional)</span>
                            <?php endif; ?>
                            <h5 class="fw-bold mb-1"><?= esc($preTest['judul_tes']) ?></h5>
                            <p class="small text-muted mb-0">Ukur tingkat pemahaman awal Anda sebelum mempelajari materi.</p>
                        </div>
                        <div class="d-flex flex-column align-items-end gap-2">
                            <div class="d-flex flex-wrap gap-2 justify-content-end align-items-center">
                                <?php if (!empty($isAdminSupervisor) && empty($hasUserIdParam)): ?>
                                    <a href="<?= base_url('dashboard/test-questions/' . $preTest['id']) ?>" class="btn btn-sm btn-outline-warning text-dark fw-bold">
                                        <i class="fa-solid fa-pen-to-square me-1"></i> Kelola Soal Pre-Test
                                    </a>
                                <?php endif; ?>
                                <?php if ($preTestAttempt): ?>
                                    <span class="badge bg-success fs-6 py-2 px-3" title="<?= !empty($isAdminSupervisor) && !empty($viewingStudent) ? 'Skor Peserta: ' . esc($viewingStudent['nama_lengkap']) : 'Skor Anda' ?>">
                                        <?= !empty($isAdminSupervisor) ? 'Skor Peserta: ' : 'Skor: ' ?><?= $preTestAttempt['skor_akhir'] ?> (Selesai)
                                    </span>
                                    <?php if (!empty($isAdminSupervisor) && !empty($hasUserIdParam)): ?>
                                        <a href="<?= base_url('exam/result/' . $preTestAttempt['id']) ?>" class="btn btn-sm btn-outline-primary fw-semibold" title="Lihat dan review hasil lembar jawaban pre-test peserta">
                                            <i class="fa-solid fa-clipboard-check me-1"></i> Review Jawaban Peserta
                                        </a>
                                    <?php elseif (empty($isAdminSupervisor)): ?>
                                        <a href="<?= base_url('exam/result/' . $preTestAttempt['id']) ?>" class="btn btn-sm btn-outline-success fw-semibold">
                                            <i class="fa-solid fa-eye me-1"></i> Lihat Hasil
                                        </a>
                                    <?php endif; ?>
                                <?php else: ?>
                                    <?php if (!empty($isAdminSupervisor)): ?>
                                        <span class="badge bg-secondary text-white fs-6 py-2 px-3">Peserta Belum Mengerjakan</span>
                                    <?php else: ?>
                                        <a href="<?= base_url('exam/start/' . $preTest['id']) ?>" class="btn btn-danger fw-semibold">
                                            <i class="fa-solid fa-play me-1"></i> Mulai Pre-Test
                                        </a>
                                    <?php endif; ?>
                                <?php endif; ?>

                                <?php if (!empty($isAdminSupervisor) && empty($hasUserIdParam)): ?>
                                    <a href="<?= base_url('exam/start/' . $preTest['id'] . '?preview=1') ?>" class="btn btn-sm btn-outline-primary fw-semibold" title="Uji coba mandiri sebagai pengelola (tidak mengubah nilai peserta)">
                                        <i class="fa-solid fa-flask me-1"></i> Uji Coba Pre-Test
                                    </a>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endif; ?>

            <!-- 3. Modul & Materi Multimedia -->
            <?php
            $quizzesByModule = [];
            $generalQuizzes = [];
            if (!empty($quizzes)) {
                foreach ($quizzes as $qz) {
                    if (!empty($qz['module_id'])) {
                        $quizzesByModule[$qz['module_id']][] = $qz;
                    } else {
                        $generalQuizzes[] = $qz;
                    }
                }
            }
            ?>
            <div class="card p-4 mb-4 border-0 shadow-sm">
                <div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
                    <h5 class="fw-bold mb-0 d-flex align-items-center gap-2">
                        <i class="fa-solid fa-layer-group text-primary"></i> Modul Pembelajaran Multimedia
                    </h5>
                    <?php if (in_array(session()->get('user_role'), ['admin', 'pemateri']) && empty($hasUserIdParam)): ?>
                        <button type="button" class="btn btn-sm btn-danger fw-bold shadow-sm" data-bs-toggle="modal" data-bs-target="#addModuleModal">
                            <i class="fa-solid fa-folder-plus me-1"></i> Tambah Modul Baru
                        </button>
                    <?php endif; ?>
                </div>

                <?php if (!empty($isMaterialLocked)): ?>
                    <div class="alert alert-warning border border-warning-subtle d-flex align-items-center mb-3 py-2 px-3 rounded-3">
                        <i class="fa-solid fa-lock fs-3 me-3 text-warning"></i>
                        <div>
                            <div class="fw-bold text-dark">Modul Materi Masih Terkunci!</div>
                            <div class="small text-muted">Kelas ini mensyaratkan Anda untuk mengikuti dan menyelesaikan <strong>Pre-Test</strong> di atas terlebih dahulu agar materi dapat dibuka.</div>
                        </div>
                    </div>
                <?php endif; ?>

                <div class="accordion" id="learningAccordion">
                    <?php if (!empty($modules)): ?>
                        <?php 
                        $firstModId = $modules[0]['id'] ?? 0;
                        $targetExpandModId = $activeModuleId ?? $firstModId;
                        ?>
                        <?php foreach ($modules as $idx => $mod): ?>
                            <?php $isModExpanded = ($mod['id'] == $targetExpandModId); ?>
                            <div class="accordion-item mb-3 border rounded-3 overflow-hidden shadow-sm">
                                <h2 class="accordion-header" id="headingMod<?= $mod['id'] ?>">
                                    <button class="accordion-button <?= $isModExpanded ? '' : 'collapsed' ?> fw-bold bg-light" type="button" data-bs-toggle="collapse" data-bs-target="#collapseMod<?= $mod['id'] ?>">
                                        <i class="fa-solid fa-folder-open text-primary me-2"></i> <?= esc($mod['judul_modul']) ?>
                                    </button>
                                </h2>
                                <div id="collapseMod<?= $mod['id'] ?>" class="accordion-collapse collapse <?= $isModExpanded ? 'show' : '' ?>" data-bs-parent="#learningAccordion">
                                    <div class="accordion-body p-3">
                                        <?php if (in_array(session()->get('user_role'), ['admin', 'pemateri']) && empty($hasUserIdParam)): ?>
                                            <!-- Panel Pengelolaan Modul (Pengajar / Admin) -->
                                            <div class="d-flex flex-wrap justify-content-between align-items-center mb-3 pb-2 border-bottom gap-2">
                                                <div class="small text-muted">
                                                    <?php if (!empty($mod['deskripsi'])): ?>
                                                        <i class="fa-solid fa-circle-info me-1"></i> <?= esc($mod['deskripsi']) ?>
                                                    <?php else: ?>
                                                        <span class="badge bg-light text-dark border">Urutan: Modul Ke-<?= $mod['urutan'] ?></span>
                                                    <?php endif; ?>
                                                </div>
                                                <div class="d-flex flex-wrap gap-1">
                                                    <a href="<?= base_url('dashboard/add-material/' . $mod['id']) ?>" class="btn btn-sm btn-primary fw-semibold" title="Tambah Materi ke Modul ini">
                                                        <i class="fa-solid fa-file-circle-plus me-1"></i> Tambah Materi
                                                    </a>
                                                    <button type="button" class="btn btn-sm btn-outline-danger fw-semibold" data-bs-toggle="modal" data-bs-target="#addQuizModal<?= $mod['id'] ?>" title="Sisipkan Kuis pada Modul ini">
                                                        <i class="fa-solid fa-file-circle-question me-1"></i> Sisipkan Kuis
                                                    </button>
                                                    <button type="button" class="btn btn-sm btn-outline-warning text-dark fw-semibold" data-bs-toggle="modal" data-bs-target="#editModuleModal<?= $mod['id'] ?>" title="Ubah Nama & Urutan Modul">
                                                        <i class="fa-solid fa-pen-to-square me-1"></i> Edit Modul
                                                    </button>
                                                    <a href="<?= base_url('dashboard/delete-module/' . $mod['id']) ?>" class="btn btn-sm btn-outline-danger" title="Hapus Modul" onclick="return confirm('Apakah Anda yakin ingin menghapus modul ini?')">
                                                        <i class="fa-solid fa-trash"></i>
                                                    </a>
                                                </div>
                                            </div>
                                        <?php endif; ?>

                                        <div class="list-group list-group-flush">
                                            <?php if (!empty($mod['materials'])): ?>
                                                <?php foreach ($mod['materials'] as $mat): ?>
                                                    <?php 
                                                    $isDone = isset($completedMap[$mat['id']]); 
                                                    $isUnlocked = !empty($unlockedMap[$mat['id']]);
                                                    $isCurrent = ($mat['id'] === ($currentMaterialId ?? null));
                                                    ?>
                                                    <div class="list-group-item d-flex flex-column flex-md-row justify-content-between align-items-md-center py-3 border-bottom gap-2 <?= $isCurrent ? 'bg-primary bg-opacity-10 border-start border-primary border-4 rounded-2 my-1' : ($isDone ? 'bg-white' : 'bg-light opacity-75') ?>">
                                                        <div class="d-flex align-items-center gap-3">
                                                            <div>
                                                                <?php if ($isDone): ?>
                                                                    <div class="rounded-circle bg-success bg-opacity-10 text-success d-flex align-items-center justify-content-center" style="width: 38px; height: 38px;" title="Materi Selesai">
                                                                        <i class="fa-solid fa-check fs-5"></i>
                                                                    </div>
                                                                <?php elseif ($isCurrent): ?>
                                                                    <div class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center shadow-sm" style="width: 38px; height: 38px;" title="Sedang Dipelajari">
                                                                        <i class="fa-solid fa-play fs-6"></i>
                                                                    </div>
                                                                <?php else: ?>
                                                                    <div class="rounded-circle bg-secondary bg-opacity-10 text-secondary d-flex align-items-center justify-content-center" style="width: 38px; height: 38px;" title="Materi Terkunci">
                                                                        <i class="fa-solid fa-lock fs-6"></i>
                                                                    </div>
                                                                <?php endif; ?>
                                                            </div>
                                                            <div>
                                                                <div class="d-flex align-items-center gap-2 flex-wrap mb-1">
                                                                    <?php if ($isDone): ?>
                                                                        <span class="badge bg-success bg-opacity-10 text-success border border-success border-opacity-25" style="font-size: 0.7rem;">
                                                                            <i class="fa-solid fa-circle-check me-1"></i> Selesai
                                                                        </span>
                                                                    <?php elseif ($isCurrent): ?>
                                                                        <span class="badge bg-primary text-white shadow-sm" style="font-size: 0.7rem;">
                                                                            <i class="fa-solid fa-bolt me-1"></i> Lanjutkan Belajar
                                                                        </span>
                                                                    <?php else: ?>
                                                                        <span class="badge bg-secondary bg-opacity-10 text-secondary border" style="font-size: 0.7rem;">
                                                                            <i class="fa-solid fa-lock me-1"></i> Belum Terbuka
                                                                        </span>
                                                                    <?php endif; ?>

                                                                    <span class="badge bg-light text-dark border text-uppercase" style="font-size: 0.68rem;">
                                                                        <?php if (str_contains($mat['tipe_media'], 'video')): ?>
                                                                            <i class="fa-solid fa-video text-danger me-1"></i> Video
                                                                        <?php elseif (str_contains($mat['tipe_media'], 'audio')): ?>
                                                                            <i class="fa-solid fa-podcast text-info me-1"></i> Audio
                                                                        <?php elseif ($mat['tipe_media'] === 'pdf'): ?>
                                                                            <i class="fa-solid fa-file-pdf text-danger me-1"></i> PDF
                                                                        <?php elseif ($mat['tipe_media'] === 'slide'): ?>
                                                                            <i class="fa-solid fa-file-powerpoint text-warning me-1"></i> Slide
                                                                        <?php else: ?>
                                                                            <i class="fa-solid fa-image text-success me-1"></i> Dokumen / Gambar
                                                                        <?php endif; ?>
                                                                    </span>
                                                                </div>

                                                                <?php if ($isUnlocked): ?>
                                                                    <a href="<?= base_url('learning/material/' . $mat['id']) ?>" class="text-decoration-none fw-bold <?= $isCurrent ? 'text-primary fs-6' : 'text-dark' ?> d-block">
                                                                        <?= esc($mat['judul_materi']) ?>
                                                                    </a>
                                                                <?php else: ?>
                                                                    <span class="fw-semibold text-secondary d-block">
                                                                        <?= esc($mat['judul_materi']) ?> <small class="text-muted fw-normal fst-italic">(Selesaikan materi sebelumnya)</small>
                                                                    </span>
                                                                <?php endif; ?>

                                                                <small class="text-muted">
                                                                    <i class="fa-solid fa-user-tie me-1"></i> <?= esc($mat['instructor_name'] ?: 'Narasumber') ?> &bull; 
                                                                    <i class="fa-solid fa-clock me-1"></i> <?= $mat['durasi_menit'] ?> Menit
                                                                </small>
                                                            </div>
                                                        </div>

                                                        <div class="d-flex align-items-center gap-2">
                                                            <?php if ($isUnlocked): ?>
                                                                <?php if ($isDone): ?>
                                                                    <a href="<?= base_url('learning/material/' . $mat['id']) ?>" class="btn btn-sm btn-outline-success fw-semibold" title="Buka dan pelajari ulang materi ini">
                                                                        <i class="fa-solid fa-rotate-right me-1"></i> Buka Ulang
                                                                    </a>
                                                                <?php elseif ($isCurrent): ?>
                                                                    <a href="<?= base_url('learning/material/' . $mat['id']) ?>" class="btn btn-sm btn-primary fw-bold px-3 shadow-sm" title="Pelajari materi sekarang">
                                                                        <i class="fa-solid fa-play me-1"></i> Mulai Belajar
                                                                    </a>
                                                                <?php else: ?>
                                                                    <a href="<?= base_url('learning/material/' . $mat['id']) ?>" class="btn btn-sm btn-outline-primary" title="Buka Materi">
                                                                        <i class="fa-solid fa-play me-1"></i> Buka
                                                                    </a>
                                                                <?php endif; ?>
                                                            <?php else: ?>
                                                                <button class="btn btn-sm btn-secondary disabled" disabled title="Selesaikan materi sebelumnya secara berurutan terlebih dahulu">
                                                                    <i class="fa-solid fa-lock me-1"></i> Terkunci
                                                                </button>
                                                            <?php endif; ?>

                                                            <?php if (in_array(session()->get('user_role'), ['admin', 'pemateri']) && empty($hasUserIdParam)): ?>
                                                                <a href="<?= base_url('dashboard/edit-material/' . $mat['id']) ?>" class="btn btn-sm btn-outline-warning text-dark" title="Edit Materi">
                                                                    <i class="fa-solid fa-pen-to-square"></i>
                                                                </a>
                                                                <a href="<?= base_url('dashboard/delete-material/' . $mat['id']) ?>" class="btn btn-sm btn-outline-danger" title="Hapus Materi" onclick="return confirm('Apakah Anda yakin ingin menghapus materi ini?')">
                                                                    <i class="fa-solid fa-trash"></i>
                                                                </a>
                                                            <?php endif; ?>
                                                        </div>
                                                    </div>
                                                <?php endforeach; ?>
                                            <?php else: ?>
                                                <div class="text-muted small py-2">Belum ada materi di modul ini.</div>
                                            <?php endif; ?>

                                            <!-- Sesi Kuis yang Disisipkan pada Modul Ini -->
                                            <?php if (!empty($quizzesByModule[$mod['id']])): ?>
                                                <?php foreach ($quizzesByModule[$mod['id']] as $modQuiz): ?>
                                                    <?php 
                                                        $qAttempt = $quizAttempts[$modQuiz['id']] ?? null;
                                                        $isQDone = ($qAttempt && $qAttempt['status'] === 'selesai');
                                                        $isQUnlocked = !empty($quizUnlockedMap[$modQuiz['id']]);
                                                        $isQCurrent = (!empty($currentQuizId) && $currentQuizId == $modQuiz['id']);
                                                    ?>
                                                    <div class="list-group-item d-flex flex-column flex-md-row justify-content-between align-items-md-center py-3 <?= $isQCurrent ? 'bg-danger bg-opacity-10 border-danger border-2' : ($isQDone ? 'bg-success bg-opacity-10 border-success border-opacity-25' : 'bg-light border') ?> rounded-3 my-2 gap-2 shadow-sm">
                                                        <div class="d-flex align-items-center gap-3">
                                                            <div class="<?= $isQDone ? 'text-success' : ($isQUnlocked ? 'text-danger' : 'text-secondary') ?> fs-4">
                                                                <i class="fa-solid fa-file-circle-question"></i>
                                                            </div>
                                                            <div>
                                                                <div class="d-flex align-items-center gap-2 flex-wrap mb-1">
                                                                    <?php if ($isQDone): ?>
                                                                        <span class="badge bg-success bg-opacity-10 text-success border border-success border-opacity-25" style="font-size: 0.7rem;">
                                                                            <i class="fa-solid fa-circle-check me-1"></i> Selesai
                                                                        </span>
                                                                    <?php elseif ($isQCurrent): ?>
                                                                        <span class="badge bg-danger text-white shadow-sm" style="font-size: 0.7rem;">
                                                                            <i class="fa-solid fa-bolt me-1"></i> Kerjakan Sekarang
                                                                        </span>
                                                                    <?php elseif ($isQUnlocked): ?>
                                                                        <span class="badge bg-danger bg-opacity-10 text-danger border border-danger border-opacity-25" style="font-size: 0.7rem;">
                                                                            <i class="fa-solid fa-lock-open me-1"></i> Terbuka
                                                                        </span>
                                                                    <?php else: ?>
                                                                        <span class="badge bg-secondary bg-opacity-10 text-secondary border" style="font-size: 0.7rem;">
                                                                            <i class="fa-solid fa-lock me-1"></i> Belum Terbuka
                                                                        </span>
                                                                    <?php endif; ?>
                                                                    <span class="badge bg-danger text-white text-uppercase" style="font-size: 0.68rem;">KUIS MODUL</span>
                                                                    <strong class="text-dark"><?= esc($modQuiz['judul_tes']) ?></strong>
                                                                </div>
                                                                <small class="text-muted">
                                                                    Passing Grade: <strong><?= $modQuiz['passing_grade'] ?></strong> &bull; Durasi: <?= $modQuiz['durasi_menit'] ?> Menit &bull; Maks: <?= $modQuiz['max_attempt'] ?>x Percobaan
                                                                </small>
                                                            </div>
                                                        </div>
                                                        <div class="d-flex align-items-center gap-2 flex-wrap">
                                                            <?php if ($isQDone): ?>
                                                                <span class="badge <?= $qAttempt['is_passed'] ? 'bg-success' : 'bg-warning text-dark' ?> fs-6 py-2 px-3">
                                                                    Skor: <?= $qAttempt['skor_akhir'] ?> (<?= $qAttempt['is_passed'] ? 'Lulus' : 'Belum Lulus' ?>)
                                                                </span>
                                                                <a href="<?= base_url('exam/result/' . $qAttempt['id']) ?>" class="btn btn-sm btn-outline-success fw-semibold">
                                                                    <i class="fa-solid fa-eye me-1"></i> Hasil
                                                                </a>
                                                                <?php if (!$qAttempt['is_passed']): ?>
                                                                    <a href="<?= base_url('exam/start/' . $modQuiz['id']) ?>" class="btn btn-sm btn-outline-danger fw-semibold">
                                                                        <i class="fa-solid fa-rotate-right me-1"></i> Remedial
                                                                    </a>
                                                                <?php endif; ?>
                                                            <?php else: ?>
                                                                <?php if ($isQUnlocked): ?>
                                                                    <a href="<?= base_url('exam/start/' . $modQuiz['id']) ?>" class="btn btn-sm btn-danger fw-bold px-3 shadow-sm">
                                                                        <i class="fa-solid fa-play me-1"></i> Kerjakan Kuis
                                                                    </a>
                                                                <?php else: ?>
                                                                    <button class="btn btn-sm btn-secondary disabled" disabled title="Selesaikan seluruh materi pada modul ini terlebih dahulu">
                                                                        <i class="fa-solid fa-lock me-1"></i> Terkunci (Selesaikan Materi)
                                                                    </button>
                                                                <?php endif; ?>
                                                            <?php endif; ?>

                                                            <?php if (in_array(session()->get('user_role'), ['admin', 'pemateri']) && empty($hasUserIdParam)): ?>
                                                                <a href="<?= base_url('dashboard/test-questions/' . $modQuiz['id']) ?>" class="btn btn-sm btn-outline-warning text-dark fw-bold" title="Kelola Soal Kuis">
                                                                    <i class="fa-solid fa-list-ol me-1"></i> Soal
                                                                </a>
                                                                <a href="<?= base_url('dashboard/delete-test/' . $modQuiz['id']) ?>" class="btn btn-sm btn-outline-danger" title="Hapus Kuis" onclick="return confirm('Apakah Anda yakin ingin menghapus kuis ini?')">
                                                                    <i class="fa-solid fa-trash"></i>
                                                                </a>
                                                            <?php endif; ?>
                                                        </div>
                                                    </div>
                                                <?php endforeach; ?>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Kuis Umum Kelas (Jika ada kuis yang tidak terikat modul spesifik) -->
            <?php if (!empty($generalQuizzes)): ?>
                <div class="card p-4 mb-4 border-0 shadow-sm border-start border-4 border-warning">
                    <h5 class="fw-bold mb-3"><i class="fa-solid fa-clipboard-question text-warning me-2"></i> Kuis Evaluasi Pemahaman</h5>
                    <div class="list-group">
                        <?php foreach ($generalQuizzes as $gQuiz): ?>
                            <?php $gAttempt = $quizAttempts[$gQuiz['id']] ?? null; ?>
                            <div class="list-group-item d-flex justify-content-between align-items-center py-3">
                                <div>
                                    <h6 class="fw-bold text-dark mb-1"><?= esc($gQuiz['judul_tes']) ?></h6>
                                    <small class="text-muted">Passing: <?= $gQuiz['passing_grade'] ?> &bull; Durasi: <?= $gQuiz['durasi_menit'] ?> Menit</small>
                                </div>
                                <div class="d-flex gap-2">
                                    <?php if ($gAttempt): ?>
                                        <span class="badge bg-success fs-6 py-2 px-3">Skor: <?= $gAttempt['skor_akhir'] ?></span>
                                    <?php else: ?>
                                        <a href="<?= base_url('exam/start/' . $gQuiz['id']) ?>" class="btn btn-sm btn-danger fw-semibold">Kerjakan</a>
                                    <?php endif; ?>
                                    <?php if (in_array(session()->get('user_role'), ['admin', 'pemateri'])): ?>
                                        <a href="<?= base_url('dashboard/test-questions/' . $gQuiz['id']) ?>" class="btn btn-sm btn-outline-warning text-dark"><i class="fa-solid fa-pen-to-square"></i></a>
                                    <?php endif; ?>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endif; ?>

            <!-- 4. Post-Test Gate -->
            <?php if ($postTest): ?>
                <?php 
                $isPostTestUnlocked = (!empty($isAdminSupervisor) || !empty($allMaterialsCompleted));
                ?>
                <div class="card p-4 border-0 shadow-sm border-start border-4 <?= $isPostTestUnlocked ? 'border-success' : 'border-secondary bg-light' ?>">
                    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
                        <div>
                            <?php if ($isPostTestUnlocked): ?>
                                <span class="badge bg-success mb-2"><i class="fa-solid fa-unlock me-1"></i> Tahap Akhir: Ujian Kelulusan (Terbuka)</span>
                            <?php else: ?>
                                <span class="badge bg-secondary mb-2"><i class="fa-solid fa-lock me-1"></i> Tahap Akhir: Post-Test (Terkunci)</span>
                            <?php endif; ?>
                            <h5 class="fw-bold mb-1 <?= $isPostTestUnlocked ? 'text-dark' : 'text-secondary' ?>"><?= esc($postTest['judul_tes']) ?></h5>
                            <p class="small text-muted mb-0">Batas Nilai Kelulusan: <strong><?= $postTest['passing_grade'] ?></strong>. Syarat utama penerbitan sertifikat digital.</p>
                            
                            <?php if (!$isPostTestUnlocked): ?>
                                <div class="alert alert-warning py-2 px-3 small border-0 rounded-3 mt-2 mb-0 d-flex align-items-center gap-2">
                                    <i class="fa-solid fa-triangle-exclamation text-warning fs-5"></i>
                                    <div>Post-test masih terkunci. Anda wajib menyelesaikan seluruh materi pembelajaran terlebih dahulu (<strong><?= count($completedMap ?? []) ?></strong> dari <strong><?= $totalMaterialsCount ?? 0 ?></strong> materi selesai).</div>
                                </div>
                            <?php endif; ?>
                        </div>
                        <div class="d-flex flex-column align-items-end gap-2">
                            <div class="d-flex flex-wrap gap-2 justify-content-end align-items-center">
                                <?php if (!empty($isAdminSupervisor) && empty($hasUserIdParam)): ?>
                                    <a href="<?= base_url('dashboard/test-questions/' . $postTest['id']) ?>" class="btn btn-sm btn-outline-warning text-dark fw-bold">
                                        <i class="fa-solid fa-pen-to-square me-1"></i> Kelola Soal Post-Test
                                    </a>
                                <?php endif; ?>

                                <?php if ($postTestAttempt): ?>
                                    <span class="badge <?= $postTestAttempt['is_passed'] ? 'bg-success' : 'bg-warning text-dark' ?> fs-6 py-2 px-3" title="<?= !empty($isAdminSupervisor) && !empty($viewingStudent) ? 'Skor Resmi Peserta: ' . esc($viewingStudent['nama_lengkap']) : 'Skor Anda' ?>">
                                        <?= !empty($isAdminSupervisor) ? 'Skor Peserta: ' : 'Skor: ' ?><?= $postTestAttempt['skor_akhir'] ?> (<?= $postTestAttempt['is_passed'] ? 'LULUS' : 'REMEDIAL' ?>)
                                    </span>
                                    <?php if (!empty($isAdminSupervisor) && !empty($hasUserIdParam)): ?>
                                        <a href="<?= base_url('exam/result/' . $postTestAttempt['id']) ?>" class="btn btn-sm btn-primary fw-semibold shadow-sm" title="Lihat dan review hasil lembar jawaban post-test peserta">
                                            <i class="fa-solid fa-clipboard-check me-1"></i> Review Jawaban Peserta
                                        </a>
                                    <?php elseif (empty($isAdminSupervisor)): ?>
                                        <a href="<?= base_url('exam/result/' . $postTestAttempt['id']) ?>" class="btn btn-sm btn-outline-success fw-semibold">
                                            <i class="fa-solid fa-eye me-1"></i> Lihat Hasil
                                        </a>
                                        <?php if (!$postTestAttempt['is_passed'] && $isPostTestUnlocked): ?>
                                            <a href="<?= base_url('exam/start/' . $postTest['id']) ?>" class="btn btn-sm btn-outline-danger">
                                                <i class="fa-solid fa-rotate-right me-1"></i> Ujian Ulang
                                            </a>
                                        <?php endif; ?>
                                    <?php endif; ?>
                                <?php else: ?>
                                    <?php if (!empty($isAdminSupervisor)): ?>
                                        <span class="badge bg-secondary text-white fs-6 py-2 px-3">
                                            Peserta Belum Mengerjakan
                                        </span>
                                    <?php else: ?>
                                        <?php if ($isPostTestUnlocked): ?>
                                            <a href="<?= base_url('exam/start/' . $postTest['id']) ?>" class="btn btn-success fw-semibold shadow-sm">
                                                <i class="fa-solid fa-pencil me-1"></i> Kerjakan Post-Test
                                            </a>
                                        <?php else: ?>
                                            <button class="btn btn-secondary disabled opacity-75" disabled title="Selesaikan seluruh materi terlebih dahulu">
                                                <i class="fa-solid fa-lock me-1"></i> Post-Test Terkunci
                                            </button>
                                        <?php endif; ?>
                                    <?php endif; ?>
                                <?php endif; ?>

                                <?php if (!empty($isAdminSupervisor) && empty($hasUserIdParam)): ?>
                                    <a href="<?= base_url('exam/start/' . $postTest['id'] . '?preview=1') ?>" class="btn btn-sm btn-outline-primary fw-semibold" title="Uji coba mandiri sebagai pengelola (tidak mengubah nilai/progres peserta)">
                                        <i class="fa-solid fa-flask me-1"></i> <?= $adminPostTestAttempt ? 'Coba Lagi Soal (Admin)' : 'Uji Coba Soal' ?>
                                    </a>
                                <?php endif; ?>
                            </div>

                            <?php if (!empty($isAdminSupervisor) && empty($hasUserIdParam) && !empty($adminPostTestAttempt)): ?>
                                <div class="small text-muted text-end">
                                    <span class="badge bg-light text-secondary border">
                                        <i class="fa-solid fa-vial me-1"></i> Riwayat Uji Coba Admin: <strong><?= $adminPostTestAttempt['skor_akhir'] ?></strong> (<?= $adminPostTestAttempt['is_passed'] ? 'Lulus' : 'Remedial' ?>) &bull; <em>Hanya simulasi pengelola, tidak mengubah data peserta</em>
                                    </span>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            <?php endif; ?>

        </div>

        <!-- Kolom Kanan: Tim Narasumber & Info Syarat Kelulusan -->
        <div class="col-lg-4">
            <!-- Tim Pengajar -->
            <div class="card p-4 border-0 shadow-sm mb-4">
                <h6 class="fw-bold mb-3"><i class="fa-solid fa-users text-danger me-2"></i> Tim Narasumber</h6>
                <div class="d-flex flex-column gap-3">
                    <?php if (!empty($instructors)): ?>
                        <?php foreach ($instructors as $inst): ?>
                            <div class="d-flex align-items-center gap-3">
                                <?php if (!empty($inst['foto_profil']) && file_exists(FCPATH . $inst['foto_profil'])): ?>
                                    <img src="<?= base_url(esc($inst['foto_profil'])) ?>" alt="<?= esc($inst['nama_lengkap']) ?>" class="rounded-circle object-fit-cover border shadow-sm" style="width: 45px; height: 45px; flex-shrink: 0;">
                                <?php else: ?>
                                    <div class="rounded-circle bg-light border p-2 text-danger text-center" style="width: 45px; height: 45px; flex-shrink: 0;">
                                        <i class="fa-solid fa-chalkboard-user"></i>
                                    </div>
                                <?php endif; ?>
                                <div>
                                    <div class="fw-bold small"><?= esc($inst['nama_lengkap']) ?></div>
                                    <div class="text-muted" style="font-size: 0.75rem;"><?= esc($inst['instansi']) ?></div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Kriteria Kelulusan -->
            <div class="card p-4 border-0 shadow-sm">
                <h6 class="fw-bold mb-3"><i class="fa-solid fa-award text-warning me-2"></i> Kriteria Kelulusan</h6>
                <ul class="list-unstyled small mb-0">
                    <?php if (!empty($wajibPretest)): ?>
                        <li class="mb-2 d-flex align-items-center gap-2">
                            <i class="fa-solid <?= ($enrollment && $enrollment['pre_test_score'] !== null) ? 'fa-circle-check text-success' : 'fa-circle text-muted' ?>"></i>
                            <span>Menyelesaikan Pre-Test</span>
                        </li>
                    <?php endif; ?>
                    <li class="mb-2 d-flex align-items-center gap-2">
                        <i class="fa-solid <?= ($enrollment && $enrollment['progress_persen'] >= 100) ? 'fa-circle-check text-success' : 'fa-circle text-muted' ?>"></i>
                        <span>Mempelajari Semua Modul Materi (100%)</span>
                    </li>
                    <?php if (($class['tipe_kelas'] ?? '') === 'scheduled_cohort' && !empty($class['min_kehadiran_persen'])): ?>
                        <li class="mb-2 d-flex align-items-center gap-2">
                            <i class="fa-solid <?= ($attendancePercent ?? 0) >= $class['min_kehadiran_persen'] ? 'fa-circle-check text-success' : 'fa-circle text-muted' ?>"></i>
                            <span>Presensi Sesi (&ge; <?= $class['min_kehadiran_persen'] ?>%, Tercapai: <?= $attendancePercent ?? 0 ?>%)</span>
                        </li>
                    <?php else: ?>
                        <li class="mb-2 d-flex align-items-center gap-2">
                            <i class="fa-solid fa-circle-check text-success"></i>
                            <span>Presensi: Fleksibel (100% Mandiri)</span>
                        </li>
                    <?php endif; ?>
                    <li class="mb-2 d-flex align-items-center gap-2">
                        <i class="fa-solid <?= ($postTestAttempt && $postTestAttempt['is_passed']) ? 'fa-circle-check text-success' : 'fa-circle text-muted' ?>"></i>
                        <span>Lulus Post-Test (&ge; <?= $class['min_passing_grade'] ?>)</span>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</div>

<?php if (in_array(session()->get('user_role'), ['admin', 'pemateri']) && empty($hasUserIdParam)): ?>
    <!-- Modal Tambah Modul Baru -->
    <div class="modal fade" id="addModuleModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow-lg rounded-4">
                <div class="modal-header border-bottom">
                    <h5 class="modal-title fw-bold">
                        <i class="fa-solid fa-folder-plus text-danger me-2"></i> Tambah Modul Baru
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form action="<?= base_url('dashboard/add-module') ?>" method="post">
                    <?= csrf_field() ?>
                    <input type="hidden" name="class_id" value="<?= $class['id'] ?>">
                    <div class="modal-body p-4">
                        <div class="mb-3">
                            <label class="form-label small fw-bold">Judul Modul Pembelajaran</label>
                            <input type="text" name="judul_modul" class="form-control" placeholder="Contoh: Modul 2: Kode Etik Penyelenggara Pemilu" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-bold">Deskripsi Singkat / Ringkasan Modul (Opsional)</label>
                            <textarea name="deskripsi" class="form-control" rows="3" placeholder="Jelaskan pokok bahasan yang akan dipelajari di modul ini..."></textarea>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-bold">Nomor Urutan Modul</label>
                            <input type="number" name="urutan" class="form-control" value="<?= count($modules) + 1 ?>" min="1" required>
                            <small class="text-muted">Menentukan posisi tampilan modul pada halaman kelas.</small>
                        </div>
                    </div>
                    <div class="modal-footer border-top">
                        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-danger fw-bold px-4">
                            <i class="fa-solid fa-save me-1"></i> Simpan Modul Baru
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Modals Edit Modul & Sisipkan Kuis per Modul -->
    <?php if (!empty($modules)): ?>
        <?php foreach ($modules as $mod): ?>
            <!-- Modal Edit Modul -->
            <div class="modal fade" id="editModuleModal<?= $mod['id'] ?>" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content border-0 shadow-lg rounded-4">
                        <div class="modal-header border-bottom">
                            <h5 class="modal-title fw-bold">
                                <i class="fa-solid fa-pen-to-square text-warning me-2"></i> Edit Modul
                            </h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <form action="<?= base_url('dashboard/edit-module/' . $mod['id']) ?>" method="post">
                            <?= csrf_field() ?>
                            <div class="modal-body p-4">
                                <div class="mb-3">
                                    <label class="form-label small fw-bold">Judul Modul</label>
                                    <input type="text" name="judul_modul" class="form-control" value="<?= esc($mod['judul_modul']) ?>" required>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label small fw-bold">Deskripsi Modul</label>
                                    <textarea name="deskripsi" class="form-control" rows="3"><?= esc($mod['deskripsi'] ?? '') ?></textarea>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label small fw-bold">Nomor Urutan</label>
                                    <input type="number" name="urutan" class="form-control" value="<?= $mod['urutan'] ?>" min="1" required>
                                </div>
                            </div>
                            <div class="modal-footer border-top">
                                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                                <button type="submit" class="btn btn-warning fw-bold px-4 text-dark">
                                    <i class="fa-solid fa-save me-1"></i> Simpan Perubahan
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Modal Sisipkan Kuis pada Modul Ini -->
            <div class="modal fade" id="addQuizModal<?= $mod['id'] ?>" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content border-0 shadow-lg rounded-4">
                        <div class="modal-header border-bottom">
                            <h5 class="modal-title fw-bold">
                                <i class="fa-solid fa-file-circle-question text-danger me-2"></i> Sisipkan Kuis Modul
                            </h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <form action="<?= base_url('dashboard/add-test') ?>" method="post">
                            <?= csrf_field() ?>
                            <input type="hidden" name="class_id" value="<?= $class['id'] ?>">
                            <input type="hidden" name="module_id" value="<?= $mod['id'] ?>">
                            <input type="hidden" name="tipe_tes" value="kuis">
                            <div class="modal-body p-4">
                                <div class="alert alert-light border py-2 px-3 small mb-3">
                                    <i class="fa-solid fa-folder me-1 text-primary"></i> Modul Terkait: <strong><?= esc($mod['judul_modul']) ?></strong>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label small fw-bold">Judul Kuis</label>
                                    <input type="text" name="judul_tes" class="form-control" value="Kuis: <?= esc($mod['judul_modul']) ?>" required>
                                </div>
                                <div class="row g-2 mb-3">
                                    <div class="col-6">
                                        <label class="form-label small fw-bold">Passing Grade</label>
                                        <input type="number" name="passing_grade" class="form-control" value="70" min="0" max="100" required>
                                    </div>
                                    <div class="col-6">
                                        <label class="form-label small fw-bold">Durasi (Menit)</label>
                                        <input type="number" name="durasi_menit" class="form-control" value="15" min="1" max="180" required>
                                    </div>
                                </div>
                                <div class="row g-2 mb-3">
                                    <div class="col-6">
                                        <label class="form-label small fw-bold">Maks. Percobaan</label>
                                        <input type="number" name="max_attempt" class="form-control" value="3" min="1" max="10" required>
                                    </div>
                                    <div class="col-6 d-flex align-items-end">
                                        <div class="form-check form-switch mb-2">
                                            <input class="form-check-input" type="checkbox" name="acak_soal" value="1" id="shuffleQuiz_<?= $mod['id'] ?>" checked>
                                            <label class="form-check-label small fw-bold" for="shuffleQuiz_<?= $mod['id'] ?>">Acak Soal</label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="modal-footer border-top">
                                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                                <button type="submit" class="btn btn-danger fw-bold px-4">
                                    <i class="fa-solid fa-save me-1"></i> Buat Kuis &amp; Kelola Soal
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
<?php endif; ?>

<?= $this->endSection() ?>
