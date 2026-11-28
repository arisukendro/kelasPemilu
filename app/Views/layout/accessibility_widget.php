<!-- ============================================================== -->
<!-- FITUR RAMAH DISABILITAS & AKSESIBILITAS KELAS PEMILU KPU       -->
<!-- ============================================================== -->

<style>
    /* 1. Tombol FAB Mengambang (Floating Action Button) Aksesibilitas */
    .fab-accessibility-btn {
        width: 48px;
        height: 48px;
        box-shadow: 0 4px 14px rgba(220, 38, 38, 0.45);
        border: 2px solid #ffffff;
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }
    .fab-accessibility-btn:hover,
    .fab-accessibility-btn:focus {
        transform: scale(1.12);
        box-shadow: 0 6px 20px rgba(220, 38, 38, 0.6);
        outline: 3px solid #fca5a5;
    }

    /* 2. Ukuran Teks Bertingkat Global */
    html.access-font-md {
        font-size: 115% !important;
    }
    html.access-font-lg {
        font-size: 130% !important;
    }
    html.access-font-xl {
        font-size: 150% !important;
    }

    /* 3. Mode Kontras Tinggi Gelap (High Contrast Dark) */
    html.access-contrast-high-dark body,
    html.access-contrast-high-dark {
        background-color: #000000 !important;
        color: #ffffff !important;
    }
    html.access-contrast-high-dark .card,
    html.access-contrast-high-dark .modal-content,
    html.access-contrast-high-dark .offcanvas,
    html.access-contrast-high-dark .bg-white,
    html.access-contrast-high-dark .bg-light,
    html.access-contrast-high-dark .navbar,
    html.access-contrast-high-dark .dropdown-menu {
        background-color: #000000 !important;
        color: #ffffff !important;
        border: 2px solid #ffff00 !important;
    }
    html.access-contrast-high-dark .text-dark,
    html.access-contrast-high-dark .text-secondary,
    html.access-contrast-high-dark .text-muted,
    html.access-contrast-high-dark h1,
    html.access-contrast-high-dark h2,
    html.access-contrast-high-dark h3,
    html.access-contrast-high-dark h4,
    html.access-contrast-high-dark h5,
    html.access-contrast-high-dark h6,
    html.access-contrast-high-dark p,
    html.access-contrast-high-dark span,
    html.access-contrast-high-dark div {
        color: #ffffff !important;
    }
    html.access-contrast-high-dark a {
        color: #ffff00 !important;
        text-decoration: underline !important;
    }
    html.access-contrast-high-dark .btn-primary,
    html.access-contrast-high-dark .btn-danger {
        background-color: #ffff00 !important;
        color: #000000 !important;
        border: 2px solid #ffffff !important;
        font-weight: 800 !important;
    }
    html.access-contrast-high-dark .border {
        border-color: #ffff00 !important;
    }

    /* 4. Mode Kontras Tinggi Terang (High Contrast Light) */
    html.access-contrast-high-light body,
    html.access-contrast-high-light {
        background-color: #ffffff !important;
        color: #000000 !important;
    }
    html.access-contrast-high-light .card,
    html.access-contrast-high-light .modal-content,
    html.access-contrast-high-light .bg-light {
        background-color: #ffffff !important;
        border: 2px solid #000000 !important;
        color: #000000 !important;
    }
    html.access-contrast-high-light * {
        color: #000000 !important;
        border-color: #000000 !important;
    }
    html.access-contrast-high-light a {
        color: #0000ee !important;
        text-decoration: underline !important;
        font-weight: bold !important;
    }

    /* 5. Monokrom / Grayscale */
    html.access-grayscale {
        filter: grayscale(100%) contrast(110%) !important;
    }

    /* 6. Font Ramah Disleksia */
    html.access-dyslexic * {
        font-family: 'Comic Sans MS', 'Comic Neue', 'Lexend', 'Trebuchet MS', Arial, sans-serif !important;
        letter-spacing: 0.05em !important;
        word-spacing: 0.12em !important;
    }

    /* 7. Spasi Renggang / Relaxed Line & Letter Spacing */
    html.access-spacing * {
        line-height: 1.9 !important;
        letter-spacing: 0.08em !important;
    }

    /* 8. Sorot Tautan & Teks yang Dapat Diklik */
    html.access-highlight-links a,
    html.access-highlight-links button:not(.btn-close) {
        text-decoration: underline 3px solid #dc2626 !important;
        outline: 2px dashed #f59e0b !important;
        outline-offset: 2px !important;
    }
    html.access-highlight-links a {
        background-color: rgba(254, 240, 138, 0.35) !important;
        color: #0f172a !important;
        font-weight: 700 !important;
        padding: 1px 3px !important;
        border-radius: 3px !important;
    }

    /* 9. Kursor Ukuran Besar Berkontras Tinggi */
    html.access-large-cursor,
    html.access-large-cursor * {
        cursor: url('data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" width="44" height="44" viewBox="0 0 24 24"><path fill="%23ffff00" stroke="%23000000" stroke-width="2" d="M3 2l10 16.5-4.2-1.3-3.8 6.8-2.6-1.5 3.8-6.8-5-0.7z"/></svg>'), auto !important;
    }

    /* 10. Hentikan Animasi & Gerakan (Reduce Motion) */
    html.access-reduce-motion *,
    html.access-reduce-motion *::before,
    html.access-reduce-motion *::after {
        animation-duration: 0.001ms !important;
        animation-iteration-count: 1 !important;
        transition-duration: 0.001ms !important;
        scroll-behavior: auto !important;
    }

    /* Floating Reader Bar (Saat Pembaca Suara Aktif) */
    #accessibilityTtsFloatingBar {
        position: fixed;
        bottom: 75px;
        left: 20px;
        z-index: 1070;
        background: #0f172a;
        color: #ffffff;
        padding: 8px 16px;
        border-radius: 30px;
        box-shadow: 0 4px 18px rgba(0, 0, 0, 0.35);
        display: none;
        align-items: center;
        gap: 12px;
        border: 2px solid #38bdf8;
    }
</style>

<!-- Floating Accessibility Button -->
<div class="position-fixed bottom-0 start-0 m-3 z-3" style="z-index: 1060;">
    <button type="button" 
            class="btn btn-danger rounded-circle fab-accessibility-btn d-flex align-items-center justify-content-center" 
            id="btnOpenAccessibilityFab" 
            data-bs-toggle="offcanvas" 
            data-bs-target="#accessibilityOffcanvas" 
            aria-controls="accessibilityOffcanvas" 
            title="Menu Aksesibilitas &amp; Ramah Disabilitas (Alt + A)" 
            aria-label="Menu Aksesibilitas Ramah Disabilitas">
        <i class="fa-solid fa-universal-access fs-4 text-white"></i>
    </button>
</div>

