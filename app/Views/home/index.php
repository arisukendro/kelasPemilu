<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<!-- Hero Section -->
<section class="py-5 bg-white border-bottom position-relative overflow-hidden">
    <div class="container py-4">
        <div class="row align-items-center g-5">
            <div class="col-lg-7">
                <div class="d-inline-flex align-items-center gap-2 px-3 py-1 bg-danger bg-opacity-10 text-danger rounded-pill fw-semibold small mb-3">
                    <i class="fa-solid fa-bullhorn"></i> Platform Edukasi Pemilu & Demokrasi Terpadu
                </div>
                <h1 class="display-4 fw-extrabold text-dark tracking-tight mb-3">
                    Belajar Pemilu Inklusif, Cerdas, dan Berintegritas
                </h1>
                <p class="lead text-secondary mb-4">
                    Tingkatkan pemahaman kepemiluan Anda. Dirancang khusus untuk <strong>siswa sekolah</strong>, <strong>anak magang & mahasiswa</strong>, hingga <strong>masyarakat umum</strong> bersama narasumber terpercaya.
                </p>

                <div class="d-flex flex-wrap gap-3 mb-4">
                    <a href="<?= base_url('classes') ?>" class="btn btn-primary btn-lg d-flex align-items-center gap-2">
                        <i class="fa-solid fa-graduation-cap"></i> Jelajahi Kelas
                    </a>
                    <a href="<?= base_url('verifikasi') ?>" class="btn btn-outline-secondary btn-lg d-flex align-items-center gap-2">
                        <i class="fa-solid fa-qrcode"></i> Cek Keaslian Sertifikat
                    </a>
                </div>

                <div class="row g-3 pt-3 border-top">
                    <div class="col-4">
                        <div class="fw-bold fs-4 text-dark"><i class="fa-solid fa-users text-danger me-1"></i> Semua Kalangan</div>
                        <div class="small text-muted">Siswa, Magang, Umum</div>
                    </div>
                    <div class="col-4">
                        <div class="fw-bold fs-4 text-dark"><i class="fa-solid fa-chalkboard-user text-primary me-1"></i> Narasumber</div>
                        <div class="small text-muted">Pakar & Praktisi Teruji</div>
                    </div>
                    <div class="col-4">
                        <div class="fw-bold fs-4 text-dark"><i class="fa-solid fa-certificate text-warning me-1"></i> Sertifikat</div>
                        <div class="small text-muted">Verifikasi QR Publik</div>
                    </div>
                </div>
            </div>

            <div class="col-lg-5">
                <div class="card p-4 shadow-lg border-0 bg-light rounded-4">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <span class="badge bg-danger px-3 py-2">Alur Pembelajaran Terpadu</span>
                        <span class="text-muted small"><i class="fa-solid fa-clock"></i> Fleksibel & Terjadwal</span>
                    </div>

                    <div class="d-flex flex-column gap-3">
                        <div class="p-3 bg-white rounded-3 border d-flex align-items-center gap-3">
                            <div class="bg-primary text-white rounded-circle p-2 px-3 fw-bold">1</div>
                            <div>
                                <h6 class="mb-0 fw-bold">Presensi & Pre-Test</h6>
                                <small class="text-muted">Ukur pemahaman awal sebelum memulai kelas</small>
                            </div>
                        </div>
                        <div class="p-3 bg-white rounded-3 border d-flex align-items-center gap-3">
                            <div class="bg-danger text-white rounded-circle p-2 px-3 fw-bold">2</div>
                            <div>
                                <h6 class="mb-0 fw-bold">Modul Multimedia Hybrid</h6>
                                <small class="text-muted">Slide, PDF, Gambar, Video & Podcast dari beragam pemateri</small>
                            </div>
                        </div>
                        <div class="p-3 bg-white rounded-3 border d-flex align-items-center gap-3">
                            <div class="bg-warning text-dark rounded-circle p-2 px-3 fw-bold">3</div>
                            <div>
                                <h6 class="mb-0 fw-bold">Kuis &amp; Ujian Evaluasi</h6>
                                <small class="text-muted">Evaluasi pemahaman materi dengan batas standar kelulusan</small>
                            </div>
                        </div>
                        <div class="p-3 bg-white rounded-3 border d-flex align-items-center gap-3">
                            <div class="bg-success text-white rounded-circle p-2 px-3 fw-bold">4</div>
                            <div>
                                <h6 class="mb-0 fw-bold">Sertifikat Digital</h6>
                                <small class="text-muted">Terbit otomatis lengkap dengan kode QR anti-pemalsuan</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Segmentasi Sasaran Peserta -->
