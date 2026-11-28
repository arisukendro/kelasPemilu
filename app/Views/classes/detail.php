<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="bg-white border-bottom py-5">
    <div class="container">
        <div class="row g-4 align-items-center">
            <div class="col-lg-8">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb small">
                        <li class="breadcrumb-item"><a href="<?= base_url('classes') ?>" class="text-decoration-none">Katalog</a></li>
                        <li class="breadcrumb-item active" aria-current="page"><?= esc($class['judul']) ?></li>
                    </ol>
                </nav>
                <div class="d-flex flex-wrap align-items-center gap-2 mb-3">
                    <span class="badge bg-danger text-uppercase"><?= esc($class['level']) ?></span>
                    <span class="badge bg-secondary"><?= ($class['tipe_kelas'] === 'self_paced') ? 'Belajar Mandiri' : 'Kelas Terjadwal' ?></span>
                    <span class="badge bg-light text-dark border">Kode: <?= esc($class['kode_kelas']) ?></span>
                    <span class="badge bg-light text-dark border"><i class="fa-solid fa-users text-primary me-1"></i> <?= $totalPeserta ?> Peserta</span>

                    <!-- Relasi Kelas Prasyarat -->
                    <?php if (!empty($prereqClass)): ?>
                        <span class="badge bg-warning text-dark border border-warning">
                            <i class="fa-solid fa-link me-1"></i> Prasyarat: Wajib Lulus <?= esc($prereqClass['judul']) ?>
                        </span>
                    <?php endif; ?>

                    <!-- Status Periode Berlaku -->
                    <?php if ($periodStatus === 'upcoming'): ?>
                        <span class="badge bg-warning text-dark"><i class="fa-solid fa-clock me-1"></i> Pendaftaran Dibuka <?= date('d M Y', strtotime($class['tgl_mulai'])) ?></span>
                    <?php elseif ($periodStatus === 'closed'): ?>
                        <span class="badge bg-secondary"><i class="fa-solid fa-lock me-1"></i> Pendaftaran Ditutup <?= date('d M Y', strtotime($class['tgl_selesai'])) ?></span>
                    <?php elseif (!empty($class['tgl_mulai']) && !empty($class['tgl_selesai'])): ?>
                        <span class="badge bg-success"><i class="fa-solid fa-calendar-check me-1"></i> Periode: <?= date('d M Y', strtotime($class['tgl_mulai'])) ?> s/d <?= date('d M Y', strtotime($class['tgl_selesai'])) ?></span>
                    <?php elseif (!empty($class['tgl_mulai'])): ?>
                        <span class="badge bg-success"><i class="fa-solid fa-calendar-check me-1"></i> Dibuka Sejak: <?= date('d M Y', strtotime($class['tgl_mulai'])) ?> &bull; Berlaku Selamanya</span>
                    <?php else: ?>
                        <span class="badge bg-success"><i class="fa-solid fa-infinity me-1"></i> Berlaku Selamanya</span>
                    <?php endif; ?>

                    <?php if (in_array(session()->get('user_role'), ['admin', 'pemateri'])): ?>
                        <div class="ms-auto d-flex gap-2">
                            <a href="<?= base_url('dashboard/edit-class/' . $class['id']) ?>" class="btn btn-sm btn-outline-warning text-dark fw-bold">
                                <i class="fa-solid fa-pen-to-square me-1"></i> Edit Kelas &amp; Jadwal
                            </a>
                            <a href="<?= base_url('dashboard/class-participants/' . $class['id']) ?>" class="btn btn-sm btn-outline-primary fw-bold">
                                <i class="fa-solid fa-users me-1"></i> Daftar Peserta
                            </a>
                        </div>
                    <?php endif; ?>
                </div>

                <!-- Sampul Kelas Banner jika ada -->
                <?php if (!empty($class['thumbnail']) && file_exists(FCPATH . $class['thumbnail'])): ?>
                    <div class="mb-4 rounded-4 overflow-hidden border shadow-sm" style="max-height: 280px; background-color: #0f172a;">
                        <img src="<?= base_url(esc($class['thumbnail'])) ?>" alt="<?= esc($class['judul']) ?>" class="w-100" style="object-fit: cover; max-height: 280px;">
                    </div>
                <?php endif; ?>

                <h1 class="fw-extrabold text-dark mb-3"><?= esc($class['judul']) ?></h1>
                <p class="lead text-secondary mb-4"><?= esc($class['deskripsi']) ?></p>

                <!-- Syarat Kelulusan -->
                <div class="d-flex flex-wrap gap-4 p-3 bg-light rounded-3 border">
                    <div>
                        <div class="small text-muted"><i class="fa-solid fa-check-circle text-success me-1"></i> Batas Kelulusan Post-Test</div>
                        <div class="fw-bold fs-5 text-dark"><?= $class['min_passing_grade'] ?> / 100</div>
                    </div>
                    <div class="border-start ps-4">
                        <?php if (($class['tipe_kelas'] ?? '') === 'self_paced'): ?>
                            <div class="small text-muted"><i class="fa-solid fa-clock-rotate-left text-primary me-1"></i> Mode Presensi</div>
                            <div class="fw-bold fs-5 text-dark">Fleksibel (100% Mandiri)</div>
                        <?php else: ?>
                            <div class="small text-muted"><i class="fa-solid fa-user-check text-primary me-1"></i> Min. Kehadiran Presensi</div>
                            <div class="fw-bold fs-5 text-dark"><?= $class['min_kehadiran_persen'] ?>%</div>
                        <?php endif; ?>
                    </div>
                    <div class="border-start ps-4">
                        <div class="small text-muted"><i class="fa-solid fa-calendar text-danger me-1"></i> Jadwal Berlaku</div>
                        <div class="fw-bold fs-5 text-dark">
                            <?php if (!empty($class['tgl_mulai']) && !empty($class['tgl_selesai'])): ?>
                                <?= date('d M', strtotime($class['tgl_mulai'])) ?> - <?= date('d M Y', strtotime($class['tgl_selesai'])) ?>
                            <?php elseif (!empty($class['tgl_mulai'])): ?>
                                Mulai <?= date('d M Y', strtotime($class['tgl_mulai'])) ?> (Selamanya)
                            <?php else: ?>
                                Berlaku Selamanya
                            <?php endif; ?>
                        </div>
                    </div>
                    <div class="border-start ps-4">
                        <div class="small text-muted"><i class="fa-solid fa-certificate text-warning me-1"></i> Manfaat / Fasilitas</div>
                        <div class="fw-bold fs-5 text-dark">Sertifikat Digital QR</div>
                    </div>
                </div>
            </div>

            <!-- Enrollment Card -->
            <div class="col-lg-4">
                <div class="card p-4 shadow-sm border-0 bg-white rounded-4">
                    <div class="text-center mb-4">
                        <div class="d-inline-flex p-3 rounded-circle bg-danger bg-opacity-10 text-danger mb-2">
                            <i class="fa-solid fa-book-bookmark fs-2"></i>
                        </div>
                        <h4 class="fw-bold mb-1">Akses Kelas Ini</h4>
                        <div class="text-muted small">Gratis untuk Siswa, Mahasiswa, Magang &amp; Umum</div>
                    </div>

                    <?php if (in_array(session()->get('user_role'), ['admin', 'pemateri'])): ?>
                        <!-- Mode Akses Pengajar / Administrator (Bukan Peserta) -->
                        <div class="alert alert-info py-3 px-3 small rounded-3 mb-3">
                            <i class="fa-solid fa-chalkboard-user fs-4 text-primary d-block mb-1"></i>
                            <strong>Akses Pengajar / Administrator:</strong><br>
                            Anda memiliki hak akses langsung ke materi dan ruang belajar kelas ini.
                        </div>
                        <a href="<?= base_url('classroom/' . $class['id']) ?>" class="btn btn-primary w-100 py-3 fw-bold mb-2 shadow-sm">
                            <i class="fa-solid fa-door-open me-2"></i> Masuk Ruang Belajar
                        </a>
                        <a href="<?= base_url('dashboard/edit-class/' . $class['id']) ?>" class="btn btn-outline-warning text-dark w-100 py-2 fw-semibold">
                            <i class="fa-solid fa-pen-to-square me-1"></i> Kelola / Edit Kelas
                        </a>
                    <?php elseif ($isEnrolled): ?>
                        <div class="alert alert-success d-flex align-items-center mb-3 py-2 small">
                            <i class="fa-solid fa-circle-check fs-5 me-2"></i>
                            <div>Anda sudah terdaftar di kelas ini!</div>
                        </div>
                        <a href="<?= base_url('classroom/' . $class['id']) ?>" class="btn btn-primary w-100 py-3 fw-bold">
                            <i class="fa-solid fa-chalkboard-user me-2"></i> Masuk Ruang Belajar
                        </a>
                    <?php elseif (!empty($prereqClass) && !$isPrereqPassed): ?>
                        <!-- Terkunci karena ada Prasyarat Kelas yang Belum Lulus -->
                        <div class="alert alert-warning py-3 px-3 small rounded-3 mb-3 border border-warning">
                            <div class="d-flex align-items-center gap-2 mb-2">
                                <i class="fa-solid fa-lock text-warning fs-4"></i>
                                <strong class="text-dark">Wajib Lulus Kelas Prasyarat:</strong>
                            </div>
                            <p class="mb-2 text-dark">
                                Anda harus menyelesaikan dan dinyatakan <strong>LULUS</strong> pada kelas berikut sebelum dapat mengikuti kelas ini:
                            </p>
                            <a href="<?= base_url('classes/detail/' . $prereqClass['slug']) ?>" class="btn btn-sm btn-outline-danger fw-bold d-block text-truncate mb-2">
                                <i class="fa-solid fa-graduation-cap me-1"></i> <?= esc($prereqClass['judul']) ?>
                            </a>
                            <div class="text-muted" style="font-size: 0.75rem;">
                                Status Anda: 
                                <?php if ($prereqEnrollment): ?>
                                    <span class="badge bg-info text-dark">Sedang Belajar (Belum Lulus)</span>
                                <?php else: ?>
                                    <span class="badge bg-secondary">Belum Terdaftar</span>
                                <?php endif; ?>
                            </div>
                        </div>
                        <button type="button" class="btn btn-secondary w-100 py-3 fw-bold mb-2" disabled>
                            <i class="fa-solid fa-lock me-2"></i> Belum Memenuhi Prasyarat
                        </button>
                    <?php elseif ($periodStatus === 'upcoming'): ?>
                        <div class="alert alert-warning py-3 px-3 small rounded-3 mb-3">
                            <i class="fa-solid fa-hourglass-start me-1 fs-5 d-block mb-1 text-warning"></i>
                            <strong>Pendaftaran Belum Dibuka:</strong><br>
                            <?= esc($periodMessage) ?>
                        </div>
                        <button type="button" class="btn btn-secondary w-100 py-3 fw-bold mb-2" disabled>
                            <i class="fa-solid fa-lock me-2"></i> Pendaftaran Belum Dibuka
                        </button>
                    <?php elseif ($periodStatus === 'closed'): ?>
                        <div class="alert alert-danger py-3 px-3 small rounded-3 mb-3">
                            <i class="fa-solid fa-calendar-xmark me-1 fs-5 d-block mb-1 text-danger"></i>
                            <strong>Pendaftaran Telah Ditutup:</strong><br>
                            <?= esc($periodMessage) ?>
                        </div>
                        <button type="button" class="btn btn-secondary w-100 py-3 fw-bold mb-2" disabled>
                            <i class="fa-solid fa-lock me-2"></i> Pendaftaran Sudah Ditutup
                        </button>
                    <?php else: ?>
                        <a href="<?= base_url('classes/enroll/' . $class['id']) ?>" class="btn btn-primary w-100 py-3 fw-bold mb-3 shadow-sm">
                            <i class="fa-solid fa-user-plus me-2"></i> Ikuti Kelas Sekarang
                        </a>
                        <small class="text-muted text-center d-block">
                            <i class="fa-solid fa-shield-halved text-success me-1"></i> Gratis tanpa biaya pendaftaran.
                        </small>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="container py-5">
    <div class="row g-5">
        <!-- Kolom Kiri: Tim Narasumber & Silabus -->
        <div class="col-lg-8">
            <!-- Tim Narasumber -->
            <div class="card p-4 mb-4 border-0 shadow-sm">
                <h4 class="fw-bold mb-3 d-flex align-items-center gap-2">
                    <i class="fa-solid fa-users-rectangle text-danger"></i> Narasumber / Tim Pengajar
                </h4>
                <div class="row g-3">
                    <?php if (!empty($instructors)): ?>
                        <?php foreach ($instructors as $inst): ?>
                            <div class="col-md-6">
                                <div class="p-3 border rounded-3 bg-light h-100 d-flex gap-3">
                                    <?php if (!empty($inst['foto_profil']) && file_exists(FCPATH . $inst['foto_profil'])): ?>
                                        <img src="<?= base_url(esc($inst['foto_profil'])) ?>" alt="<?= esc($inst['nama_lengkap']) ?>" class="rounded-circle object-fit-cover border shadow-sm" style="width: 52px; height: 52px; flex-shrink: 0;">
                                    <?php else: ?>
                                        <div class="rounded-circle bg-white p-2 d-flex align-items-center justify-content-center text-danger border" style="width: 52px; height: 52px; flex-shrink: 0;">
                                            <i class="fa-solid fa-chalkboard-user fs-4"></i>
                                        </div>
                                    <?php endif; ?>
                                    <div>
                                        <h6 class="fw-bold mb-1">
                                            <a href="<?= base_url('instructors/detail/' . ($inst['user_id'] ?? $inst['id'])) ?>" class="text-decoration-none text-dark hover-danger" title="Lihat profil dan kelas lainnya">
                                                <?= esc(format_nama_gelar($inst['nama_lengkap'])) ?>
                                            </a>
                                        </h6>
                                        <div class="badge bg-secondary mb-1"><?= esc($inst['peran_narasumber']) ?></div>
                                        <div class="small text-muted"><?= esc($inst['instansi']) ?></div>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Silabus & Alur Belajar -->
            <div class="card p-4 border-0 shadow-sm">
                <h4 class="fw-bold mb-3 d-flex align-items-center gap-2">
                    <i class="fa-solid fa-list-check text-primary"></i> Kurikulum & Silabus Materi
                </h4>

                <!-- Pre-test info -->
                <?php if ($preTest): ?>
                    <div class="p-3 bg-danger bg-opacity-10 border border-danger border-opacity-25 rounded-3 mb-4 d-flex justify-content-between align-items-center">
                        <div class="d-flex align-items-center gap-3">
                            <i class="fa-solid fa-clipboard-question text-danger fs-3"></i>
                            <div>
                                <h6 class="fw-bold mb-0 text-danger">Tahap Awal: Pre-Test Wajib</h6>
                                <small class="text-muted"><?= esc($preTest['judul_tes']) ?> (Durasi: <?= $preTest['durasi_menit'] ?> Menit)</small>
                            </div>
                        </div>
                        <span class="badge bg-danger">Wajib Dikerjakan</span>
                    </div>
                <?php endif; ?>

                <!-- Modul & Materi Accordion -->
                <div class="accordion" id="accordionModules">
                    <?php if (!empty($modules)): ?>
                        <?php foreach ($modules as $idx => $mod): ?>
                            <div class="accordion-item mb-3 border rounded-3 overflow-hidden">
                                <h2 class="accordion-header" id="heading<?= $mod['id'] ?>">
                                    <button class="accordion-button <?= $idx > 0 ? 'collapsed' : '' ?> fw-bold bg-light" type="button" data-bs-toggle="collapse" data-bs-target="#collapse<?= $mod['id'] ?>">
                                        <i class="fa-solid fa-folder-open text-primary me-2"></i> <?= esc($mod['judul_modul']) ?>
                                    </button>
                                </h2>
                                <div id="collapse<?= $mod['id'] ?>" class="accordion-collapse collapse <?= $idx === 0 ? 'show' : '' ?>" data-bs-parent="#accordionModules">
                                    <div class="accordion-body p-3">
                                        <p class="text-muted small mb-3"><?= esc($mod['deskripsi']) ?></p>
                                        <div class="list-group list-group-flush">
                                            <?php if (!empty($mod['materials'])): ?>
                                                <?php foreach ($mod['materials'] as $mat): ?>
                                                    <div class="list-group-item d-flex justify-content-between align-items-center px-0">
                                                        <div class="d-flex align-items-center gap-2">
                                                            <?php if (str_contains($mat['tipe_media'], 'video')): ?>
                                                                <i class="fa-solid fa-video text-danger fs-5"></i>
                                                            <?php elseif (str_contains($mat['tipe_media'], 'audio')): ?>
                                                                <i class="fa-solid fa-podcast text-info fs-5"></i>
                                                            <?php elseif ($mat['tipe_media'] === 'pdf'): ?>
                                                                <i class="fa-solid fa-file-pdf text-danger fs-5"></i>
                                                            <?php elseif ($mat['tipe_media'] === 'slide'): ?>
                                                                <i class="fa-solid fa-file-powerpoint text-warning fs-5"></i>
                                                            <?php else: ?>
                                                                <i class="fa-solid fa-image text-success fs-5"></i>
                                                            <?php endif; ?>
                                                            <div>
                                                                <span class="fw-semibold text-dark"><?= esc($mat['judul_materi']) ?></span>
                                                                <div class="small text-muted">
                                                                    Oleh: <?= esc($mat['instructor_name'] ?: 'Tim Narasumber') ?> &bull; <?= $mat['durasi_menit'] ?> Menit
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <span class="badge bg-light text-dark border text-uppercase" style="font-size: 0.7rem;">
                                                            <?= str_replace('_', ' ', $mat['tipe_media']) ?>
                                                        </span>
                                                    </div>
                                                <?php endforeach; ?>
                                            <?php else: ?>
                                                <div class="small text-muted py-2">Belum ada materi di modul ini.</div>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>

                <!-- Post-test info -->
                <?php if ($postTest): ?>
                    <div class="p-3 bg-success bg-opacity-10 border border-success border-opacity-25 rounded-3 mt-4 d-flex justify-content-between align-items-center">
                        <div class="d-flex align-items-center gap-3">
                            <i class="fa-solid fa-award text-success fs-3"></i>
                            <div>
                                <h6 class="fw-bold mb-0 text-success">Tahap Akhir: Ujian Akhir (Post-Test)</h6>
                                <small class="text-muted"><?= esc($postTest['judul_tes']) ?> (Batas Kelulusan: <?= $postTest['passing_grade'] ?>)</small>
                            </div>
                        </div>
                        <span class="badge bg-success">Syarat Sertifikat</span>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Kolom Kanan: Panduan Belajar -->
        <div class="col-lg-4">
            <div class="card p-4 border-0 shadow-sm mb-4">
                <h5 class="fw-bold mb-3"><i class="fa-solid fa-lightbulb text-warning me-2"></i> Cara Mengikuti Kelas</h5>
                <ol class="small text-muted ps-3 mb-0">
                    <li class="mb-2"><strong>Daftar / Enroll:</strong> Klik tombol daftar kelas di atas.</li>
                    <li class="mb-2"><strong>Kerjakan Pre-Test:</strong> Ukur pemahaman dasar Anda sebelum membuka materi.</li>
                    <li class="mb-2"><strong>Pelajari Materi:</strong> Akses slide, PDF regulasi, video penjelasan, dan podcast pemateri.</li>
                    <li class="mb-2"><strong>Presensi Kehadiran:</strong> Jangan lupa lakukan presensi pada sesi yang dijadwalkan.</li>
                    <li class="mb-2"><strong>Post-Test:</strong> Raih nilai minimal <?= $class['min_passing_grade'] ?> untuk memenuhi syarat kelulusan.</li>
                    <li><strong>Unduh Sertifikat:</strong> Sertifikat ber-QR Code otomatis terbit saat Anda lulus!</li>
                </ol>
            </div>
        </div>
    </div>

    <!-- ==================== PANEL KHUSUS PENGELOLA: STATISTIK & DAFTAR NILAI UJIAN PESERTA ==================== -->
    <?php if (in_array(session()->get('user_role'), ['admin', 'pemateri'])): ?>
        <hr class="my-5 border-2">

        <div class="mb-5">
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
                <div>
                    <div class="d-flex align-items-center gap-2 mb-1">
                        <span class="badge bg-danger text-white px-2 py-1"><i class="fa-solid fa-lock me-1"></i> Khusus Administrator &amp; Pengampu</span>
                        <span class="badge bg-light text-dark border"><?= count($participantScores ?? []) ?> Peserta Terdaftar</span>
                    </div>
                    <h3 class="fw-bold text-dark mb-0">
                        <i class="fa-solid fa-square-poll-vertical text-danger me-2"></i> Rekapitulasi Nilai Ujian &amp; Statistik Kelas
                    </h3>
                    <small class="text-muted">Hasil capaian belajar peserta, perbandingan nilai Pre-Test vs Post-Test, kelulusan, dan evaluasi pemahaman materi kepemiluan.</small>
                </div>
                <div class="d-flex gap-2">
                    <a href="<?= base_url('dashboard/class-participants/' . $class['id']) ?>" class="btn btn-outline-primary btn-sm fw-semibold">
                        <i class="fa-solid fa-users me-1"></i> Buka Manajemen Peserta
                    </a>
                </div>
            </div>

            <!-- Ringkasan Kartu Statistik Ujian -->
            <div class="row g-3 mb-4">
                <!-- Card 1: Statistik Pre-Test -->
                <div class="col-lg-3 col-sm-6">
                    <div class="card h-100 p-3 border-0 shadow-sm rounded-3 border-start border-4 border-danger">
                        <div class="d-flex align-items-center justify-content-between mb-2">
                            <span class="small text-muted fw-bold text-uppercase">Pre-Test</span>
                            <span class="badge bg-danger bg-opacity-10 text-danger"><i class="fa-solid fa-clipboard-question"></i></span>
                        </div>
                        <div class="d-flex align-items-baseline gap-2 mb-1">
                            <span class="fs-3 fw-bold text-dark"><?= ($examStats['pre_avg'] !== null) ? number_format($examStats['pre_avg'], 1) : '-' ?></span>
                            <small class="text-muted">/ 100 (Rata-rata)</small>
                        </div>
                        <div class="small text-muted" style="font-size: 0.78rem;">
                            <div>Diikuti: <strong><?= $examStats['pre_count'] ?? 0 ?></strong> dari <?= $examStats['total_enrolled'] ?? 0 ?> peserta</div>
                            <div>Tertinggi: <strong><?= $examStats['pre_max'] !== null ? number_format($examStats['pre_max'], 0) : '-' ?></strong> &bull; Terendah: <strong><?= $examStats['pre_min'] !== null ? number_format($examStats['pre_min'], 0) : '-' ?></strong></div>
                        </div>
                    </div>
                </div>

                <!-- Card 2: Statistik Post-Test -->
                <div class="col-lg-3 col-sm-6">
                    <div class="card h-100 p-3 border-0 shadow-sm rounded-3 border-start border-4 border-success">
                        <div class="d-flex align-items-center justify-content-between mb-2">
                            <span class="small text-muted fw-bold text-uppercase">Post-Test (Ujian Akhir)</span>
                            <span class="badge bg-success bg-opacity-10 text-success"><i class="fa-solid fa-award"></i></span>
                        </div>
                        <div class="d-flex align-items-baseline gap-2 mb-1">
                            <span class="fs-3 fw-bold text-success"><?= ($examStats['post_avg'] !== null) ? number_format($examStats['post_avg'], 1) : '-' ?></span>
                            <small class="text-muted">/ 100 (Rata-rata)</small>
                        </div>
                        <div class="small text-muted" style="font-size: 0.78rem;">
                            <div>Diikuti: <strong><?= $examStats['post_count'] ?? 0 ?></strong> dari <?= $examStats['total_enrolled'] ?? 0 ?> peserta</div>
                            <div>Tertinggi: <strong><?= $examStats['post_max'] !== null ? number_format($examStats['post_max'], 0) : '-' ?></strong> &bull; Min. Lulus: <strong><?= $class['min_passing_grade'] ?></strong></div>
                        </div>
                    </div>
                </div>

                <!-- Card 3: Tingkat Kelulusan -->
                <div class="col-lg-3 col-sm-6">
                    <div class="card h-100 p-3 border-0 shadow-sm rounded-3 border-start border-4 border-primary">
                        <div class="d-flex align-items-center justify-content-between mb-2">
                            <span class="small text-muted fw-bold text-uppercase">Tingkat Kelulusan</span>
                            <span class="badge bg-primary bg-opacity-10 text-primary"><i class="fa-solid fa-graduation-cap"></i></span>
                        </div>
                        <div class="d-flex align-items-baseline gap-2 mb-1">
                            <span class="fs-3 fw-bold text-primary"><?= number_format($examStats['pass_rate'] ?? 0, 1) ?>%</span>
                            <small class="text-muted">Lulus Post-Test</small>
                        </div>
                        <div class="small text-muted" style="font-size: 0.78rem;">
                            <div>Peserta Lulus: <strong class="text-success"><?= $examStats['graduated_count'] ?? 0 ?></strong> peserta</div>
                            <div>Belum Lulus: <strong><?= max(0, ($examStats['total_enrolled'] ?? 0) - ($examStats['graduated_count'] ?? 0)) ?></strong> peserta</div>
                        </div>
                    </div>
                </div>

                <!-- Card 4: Kenaikan Nilai (Gain Efektivitas) -->
                <div class="col-lg-3 col-sm-6">
                    <div class="card h-100 p-3 border-0 shadow-sm rounded-3 border-start border-4 border-warning">
                        <div class="d-flex align-items-center justify-content-between mb-2">
                            <span class="small text-muted fw-bold text-uppercase">Kenaikan Skor (Gain)</span>
                            <span class="badge bg-warning bg-opacity-10 text-dark"><i class="fa-solid fa-arrow-trend-up"></i></span>
                        </div>
                        <div class="d-flex align-items-baseline gap-2 mb-1">
                            <span class="fs-3 fw-bold text-dark">
                                <?= ($examStats['avg_gain'] !== null) ? (($examStats['avg_gain'] > 0 ? '+' : '') . number_format($examStats['avg_gain'], 1)) : '-' ?>
                            </span>
                            <small class="text-muted">Poin Rata-rata</small>
                        </div>
                        <div class="small text-muted" style="font-size: 0.78rem;">
                            <div>Evaluasi efektivitas pemahaman materi kepemiluan dari Pre-Test ke Post-Test.</div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Tabel Daftar Nilai Peserta Kelas -->
            <div class="card border-0 shadow-sm rounded-3">
                <div class="card-header bg-white py-3 border-bottom d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-2">
                    <h6 class="fw-bold mb-0 text-dark">
                        <i class="fa-solid fa-list-check text-primary me-2"></i> Daftar Lengkap Nilai Peserta (Pre-Test &amp; Post-Test)
                    </h6>
                    <div class="d-flex align-items-center gap-2">
                        <input type="text" id="searchScoresInput" class="form-control form-control-sm" placeholder="Cari nama peserta / instansi..." style="max-width: 250px;" onkeyup="filterScoresTable()">
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0" id="scoresTable">
                        <thead class="table-light small">
                            <tr>
                                <th style="width: 40px;">No</th>
                                <th>Nama Peserta</th>
                                <th>Kategori &amp; Instansi</th>
                                <th class="text-center" style="min-width: 110px;">Nilai Pre-Test</th>
                                <th class="text-center" style="min-width: 130px;">Nilai Post-Test</th>
                                <th class="text-center" style="min-width: 90px;">Kenaikan (Gain)</th>
                                <th class="text-center" style="min-width: 120px;">Progres Materi</th>
                                <th class="text-center">Status Kelulusan</th>
                                <th class="text-end">Sertifikat</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($participantScores)): ?>
                                <?php foreach ($participantScores as $idx => $row): ?>
                                    <?php
                                        $pre = $row['pre_test_score'];
                                        $post = $row['post_test_score'];
                                        $isPass = (!empty($row['is_graduated']) || ($post !== null && (float)$post >= (float)$class['min_passing_grade']));
                                        $gain = ($pre !== null && $post !== null) ? ((float)$post - (float)$pre) : null;
                                    ?>
                                    <tr>
                                        <td class="text-muted small"><?= $idx + 1 ?></td>
                                        <td>
                                            <div class="fw-bold text-dark"><?= esc($row['nama_lengkap']) ?></div>
                                            <small class="text-muted"><i class="fa-solid fa-envelope me-1"></i> <?= esc($row['email']) ?></small>
                                        </td>
                                        <td>
                                            <span class="badge badge-<?= esc($row['kategori_peserta']) ?> mb-1">
                                                <?= ($row['kategori_peserta'] === 'mahasiswa_magang') ? 'Mahasiswa' : (($row['kategori_peserta'] === 'siswa') ? 'Siswa Sekolah' : (($row['kategori_peserta'] === 'partai_politik') ? 'Partai Politik' : 'Masyarakat')) ?>
                                            </span>
                                            <div class="small text-secondary"><?= esc($row['instansi'] ?: '-') ?></div>
                                        </td>
                                        <td class="text-center">
                                            <?php if ($pre !== null): ?>
                                                <span class="badge bg-light text-dark border fs-6 px-3 py-1 fw-bold">
                                                    <?= number_format($pre, 0) ?>
                                                </span>
                                            <?php else: ?>
                                                <span class="badge bg-secondary bg-opacity-10 text-muted border">
                                                    Belum Tes
                                                </span>
                                            <?php endif; ?>
                                        </td>
                                        <td class="text-center">
                                            <?php if ($post !== null): ?>
                                                <span class="badge <?= $isPass ? 'bg-success' : 'bg-danger' ?> fs-6 px-3 py-1 fw-bold">
                                                    <?= number_format($post, 0) ?>
                                                </span>
                                                <div class="small text-muted mt-1" style="font-size: 0.72rem;">
                                                    <?= $isPass ? '<span class="text-success fw-semibold"><i class="fa-solid fa-check"></i> Memenuhi Batas</span>' : '<span class="text-danger fw-semibold"><i class="fa-solid fa-xmark"></i> Dibawah Batas</span>' ?>
                                                </div>
                                            <?php else: ?>
                                                <span class="badge bg-secondary bg-opacity-10 text-muted border">
                                                    Belum Ujian
                                                </span>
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
                                            <div class="d-flex align-items-center gap-2">
                                                <div class="progress flex-grow-1" style="height: 6px;">
                                                    <div class="progress-bar <?= ($row['progress_persen'] ?? 0) == 100 ? 'bg-success' : 'bg-primary' ?>" role="progressbar" style="width: <?= $row['progress_persen'] ?? 0 ?>%"></div>
                                                </div>
                                                <span class="small fw-semibold"><?= $row['progress_persen'] ?? 0 ?>%</span>
                                            </div>
                                        </td>
                                        <td class="text-center">
                                            <?php if ($isPass): ?>
                                                <span class="badge bg-success bg-opacity-10 text-success border border-success py-1 px-2">
                                                    <i class="fa-solid fa-circle-check me-1"></i> LULUS
                                                </span>
                                            <?php else: ?>
                                                <span class="badge bg-secondary bg-opacity-10 text-secondary border py-1 px-2">
                                                    <i class="fa-solid fa-hourglass-half me-1"></i> Belum Lulus
                                                </span>
                                            <?php endif; ?>
                                        </td>
                                        <td class="text-end">
                                            <?php if (!empty($row['certificate_id'])): ?>
                                                <a href="<?= base_url('certificate/view/' . $row['certificate_id']) ?>" target="_blank" class="btn btn-sm btn-outline-success" title="Lihat Sertifikat Kelulusan">
                                                    <i class="fa-solid fa-certificate me-1"></i> Sertifikat
                                                </a>
                                            <?php else: ?>
                                                <span class="small text-muted fst-italic">-</span>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="9" class="text-center py-4 text-muted">
                                        <i class="fa-solid fa-users-slash fs-3 d-block mb-2 text-secondary"></i>
                                        Belum ada peserta yang mendaftar atau mengerjakan ujian pada kelas ini.
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <script>
            function filterScoresTable() {
                var input = document.getElementById("searchScoresInput");
                var filter = input.value.toUpperCase();
                var table = document.getElementById("scoresTable");
                var tr = table.getElementsByTagName("tr");

                for (var i = 1; i < tr.length; i++) {
                    var text = tr[i].textContent || tr[i].innerText;
                    if (text.toUpperCase().indexOf(filter) > -1) {
                        tr[i].style.display = "";
                    } else {
                        tr[i].style.display = "none";
                    }
                }
            }
        </script>
    <?php endif; ?>
</div>
<?= $this->endSection() ?>