<!-- Floating Text-to-Speech Active Bar -->
<div id="accessibilityTtsFloatingBar">
    <div class="d-flex align-items-center gap-2">
        <span class="spinner-grow spinner-grow-sm text-info flex-shrink-0" role="status"></span>
        <div class="d-flex flex-column" style="max-width: 260px;">
            <small class="fw-bold text-white text-truncate" id="ttsFloatingText">Membacakan Teks...</small>
            <span class="text-white-50" style="font-size: 0.68rem;" id="ttsFloatingVoiceLabel">Suara Bahasa Indonesia</span>
        </div>
    </div>
    <div class="d-flex align-items-center gap-1 ms-2">
        <button type="button" class="btn btn-sm btn-outline-light py-0 px-2 rounded-pill" id="btnTtsPauseResume" onclick="togglePauseSpeech()" title="Jeda / Lanjutkan Suara">
            <i class="fa-solid fa-pause" id="iconTtsPauseResume"></i>
        </button>
        <button type="button" class="btn btn-sm btn-danger py-0 px-2 rounded-pill fw-bold" onclick="stopAllSpeech()" title="Hentikan Suara">
            <i class="fa-solid fa-stop me-1"></i> Berhenti
        </button>
    </div>
</div>

<!-- Offcanvas Drawer Aksesibilitas Disabilitas -->
<div class="offcanvas offcanvas-start shadow-lg" tabindex="-1" id="accessibilityOffcanvas" aria-labelledby="accessibilityOffcanvasLabel" style="width: 380px; max-width: 90vw;">
    <div class="offcanvas-header bg-dark text-white py-3 border-bottom">
        <div class="d-flex align-items-center gap-2">
            <div class="p-2 bg-danger bg-opacity-25 rounded-circle text-danger">
                <i class="fa-solid fa-universal-access fs-4"></i>
            </div>
            <div>
                <h5 class="offcanvas-title fw-bold mb-0" id="accessibilityOffcanvasLabel">Fitur Aksesibilitas</h5>
                <small class="text-white text-opacity-75" style="font-size: 0.78rem;">Ramah Disabilitas &amp; Inklusif</small>
            </div>
        </div>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas" aria-label="Tutup"></button>
    </div>

    <div class="offcanvas-body p-3">
        <!-- 1. Pengaturan Ukuran Huruf (Font Resizer) -->
        <div class="card p-3 mb-3 border bg-light">
            <div class="d-flex justify-content-between align-items-center mb-2">
                <label class="form-label fw-bold mb-0 small text-dark d-flex align-items-center gap-2">
                    <i class="fa-solid fa-text-height text-danger"></i> Ukuran Huruf (Font Size)
                </label>
                <span class="badge bg-secondary" id="badgeCurrentFontSize">100%</span>
            </div>
            <div class="btn-group w-100" role="group" aria-label="Ukuran Huruf">
                <button type="button" class="btn btn-sm btn-outline-dark fw-bold btn-access-font" data-scale="normal" title="Ukuran Normal">
                    A (100%)
                </button>
                <button type="button" class="btn btn-sm btn-outline-dark fw-bold btn-access-font" data-scale="md" title="Sedang (+15%)">
                    A+
                </button>
                <button type="button" class="btn btn-sm btn-outline-dark fw-bold btn-access-font" data-scale="lg" title="Besar (+30%)">
                    A++
                </button>
                <button type="button" class="btn btn-sm btn-outline-dark fw-bold btn-access-font" data-scale="xl" title="Ekstra Besar (+50%)">
                    A+++
                </button>
            </div>
            <small class="text-muted mt-2" style="font-size: 0.75rem;">
                Memperbesar tampilan teks pada seluruh halaman untuk memudahkan pembacaan.
            </small>
        </div>

        <!-- 2. Mode Kontras Tampilan -->
        <div class="card p-3 mb-3 border bg-light">
            <label class="form-label fw-bold mb-2 small text-dark d-flex align-items-center gap-2">
                <i class="fa-solid fa-circle-half-stroke text-primary"></i> Kontras Visual
            </label>
            <div class="d-grid gap-2">
                <button type="button" class="btn btn-sm btn-outline-dark text-start d-flex justify-content-between align-items-center btn-access-contrast" data-contrast="none">
                    <span><i class="fa-regular fa-sun me-2 text-warning"></i> Kontras Standar</span>
                    <i class="fa-solid fa-check text-success d-none icon-contrast-active"></i>
                </button>
                <button type="button" class="btn btn-sm btn-outline-dark text-start d-flex justify-content-between align-items-center btn-access-contrast" data-contrast="high-dark">
                    <span><i class="fa-solid fa-moon me-2 text-info"></i> Kontras Tinggi Gelap (Kuning/Hitam)</span>
                    <i class="fa-solid fa-check text-success d-none icon-contrast-active"></i>
                </button>
                <button type="button" class="btn btn-sm btn-outline-dark text-start d-flex justify-content-between align-items-center btn-access-contrast" data-contrast="high-light">
                    <span><i class="fa-solid fa-circle-notch me-2 text-dark"></i> Kontras Tinggi Terang (Hitam/Putih)</span>
                    <i class="fa-solid fa-check text-success d-none icon-contrast-active"></i>
                </button>
                <button type="button" class="btn btn-sm btn-outline-dark text-start d-flex justify-content-between align-items-center btn-access-contrast" data-contrast="grayscale">
                    <span><i class="fa-solid fa-eye-dropper me-2 text-secondary"></i> Monokrom / Abu-Abu (Grayscale)</span>
                    <i class="fa-solid fa-check text-success d-none icon-contrast-active"></i>
                </button>
            </div>
        </div>

        <!-- 3. Bantuan Membaca (Disleksia, Spasi, Sorot Tautan) -->
        <div class="card p-3 mb-3 border bg-light">
            <label class="form-label fw-bold mb-2 small text-dark d-flex align-items-center gap-2">
                <i class="fa-solid fa-book-open-reader text-success"></i> Alat Bantu Baca &amp; Pemahaman
            </label>
            <div class="d-flex flex-column gap-2">
                <!-- Toggle Font Disleksia -->
                <div class="form-check form-switch d-flex justify-content-between align-items-center ps-0 border rounded p-2 bg-white">
                    <label class="form-check-label small fw-semibold text-dark cursor-pointer mb-0" for="switchAccessDyslexic">
                        <i class="fa-solid fa-font text-primary me-2"></i> Font Ramah Disleksia
                    </label>
                    <input class="form-check-input ms-0 cursor-pointer" type="checkbox" id="switchAccessDyslexic">
                </div>

                <!-- Toggle Spasi Renggang -->
                <div class="form-check form-switch d-flex justify-content-between align-items-center ps-0 border rounded p-2 bg-white">
                    <label class="form-check-label small fw-semibold text-dark cursor-pointer mb-0" for="switchAccessSpacing">
                        <i class="fa-solid fa-arrows-up-down text-info me-2"></i> Jarak Baris &amp; Huruf Lebih Renggang
                    </label>
                    <input class="form-check-input ms-0 cursor-pointer" type="checkbox" id="switchAccessSpacing">
                </div>

                <!-- Toggle Sorot Tautan -->
                <div class="form-check form-switch d-flex justify-content-between align-items-center ps-0 border rounded p-2 bg-white">
                    <label class="form-check-label small fw-semibold text-dark cursor-pointer mb-0" for="switchAccessLinks">
                        <i class="fa-solid fa-link text-warning me-2"></i> Sorot Tautan &amp; Tombol
                    </label>
                    <input class="form-check-input ms-0 cursor-pointer" type="checkbox" id="switchAccessLinks">
                </div>

                <!-- Toggle Kursor Besar -->
                <div class="form-check form-switch d-flex justify-content-between align-items-center ps-0 border rounded p-2 bg-white">
                    <label class="form-check-label small fw-semibold text-dark cursor-pointer mb-0" for="switchAccessCursor">
                        <i class="fa-solid fa-arrow-pointer text-danger me-2"></i> Kursor Besar Kontras
                    </label>
                    <input class="form-check-input ms-0 cursor-pointer" type="checkbox" id="switchAccessCursor">
                </div>

                <!-- Toggle Hentikan Animasi -->
                <div class="form-check form-switch d-flex justify-content-between align-items-center ps-0 border rounded p-2 bg-white">
                    <label class="form-check-label small fw-semibold text-dark cursor-pointer mb-0" for="switchAccessMotion">
                        <i class="fa-solid fa-pause text-secondary me-2"></i> Hentikan Animasi / Gerakan
                    </label>
                    <input class="form-check-input ms-0 cursor-pointer" type="checkbox" id="switchAccessMotion">
                </div>
            </div>
        </div>

        <!-- 4. Pembaca Layar Suara (Text-to-Speech Suara Indonesia) -->
        <div class="card p-3 mb-3 border bg-light shadow-sm">
            <div class="d-flex justify-content-between align-items-center mb-1">
                <label class="form-label fw-bold mb-0 small text-dark d-flex align-items-center gap-2">
                    <i class="fa-solid fa-volume-high text-danger"></i> Pembaca Teks Suara (Audio Layar)
                </label>
                <span class="badge bg-success bg-opacity-10 text-success border border-success border-opacity-25" id="ttsActiveStatusBadge" style="font-size: 0.7rem;">
                    Bahasa Indonesia
                </span>
            </div>
            <p class="small text-muted mb-3" style="font-size: 0.76rem;">
                Membantu pengguna dengan audio suara berbahasa Indonesia yang jelas, tempo santai, dan intonasi alamiah.
            </p>

            <!-- Pilihan Karakter Suara & Suara Mesin Perangkat (Pilihan Lengkap) -->
            <div class="mb-2">
                <label class="form-label small fw-semibold text-dark mb-1" style="font-size: 0.76rem;">
                    <i class="fa-solid fa-microphone text-primary me-1"></i> Karakter &amp; Pilihan Suara Pembaca:
                </label>
                <select id="ttsVoiceSelect" class="form-select form-select-sm" aria-label="Pilih Karakter Suara">
                    <optgroup label="Suara Wanita (Perempuan)">
                        <option value="wanita_lestari" selected>Wanita - Lestari [Default]</option>
                        <option value="wanita_siti">Wanita - Siti</option>
                        <option value="wanita_dewi">Wanita - Dewi</option>
                        <option value="wanita_rina">Wanita - Rina</option>
                        <option value="wanita_maya">Wanita - Maya</option>
                        <option value="wanita_tari">Wanita - Tari</option>
                    </optgroup>
                    <optgroup label="Suara Pria (Laki-laki)">
                        <option value="pria_budi">Pria - Budi</option>
                        <option value="pria_bayu">Pria - Bayu</option>
                        <option value="pria_agus">Pria - Agus</option>
                        <option value="pria_doni">Pria - Doni</option>
                        <option value="pria_eko">Pria - Eko</option>
                        <option value="pria_farhan">Pria - Farhan</option>
                    </optgroup>
                    <optgroup id="optgroupDeviceVoices" label="Semua Suara Terdeteksi di Perangkat Anda">
                        <!-- Otomatis diisi oleh JavaScript dari getVoices() sistem -->
                    </optgroup>
                </select>
                <div class="form-text text-muted" id="ttsVoiceNotice" style="font-size: 0.7rem; line-height: 1.3;">
                    Tersedia 12 karakter pilihan serta seluruh varian suara mesin perangkat Anda.
                </div>
            </div>

            <!-- Pengatur Kecepatan Suara (Rate) -->
            <div class="mb-3">
                <div class="d-flex justify-content-between align-items-center mb-1">
                    <label class="form-label small fw-semibold text-dark mb-0" style="font-size: 0.76rem;">
                        <i class="fa-solid fa-gauge text-warning me-1"></i> Kecepatan Bicara:
                    </label>
                    <span class="badge bg-secondary" id="badgeTtsSpeed">0.90x (Jelas &amp; Alami)</span>
                </div>
                <div class="btn-group btn-group-sm w-100" role="group" aria-label="Kecepatan Bicara">
                    <button type="button" class="btn btn-outline-dark fw-bold btn-tts-rate" data-rate="0.80" title="Tempo Perlahan">
                        0.80x (Perlahan)
                    </button>
                    <button type="button" class="btn btn-dark fw-bold btn-tts-rate" data-rate="0.90" title="Tempo Jelas &amp; Alami (Rekomendasi)">
                        0.90x (Jelas)
                    </button>
                    <button type="button" class="btn btn-outline-dark fw-bold btn-tts-rate" data-rate="1.00" title="Tempo Standar">
                        1.00x (Standar)
                    </button>
                    <button type="button" class="btn btn-outline-dark fw-bold btn-tts-rate" data-rate="1.15" title="Tempo Cepat">
                        1.15x (Cepat)
                    </button>
                </div>
                <small class="text-muted mt-1 d-block" style="font-size: 0.7rem;">
                    Artikulasi mengalir jernih tanpa kalimat terputus-putus.
                </small>
            </div>

            <!-- Tombol Aksi TTS -->
            <div class="d-flex gap-2">
                <button type="button" class="btn btn-sm btn-primary flex-grow-1 fw-bold shadow-sm" id="btnTtsSpeakPage" onclick="speakCurrentPageContent()">
                    <i class="fa-solid fa-play me-1"></i> Bacakan Halaman
                </button>
                <button type="button" class="btn btn-sm btn-outline-secondary fw-semibold" id="btnTtsTestSample" onclick="testTtsSample()" title="Uji Coba Suara">
                    <i class="fa-solid fa-flask me-1"></i> Tes Suara
                </button>
                <button type="button" class="btn btn-sm btn-outline-danger" id="btnTtsStop" onclick="stopAllSpeech()" title="Hentikan Pembacaan Audio">
                    <i class="fa-solid fa-stop"></i>
                </button>
            </div>
        </div>

        <!-- 5. Tombol Reset Semua -->
        <div class="d-grid pt-2">
            <button type="button" class="btn btn-outline-secondary btn-sm fw-bold py-2" onclick="resetAccessibilitySettings()">
                <i class="fa-solid fa-rotate-left me-1"></i> Kembalikan ke Tampilan Standar
            </button>
        </div>
    </div>