<section class="py-5 bg-light">
    <div class="container">
        <div class="text-center mb-5">
            <h6 class="text-danger fw-bold text-uppercase">Peserta Sasaran</h6>
            <h2 class="fw-bold">Kurikulum Terbuka untuk Seluruh Elemen Bangsa</h2>
            <p class="text-muted">Setiap kategori peserta mendapatkan materi yang disesuaikan dengan kebutuhan dan perannya.</p>
        </div>

        <div class="row g-4">
            <div class="col-md-4">
                <div class="card h-100 p-4 border-0 card-hover">
                    <div class="d-inline-flex p-3 rounded-3 bg-primary bg-opacity-10 text-primary mb-3 align-self-start">
                        <i class="fa-solid fa-school fs-3"></i>
                    </div>
                    <h5 class="fw-bold">Siswa Sekolah (Pemilih Pemula)</h5>
                    <p class="text-muted small">
                        Pendidikan pemilih pemula tingkat SMA/SMK untuk membangun kesadaran kritis, mengenal hak suara, menghindari hoaks pemilu, dan memahami pentingnya partisipasi aktif.
                    </p>
                    <div class="mt-auto pt-2">
                        <span class="badge badge-siswa px-3 py-1">Edukasi Pemula</span>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card h-100 p-4 border-0 card-hover">
                    <div class="d-inline-flex p-3 rounded-3 bg-warning bg-opacity-10 text-warning mb-3 align-self-start">
                        <i class="fa-solid fa-user-graduate fs-3"></i>
                    </div>
                    <h5 class="fw-bold">Anak Magang & Mahasiswa</h5>
                    <p class="text-muted small">
                        Pendalaman regulasi, hukum acara kepemiluan, tata kelola logistik, pemantauan partisipatif, serta metodologi survei dan riset pemilu untuk mahasiswa magang.
                    </p>
                    <div class="mt-auto pt-2">
                        <span class="badge badge-magang px-3 py-1">Kapasitas Akademik & Riset</span>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card h-100 p-4 border-0 card-hover">
                    <div class="d-inline-flex p-3 rounded-3 bg-success bg-opacity-10 text-success mb-3 align-self-start">
                        <i class="fa-solid fa-users-line fs-3"></i>
                    </div>
                    <h5 class="fw-bold">Masyarakat Umum & Komunitas</h5>
                    <p class="text-muted small">
                        Pemberdayaan masyarakat sipil untuk mewujudkan pemilu bersih, tolak politik uang (*vote buying*), dan peran relawan pengawas di lingkungan TPS.
                    </p>
                    <div class="mt-auto pt-2">
                        <span class="badge badge-umum px-3 py-1">Pengawasan Partisipatif</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Featured Classes -->
