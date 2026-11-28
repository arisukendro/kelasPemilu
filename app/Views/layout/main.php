<!DOCTYPE html>
<html lang="id" data-bs-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title ?? 'Kelas Pemilu - Platform Pembelajaran Kepemiluan Inklusif') ?></title>

    <!-- Theme & Accessibility Initialization Script -->
    <script>
        (function() {
            var savedTheme = localStorage.getItem('kp_theme') || 'light';
            document.documentElement.setAttribute('data-bs-theme', savedTheme);

            // Inisialisasi Aksesibilitas Langsung (Cegah FOUC)
            try {
                var rawAccess = localStorage.getItem('kp_accessibility_config');
                if (rawAccess) {
                    var cfg = JSON.parse(rawAccess);
                    var root = document.documentElement;
                    if (cfg.fontScale === 'md') root.classList.add('access-font-md');
                    else if (cfg.fontScale === 'lg') root.classList.add('access-font-lg');
                    else if (cfg.fontScale === 'xl') root.classList.add('access-font-xl');

                    if (cfg.contrast === 'high-dark') root.classList.add('access-contrast-high-dark');
                    else if (cfg.contrast === 'high-light') root.classList.add('access-contrast-high-light');
                    else if (cfg.contrast === 'grayscale') root.classList.add('access-grayscale');

                    if (cfg.dyslexic) root.classList.add('access-dyslexic');
                    if (cfg.spacing) root.classList.add('access-spacing');
                    if (cfg.highlightLinks) root.classList.add('access-highlight-links');
                    if (cfg.largeCursor) root.classList.add('access-large-cursor');
                    if (cfg.reduceMotion) root.classList.add('access-reduce-motion');
                }
            } catch (e) {}
        })();
    </script>

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- FontAwesome 6 -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        :root {
            --kp-primary: #dc2626; /* Deep Red Merah Putih Demokrasi */
            --kp-primary-hover: #b91c1c;
            --kp-secondary: #0f172a; /* Slate Dark */
            --kp-accent: #2563eb; /* Blue */
            --kp-bg-soft: #f8fafc;
        }

        body {
            font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
            background-color: var(--kp-bg-soft);
            color: #334155;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            transition: background-color 0.25s ease, color 0.25s ease;
        }

        .navbar-brand {
            font-weight: 800;
            letter-spacing: -0.5px;
            color: #0f172a !important;
        }

        .navbar-brand span {
            color: var(--kp-primary);
        }

        .btn-primary {
            background-color: var(--kp-primary);
            border-color: var(--kp-primary);
            font-weight: 600;
            padding: 0.6rem 1.4rem;
            border-radius: 8px;
        }

        .btn-primary:hover {
            background-color: var(--kp-primary-hover);
            border-color: var(--kp-primary-hover);
        }

        .card {
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
            transition: transform 0.2s ease, box-shadow 0.2s ease, background-color 0.25s ease, border-color 0.25s ease;
        }

        .card-hover:hover {
            transform: translateY(-4px);
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1);
        }

        .badge-siswa { background-color: #dbeafe; color: #1e40af; }
        .badge-magang, .badge-mahasiswa_magang { background-color: #fef3c7; color: #92400e; }
        .badge-partai_politik { background-color: #fee2e2; color: #991b1b; }
        .badge-umum { background-color: #dcfce7; color: #166534; }

        .progress-bar-custom {
            background: linear-gradient(90deg, #dc2626 0%, #f97316 100%);
        }

        footer {
            margin-top: auto;
            background-color: #0f172a;
            color: #94a3b8;
            transition: background-color 0.25s ease;
        }

        .btn-toggle-password {
            border-color: #dee2e6;
            background-color: #fff;
            color: #64748b;
        }

        .btn-toggle-password:hover {
            background-color: #f8fafc;
            color: #0f172a;
            border-color: #cbd5e1;
        }

        .btn-toggle-password:focus {
            box-shadow: none;
            border-color: #dee2e6;
            color: #0f172a;
        }

        /* ==================== TEMA GELAP (DARK MODE) ==================== */
        [data-bs-theme="dark"] {
            --kp-primary: #ef4444;
            --kp-primary-hover: #dc2626;
            --kp-bg-soft: #0b0f19;
            --bs-body-bg: #0b0f19;
            --bs-body-color: #cbd5e1;
            --bs-tertiary-bg: #1a2234;
        }

        [data-bs-theme="dark"] body {
            background-color: #0b0f19 !important;
            color: #cbd5e1 !important;
        }

        [data-bs-theme="dark"] .bg-white {
            background-color: #111827 !important;
        }

        [data-bs-theme="dark"] .bg-light {
            background-color: #1a2234 !important;
        }

        [data-bs-theme="dark"] .navbar {
            background-color: #111827 !important;
            border-color: #1e293b !important;
        }

        [data-bs-theme="dark"] .navbar-brand {
            color: #f8fafc !important;
        }

        [data-bs-theme="dark"] .nav-link {
            color: #94a3b8 !important;
        }

        [data-bs-theme="dark"] .nav-link:hover,
        [data-bs-theme="dark"] .nav-link.active {
            color: #ffffff !important;
        }

        [data-bs-theme="dark"] .text-dark {
            color: #f1f5f9 !important;
        }

        [data-bs-theme="dark"] .text-secondary {
            color: #94a3b8 !important;
        }

        [data-bs-theme="dark"] .card {
            background-color: #111827 !important;
            border-color: #1e293b !important;
            color: #cbd5e1;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.3);
        }

        [data-bs-theme="dark"] .card-header {
            background-color: #111827 !important;
            border-color: #1e293b !important;
        }

        [data-bs-theme="dark"] .border,
        [data-bs-theme="dark"] .border-bottom,
        [data-bs-theme="dark"] .border-top,
        [data-bs-theme="dark"] .border-start,
        [data-bs-theme="dark"] .border-end {
            border-color: #1e293b !important;
        }

        [data-bs-theme="dark"] .table {
            --bs-table-bg: transparent;
            --bs-table-striped-bg: rgba(255, 255, 255, 0.02);
            --bs-table-hover-bg: rgba(255, 255, 255, 0.04);
            color: #cbd5e1 !important;
            border-color: #1e293b !important;
        }

        [data-bs-theme="dark"] .table-light {
            background-color: #1a2234 !important;
            color: #f1f5f9 !important;
        }

        [data-bs-theme="dark"] .table td,
        [data-bs-theme="dark"] .table th {
            border-color: #1e293b !important;
        }

        [data-bs-theme="dark"] .list-group-item {
            background-color: #111827 !important;
            border-color: #1e293b !important;
            color: #cbd5e1 !important;
        }

        [data-bs-theme="dark"] .accordion-item {
            background-color: #111827 !important;
            border-color: #1e293b !important;
        }

        [data-bs-theme="dark"] .accordion-button {
            background-color: #1a2234 !important;
            color: #f1f5f9 !important;
        }

        [data-bs-theme="dark"] .accordion-button:not(.collapsed) {
            background-color: #243048 !important;
            color: #ffffff !important;
        }

        [data-bs-theme="dark"] .accordion-body {
            background-color: #111827 !important;
            color: #cbd5e1 !important;
        }

        [data-bs-theme="dark"] .form-control,
        [data-bs-theme="dark"] .form-select {
            background-color: #1a2234 !important;
            border-color: #334155 !important;
            color: #f8fafc !important;
        }

        [data-bs-theme="dark"] .form-control:focus,
        [data-bs-theme="dark"] .form-select:focus {
            background-color: #1a2234 !important;
            border-color: var(--kp-primary) !important;
            color: #ffffff !important;
            box-shadow: 0 0 0 0.25rem rgba(239, 68, 68, 0.25);
        }

        [data-bs-theme="dark"] .form-control::placeholder {
            color: #64748b !important;
        }

        [data-bs-theme="dark"] .input-group-text {
            background-color: #1e293b !important;
            border-color: #334155 !important;
            color: #94a3b8 !important;
        }

        [data-bs-theme="dark"] .dropdown-menu {
            background-color: #111827 !important;
            border-color: #1e293b !important;
            box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.6) !important;
        }

        [data-bs-theme="dark"] .dropdown-item {
            color: #cbd5e1 !important;
        }

        [data-bs-theme="dark"] .dropdown-item:hover,
        [data-bs-theme="dark"] .dropdown-item:focus {
            background-color: #1e293b !important;
            color: #ffffff !important;
        }

        [data-bs-theme="dark"] .dropdown-divider {
            border-color: #1e293b !important;
        }

        [data-bs-theme="dark"] .modal-content {
            background-color: #111827 !important;
            border-color: #1e293b !important;
            color: #cbd5e1 !important;
        }

        [data-bs-theme="dark"] .modal-header,
        [data-bs-theme="dark"] .modal-footer {
            border-color: #1e293b !important;
        }

        [data-bs-theme="dark"] .badge.bg-light {
            background-color: #1e293b !important;
            color: #cbd5e1 !important;
            border-color: #334155 !important;
        }

        [data-bs-theme="dark"] .badge-siswa {
            background-color: #1e3a8a !important;
            color: #bfdbfe !important;
        }

        [data-bs-theme="dark"] .badge-magang {
            background-color: #78350f !important;
            color: #fde68a !important;
        }

        [data-bs-theme="dark"] .badge-partai_politik {
            background-color: #7f1d1d !important;
            color: #fecaca !important;
        }

        [data-bs-theme="dark"] .badge-umum {
            background-color: #064e3b !important;
            color: #a7f3d0 !important;
        }

        [data-bs-theme="dark"] .btn-outline-secondary {
            border-color: #334155 !important;
            color: #cbd5e1 !important;
        }

        [data-bs-theme="dark"] .btn-outline-secondary:hover {
            background-color: #1e293b !important;
            color: #ffffff !important;
            border-color: #475569 !important;
        }

        [data-bs-theme="dark"] .btn-toggle-password {
            background-color: #1a2234 !important;
            border-color: #334155 !important;
            color: #94a3b8 !important;
        }

        [data-bs-theme="dark"] .btn-toggle-password:hover {
            background-color: #243048 !important;
            color: #f8fafc !important;
        }

        [data-bs-theme="dark"] footer {
            background-color: #080c14 !important;
            border-top: 1px solid #1e293b;
        }

        /* Pengecualian khusus: Lembar sertifikat resmi dan kotak pratinjau sertifikat tetap putih */
        [data-bs-theme="dark"] .certificate-container,
        [data-bs-theme="dark"] .cert-sheet,
        [data-bs-theme="dark"] .certificate-paper,
        [data-bs-theme="dark"] .cert-preview-paper,
        [data-bs-theme="dark"] .border-danger-subtle.p-4.bg-white {
            background-color: #ffffff !important;
            color: #0f172a !important;
        }

        [data-bs-theme="dark"] .certificate-paper *,
        [data-bs-theme="dark"] .cert-sheet *,
        [data-bs-theme="dark"] .certificate-container *,
        [data-bs-theme="dark"] .cert-preview-paper * {
            color-scheme: light;
        }

        [data-bs-theme="dark"] .certificate-paper .text-dark,
        [data-bs-theme="dark"] .cert-sheet .text-dark,
        [data-bs-theme="dark"] .cert-preview-paper .text-dark,
        [data-bs-theme="dark"] .border-danger-subtle.p-4.bg-white .text-dark {
            color: #0f172a !important;
        }

        [data-bs-theme="dark"] .certificate-paper .text-muted,
        [data-bs-theme="dark"] .cert-sheet .text-muted,
        [data-bs-theme="dark"] .cert-preview-paper .text-muted,
        [data-bs-theme="dark"] .border-danger-subtle.p-4.bg-white .text-muted {
            color: #64748b !important;
        }

        [data-bs-theme="dark"] .certificate-paper .text-secondary,
        [data-bs-theme="dark"] .cert-sheet .text-secondary,
        [data-bs-theme="dark"] .cert-preview-paper .text-secondary {
            color: #475569 !important;
        }

        [data-bs-theme="dark"] .certificate-paper .border-secondary,
        [data-bs-theme="dark"] .cert-sheet .border-secondary,
        [data-bs-theme="dark"] .cert-preview-paper .border-secondary {
            border-color: #64748b !important;
        }

        /* Tombol Tema */
        .theme-toggle-btn {
            width: 38px;
            height: 38px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            cursor: pointer;
            transition: transform 0.2s ease, background-color 0.2s ease, border-color 0.2s ease;
        }

        .theme-toggle-btn:hover {
            transform: scale(1.08);
        }
    </style>
    <?= $this->renderSection('styles') ?>
</head>
<body>

    <!-- Aksesibilitas: Lewati ke Konten Utama (Skip to Content) -->
    <a href="#mainContentArea" class="visually-hidden-focusable btn btn-danger position-absolute top-0 start-0 m-2 z-3" style="z-index: 1090;">Lewati ke Konten Utama (Skip to Content)</a>

    <!-- Top Navigation -->
    <nav class="navbar navbar-expand-lg navbar-light bg-white border-bottom sticky-top py-3">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center gap-2" href="<?= base_url() ?>">
                <i class="fa-solid fa-check-to-slot text-danger fs-3"></i>
                <span>Kelas</span>Pemilu
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMain">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navMain">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0 ms-lg-4">
                    <li class="nav-item">
                        <a class="nav-link fw-semibold px-3" href="<?= base_url() ?>">Beranda</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link fw-semibold px-3" href="<?= base_url('classes') ?>">Katalog Kelas</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link fw-semibold px-3" href="<?= base_url('verifikasi') ?>">Verifikasi Sertifikat</a>
                    </li>
                </ul>

                <div class="d-flex align-items-center gap-2">
                    <!-- Tombol Fitur Ramah Disabilitas -->
                    <button type="button" class="btn btn-outline-danger theme-toggle-btn p-0" id="btnNavbarAccessibility" data-bs-toggle="offcanvas" data-bs-target="#accessibilityOffcanvas" aria-controls="accessibilityOffcanvas" title="Fitur Ramah Disabilitas (Alt + A)" aria-label="Menu Aksesibilitas Ramah Disabilitas">
                        <i class="fa-solid fa-universal-access fs-5"></i>
                    </button>

                    <!-- Tombol Alih Mode Tema (Terang / Gelap) -->
                    <button type="button" class="btn btn-outline-secondary theme-toggle-btn p-0" id="themeToggleBtn" title="Beralih ke Tema Gelap" aria-label="Ganti Tema">
                        <i class="fa-solid fa-moon" id="themeToggleIcon"></i>
                    </button>

                    <?php if (session()->get('is_logged_in')): ?>
                        <div class="dropdown">
                            <button class="btn btn-outline-secondary dropdown-toggle d-flex align-items-center gap-2" type="button" data-bs-toggle="dropdown">
                                <?php if (session()->get('foto_profil') && file_exists(FCPATH . session()->get('foto_profil'))): ?>
                                    <img src="<?= base_url(esc(session()->get('foto_profil'))) ?>" alt="" class="rounded-circle object-fit-cover border" style="width: 24px; height: 24px;">
                                <?php else: ?>
                                    <i class="fa-solid fa-circle-user text-primary fs-5"></i>
                                <?php endif; ?>
                                <span class="fw-semibold"><?= esc(session()->get('user_name')) ?></span>
                                <span class="badge bg-danger text-uppercase ms-1" style="font-size: 0.65rem;"><?= esc(session()->get('user_role')) ?></span>
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end shadow-sm">
                                <li><a class="dropdown-item" href="<?= base_url('dashboard') ?>"><i class="fa-solid fa-gauge me-2"></i> Dashboard</a></li>
                                <?php if (in_array(session()->get('user_role'), ['admin', 'pemateri'])): ?>
                                    <li><a class="dropdown-item" href="<?= base_url('dashboard/classes') ?>"><i class="fa-solid fa-graduation-cap me-2 text-danger"></i> Data Kelas</a></li>
                                    <li><a class="dropdown-item" href="<?= base_url('dashboard/participants') ?>"><i class="fa-solid fa-users me-2 text-primary"></i> Data Peserta</a></li>
                                    <li><a class="dropdown-item" href="<?= base_url('dashboard/instructors') ?>"><i class="fa-solid fa-chalkboard-user me-2 text-warning"></i> Data Pengajar</a></li>
                                    <li><a class="dropdown-item" href="<?= base_url('dashboard/tests') ?>"><i class="fa-solid fa-file-circle-check me-2 text-success"></i> Bank Soal &amp; Ujian</a></li>
                                <?php endif; ?>
                                <?php if (session()->get('user_role') === 'admin'): ?>
                                    <li><a class="dropdown-item" href="<?= base_url('dashboard/certificate-settings') ?>"><i class="fa-solid fa-award me-2 text-danger"></i> Pengaturan Sertifikat</a></li>
                                <?php endif; ?>
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <a class="dropdown-item d-flex justify-content-between align-items-center" href="javascript:void(0)" onclick="toggleTheme()">
                                        <span><i class="fa-solid fa-circle-half-stroke me-2 text-primary"></i> Mode Tampilan</span>
                                        <span class="badge bg-secondary" id="dropdownThemeLabel">Terang</span>
                                    </a>
                                </li>
                                <li><a class="dropdown-item" href="<?= base_url('auth/profile') ?>"><i class="fa-solid fa-user-pen me-2 text-primary"></i> Pengaturan Profil</a></li>
                                <li><a class="dropdown-item" href="<?= base_url('auth/change-password') ?>"><i class="fa-solid fa-key me-2 text-secondary"></i> Ganti Kata Sandi</a></li>
                                <li><a class="dropdown-item text-danger" href="<?= base_url('auth/logout') ?>"><i class="fa-solid fa-right-from-bracket me-2"></i> Keluar</a></li>
                            </ul>
                        </div>
                    <?php else: ?>
                        <a href="<?= base_url('auth/login') ?>" class="btn btn-outline-secondary fw-semibold">Masuk</a>
                        <a href="<?= base_url('auth/register') ?>" class="btn btn-primary fw-semibold">Daftar Akun</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </nav>

    <!-- Alerts / Flash Messages -->
    <div class="container mt-3">
        <?php if (session()->getFlashdata('success')): ?>
            <div class="alert alert-success alert-dismissible fade show d-flex align-items-center" role="alert">
                <i class="fa-solid fa-circle-check fs-5 me-2"></i>
                <div><?= session()->getFlashdata('success') ?></div>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>
        <?php if (session()->getFlashdata('error')): ?>
            <div class="alert alert-danger alert-dismissible fade show d-flex align-items-center" role="alert">
                <i class="fa-solid fa-circle-exclamation fs-5 me-2"></i>
                <div><?= session()->getFlashdata('error') ?></div>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>
        <?php if (session()->getFlashdata('warning')): ?>
            <div class="alert alert-warning alert-dismissible fade show d-flex align-items-center" role="alert">
                <i class="fa-solid fa-triangle-exclamation fs-5 me-2"></i>
                <div><?= session()->getFlashdata('warning') ?></div>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>
        <?php if (session()->getFlashdata('info')): ?>
            <div class="alert alert-info alert-dismissible fade show d-flex align-items-center" role="alert">
                <i class="fa-solid fa-circle-info fs-5 me-2"></i>
                <div><?= session()->getFlashdata('info') ?></div>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>
    </div>

    <!-- Main Content Body -->
    <main class="flex-grow-1" id="mainContentArea">
        <?= $this->renderSection('content') ?>
    </main>

    <!-- Footer -->
    <footer class="py-5 mt-5">
        <div class="container">
            <div class="row g-4">
                <div class="col-lg-4">
                    <h5 class="text-white fw-bold mb-3 d-flex align-items-center gap-2">
                        <i class="fa-solid fa-check-to-slot text-danger"></i> Kelas Pemilu
                    </h5>
                    <p class="small text-secondary mb-2">
                        Platform edukasi kepemiluan terpadu dan inklusif. Membina generasi sadar demokrasi mulai dari siswa sekolah, mahasiswa magang, akademisi, hingga masyarakat luas.
                    </p>
                    
                </div>
                <div class="col-lg-2 col-6">
                    <h6 class="text-white fw-bold mb-3">Peserta Belajar</h6>
                    <ul class="list-unstyled small">
                        <li class="mb-2"><a href="<?= base_url('classes') ?>" class="text-secondary text-decoration-none">Siswa Sekolah</a></li>
                        <li class="mb-2"><a href="<?= base_url('classes') ?>" class="text-secondary text-decoration-none">Mahasiswa & Magang</a></li>
                        <li class="mb-2"><a href="<?= base_url('classes') ?>" class="text-secondary text-decoration-none">Masyarakat Umum</a></li>
                    </ul>
                </div>
                <div class="col-lg-3 col-6">
                    <h6 class="text-white fw-bold mb-3">Fitur Edukasi</h6>
                    <ul class="list-unstyled small">
                        <li class="mb-2"><span class="text-secondary"><i class="fa-solid fa-video text-danger me-2"></i> Multimedia Hybrid</span></li>
                        <li class="mb-2"><span class="text-secondary"><i class="fa-solid fa-clipboard-check text-success me-2"></i> Pre/Post Test & Kuis</span></li>
                        <li class="mb-2"><span class="text-secondary"><i class="fa-solid fa-certificate text-warning me-2"></i> Sertifikat Digital QR</span></li>
                        <li class="mb-2"><span class="text-secondary"><i class="fa-solid fa-user-check text-info me-2"></i> Presensi Sesi</span></li>
                    </ul>
                </div>
                <div class="col-lg-3">
                    <h6 class="text-white fw-bold mb-3">Verifikasi Mandiri</h6>
                    <form action="<?= base_url('verifikasi') ?>" method="get" class="d-flex gap-2">
                        <input type="text" name="nomor" class="form-control form-control-sm" placeholder="Nomor Sertifikat" required>
                        <button class="btn btn-sm btn-danger" type="submit"><i class="fa-solid fa-search"></i></button>
                    </form>
                    <div class="small text-secondary mt-2">Cek keabsahan sertifikat secara publik.</div>
                </div>
            </div>
            <hr class="border-secondary my-4">
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-center small text-secondary gap-2">
                <div>&copy; <?= date('Y') ?> Kelas Pemilu. Hak Cipta Dilindungi Undang-Undang.</div>
                <div class="text-md-end">
                    Dikembangkan oleh <span class="text-white fw-semibold">Tim Parhubmas &amp; SDM KPU Kab Cilacap</span>
                </div>
            </div>
        </div>
    </footer>

    <!-- Bootstrap 5 JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Pengaturan Tema Gelap / Terang (Default: Terang)
        function getAppTheme() {
            return localStorage.getItem('kp_theme') || 'light';
        }

        function setAppTheme(theme) {
            localStorage.setItem('kp_theme', theme);
            document.documentElement.setAttribute('data-bs-theme', theme);
            updateThemeUI(theme);
        }

        function toggleTheme() {
            var current = getAppTheme();
            var next = current === 'dark' ? 'light' : 'dark';
            setAppTheme(next);
        }

        function updateThemeUI(theme) {
            var icon = document.getElementById('themeToggleIcon');
            var btn = document.getElementById('themeToggleBtn');
            var label = document.getElementById('dropdownThemeLabel');
            if (icon) {
                if (theme === 'dark') {
                    icon.className = 'fa-solid fa-sun text-warning fs-6';
                    if (btn) btn.setAttribute('title', 'Beralih ke Tema Terang');
                    if (label) { 
                        label.innerText = 'Gelap'; 
                        label.className = 'badge bg-warning text-dark'; 
                    }
                } else {
                    icon.className = 'fa-solid fa-moon fs-6';
                    if (btn) btn.setAttribute('title', 'Beralih ke Tema Gelap');
                    if (label) { 
                        label.innerText = 'Terang'; 
                        label.className = 'badge bg-secondary'; 
                    }
                }
            }
        }

        document.addEventListener('DOMContentLoaded', function () {
            // Sinkronisasi ikon & label tema saat halaman selesai dimuat
            updateThemeUI(getAppTheme());
            var themeBtn = document.getElementById('themeToggleBtn');
            if (themeBtn) {
                themeBtn.addEventListener('click', toggleTheme);
            }

            document.querySelectorAll('[data-toggle-password]').forEach(function (button) {
                // Mencegah input kehilangan fokus saat tombol mata diklik
                button.addEventListener('mousedown', function (e) {
                    e.preventDefault();
                });

                button.addEventListener('click', function () {
                    var targetId = this.getAttribute('data-toggle-password');
                    var input = document.getElementById(targetId);
                    var icon = this.querySelector('i');
                    if (!input) return;

                    if (input.type === 'password') {
                        input.type = 'text';
                        if (icon) {
                            icon.classList.remove('fa-eye');
                            icon.classList.add('fa-eye-slash');
                        }
                        this.setAttribute('title', 'Sembunyikan kata sandi');
                        this.setAttribute('aria-label', 'Sembunyikan kata sandi');
                    } else {
                        input.type = 'password';
                        if (icon) {
                            icon.classList.remove('fa-eye-slash');
                            icon.classList.add('fa-eye');
                        }
                        this.setAttribute('title', 'Tampilkan kata sandi');
                        this.setAttribute('aria-label', 'Tampilkan kata sandi');
                    }
                });
            });
        });
    </script>

    <!-- Komponen Aksesibilitas Ramah Disabilitas -->
    <?= $this->include('layout/accessibility_widget') ?>

    <?= $this->renderSection('scripts') ?>
</body>
</html>