</div>

<!-- Script Engine Aksesibilitas Ramah Disabilitas -->
<script>
(function() {
    // Kunci storage
    const STORAGE_KEY = 'kp_accessibility_config';

    // Ambil konfigurasi tersimpan
    function loadConfig() {
        try {
            const raw = localStorage.getItem(STORAGE_KEY);
            return raw ? JSON.parse(raw) : {
                fontScale: 'normal',
                contrast: 'none',
                dyslexic: false,
                spacing: false,
                highlightLinks: false,
                largeCursor: false,
                reduceMotion: false
            };
        } catch (e) {
            return {
                fontScale: 'normal',
                contrast: 'none',
                dyslexic: false,
                spacing: false,
                highlightLinks: false,
                largeCursor: false,
                reduceMotion: false
            };
        }
    }

    function saveConfig(cfg) {
        localStorage.setItem(STORAGE_KEY, JSON.stringify(cfg));
    }

    // Terapkan class ke <html>
    function applyConfig(cfg) {
        const root = document.documentElement;

        // 1. Font Scale
        root.classList.remove('access-font-md', 'access-font-lg', 'access-font-xl');
        if (cfg.fontScale === 'md') root.classList.add('access-font-md');
        else if (cfg.fontScale === 'lg') root.classList.add('access-font-lg');
        else if (cfg.fontScale === 'xl') root.classList.add('access-font-xl');

        // Update badge font di drawer
        const badge = document.getElementById('badgeCurrentFontSize');
        if (badge) {
            const mapLabel = { normal: '100%', md: '115%', lg: '130%', xl: '150%' };
            badge.innerText = mapLabel[cfg.fontScale] || '100%';
        }

        // Update active class pada tombol font
        document.querySelectorAll('.btn-access-font').forEach(function(btn) {
            if (btn.getAttribute('data-scale') === cfg.fontScale) {
                btn.classList.add('btn-dark');
                btn.classList.remove('btn-outline-dark');
            } else {
                btn.classList.remove('btn-dark');
                btn.classList.add('btn-outline-dark');
            }
        });

        // 2. Contrast
        root.classList.remove('access-contrast-high-dark', 'access-contrast-high-light', 'access-grayscale');
        if (cfg.contrast === 'high-dark') root.classList.add('access-contrast-high-dark');
        else if (cfg.contrast === 'high-light') root.classList.add('access-contrast-high-light');
        else if (cfg.contrast === 'grayscale') root.classList.add('access-grayscale');

        document.querySelectorAll('.btn-access-contrast').forEach(function(btn) {
            const isMatch = btn.getAttribute('data-contrast') === cfg.contrast;
            const icon = btn.querySelector('.icon-contrast-active');
            if (isMatch) {
                btn.classList.add('border-primary', 'bg-white', 'shadow-sm');
                if (icon) icon.classList.remove('d-none');
            } else {
                btn.classList.remove('border-primary', 'bg-white', 'shadow-sm');
                if (icon) icon.classList.add('d-none');
            }
        });

        // 3. Toggles boolean
        toggleRootClass(root, 'access-dyslexic', cfg.dyslexic);
        toggleRootClass(root, 'access-spacing', cfg.spacing);
        toggleRootClass(root, 'access-highlight-links', cfg.highlightLinks);
        toggleRootClass(root, 'access-large-cursor', cfg.largeCursor);
        toggleRootClass(root, 'access-reduce-motion', cfg.reduceMotion);

        // Update switch checkboxes di UI jika elemen tersedia
        syncSwitch('switchAccessDyslexic', cfg.dyslexic);
        syncSwitch('switchAccessSpacing', cfg.spacing);
        syncSwitch('switchAccessLinks', cfg.highlightLinks);
        syncSwitch('switchAccessCursor', cfg.largeCursor);
        syncSwitch('switchAccessMotion', cfg.reduceMotion);
    }

    function toggleRootClass(root, cls, enable) {
        if (enable) root.classList.add(cls);
        else root.classList.remove(cls);
    }

    function syncSwitch(id, checked) {
        const el = document.getElementById(id);
        if (el) el.checked = !!checked;
    }

    // Terapkan langsung saat script dieksekusi agar tidak ada flash
    const initialConfig = loadConfig();
    applyConfig(initialConfig);

    // Event listener saat DOM siap
    document.addEventListener('DOMContentLoaded', function() {
        const config = loadConfig();
        applyConfig(config);

        // Shortcut Alt + A untuk membuka Aksesibilitas
        document.addEventListener('keydown', function(e) {
            if (e.altKey && (e.key === 'a' || e.key === 'A')) {
                e.preventDefault();
                const offcanvasEl = document.getElementById('accessibilityOffcanvas');
                if (offcanvasEl) {
                    const bsOffcanvas = bootstrap.Offcanvas.getOrCreateInstance(offcanvasEl);
                    bsOffcanvas.toggle();
                }
            }
        });

        // 1. Font buttons
        document.querySelectorAll('.btn-access-font').forEach(function(btn) {
            btn.addEventListener('click', function() {
                const scale = this.getAttribute('data-scale');
                const cfg = loadConfig();
                cfg.fontScale = scale;
                saveConfig(cfg);
                applyConfig(cfg);
            });
        });

        // 2. Contrast buttons
        document.querySelectorAll('.btn-access-contrast').forEach(function(btn) {
            btn.addEventListener('click', function() {
                const contrast = this.getAttribute('data-contrast');
                const cfg = loadConfig();
                cfg.contrast = contrast;
                saveConfig(cfg);
                applyConfig(cfg);
            });
        });

        // 3. Switch toggles
        setupSwitch('switchAccessDyslexic', 'dyslexic');
        setupSwitch('switchAccessSpacing', 'spacing');
        setupSwitch('switchAccessLinks', 'highlightLinks');
        setupSwitch('switchAccessCursor', 'largeCursor');
        setupSwitch('switchAccessMotion', 'reduceMotion');
    });

    function setupSwitch(elementId, configKey) {
        const el = document.getElementById(elementId);
        if (el) {
            el.addEventListener('change', function() {
                const cfg = loadConfig();
                cfg[configKey] = this.checked;
                saveConfig(cfg);
                applyConfig(cfg);
            });
        }
    }

    // Global reset
    window.resetAccessibilitySettings = function() {
        const defaultConfig = {
            fontScale: 'normal',
            contrast: 'none',
            dyslexic: false,
            spacing: false,
            highlightLinks: false,
            largeCursor: false,
            reduceMotion: false
        };
        saveConfig(defaultConfig);
        applyConfig(defaultConfig);
        localStorage.removeItem(TTS_CHARACTER_KEY);
        currentCharacter = 'wanita_lestari';
        syncTtsCharacterDropdown();
        stopAllSpeech();
    };

    // ==============================================================
    // TEXT TO SPEECH (SUARA BAHASA INDONESIA DENGAN INTONASI ALAMIAH)
    // 12 Karakter Suara Indonesia (6 Wanita, 6 Pria) + Suara Perangkat
    // ==============================================================
    const TTS_CHARACTER_KEY = 'kp_tts_character';
    const TTS_RATE_KEY = 'kp_tts_rate';

    // Definisi 12 Karakter Persona Suara Indonesia (6 Wanita, 6 Pria)
    const voicePersonas = {
        // 6 Suara Wanita
        wanita_lestari: {
            id: 'wanita_lestari',
            name: 'Lestari',
            gender: 'female',
            label: 'Wanita - Lestari',
            matchKeywords: ['female1', 'female-1', 'gadis', 'alicia', 'female', 'wanita'],
            slotIndex: 0,
            pitch: 1.15,
            rateMod: 1.0,
            sample: 'Halo, saya Lestari. Ini adalah suara pembaca layar Kelas Pemilu Komisi Pemilihan Umum. Selamat belajar.'
        },
        wanita_siti: {
            id: 'wanita_siti',
            name: 'Siti',
            gender: 'female',
            label: 'Wanita - Siti',
            matchKeywords: ['female2', 'female-2', 'siti', 'annie', 'belinda'],
            slotIndex: 1,
            pitch: 1.02,
            rateMod: 1.03,
            sample: 'Halo, saya Siti. Ini adalah contoh pembacaan materi resmi kepemiluan yang jelas dan terstruktur.'
        },
        wanita_dewi: {
            id: 'wanita_dewi',
            name: 'Dewi',
            gender: 'female',
            label: 'Wanita - Dewi',
            matchKeywords: ['female3', 'female-3', 'dewi', 'linda', 'damayanti'],
            slotIndex: 2,
            pitch: 0.90,
            rateMod: 0.95,
            sample: 'Halo, saya Dewi. Selamat datang di portal pembelajaran Kelas Pemilu yang inklusif dan ramah disabilitas.'
        },
        wanita_rina: {
            id: 'wanita_rina',
            name: 'Rina',
            gender: 'female',
            label: 'Wanita - Rina',
            matchKeywords: ['female4', 'female-4', 'rina', 'steph', 'anika'],
            slotIndex: 3,
            pitch: 1.08,
            rateMod: 1.02,
            sample: 'Halo, saya Rina. Mari pelajari modul kepemiluan ini untuk meningkatkan pemahaman demokrasi.'
        },
        wanita_maya: {
            id: 'wanita_maya',
            name: 'Maya',
            gender: 'female',
            label: 'Wanita - Maya',
            matchKeywords: ['female5', 'female-5', 'maya', 'auntie', 'grandma'],
            slotIndex: 4,
            pitch: 0.96,
            rateMod: 0.98,
            sample: 'Halo, saya Maya. Informasi tahapan dan regulasi pemilu disajikan secara lengkap di sini.'
        },
        wanita_tari: {
            id: 'wanita_tari',
            name: 'Tari',
            gender: 'female',
            label: 'Wanita - Tari',
            matchKeywords: ['steph2', 'steph3', 'tari', 'female_whisper', 'female'],
            slotIndex: 5,
            pitch: 1.12,
            rateMod: 0.96,
            sample: 'Halo, saya Tari. Semoga media pembelajaran digital ini mempermudah belajar Anda.'
        },

        // 6 Suara Pria
        pria_budi: {
            id: 'pria_budi',
            name: 'Budi',
            gender: 'male',
            label: 'Pria - Budi',
            matchKeywords: ['male1', 'male-1', 'budi', 'ardi', 'adam', 'male', 'pria'],
            slotIndex: 0,
            pitch: 0.70,
            rateMod: 0.98,
            sample: 'Halo, saya Budi. Ini adalah suara pembaca resmi materi kepemiluan Komisi Pemilihan Umum.'
        },
        pria_bayu: {
            id: 'pria_bayu',
            name: 'Bayu',
            gender: 'male',
            label: 'Pria - Bayu',
            matchKeywords: ['male2', 'male-2', 'bayu', 'andika', 'alex', 'david'],
            slotIndex: 1,
            pitch: 0.82,
            rateMod: 1.04,
            sample: 'Halo, saya Bayu. Mari bersama-sama memahami regulasi pemilu dan nilai-nilai demokrasi.'
        },
        pria_agus: {
            id: 'pria_agus',
            name: 'Agus',
            gender: 'male',
            label: 'Pria - Agus',
            matchKeywords: ['male3', 'male-3', 'agus', 'boris', 'john'],
            slotIndex: 2,
            pitch: 0.58,
            rateMod: 0.92,
            sample: 'Halo, saya Agus. Semoga media pembelajaran digital ini dapat bermanfaat bagi seluruh warga masyarakat.'
        },
        pria_doni: {
            id: 'pria_doni',
            name: 'Doni',
            gender: 'male',
            label: 'Pria - Doni',
            matchKeywords: ['male4', 'male-4', 'doni', 'paul', 'caleb'],
            slotIndex: 3,
            pitch: 0.76,
            rateMod: 1.02,
            sample: 'Halo, saya Doni. Pembelajaran mandiri pemilu dapat diakses secara mudah kapan saja.'
        },
        pria_eko: {
            id: 'pria_eko',
            name: 'Eko',
            gender: 'male',
            label: 'Pria - Eko',
            matchKeywords: ['male5', 'male-5', 'eko', 'michael', 'edward'],
            slotIndex: 4,
            pitch: 0.64,
            rateMod: 0.94,
            sample: 'Halo, saya Eko. Mari gunakan hak pilih Anda secara cerdas, mandiri, dan bertanggung jawab.'
        },
        pria_farhan: {
            id: 'pria_farhan',
            name: 'Farhan',
            gender: 'male',
            label: 'Pria - Farhan',
            matchKeywords: ['male6', 'male-6', 'male7', 'farhan', 'robert', 'ian'],
            slotIndex: 5,
            pitch: 0.52,
            rateMod: 0.90,
            sample: 'Halo, saya Farhan. Pemilihan umum adalah sarana kedaulatan rakyat untuk mewujudkan demokrasi.'
        }
    };

    let availableVoices = [];
    let currentCharacter = localStorage.getItem(TTS_CHARACTER_KEY) || 'wanita_lestari';
    let currentTtsRate = parseFloat(localStorage.getItem(TTS_RATE_KEY)) || 0.90; // Default tempo 0.90x (Jelas & Alami)
    let speechQueue = [];
    let queueIndex = 0;
    let queueTimer = null;
    let isSpeakingActive = false;

    // Ambil daftar suara terbaru dari peramban (mendukung deteksi async di Firefox & Chrome)
    function getFreshVoices() {
        if ('speechSynthesis' in window) {
            const v = window.speechSynthesis.getVoices();
            if (v && v.length > 0) {
                availableVoices = v;
            }
        }
        return availableVoices || [];
    }

    // Normalisasi teks agar dibaca dengan artikulasi jernih tanpa jeda buatan yang merusak intonasi
    window.normalizeIndonesianSpeechText = function(text) {
        if (!text) return '';
        let s = String(text);

        // Bersihkan tag HTML
        s = s.replace(/<[^>]*>/g, ' ');

        // Penggantian singkatan istilah kepemiluan & umum agar diartikulasikan jelas
        s = s.replace(/\bKPU\b/gi, 'K, P, U')
             .replace(/\bPPK\b/gi, 'P, P, K')
             .replace(/\bPPS\b/gi, 'P, P, S')
             .replace(/\bKPPS\b/gi, 'K, P, P, S')
             .replace(/\bDKPP\b/gi, 'D, K, P, P')
             .replace(/\bBawaslu\b/gi, 'Bawaslu')
             .replace(/\bLUBER\b/gi, 'Luber')
             .replace(/\bJURDIL\b/gi, 'Jurdil')
             .replace(/\bSMA\/SMK\b/gi, 'S, M, A atau S, M, K')
             .replace(/\bWIB\b/gi, 'W, I, B')
             .replace(/\bNo\.?\s*(\d+)/gi, 'Nomor $1')
             .replace(/\bs\.d\.?\b/gi, ' sampai dengan ')
             .replace(/\bdll\.?\b/gi, ' dan lain-lain')
             .replace(/\bdst\.?\b/gi, ' dan seterusnya')
             .replace(/\bdsb\.?\b/gi, ' dan sebagainya')
             .replace(/\btsb\.?\b/gi, ' tersebut')
             .replace(/\s*&\s*/g, ' dan ')
             .replace(/\s*\/\s*/g, ' atau ')
             .replace(/%/g, ' persen ')
             .replace(/[•\*\~\|\^]/g, ' ')
             .replace(/\s*:\s*/g, ', ')
             .replace(/\s*;\s*/g, ', ');

        s = s.replace(/\s+/g, ' ').trim();
        return s;
    };

    // Pecah hanya pada tanda jeda alami kalimat (. ! ? \n) agar aliran suara tidak patah-patah
    window.splitIntoNaturalPhrases = function(text) {
        if (!text) return [];
        const normalized = normalizeIndonesianSpeechText(text);

        // Pisahkan berdasarkan tanda jeda utama (. ! ? \n)
        const rawSentences = normalized.split(/(?<=[.!?\n])\s+/);
        const phrases = [];

        rawSentences.forEach(function(sentence) {
            sentence = sentence.trim();
            if (!sentence) return;

            // Jika kalimat sangat panjang (> 14 kata), baru pisahkan pada koma
            const words = sentence.split(/\s+/);
            if (words.length > 14) {
                const subParts = sentence.split(/(?<=[,;])\s+/);
                subParts.forEach(function(sub) {
                    sub = sub.trim();
                    if (sub) phrases.push(sub);
                });
            } else {
                phrases.push(sentence);
            }
        });

        return phrases.filter(function(p) { return p.length > 0; });
    };

    // Resolusi suara dan pengaturan pitch/rate (Mendukung 12 Karakter Persona & Suara Asli Perangkat)
    function resolvePersonaVoiceAndSettings(key) {
        const voices = getFreshVoices();

        // 1. Jika pengguna memilih suara langsung dari perangkat (device:...)
        if (key && key.startsWith('device:')) {
            const rawTarget = key.substring(7);
            const foundVoice = voices.find(function(v) {
                return (v.voiceURI === rawTarget) || (v.name === rawTarget);
            });

            const isMale = foundVoice ? /male|adam|david|alex|john|boris|paul|ardi/i.test(foundVoice.name) : false;
            const displayName = foundVoice ? foundVoice.name.replace(/Indonesian\+/gi, '').replace(/Microsoft|Online|Natural|Google/gi, '').trim() : 'Suara Sistem';

            return {
                voice: foundVoice || (voices[0] || null),
                pitch: 1.0,
                rate: currentTtsRate || 0.90,
                persona: {
                    id: key,
                    name: displayName,
                    label: displayName + ' (Perangkat)',
                    gender: isMale ? 'male' : 'female',
                    sample: 'Halo, ini adalah contoh suara langsung dari mesin perangkat Anda. Suara kini mengalir lebih jernih dan nyaman didengarkan.'
                }
            };
        }

        // 2. Jika pengguna memilih salah satu dari 12 preset persona
        const persona = voicePersonas[key] || voicePersonas['wanita_lestari'];
        let selectedVoice = null;
        let finalPitch = persona.pitch;
        let finalRate = (currentTtsRate || 0.90) * (persona.rateMod || 1.0);

        if (voices && voices.length > 0) {
            // Filter suara Indonesia (id-ID / id)
            const idVoices = voices.filter(function(v) {
                const lang = (v.lang || '').toLowerCase().replace('_', '-');
                return lang.startsWith('id') || lang.includes('ind');
            });

            // Filter cadangan suara Melayu (ms-MY / ms)
            const msVoices = voices.filter(function(v) {
                const lang = (v.lang || '').toLowerCase().replace('_', '-');
                return lang.startsWith('ms');
            });

            const candidatePool = idVoices.length > 0 ? idVoices : (msVoices.length > 0 ? msVoices : voices);

            // Cari berdasarkan kata kunci spesifik tiap karakter
            for (let i = 0; i < persona.matchKeywords.length; i++) {
                const kw = persona.matchKeywords[i].toLowerCase();
                const found = candidatePool.find(function(v) {
                    const str = ((v.name || '') + ' ' + (v.voiceURI || '')).toLowerCase();
                    return str.includes(kw);
                });
                if (found) {
                    selectedVoice = found;
                    break;
                }
            }

            // Jika belum ditemukan dengan keyword spesifik, kelompokkan candidatePool
            if (!selectedVoice) {
                const femalePool = candidatePool.filter(function(v) {
                    const str = ((v.name || '') + ' ' + (v.voiceURI || '')).toLowerCase();
                    return /female|wanita|gadis|siti|dewi|alicia|annie|belinda|linda|steph|anika|damayanti/i.test(str);
                });

                const malePool = candidatePool.filter(function(v) {
                    const str = ((v.name || '') + ' ' + (v.voiceURI || '')).toLowerCase();
                    return /male|pria|ardi|andika|budi|bayu|agus|adam|alex|david|john|boris|paul/i.test(str);
                });

                if (persona.gender === 'female' && femalePool.length > 0) {
                    selectedVoice = femalePool[persona.slotIndex % femalePool.length];
                } else if (persona.gender === 'male' && malePool.length > 0) {
                    selectedVoice = malePool[persona.slotIndex % malePool.length];
                } else if (candidatePool.length >= 12) {
                    const order = ['wanita_lestari', 'wanita_siti', 'wanita_dewi', 'wanita_rina', 'wanita_maya', 'wanita_tari',
                                   'pria_budi', 'pria_bayu', 'pria_agus', 'pria_doni', 'pria_eko', 'pria_farhan'];
                    const orderIdx = order.indexOf(persona.id);
                    const spread = Math.floor(candidatePool.length / 12);
                    const targetIdx = (orderIdx >= 0 ? orderIdx : 0) * spread;
                    selectedVoice = candidatePool[targetIdx % candidatePool.length];
                } else {
                    selectedVoice = candidatePool[persona.slotIndex % candidatePool.length];
                }
            }

            // Jika suara yang terpilih memang suara native pria, sesuaikan pitch agar wajar
            if (selectedVoice && /male|ardi|andika|adam|boris|david/i.test(selectedVoice.name)) {
                finalPitch = (persona.id === 'pria_agus' || persona.id === 'pria_farhan') ? 0.80 : ((persona.id === 'pria_bayu' || persona.id === 'pria_doni') ? 1.05 : 0.95);
            }
        }

        return {
            voice: selectedVoice,
            pitch: finalPitch,
            rate: finalRate,
            persona: persona
        };
    }

    // Sinkronisasi status dropdown dan daftar suara perangkat
    function syncTtsCharacterDropdown() {
        const select = document.getElementById('ttsVoiceSelect');
        const notice = document.getElementById('ttsVoiceNotice');
        if (!select) return;

        // 1. Perbarui daftar seluruh suara perangkat pada <optgroup id="optgroupDeviceVoices">
        const group = document.getElementById('optgroupDeviceVoices');
        const voices = getFreshVoices();
        if (group && voices && voices.length > 0) {
            group.innerHTML = '';
            // Filter suara Indonesia & Melayu, atau seluruhnya jika sedikit
            const idVoices = voices.filter(function(v) {
                const lang = (v.lang || '').toLowerCase().replace('_', '-');
                return lang.startsWith('id') || lang.includes('ind') || lang.startsWith('ms');
            });
            const listToDisplay = idVoices.length > 0 ? idVoices : voices.slice(0, 30);

            listToDisplay.forEach(function(v) {
                const opt = document.createElement('option');
                opt.value = 'device:' + (v.voiceURI || v.name);
                let cleanName = v.name.replace(/Indonesian\+/gi, '').replace(/Microsoft|Online|Natural|Google/gi, '').trim();
                if (!cleanName) cleanName = v.name;
                opt.innerText = cleanName + ' (' + (v.lang || 'id') + ') [Asli Perangkat]';
                group.appendChild(opt);
            });
        }

        // 2. Terapkan nilai yang aktif
        const savedChar = localStorage.getItem(TTS_CHARACTER_KEY);
        if (savedChar && (voicePersonas[savedChar] || savedChar.startsWith('device:'))) {
            currentCharacter = savedChar;
        }

        select.value = currentCharacter;

        // 3. Update teks notice
        if (notice && 'speechSynthesis' in window) {
            const settings = resolvePersonaVoiceAndSettings(currentCharacter);
            const activeP = settings.persona;
            let engineDesc = '';
            if (settings.voice) {
                const rawName = settings.voice.name.replace(/Indonesian\+/gi, '').replace(/Microsoft|Online|Natural|Google/gi, '').trim();
                engineDesc = ' &bull; Engine: <code>' + rawName + '</code>';
            }
            notice.innerHTML = '<i class="fa-solid fa-circle-check text-success me-1"></i> Suara aktif: <strong>' + activeP.label + '</strong>' + engineDesc;
        }
    }

    // Inisialisasi suara saat dideteksi peramban
    if ('speechSynthesis' in window) {
        window.speechSynthesis.onvoiceschanged = function() {
            getFreshVoices();
            syncTtsCharacterDropdown();
        };
        getFreshVoices();
        syncTtsCharacterDropdown();
        setTimeout(syncTtsCharacterDropdown, 500);
        setTimeout(syncTtsCharacterDropdown, 1500);
    }

    // Event listener pengatur tempo (rate) & pilihan karakter suara
    function setupTtsRateButtons() {
        document.querySelectorAll('.btn-tts-rate').forEach(function(btn) {
            const rate = parseFloat(btn.getAttribute('data-rate'));
            if (Math.abs(rate - currentTtsRate) < 0.04) {
                btn.classList.add('btn-dark');
                btn.classList.remove('btn-outline-dark');
            } else {
                btn.classList.remove('btn-dark');
                btn.classList.add('btn-outline-dark');
            }

            btn.addEventListener('click', function() {
                currentTtsRate = parseFloat(this.getAttribute('data-rate'));
                localStorage.setItem(TTS_RATE_KEY, currentTtsRate);

                document.querySelectorAll('.btn-tts-rate').forEach(function(b) {
                    b.classList.remove('btn-dark');
                    b.classList.add('btn-outline-dark');
                });
                this.classList.add('btn-dark');
                this.classList.remove('btn-outline-dark');

                const badge = document.getElementById('badgeTtsSpeed');
                if (badge) {
                    const labelMap = { 0.80: '0.80x (Perlahan)', 0.90: '0.90x (Jelas & Alami)', 1.00: '1.00x (Standar)', 1.15: '1.15x (Cepat)' };
                    badge.innerText = labelMap[currentTtsRate] || (currentTtsRate + 'x');
                }
            });
        });

        // Listener saat pengguna memilih karakter suara di dropdown
        const select = document.getElementById('ttsVoiceSelect');
        if (select) {
            select.value = currentCharacter;
            select.addEventListener('change', function() {
                const selectedVal = this.value;
                if (voicePersonas[selectedVal] || selectedVal.startsWith('device:')) {
                    currentCharacter = selectedVal;
                    localStorage.setItem(TTS_CHARACTER_KEY, currentCharacter);
                    syncTtsCharacterDropdown();
                    // Uji coba sampel suara karakter yang baru dipilih
                    testTtsSample();
                }
            });
        }
    }

    document.addEventListener('DOMContentLoaded', setupTtsRateButtons);

    // ==========================================
    // MESIN PEMBACA SUARA DENGAN INTONASI JERNIH
    // ==========================================
    window.speakText = function(text, onEndCallback) {
        if (!('speechSynthesis' in window)) {
            alert('Peramban Anda belum mendukung fitur Web Speech API.');
            return;
        }

        // Hentikan suara yang sedang aktif dengan jeda aman 80ms untuk Firefox di Linux
        stopAllSpeech(function() {
            startSpeakingSequence(text, onEndCallback);
        });
    };

    function startSpeakingSequence(text, onEndCallback) {
        const phrases = splitIntoNaturalPhrases(text);
        if (!phrases || phrases.length === 0) return;

        speechQueue = phrases;
        queueIndex = 0;
        isSpeakingActive = true;

        const bar = document.getElementById('accessibilityTtsFloatingBar');
        const voiceLabel = document.getElementById('ttsFloatingVoiceLabel');
        const pauseIcon = document.getElementById('iconTtsPauseResume');
        const settings = resolvePersonaVoiceAndSettings(currentCharacter);
        const voice = settings.voice;
        const persona = settings.persona;

        if (bar) bar.style.display = 'flex';
        if (pauseIcon) pauseIcon.className = 'fa-solid fa-pause';
        if (voiceLabel) {
            voiceLabel.innerText = persona.label + ' • ' + (currentTtsRate || 0.90) + 'x';
        }

        function playNextPhrase() {
            if (!isSpeakingActive) return;

            if (queueIndex >= speechQueue.length) {
                isSpeakingActive = false;
                if (bar) bar.style.display = 'none';
                window.dispatchEvent(new CustomEvent('kp:tts-stopped'));
                if (typeof onEndCallback === 'function') onEndCallback();
                return;
            }

            const currentPhrase = speechQueue[queueIndex];
            queueIndex++;

            const textLabel = document.getElementById('ttsFloatingText');
            if (textLabel) {
                textLabel.innerText = currentPhrase.substring(0, 48) + (currentPhrase.length > 48 ? '...' : '');
            }

            const utterance = new SpeechSynthesisUtterance(currentPhrase);
            window._activeUtterance = utterance; // Mencegah garbage collection di Chrome/Edge/Firefox

            utterance.lang = (voice && voice.lang) ? voice.lang : 'id-ID';
            if (voice) {
                utterance.voice = voice;
            }
            utterance.rate = settings.rate; // Tempo jelas & proporsional
            utterance.pitch = settings.pitch; // Karakter vokal (Wanita / Pria)
            utterance.volume = 1.0;

            utterance.onend = function() {
                window._activeUtterance = null;
                if (!isSpeakingActive) return;
                // Jeda hening natural antar klausa (80ms)
                queueTimer = setTimeout(playNextPhrase, 80);
            };

            utterance.onerror = function(err) {
                window._activeUtterance = null;
                if (!isSpeakingActive) return;
                // Abaikan jika pembatalan sengaja oleh pengguna
                if (err && (err.error === 'canceled' || err.error === 'interrupted')) return;
                queueTimer = setTimeout(playNextPhrase, 60);
            };

            window.speechSynthesis.speak(utterance);
        }

        playNextPhrase();
    }

    window.togglePauseSpeech = function() {
        if (!('speechSynthesis' in window)) return;
        const pauseIcon = document.getElementById('iconTtsPauseResume');

        if (window.speechSynthesis.paused) {
            window.speechSynthesis.resume();
            if (pauseIcon) pauseIcon.className = 'fa-solid fa-pause';
        } else if (window.speechSynthesis.speaking) {
            window.speechSynthesis.pause();
            if (pauseIcon) pauseIcon.className = 'fa-solid fa-play';
        }
    };

    window.stopAllSpeech = function(callback) {
        if ('speechSynthesis' in window) {
            window.speechSynthesis.cancel();
        }
        window._activeUtterance = null;
        if (queueTimer) {
            clearTimeout(queueTimer);
            queueTimer = null;
        }
        speechQueue = [];
        queueIndex = 0;
        isSpeakingActive = false;
        const bar = document.getElementById('accessibilityTtsFloatingBar');
        if (bar) bar.style.display = 'none';
        window.dispatchEvent(new CustomEvent('kp:tts-stopped'));

        if (typeof callback === 'function') {
            // Beri jeda aman 80ms untuk Firefox di Linux me-reset antrian suara C++
            setTimeout(callback, 80);
        }
    };

    // Uji coba sampel suara sesuai karakter yang aktif (Jernih & Mengalir Alami)
    window.testTtsSample = function() {
        const settings = resolvePersonaVoiceAndSettings(currentCharacter);
        speakText(settings.persona.sample);
    };

    // Bacakan halaman secara cerdas (seluruh konten pokok: judul, deskripsi, paragraf, kartu materi/soal)
    window.speakCurrentPageContent = function() {
        // Tutup laci offcanvas agar pengguna dapat melihat halaman yang sedang dibacakan
        const offcanvasEl = document.getElementById('accessibilityOffcanvas');
        if (offcanvasEl) {
            const bsOffcanvas = bootstrap.Offcanvas.getInstance(offcanvasEl);
            if (bsOffcanvas) bsOffcanvas.hide();
        }

        const main = document.getElementById('mainContentArea') || document.querySelector('main') || document.body;
        if (!main) return;

        // Kumpulkan semua elemen teks konten pokok
        const selectors = [
            'h1', 'h2', 'h3', 'h4', 'h5', 'h6',
            'p', '.lead', '.card-text', 'blockquote',
            '.exam-question-text', '.exam-option-text',
            'li:not(.nav-item):not(.dropdown-item)'
        ];

        const candidateElements = main.querySelectorAll(selectors.join(', '));
        const fullTextArray = [];
        const seenTexts = new Set();

        candidateElements.forEach(function(el) {
            // Abaikan navigasi, footer, drawer offcanvas, modal, tombol, script, dan debugbar
            if (el.closest('nav') || el.closest('footer') || el.closest('.offcanvas') || 
                el.closest('.modal') || el.closest('button') || el.closest('.btn') || 
                el.closest('.kint-rich') || el.closest('#debugbar_loader')) {
                return;
            }

            // Periksa visibilitas elemen di layar
            const style = window.getComputedStyle(el);
            if (style.display === 'none' || style.visibility === 'hidden' || style.opacity === '0') {
                return;
            }

            let text = el.innerText ? el.innerText.trim() : (el.textContent ? el.textContent.trim() : '');
            if (!text || text.length < 3) return;

            // Abaikan teks disclaimer copyright
            if (/hak cipta|all rights reserved|debugbar/i.test(text) && text.length < 60) return;

            // Cegah duplikasi teks jika parent dan child sama-sama terdeteksi
            if (seenTexts.has(text)) return;
            seenTexts.add(text);

            fullTextArray.push(text);
        });

        if (fullTextArray.length === 0) {
            fullTextArray.push(document.title || 'Halaman Pembelajaran Kelas Pemilu KPU');
        }

        // Gabungkan seluruh konten dengan jeda antar pokok bahasan
        const combinedText = fullTextArray.join('... ');
        speakText(combinedText);
    };

})();
</script>