<section class="py-5 bg-white">
    <div class="container">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4">
            <div>
                <h6 class="text-danger fw-bold text-uppercase">Katalog Kelas</h6>
                <h2 class="fw-bold">Kelas Unggulan Tersedia</h2>
            </div>
            <a href="<?= base_url('classes') ?>" class="btn btn-outline-danger fw-semibold mt-2 mt-md-0">
                Lihat Semua Kelas <i class="fa-solid fa-arrow-right ms-1"></i>
            </a>
        </div>

        <div class="row g-4">
            <?php if (!empty($classes)): ?>
                <?php foreach ($classes as $c): ?>
                    <div class="col-lg-4 col-md-6">
                        <div class="card h-100 card-hover overflow-hidden shadow-sm border-0">
                            <!-- Sampul Kelas (Thumbnail Gambar atau Fallback Gradient) -->
                            <div class="position-relative overflow-hidden" style="height: 180px; background-color: #0f172a;">
                                <?php if (!empty($c['thumbnail']) && file_exists(FCPATH . $c['thumbnail'])): ?>
                                    <img src="<?= base_url(esc($c['thumbnail'])) ?>" alt="<?= esc($c['judul']) ?>" class="w-100 h-100" style="object-fit: cover;">
                                <?php else: ?>
                                    <div class="w-100 h-100 d-flex flex-column align-items-center justify-content-center text-white" style="background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);">
                                        <i class="fa-solid fa-book-open-reader fs-1 opacity-75 mb-2"></i>
                                    </div>
                                <?php endif; ?>
                                <div class="badge bg-danger position-absolute top-0 end-0 m-3 shadow-sm"><?= strtoupper($c['level']) ?></div>
                                <div class="badge bg-dark bg-opacity-75 position-absolute top-0 start-0 m-3 shadow-sm">
                                    <?= ($c['tipe_kelas'] === 'self_paced') ? 'Belajar Mandiri' : 'Kelas Terjadwal' ?>
                                </div>
                            </div>

                            <div class="card-body d-flex flex-column p-4">
                                <!-- Peserta & Tanggal Berlaku -->
                                <div class="d-flex flex-wrap align-items-center justify-content-between gap-1 mb-2">
                                    <span class="badge bg-light text-dark border">
                                        <i class="fa-solid fa-users text-primary me-1"></i> <?= (int)($c['total_peserta'] ?? 0) ?> Peserta
                                    </span>
                                    <span class="small text-muted">
                                        <?php if (!empty($c['tgl_mulai']) && !empty($c['tgl_selesai'])): ?>
                                            <i class="fa-solid fa-calendar-days text-danger me-1"></i> <?= date('d M', strtotime($c['tgl_mulai'])) ?> - <?= date('d M Y', strtotime($c['tgl_selesai'])) ?>
                                        <?php elseif (!empty($c['tgl_mulai'])): ?>
                                            <i class="fa-solid fa-calendar-days text-success me-1"></i> Mulai <?= date('d M Y', strtotime($c['tgl_mulai'])) ?> &bull; <i class="fa-solid fa-infinity text-success"></i> Selamanya
                                        <?php else: ?>
                                            <i class="fa-solid fa-infinity text-success me-1"></i> Berlaku Selamanya
                                        <?php endif; ?>
                                    </span>
                                </div>

                                <!-- Prasyarat jika ada -->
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
                                    <small class="text-muted d-block mb-1 fw-semibold">Narasumber / Tim Pengajar:</small>
                                    <div class="d-flex flex-wrap gap-1">
                                        <?php if (!empty($c['instructors'])): ?>
                                            <?php foreach ($c['instructors'] as $ins): ?>
                                                <span class="badge bg-light text-dark border d-inline-flex align-items-center py-1 px-2">
                                                    <?php if (!empty($ins['foto_profil']) && file_exists(FCPATH . $ins['foto_profil'])): ?>
                                                        <img src="<?= base_url(esc($ins['foto_profil'])) ?>" alt="<?= esc($ins['nama_lengkap']) ?>" class="rounded-circle me-1 object-fit-cover shadow-xs" style="width: 18px; height: 18px;">
                                                    <?php else: ?>
                                                        <i class="fa-solid fa-chalkboard-user text-primary me-1"></i>
                                                    <?php endif; ?>
                                                    <?= esc($ins['nama_lengkap']) ?>
                                                </span>
                                            <?php endforeach; ?>
                                        <?php else: ?>
                                            <span class="text-muted small">Pakar Pemilu</span>
                                        <?php endif; ?>
                                    </div>
                                </div>

                                <div class="mt-auto pt-3 border-top d-flex align-items-center justify-content-between">
                                    <span class="small text-muted"><i class="fa-solid fa-award text-warning me-1"></i> Batas Lulus: <?= $c['min_passing_grade'] ?></span>
                                    <a href="<?= base_url('classes/detail/' . $c['slug']) ?>" class="btn btn-sm btn-primary">
                                        Detail Kelas <i class="fa-solid fa-chevron-right ms-1"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="col-12 text-center py-5">
                    <p class="text-muted">Belum ada kelas yang dipublikasikan.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>

