<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>

<!-- Breadcrumb Navigasi -->
<nav class="bg-white border-bottom py-3 mb-4" aria-label="breadcrumb">
    <div class="container">
        <ol class="breadcrumb mb-0 small">
            <li class="breadcrumb-item"><a href="<?= base_url() ?>" class="text-decoration-none text-muted"><i class="fa-solid fa-house me-1"></i> Beranda</a></li>
            <li class="breadcrumb-item"><a href="<?= base_url('classes') ?>" class="text-decoration-none text-muted">Katalog Kelas</a></li>
            <li class="breadcrumb-item active text-danger fw-semibold" aria-current="page"><?= esc(format_nama_gelar($instructor['nama_lengkap'])) ?></li>
        </ol>
    </div>
</nav>

<div class="container pb-5">
    <!-- Header Kartu Profil Narasumber -->
    <div class="card border-0 shadow-sm rounded-4 overflow-hidden mb-5">
        <div class="instructor-hero-banner p-4 p-md-5 position-relative" style="background: #0f172a linear-gradient(135deg, #0f172a 0%, #1e293b 55%, #991b1b 100%) !important; color: #ffffff !important;">
            <div class="row align-items-center position-relative" style="z-index: 2;">
                <!-- Avatar Bulat Besar -->
                <div class="col-auto text-center mb-3 mb-md-0">
                    <div class="position-relative d-inline-block">
                        <?php if (!empty($instructor['foto_profil']) && file_exists(FCPATH . $instructor['foto_profil'])): ?>
                            <img src="<?= base_url(esc($instructor['foto_profil'])) ?>" 
                                 alt="<?= esc($instructor['nama_lengkap']) ?>" 
                                 class="rounded-circle object-fit-cover shadow-lg border border-4 border-white" 
                                 style="width: 140px; height: 140px;">
                        <?php else: ?>
                            <div class="rounded-circle bg-danger bg-opacity-25 text-white d-flex align-items-center justify-content-center shadow-lg border border-4 border-white mx-auto" 
                                 style="width: 140px; height: 140px; font-size: 3.5rem;">
                                <i class="fa-solid fa-user-tie"></i>
                            </div>
                        <?php endif; ?>
                        <span class="position-absolute bottom-0 end-0 bg-success border border-2 border-white rounded-circle p-2" title="Narasumber Aktif" style="width: 22px; height: 22px;"></span>
                    </div>
                </div>

                <!-- Info Profil -->
                <div class="col text-center text-md-start" style="color: #ffffff !important;">
                    <div class="d-flex flex-wrap align-items-center justify-content-center justify-content-md-start gap-2 mb-2">
                        <span class="badge bg-danger px-3 py-1 rounded-pill small fw-semibold text-white">
                            <i class="fa-solid fa-chalkboard-user me-1"></i> Narasumber & Pengajar
                        </span>
                        <?php if (!empty($instructor['instansi'])): ?>
                            <span class="badge bg-white bg-opacity-20 text-white px-3 py-1 rounded-pill small border border-white border-opacity-25">
                                <i class="fa-solid fa-building-columns me-1"></i> <?= esc($instructor['instansi']) ?>
                            </span>
                        <?php endif; ?>
                    </div>

                    <h1 class="h2 fw-bold mb-2" style="color: #ffffff !important; text-shadow: 0 2px 4px rgba(0,0,0,0.3);"><?= esc(format_nama_gelar($instructor['nama_lengkap'])) ?></h1>

                    <p class="mb-3" style="max-width: 750px; font-size: 0.95rem; line-height: 1.6; color: #e2e8f0 !important;">
                        <?= !empty($instructor['bio']) ? nl2br(esc($instructor['bio'])) : 'Pakar dan praktisi kepemiluan yang berdedikasi dalam mencerdaskan publik serta menyebarkan wawasan edukasi pemilu yang berintegritas.' ?>
                    </p>

                    <!-- Statistik Singkat -->
                    <div class="d-flex flex-wrap justify-content-center justify-content-md-start gap-3 pt-2">
                        <div class="bg-white bg-opacity-10 rounded-3 px-3 py-2 text-center text-md-start border border-white border-opacity-15 shadow-xs">
                            <div class="fs-4 fw-bold" style="color: #ffffff !important;"><?= $totalClasses ?></div>
                            <div class="small" style="color: #cbd5e1 !important;"><i class="fa-solid fa-graduation-cap me-1"></i> Kelas Diampu</div>
                        </div>
                        <div class="bg-white bg-opacity-10 rounded-3 px-3 py-2 text-center text-md-start border border-white border-opacity-15 shadow-xs">
                            <div class="fs-4 fw-bold" style="color: #ffffff !important;"><?= number_format($totalPesertaKumulatif) ?></div>
                            <div class="small" style="color: #cbd5e1 !important;"><i class="fa-solid fa-users me-1"></i> Peserta Terdaftar</div>
                        </div>
                        <?php if ($totalMateriPribadi > 0): ?>
                        <div class="bg-white bg-opacity-10 rounded-3 px-3 py-2 text-center text-md-start border border-white border-opacity-15 shadow-xs">
                            <div class="fs-4 fw-bold" style="color: #ffffff !important;"><?= $totalMateriPribadi ?></div>
                            <div class="small" style="color: #cbd5e1 !important;"><i class="fa-solid fa-book-open me-1"></i> Materi Khusus</div>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
            </div>
        </div>
    </div>

    <!-- Section Daftar Kelas yang Diampu -->
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold text-dark mb-1">
                <i class="fa-solid fa-book-bookmark text-danger me-2"></i>Kelas Pembelajaran yang Diampu
            </h3>
            <p class="text-muted small mb-0">Daftar kelas edukasi kepemiluan yang dibimbing langsung oleh <?= esc(format_nama_gelar($instructor['nama_lengkap'])) ?>.</p>
        </div>
        <a href="<?= base_url('classes') ?>" class="btn btn-outline-secondary btn-sm rounded-pill px-3 mt-2 mt-md-0">
            <i class="fa-solid fa-arrow-left me-1"></i> Lihat Semua Kelas
        </a>
    </div>

    <?php if (!empty($classes)): ?>
        <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4">
            <?php foreach ($classes as $c): ?>
                <?php
                    $today = date('Y-m-d');
                    $isUpcoming = !empty($c['tgl_mulai']) && $today < $c['tgl_mulai'];
                    $isClosed   = !empty($c['tgl_selesai']) && $today > $c['tgl_selesai'];
                ?>
                <div class="col">
                    <div class="card h-100 border rounded-4 shadow-sm hover-lift transition-all overflow-hidden d-flex flex-column">
                        <!-- Thumbnail Kelas -->
                        <div class="position-relative bg-dark" style="height: 180px; overflow: hidden;">
                            <?php if (!empty($c['thumbnail']) && file_exists(FCPATH . $c['thumbnail'])): ?>
                                <img src="<?= base_url(esc($c['thumbnail'])) ?>" alt="<?= esc($c['judul']) ?>" class="w-100 h-100 object-fit-cover">
                            <?php else: ?>
                                <div class="w-100 h-100 d-flex flex-column align-items-center justify-content-center text-white" style="background: linear-gradient(135deg, #1e293b 0%, #dc2626 100%);">
                                    <i class="fa-solid fa-graduation-cap display-4 opacity-50 mb-2"></i>
                                    <span class="badge bg-dark bg-opacity-50 text-white-50 px-2 py-1 small"><?= esc($c['kode_kelas']) ?></span>
                                </div>
                            <?php endif; ?>

                            <!-- Badges Overlay -->
                            <div class="position-absolute top-0 start-0 m-3 d-flex flex-wrap gap-1">
                                <span class="badge bg-danger shadow-sm px-2 py-1">
                                    <?= esc(ucfirst($c['level'] ?? 'dasar')) ?>
                                </span>
                                <span class="badge bg-dark bg-opacity-75 text-white shadow-sm px-2 py-1">
                                    <?= esc(ucfirst($c['tipe_kelas'] ?? 'mandiri')) ?>
                                </span>
                            </div>

                            <div class="position-absolute bottom-0 start-0 end-0 p-2 bg-gradient" style="background: linear-gradient(to top, rgba(0,0,0,0.7), transparent);">
                                <span class="badge bg-light text-dark fw-semibold small shadow-sm">
                                    <i class="fa-solid fa-user-tag text-danger me-1"></i> Peran: <?= esc($c['peran_narasumber'] ?: 'Pengampu Utama') ?>
                                </span>
                            </div>
                        </div>

                        <!-- Body Kelas -->
                        <div class="card-body p-4 d-flex flex-column">
                            <!-- Status Periode & Peserta -->
                            <div class="d-flex justify-content-between align-items-center gap-2 mb-2">
                                <div>
                                    <?php if ($isUpcoming): ?>
                                        <span class="badge bg-warning text-dark"><i class="fa-solid fa-clock me-1"></i> Buka <?= date('d M Y', strtotime($c['tgl_mulai'])) ?></span>
                                    <?php elseif ($isClosed): ?>
                                        <span class="badge bg-secondary"><i class="fa-solid fa-lock me-1"></i> Ditutup <?= date('d M Y', strtotime($c['tgl_selesai'])) ?></span>
                                    <?php else: ?>
                                        <span class="badge bg-success bg-opacity-10 text-success border border-success border-opacity-25">
                                            <i class="fa-solid fa-circle-check me-1"></i> Pendaftaran Buka
                                        </span>
                                    <?php endif; ?>
                                </div>
                                <span class="badge bg-light text-muted border">
                                    <i class="fa-solid fa-users text-danger me-1"></i> <?= (int)$c['total_peserta'] ?> Peserta
                                </span>
                            </div>

                            <!-- Judul Kelas -->
                            <h5 class="card-title fw-bold text-dark mb-2 lh-sm" style="font-size: 1.1rem; min-height: 2.6rem;">
                                <a href="<?= base_url('classes/detail/' . $c['slug']) ?>" class="text-dark text-decoration-none hover-danger">
                                    <?= esc($c['judul']) ?>
                                </a>
                            </h5>

                            <!-- Deskripsi Singkat -->
                            <p class="card-text text-secondary small mb-3 flex-grow-1" style="display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; line-height: 1.5;">
                                <?= esc($c['deskripsi']) ?>
                            </p>

                            <!-- Kolaborasi Pengajar Lain (Jika Ada) -->
                            <?php if (!empty($c['all_instructors']) && count($c['all_instructors']) > 1): ?>
                                <div class="mb-3 pt-2 border-top">
                                    <small class="text-muted d-block mb-1" style="font-size: 0.75rem;">Tim Pengajar Kelas:</small>
                                    <div class="d-flex align-items-center gap-1 flex-wrap">
                                        <?php foreach ($c['all_instructors'] as $co): ?>
                                            <span class="badge bg-light text-dark border d-inline-flex align-items-center py-1 px-2 small <?= $co['user_id'] == $instructor['id'] ? 'border-danger text-danger fw-bold' : '' ?>" title="<?= esc($co['nama_lengkap']) ?>">
                                                <i class="fa-solid fa-chalkboard-user me-1 text-secondary"></i>
                                                <?= esc(format_nama_gelar($co['nama_lengkap'])) ?>
                                            </span>
                                        <?php endforeach; ?>
                                    </div>
                                </div>
                            <?php endif; ?>

                            <!-- Info Metrik Modul & Materi -->
                            <div class="d-flex justify-content-between align-items-center small text-muted border-top pt-3 mb-3">
                                <span><i class="fa-solid fa-cubes text-secondary me-1"></i> <?= (int)$c['total_modules'] ?> Modul</span>
                                <span><i class="fa-solid fa-book-open text-secondary me-1"></i> <?= (int)$c['total_materials'] ?> Materi</span>
                                <span><i class="fa-solid fa-award text-secondary me-1"></i> Bersertifikat</span>
                            </div>

                            <!-- Tombol Pelajari -->
                            <div class="mt-auto">
                                <a href="<?= base_url('classes/detail/' . $c['slug']) ?>" class="btn btn-outline-danger w-100 rounded-pill fw-semibold py-2">
                                    Lihat Detail & Kurikulum <i class="fa-solid fa-arrow-right ms-1"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <div class="card border-0 shadow-sm rounded-4 text-center py-5 px-3">
            <div class="mb-3 text-secondary opacity-50">
                <i class="fa-solid fa-folder-open display-3"></i>
            </div>
            <h5 class="fw-bold text-dark">Belum Ada Kelas yang Diampu</h5>
            <p class="text-muted small mx-auto" style="max-width: 500px;">
                Saat ini kelas pembelajaran yang diampu oleh <?= esc(format_nama_gelar($instructor['nama_lengkap'])) ?> sedang dalam tahap persiapan kurikulum materi. Silakan cek kembali dalam waktu dekat.
            </p>
            <div class="mt-2">
                <a href="<?= base_url('classes') ?>" class="btn btn-danger btn-sm rounded-pill px-4 py-2">
                    <i class="fa-solid fa-compass me-1"></i> Jelajahi Kelas Lainnya
                </a>
            </div>
        </div>
    <?php endif; ?>
</div>

<style>
.hover-lift {
    transition: transform 0.25s ease, box-shadow 0.25s ease;
}
.hover-lift:hover {
    transform: translateY(-5px);
    box-shadow: 0 12px 25px -4px rgba(0, 0, 0, 0.1) !important;
}
.hover-danger:hover {
    color: #dc2626 !important;
}
</style>

<?= $this->endSection() ?>