<!-- Tim Narasumber -->
<section class="py-5 bg-light position-relative overflow-hidden" id="section-narasumber">
    <div class="container">
        <div class="text-center mb-4">
            <span class="badge bg-danger bg-opacity-10 text-danger border border-danger border-opacity-10 px-3 py-1 rounded-pill fw-semibold text-uppercase small mb-2">
                <i class="fa-solid fa-chalkboard-user me-1"></i> Kolaborasi Multi-Narasumber
            </span>
            <h2 class="fw-bold text-dark">Belajar Langsung dari Pakar & Praktisi Kepemiluan</h2>
            <p class="text-muted mx-auto" style="max-width: 680px;">
                Kelas diampu oleh komisioner KPU, akademisi, dan praktisi kepemiluan terpercaya untuk memberikan wawasan yang komprehensif dan aplikatif. Klik profil narasumber untuk melihat kelas yang diampu.
            </p>
        </div>

        <?php if (!empty($instructors)): ?>
            <!-- Pencarian & Filter Cepat Narasumber -->
            <div class="row justify-content-center mb-4">
                <div class="col-md-7 col-lg-5">
                    <div class="input-group input-group-sm bg-white rounded-pill shadow-sm border p-1">
                        <span class="input-group-text bg-transparent border-0 ps-3 text-muted">
                            <i class="fa-solid fa-magnifying-glass"></i>
                        </span>
                        <input type="text" id="searchInstructor" class="form-control border-0 shadow-none ps-2" placeholder="Cari nama narasumber atau instansi..." autocomplete="off">
                        <button class="btn btn-sm btn-link text-muted border-0 pe-3 d-none" id="btnClearInstructorSearch" type="button" title="Bersihkan pencarian">
                            <i class="fa-solid fa-xmark"></i>
                        </button>
                    </div>
                    <div class="d-flex justify-content-between align-items-center px-2 mt-2 small text-muted">
                        <span><i class="fa-solid fa-users text-danger me-1"></i> <strong id="instructorVisibleCount"><?= count($instructors) ?></strong> Narasumber Tersedia</span>
                        <span id="searchFeedback" class="text-danger fw-semibold d-none">Menampilkan hasil pencarian</span>
                    </div>
                </div>
            </div>

            <?php
                // Siapkan kumpulan item untuk slider kontinu tak berujung (seamless infinite loop)
                $slideInstructors = [];
                if (!empty($instructors)) {
                    // Gandakan 4 set agar track cukup panjang melampaui lebar layar (clientWidth)
                    $slideInstructors = array_merge($instructors, $instructors, $instructors, $instructors);
                }
            ?>

            <!-- 1. Tampilan Slider Carousel Pelan (Default Mode) -->
            <div class="instructor-slider-container position-relative mb-2" id="instructorSliderWrapper">
                <!-- Tombol Navigasi Slider Kiri / Kanan -->
                <button type="button" class="btn btn-light shadow-sm border rounded-circle slider-nav-btn slider-nav-prev" id="btnSlidePrev" title="Geser ke kiri" aria-label="Sebelumnya">
                    <i class="fa-solid fa-chevron-left"></i>
                </button>
                <button type="button" class="btn btn-light shadow-sm border rounded-circle slider-nav-btn slider-nav-next" id="btnSlideNext" title="Geser ke kanan" aria-label="Selanjutnya">
                    <i class="fa-solid fa-chevron-right"></i>
                </button>

                <!-- Track Slider Horizontal Bergeser Pelan -->
                <div class="instructor-slider-track" id="instructorSliderTrack">
                    <?php foreach ($slideInstructors as $inst): ?>
                        <a href="<?= base_url('instructors/detail/' . $inst['id']) ?>" 
                           class="instructor-circle-card text-decoration-none" 
                           title="Klik untuk melihat profil dan kelas yang diampu oleh <?= esc(format_nama_gelar($inst['nama_lengkap'])) ?>">
                            <!-- Lingkaran Avatar Bulat -->
                            <div class="instructor-avatar-wrap">
                                <?php if (!empty($inst['foto_profil']) && file_exists(FCPATH . $inst['foto_profil'])): ?>
                                    <img src="<?= base_url(esc($inst['foto_profil'])) ?>" 
                                         alt="<?= esc($inst['nama_lengkap']) ?>" 
                                         class="instructor-avatar-img">
                                <?php else: ?>
                                    <div class="instructor-avatar-placeholder">
                                        <i class="fa-solid fa-user-tie"></i>
                                    </div>
                                <?php endif; ?>
                                <span class="instructor-avatar-badge" title="Narasumber Aktif">
                                    <i class="fa-solid fa-check"></i>
                                </span>
                            </div>

                            <!-- Nama Narasumber (Format Gelar Tidak UPPERCASE) -->
                            <div class="instructor-name">
                                <?= esc(format_nama_gelar($inst['nama_lengkap'])) ?>
                            </div>

                            <!-- Instansi -->
                            <div class="instructor-instansi" title="<?= esc($inst['instansi'] ?: 'Pakar Kepemiluan') ?>">
                                <?= esc($inst['instansi'] ?: 'Pakar Kepemiluan') ?>
                            </div>

                            <!-- Badge Kelas -->
                            <div class="mt-1">
                                <?php if (!empty($inst['total_classes']) && $inst['total_classes'] > 0): ?>
                                    <span class="badge bg-danger bg-opacity-10 text-danger border border-danger border-opacity-15 rounded-pill px-2 py-1 small">
                                        <i class="fa-solid fa-graduation-cap me-1"></i> <?= $inst['total_classes'] ?> Kelas Diampu
                                    </span>
                                <?php else: ?>
                                    <span class="badge bg-secondary bg-opacity-10 text-secondary border border-secondary border-opacity-15 rounded-pill px-2 py-1 small">
                                        <i class="fa-solid fa-chalkboard-user me-1"></i> Narasumber
                                    </span>
                                <?php endif; ?>
                            </div>
                        </a>
                    <?php endforeach; ?>
                </div>
            </div>

            <!-- 2. Tampilan Grid Hasil Pencarian (Muncul saat user mengetik) -->
            <div id="searchGridWrapper" class="d-none">
                <div class="row row-cols-2 row-cols-sm-3 row-cols-md-4 row-cols-lg-6 g-3 justify-content-center pt-2" id="searchInstructorGrid">
                    <?php foreach ($instructors as $inst): ?>
                        <div class="col search-instructor-col"
                             data-name="<?= esc(strtolower($inst['nama_lengkap'])) ?>"
                             data-instansi="<?= esc(strtolower($inst['instansi'] ?? '')) ?>"
                             data-bio="<?= esc(strtolower($inst['bio'] ?? '')) ?>">
                            <a href="<?= base_url('instructors/detail/' . $inst['id']) ?>" 
                               class="instructor-circle-card d-block text-decoration-none p-3 rounded-4 bg-white shadow-sm border h-100 mx-auto" 
                               title="Klik untuk melihat profil dan kelas yang diampu oleh <?= esc(format_nama_gelar($inst['nama_lengkap'])) ?>">
                                <div class="instructor-avatar-wrap mb-2">
                                    <?php if (!empty($inst['foto_profil']) && file_exists(FCPATH . $inst['foto_profil'])): ?>
                                        <img src="<?= base_url(esc($inst['foto_profil'])) ?>" 
                                             alt="<?= esc($inst['nama_lengkap']) ?>" 
                                             class="instructor-avatar-img">
                                    <?php else: ?>
                                        <div class="instructor-avatar-placeholder">
                                            <i class="fa-solid fa-user-tie"></i>
                                        </div>
                                    <?php endif; ?>
                                    <span class="instructor-avatar-badge">
                                        <i class="fa-solid fa-check"></i>
                                    </span>
                                </div>
                                <div class="instructor-name">
                                    <?= esc(format_nama_gelar($inst['nama_lengkap'])) ?>
                                </div>
                                <div class="instructor-instansi" title="<?= esc($inst['instansi'] ?: 'Pakar Kepemiluan') ?>">
                                    <?= esc($inst['instansi'] ?: 'Pakar Kepemiluan') ?>
                                </div>
                                <div class="mt-1">
                                    <?php if (!empty($inst['total_classes']) && $inst['total_classes'] > 0): ?>
                                        <span class="badge bg-danger bg-opacity-10 text-danger border border-danger border-opacity-15 rounded-pill px-2 py-1 small">
                                            <i class="fa-solid fa-graduation-cap me-1"></i> <?= $inst['total_classes'] ?> Kelas
                                        </span>
                                    <?php else: ?>
                                        <span class="badge bg-secondary bg-opacity-10 text-secondary border border-secondary border-opacity-15 rounded-pill px-2 py-1 small">
                                            <i class="fa-solid fa-chalkboard-user me-1"></i> Narasumber
                                        </span>
                                    <?php endif; ?>
                                </div>
                            </a>
                        </div>
                    <?php endforeach; ?>
                </div>

                <!-- State Saat Pencarian Tidak Ditemukan -->
                <div id="noInstructorMatch" class="text-center py-5 d-none">
                    <div class="text-muted mb-2"><i class="fa-solid fa-user-slash fs-1 text-secondary opacity-50"></i></div>
                    <h6 class="text-secondary fw-semibold">Narasumber Tidak Ditemukan</h6>
                    <p class="small text-muted mb-3">Coba gunakan kata kunci pencarian nama atau instansi lainnya.</p>
                    <button type="button" class="btn btn-outline-danger btn-sm rounded-pill px-3" id="btnResetSearch">
                        <i class="fa-solid fa-rotate-left me-1"></i> Bersihkan Pencarian
                    </button>
                </div>
            </div>

        <?php else: ?>
            <div class="text-center py-5">
                <p class="text-muted mb-0">Daftar narasumber sedang disiapkan.</p>
            </div>
        <?php endif; ?>
    </div>
</section>

<style>
/* Styling Kartu Narasumber Bulat & Slider Pelan */
.instructor-slider-container {
    position: relative;
    width: 100%;
    overflow: hidden;
    padding: 10px 0;
}

/* Gradient Fade Mask halus di tepi kiri & kanan slider */
.instructor-slider-container::before,
.instructor-slider-container::after {
    content: '';
    position: absolute;
    top: 0;
    bottom: 0;
    width: 48px;
    z-index: 4;
    pointer-events: none;
}
.instructor-slider-container::before {
    left: 0;
    background: linear-gradient(to right, #f8fafc, rgba(248, 250, 252, 0));
}
.instructor-slider-container::after {
    right: 0;
    background: linear-gradient(to left, #f8fafc, rgba(248, 250, 252, 0));
}

[data-bs-theme="dark"] .instructor-slider-container::before {
    background: linear-gradient(to right, #0f172a, rgba(15, 23, 42, 0));
}
[data-bs-theme="dark"] .instructor-slider-container::after {
    background: linear-gradient(to left, #0f172a, rgba(15, 23, 42, 0));
}

/* Track Slider Horizontal */
.instructor-slider-track {
    display: flex;
    gap: 24px;
    overflow-x: auto;
    scroll-behavior: auto;
    scrollbar-width: none; /* Firefox */
    -ms-overflow-style: none; /* IE/Edge */
    padding: 15px 12px;
    user-select: none;
    -webkit-user-select: none;
}
.instructor-slider-track::-webkit-scrollbar {
    display: none; /* Chrome, Safari */
}

/* Item Kartu Bulat */
.instructor-circle-card {
    flex: 0 0 170px;
    width: 170px;
    text-align: center;
    transition: transform 0.25s cubic-bezier(0.16, 1, 0.3, 1), box-shadow 0.25s ease;
    cursor: pointer;
    display: flex;
    flex-direction: column;
    align-items: center;
}

.instructor-circle-card:hover {
    transform: translateY(-6px);
}

/* Lingkaran Avatar Bulat */
.instructor-avatar-wrap {
    position: relative;
    width: 108px;
    height: 108px;
    margin: 0 auto 10px;
    border-radius: 50%;
    padding: 4px;
    background: #ffffff;
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
    border: 2px solid rgba(220, 38, 38, 0.18);
    transition: all 0.3s cubic-bezier(0.16, 1, 0.3, 1);
}

.instructor-circle-card:hover .instructor-avatar-wrap {
    transform: scale(1.08);
    border-color: #dc2626;
    box-shadow: 0 10px 25px rgba(220, 38, 38, 0.28);
}

.instructor-avatar-img {
    width: 100%;
    height: 100%;
    border-radius: 50%;
    object-fit: cover;
    display: block;
}

.instructor-avatar-placeholder {
    width: 100%;
    height: 100%;
    border-radius: 50%;
    background: linear-gradient(135deg, #fee2e2 0%, #fecaca 100%);
    color: #dc2626;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 2.3rem;
}

.instructor-avatar-badge {
    position: absolute;
    bottom: 2px;
    right: 2px;
    width: 24px;
    height: 24px;
    border-radius: 50%;
    background-color: #dc2626;
    color: #ffffff;
    border: 2px solid #ffffff;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 0.65rem;
    box-shadow: 0 2px 6px rgba(0,0,0,0.2);
}

/* Teks Nama */
.instructor-name {
    font-size: 0.88rem;
    font-weight: 700;
    color: #1e293b;
    line-height: 1.3;
    height: 2.3rem;
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
    margin-bottom: 3px;
    transition: color 0.2s ease;
    word-break: break-word;
}

[data-bs-theme="dark"] .instructor-name {
    color: #f1f5f9;
}

.instructor-circle-card:hover .instructor-name {
    color: #dc2626 !important;
}

/* Instansi */
.instructor-instansi {
    font-size: 0.74rem;
    color: #64748b;
    line-height: 1.25;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
    max-width: 155px;
}

/* Tombol Navigasi Slider */
.slider-nav-btn {
    position: absolute;
    top: 50%;
    transform: translateY(-50%);
    width: 40px;
    height: 40px;
    z-index: 10;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #475569;
    background-color: #ffffff;
    transition: all 0.2s ease;
    border: 1px solid #e2e8f0;
}
.slider-nav-btn:hover {
    background-color: #dc2626;
    color: #ffffff;
    border-color: #dc2626;
    box-shadow: 0 4px 12px rgba(220, 38, 38, 0.25);
}
.slider-nav-prev {
    left: 8px;
}
.slider-nav-next {
    right: 8px;
}

@media (max-width: 768px) {
    .instructor-circle-card {
        flex: 0 0 145px;
        width: 145px;
    }
    .instructor-avatar-wrap {
        width: 92px;
        height: 92px;
    }
    .instructor-avatar-placeholder {
        font-size: 2rem;
    }
    .slider-nav-btn {
        width: 34px;
        height: 34px;
        font-size: 0.85rem;
    }
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const searchInput = document.getElementById('searchInstructor');
    const clearBtn = document.getElementById('btnClearInstructorSearch');
    const btnResetSearch = document.getElementById('btnResetSearch');
    const searchGridWrapper = document.getElementById('searchGridWrapper');
    const searchCols = document.querySelectorAll('.search-instructor-col');
    const noMatch = document.getElementById('noInstructorMatch');
    const visibleCount = document.getElementById('instructorVisibleCount');
    const searchFeedback = document.getElementById('searchFeedback');

    const sliderWrapper = document.getElementById('instructorSliderWrapper');
    const track = document.getElementById('instructorSliderTrack');
    const btnPrev = document.getElementById('btnSlidePrev');
    const btnNext = document.getElementById('btnSlideNext');

    let isPaused = false;
    let resumeTimeout = null;
    let animationFrameId = null;
    const speed = 0.55; // Piksel per frame (pergerakan halus dan tenang)

    // ==========================================
    // 1. SLIDER CAROUSEL PELAN OTOMATIS
    // ==========================================
    if (track && sliderWrapper) {
        const totalOriginal = <?= count($instructors) ?>;
        const cards = track.querySelectorAll('.instructor-circle-card');
        let singleLoopWidth = 0;

        function calculateLoopWidth() {
            if (cards.length > totalOriginal && totalOriginal > 0) {
                // Jarak offset antara kartu pertama dan kartu pertama di set kedua adalah 1 siklus penuh
                singleLoopWidth = cards[totalOriginal].offsetLeft - cards[0].offsetLeft;
            }
        }
        calculateLoopWidth();
        window.addEventListener('resize', calculateLoopWidth);

        function autoScroll() {
            if (!isPaused && track) {
                track.scrollLeft += speed;
                // Seamless infinite loop: saat melewati 1 siklus penuh, kurangi posisinya sebesar 1 siklus
                if (singleLoopWidth > 0 && track.scrollLeft >= singleLoopWidth) {
                    track.scrollLeft -= singleLoopWidth;
                } else if (track.scrollLeft >= (track.scrollWidth - track.clientWidth - 2)) {
                    // Fallback pengaman jika mencapai batas fisik
                    track.scrollLeft = 0;
                }
            }
            animationFrameId = requestAnimationFrame(autoScroll);
        }

        // Mulai auto-scroll
        animationFrameId = requestAnimationFrame(autoScroll);

        // Jeda (pause) saat mouse diarahkan ke area slider
        sliderWrapper.addEventListener('mouseenter', function () {
            isPaused = true;
            if (resumeTimeout) clearTimeout(resumeTimeout);
        });

        // Lanjut jalan saat kursor keluar
        sliderWrapper.addEventListener('mouseleave', function () {
            isPaused = false;
        });

        // Dukungan Touch / Swipe di Layar Sentuh
        sliderWrapper.addEventListener('touchstart', function () {
            isPaused = true;
            if (resumeTimeout) clearTimeout(resumeTimeout);
        }, { passive: true });

        sliderWrapper.addEventListener('touchend', function () {
            if (resumeTimeout) clearTimeout(resumeTimeout);
            resumeTimeout = setTimeout(function () {
                isPaused = false;
            }, 1800);
        }, { passive: true });

        // Tombol Navigasi Manual Kiri
        if (btnPrev) {
            btnPrev.addEventListener('click', function (e) {
                e.preventDefault();
                isPaused = true;
                track.scrollBy({ left: -220, behavior: 'smooth' });
                if (resumeTimeout) clearTimeout(resumeTimeout);
                resumeTimeout = setTimeout(function () {
                    isPaused = false;
                }, 2000);
            });
        }

        // Tombol Navigasi Manual Kanan
        if (btnNext) {
            btnNext.addEventListener('click', function (e) {
                e.preventDefault();
                isPaused = true;
                track.scrollBy({ left: 220, behavior: 'smooth' });
                if (resumeTimeout) clearTimeout(resumeTimeout);
                resumeTimeout = setTimeout(function () {
                    isPaused = false;
                }, 2000);
            });
        }
    }

    // ==========================================
    // 2. PENCARIAN REALTIME NARASUMBER
    // ==========================================
    if (searchInput) {
        searchInput.addEventListener('input', function () {
            const query = this.value.trim().toLowerCase();

            if (query.length > 0) {
                // Jeda slider dan sembunyikan mode carousel
                isPaused = true;
                if (sliderWrapper) sliderWrapper.classList.add('d-none');
                if (searchGridWrapper) searchGridWrapper.classList.remove('d-none');
                if (clearBtn) clearBtn.classList.remove('d-none');
                if (searchFeedback) searchFeedback.classList.remove('d-none');

                let matchCount = 0;
                searchCols.forEach(col => {
                    const name = col.getAttribute('data-name') || '';
                    const instansi = col.getAttribute('data-instansi') || '';
                    const bio = col.getAttribute('data-bio') || '';

                    if (name.includes(query) || instansi.includes(query) || bio.includes(query)) {
                        col.classList.remove('d-none');
                        matchCount++;
                    } else {
                        col.classList.add('d-none');
                    }
                });

                if (visibleCount) visibleCount.innerText = matchCount;
                if (noMatch) {
                    if (matchCount === 0) {
                        noMatch.classList.remove('d-none');
                    } else {
                        noMatch.classList.add('d-none');
                    }
                }
            } else {
                // Reset ke mode slider carousel pelan
                if (clearBtn) clearBtn.classList.add('d-none');
                if (searchFeedback) searchFeedback.classList.add('d-none');
                if (noMatch) noMatch.classList.add('d-none');
                if (searchGridWrapper) searchGridWrapper.classList.add('d-none');
                if (sliderWrapper) sliderWrapper.classList.remove('d-none');
                if (visibleCount) visibleCount.innerText = searchCols.length;

                searchCols.forEach(col => col.classList.remove('d-none'));
                isPaused = false;
            }
        });

        // Tombol Bersihkan Pencarian (x)
        if (clearBtn) {
            clearBtn.addEventListener('click', function () {
                searchInput.value = '';
                searchInput.dispatchEvent(new Event('input'));
                searchInput.focus();
            });
        }

        // Tombol Reset pada Pesan Tidak Ditemukan
        if (btnResetSearch) {
            btnResetSearch.addEventListener('click', function () {
                searchInput.value = '';
                searchInput.dispatchEvent(new Event('input'));
                searchInput.focus();
            });
        }
    }
});
</script>

<?= $this->endSection() ?>
