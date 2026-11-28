<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="bg-dark text-white py-3 border-bottom">
    <div class="container d-flex justify-content-between align-items-center">
        <div>
            <a href="<?= base_url('classroom/' . $class['id']) ?>" class="text-white text-opacity-75 text-decoration-none small">
                <i class="fa-solid fa-arrow-left me-1"></i> Kembali ke Ruang Belajar: <?= esc($class['judul']) ?>
            </a>
            <h5 class="fw-bold mb-0 mt-1"><?= esc($material['judul_materi']) ?></h5>
        </div>
        <div class="d-flex align-items-center gap-2">
            <span class="badge bg-danger text-uppercase px-3 py-2"><?= str_replace('_', ' ', $material['tipe_media']) ?></span>
            <?php if (in_array(session()->get('user_role'), ['admin', 'pemateri'])): ?>
                <a href="<?= base_url('dashboard/edit-material/' . $material['id']) ?>" class="btn btn-sm btn-warning fw-bold text-dark">
                    <i class="fa-solid fa-pen-to-square me-1"></i> Edit Materi Ini
                </a>
            <?php endif; ?>
        </div>
    </div>
</div>

<div class="container py-4">
    <div class="row g-4">
        <div class="col-lg-9">
            <!-- Media Player Container -->
            <div class="card p-3 border-0 shadow-sm mb-4 bg-white rounded-3">
                <?php if ($material['tipe_media'] === 'video_embed'): ?>
                    <!-- Video Embed (YouTube, Vimeo, etc.) -->
                    <?php
                        $sourceUrl = $material['source_url'] ?? '';
                        $ytVideoId = null;
                        if (preg_match('%(?:youtube(?:-nocookie)?\.com/(?:[^/]+/.+/|(?:v|e(?:mbed)?)/|.*[?&]v=)|youtu\.be/)([^"&?/\s]{11})%i', $sourceUrl, $match)) {
                            $ytVideoId = $match[1];
                        }
                    ?>
                    <?php if ($ytVideoId): ?>
                        <div class="ratio ratio-16x9 rounded overflow-hidden shadow bg-black position-relative">
                            <div id="ytPlayer"></div>
                            <!-- Alert Overlay jika siswa mencoba mempercepat / skip -->
                            <div id="videoWarningToast" class="position-absolute top-0 start-50 translate-middle-x mt-3 d-none" style="z-index: 1050; max-width: 90%;">
                                <div class="alert alert-danger shadow-lg py-2 px-3 d-flex align-items-center gap-2 mb-0 border-0 rounded-pill text-white fw-bold" style="background-color: rgba(220, 53, 69, 0.95);">
                                    <i class="fa-solid fa-triangle-exclamation"></i>
                                    <span id="videoWarningText">Mempercepat video tidak diizinkan!</span>
                                </div>
                            </div>
                        </div>
                    <?php else: ?>
                        <div class="ratio ratio-16x9 rounded overflow-hidden shadow">
                            <iframe id="otherVideoPlayer" src="<?= esc($sourceUrl) ?>" title="<?= esc($material['judul_materi']) ?>" allowfullscreen allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"></iframe>
                        </div>
                    <?php endif; ?>

                <?php elseif ($material['tipe_media'] === 'video_upload'): ?>
                    <!-- Video Upload Local File -->
                    <div class="ratio ratio-16x9 rounded overflow-hidden bg-black shadow position-relative">
                        <video id="lockedVideoPlayer" controls controlsList="nodownload noplaybackrate" class="w-100 h-100">
                            <source src="<?= base_url(esc($material['file_path'])) ?>" type="video/mp4">
                            Browser Anda tidak mendukung tag video HTML5.
                        </video>
                        <div id="videoWarningToast" class="position-absolute top-0 start-50 translate-middle-x mt-3 d-none" style="z-index: 1050; max-width: 90%;">
                            <div class="alert alert-danger shadow-lg py-2 px-3 d-flex align-items-center gap-2 mb-0 border-0 rounded-pill text-white fw-bold" style="background-color: rgba(220, 53, 69, 0.95);">
                                <i class="fa-solid fa-triangle-exclamation"></i>
                                <span id="videoWarningText">Mempercepat video tidak diizinkan!</span>
                            </div>
                        </div>
                    </div>

                <?php elseif ($material['tipe_media'] === 'audio_embed' || $material['tipe_media'] === 'audio_upload'): ?>
                    <!-- Audio Podcast Player -->
                    <div class="p-5 text-center bg-light rounded-4 border position-relative">
                        <div class="d-inline-flex p-4 rounded-circle bg-danger bg-opacity-10 text-danger mb-3">
                            <i class="fa-solid fa-podcast fs-1"></i>
                        </div>
                        <h4 class="fw-bold"><?= esc($material['judul_materi']) ?></h4>
                        <p class="text-muted small mb-4">Pemateri: <?= esc($material['instructor_name'] ?? 'Narasumber') ?></p>
                        
                        <?php if ($material['tipe_media'] === 'audio_upload' && !empty($material['file_path'])): ?>
                            <audio id="lockedAudioPlayer" controls controlsList="nodownload noplaybackrate" class="w-75 mx-auto d-block shadow-sm">
                                <source src="<?= base_url(esc($material['file_path'])) ?>" type="audio/mpeg">
                                Browser Anda tidak mendukung pemutar audio.
                            </audio>
                        <?php else: ?>
                            <div class="w-75 mx-auto">
                                <div class="alert alert-secondary py-3">
                                    <i class="fa-solid fa-headphones me-2"></i> Audio Podcast Streaming:
                                    <a href="<?= esc($material['source_url']) ?>" target="_blank" class="fw-bold ms-1 text-danger text-decoration-none">
                                        Buka Tautan Podcast Eksternal <i class="fa-solid fa-arrow-up-right-from-square small"></i>
                                    </a>
                                </div>
                            </div>
                        <?php endif; ?>

                        <div id="videoWarningToast" class="position-absolute top-0 start-50 translate-middle-x mt-3 d-none" style="z-index: 1050; max-width: 90%;">
                            <div class="alert alert-danger shadow-lg py-2 px-3 d-flex align-items-center gap-2 mb-0 border-0 rounded-pill text-white fw-bold" style="background-color: rgba(220, 53, 69, 0.95);">
                                <i class="fa-solid fa-triangle-exclamation"></i>
                                <span id="videoWarningText">Mempercepat audio tidak diizinkan!</span>
                            </div>
                        </div>
                    </div>

                <?php elseif ($material['tipe_media'] === 'slide'): ?>
                    <!-- Slide Presentation Viewer -->
                    <?php
                        $fileExt = strtolower(pathinfo($material['file_path'] ?? '', PATHINFO_EXTENSION));
                        $fileUrl = !empty($material['file_path']) ? base_url(esc($material['file_path'])) : '';
                        $isLocalhost = in_array($_SERVER['HTTP_HOST'] ?? '', ['localhost', '127.0.0.1']) || str_starts_with($_SERVER['HTTP_HOST'] ?? '', 'localhost:') || str_starts_with($_SERVER['HTTP_HOST'] ?? '', '127.0.0.1:');
                    ?>

                    <?php if (!empty($material['source_url'])): ?>
                        <!-- 1. Embedded Presentation (Google Slides, SlideShare, Canva, dll) -->
                        <div class="ratio ratio-16x9 rounded overflow-hidden shadow border">
                            <iframe src="<?= esc($material['source_url']) ?>" frameborder="0" width="100%" height="500" allowfullscreen="true"></iframe>
                        </div>

                    <?php elseif (!empty($material['file_path']) && $fileExt === 'pdf'): ?>
                        <!-- 2. Slide dalam Format PDF (Native Browser Preview, Slide-by-slide) -->
                        <div class="rounded overflow-hidden shadow border" style="height: 600px;">
                            <iframe src="<?= $fileUrl ?>" width="100%" height="100%"></iframe>
                        </div>

                    <?php elseif (!empty($material['file_path']) && in_array($fileExt, ['pptx', 'ppt', 'ppsx', 'odp'])): ?>
                        <!-- 3. Berkas Presentasi PowerPoint (.PPTX / .PPT) -->
                        <div class="p-4 p-md-5 bg-light rounded-4 border text-center shadow-sm">
                            <div class="d-inline-flex p-3 rounded-circle bg-danger bg-opacity-10 text-danger mb-3">
                                <i class="fa-solid fa-file-powerpoint fs-1"></i>
                            </div>
                            <h4 class="fw-bold mb-1"><?= esc($material['judul_materi']) ?></h4>
                            <p class="text-muted small mb-3">
                                Berkas Presentasi PowerPoint (<code>.<?= strtoupper($fileExt) ?></code>) &bull; Pengampu: <?= esc($material['instructor_name'] ?? 'Tim Narasumber') ?>
                            </p>

                            <div class="d-flex flex-wrap justify-content-center gap-2 mb-4">
                                <a href="<?= $fileUrl ?>" download class="btn btn-danger fw-bold px-4 py-2 shadow-sm">
                                    <i class="fa-solid fa-download me-2"></i> Unduh File Presentasi (.<?= strtoupper($fileExt) ?>)
                                </a>
                                <?php if (!$isLocalhost): ?>
                                    <a href="https://view.officeapps.live.com/op/view.aspx?src=<?= urlencode($fileUrl) ?>" target="_blank" class="btn btn-outline-secondary fw-semibold px-4 py-2">
                                        <i class="fa-solid fa-arrow-up-right-from-square me-2"></i> Buka via Office Online
                                    </a>
                                <?php endif; ?>
                            </div>

                            <!-- Penjelasan Teknis & Solusi Tampilan Langsung -->
                            <div class="alert alert-info text-start small border-0 mx-auto rounded-3 p-3" style="max-width: 680px;">
                                <div class="fw-bold mb-2 d-flex align-items-center gap-2 text-primary">
                                    <i class="fa-solid fa-lightbulb fs-5"></i>
                                    <span>Tips agar Slide Tampil Langsung di Halaman (Live Preview):</span>
                                </div>
                                <p class="mb-2 text-secondary">
                                    Browser (Chrome, Firefox, Edge) tidak memiliki penampil bawaan untuk format biner <code>.pptx</code> sehingga file otomatis diunduh. Agar slide dapat langsung dibuka dan digeser halaman per halaman di browser:
                                </p>
                                <ol class="mb-0 ps-3 text-secondary">
                                    <li class="mb-1">
                                        <strong>Simpan Sebagai PDF (Disarankan):</strong> Buka slide di PowerPoint &rarr; pilih <strong>File &gt; Save As &gt; PDF</strong>. Unggah file <code>.pdf</code> tersebut. Browser otomatis menampilkannya sebagai slide presentasi interaktif tanpa perlu diunduh.
                                    </li>
                                    <li>
                                        <strong>Gunakan Google Slides Embed:</strong> Buka slide di Google Slides &rarr; klik <strong>File &gt; Bagikan &gt; Publikasikan ke Web &gt; Sematkan (Embed)</strong> &rarr; salin link iframe ke URL Sumber materi ini.
                                    </li>
                                </ol>
                            </div>
                        </div>

                    <?php elseif (!empty($material['file_path'])): ?>
                        <div class="rounded overflow-hidden shadow border" style="height: 550px;">
                            <iframe src="<?= $fileUrl ?>" width="100%" height="100%"></iframe>
                        </div>
                    <?php else: ?>
                        <div class="d-flex align-items-center justify-content-center bg-light p-5 rounded border">Slide materi pembelajaran</div>
                    <?php endif; ?>

                <?php elseif ($material['tipe_media'] === 'pdf'): ?>
                    <!-- PDF Document Reader -->
                    <div class="rounded overflow-hidden shadow border" style="height: 600px;">
                        <?php $pdfSource = !empty($material['file_path']) ? base_url(esc($material['file_path'])) : esc($material['source_url']); ?>
                        <iframe src="<?= $pdfSource ?>" width="100%" height="100%"></iframe>
                    </div>

                <?php elseif ($material['tipe_media'] === 'image'): ?>
                    <!-- Infographic / Image Viewer -->
                    <div class="text-center p-3 bg-light rounded border">
                        <?php $imgSource = !empty($material['file_path']) ? base_url(esc($material['file_path'])) : esc($material['source_url']); ?>
                        <img src="<?= $imgSource ?>" alt="<?= esc($material['judul_materi']) ?>" class="img-fluid rounded shadow-sm" style="max-height: 650px;">
                    </div>
                <?php endif; ?>

                <!-- Deskripsi & Info Materi -->
                <div class="mt-4 pt-3 border-top">
                    <h5 class="fw-bold text-dark mb-2">Tentang Materi Ini</h5>
                    <p class="text-secondary"><?= nl2br(esc($material['deskripsi'] ?: 'Tidak ada deskripsi tambahan.')) ?></p>
                </div>
            </div>

            <?php
                $userRole = session()->get('user_role') ?? 'guest';
                $isStudent = ($userRole === 'peserta' && !empty($enrollment));
                $isAlreadyCompleted = ($progress && !empty($progress['is_completed']));
                $nextParam = '';
                $nextBtnLabel = 'Ke Kelas';
                if (!empty($nextQuiz)) {
                    $nextParam = '?next_quiz=' . $nextQuiz['id'];
                    $nextBtnLabel = 'Kerjakan Kuis';
                } elseif (!empty($nextMaterial)) {
                    $nextParam = '?next=' . $nextMaterial['id'];
                    $nextBtnLabel = 'Lanjut Materi';
                }
                $readingSeconds = max(20, min(((int)$material['durasi_menit'] * 20), 90));
            ?>

            <?php if ($isStudent): ?>
                <!-- Pengawasan Belajar / Anti-Skip Status Banner (Khusus Peserta) -->
                <div class="mb-3">
                    <div id="mediaLockNotice" class="alert <?= $isAlreadyCompleted ? 'alert-success' : 'alert-warning' ?> py-2 px-3 small mb-0 d-flex align-items-center gap-2 rounded-3 border-0 shadow-sm">
                        <i class="fa-solid <?= $isAlreadyCompleted ? 'fa-circle-check text-success' : 'fa-lock text-danger' ?> fs-5" id="noticeIcon"></i>
                        <div id="lockNoticeText">
                            <?php if ($isAlreadyCompleted): ?>
                                <?php if (!empty($nextQuiz)): ?>
                                    <strong>Status:</strong> Anda telah menyelesaikan materi ini. Silakan lanjutkan dengan mengikuti <strong><?= esc($nextQuiz['judul_tes']) ?></strong>.
                                <?php elseif (!empty($nextMaterial)): ?>
                                    <strong>Status:</strong> Anda telah menyelesaikan materi ini. Anda dapat melanjutkan ke materi berikutnya.
                                <?php else: ?>
                                    <strong>Status:</strong> Anda telah menyelesaikan seluruh materi pada kelas ini.
                                <?php endif; ?>
                            <?php elseif (str_contains($material['tipe_media'], 'video') || str_contains($material['tipe_media'], 'audio')): ?>
                                <strong>Pengawasan Belajar:</strong> Video/Audio wajib disimak sampai akhir tanpa di-skip atau dipercepat agar tombol selesai aktif.
                            <?php else: ?>
                                <strong>Pengawasan Belajar:</strong> Selesaikan membaca materi ini (Waktu tersisa: <span id="readingCountdown" class="fw-bold text-danger"><?= $readingSeconds ?></span> detik) untuk membuka tombol selesai.
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            <?php else: ?>
                <!-- Banner Peninjauan Mode Pengelola / Admin -->
                <div class="mb-3">
                    <div class="alert alert-info py-2 px-3 small mb-0 d-flex align-items-center justify-content-between rounded-3 border-0 shadow-sm">
                        <div class="d-flex align-items-center gap-2">
                            <i class="fa-solid fa-shield-halved text-primary fs-5"></i>
                            <div>
                                <strong>Mode Peninjauan Materi (<?= strtoupper($userRole) ?>):</strong> Anda dapat meninjau isi dan media materi ini secara bebas tanpa batasan pengawasan belajar peserta.
                            </div>
                        </div>
                        <a href="<?= base_url('classroom/' . $class['id']) ?>" class="btn btn-sm btn-outline-primary fw-bold text-nowrap ms-2">
                            <i class="fa-solid fa-arrow-left me-1"></i> Ruang Belajar
                        </a>
                    </div>
                </div>
            <?php endif; ?>

            <!-- Tombol Navigasi Bawah & Selesaikan Materi -->
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-center gap-3 p-3 bg-white rounded-3 border shadow-sm">
                <div>
                    <?php if ($prevMaterial): ?>
                        <a href="<?= base_url('learning/material/' . $prevMaterial['id']) ?>" class="btn btn-outline-secondary">
                            <i class="fa-solid fa-arrow-left me-1"></i> Materi Sebelumnya
                        </a>
                    <?php else: ?>
                        <a href="<?= base_url('classroom/' . $class['id']) ?>" class="btn btn-outline-secondary">
                            <i class="fa-solid fa-arrow-left me-1"></i> Kembali ke Kelas
                        </a>
                    <?php endif; ?>
                </div>

                <div>
                    <?php if ($isStudent): ?>
                        <?php if ($isAlreadyCompleted): ?>
                            <?php if (!empty($nextQuiz)): ?>
                                <a href="<?= base_url('learning/complete/' . $material['id'] . $nextParam) ?>" id="btnComplete" class="btn btn-danger fw-bold px-4 py-2 shadow-sm">
                                    <i class="fa-solid fa-file-circle-question me-2"></i> Sudah Selesai (Lanjut ke Kuis)
                                </a>
                            <?php elseif (!empty($nextMaterial)): ?>
                                <a href="<?= base_url('learning/complete/' . $material['id'] . $nextParam) ?>" id="btnComplete" class="btn btn-success fw-bold px-4 py-2">
                                    <i class="fa-solid fa-circle-check me-2"></i> Sudah Selesai (Lanjut ke Materi)
                                </a>
                            <?php else: ?>
                                <a href="<?= base_url('learning/complete/' . $material['id']) ?>" id="btnComplete" class="btn btn-success fw-bold px-4 py-2">
                                    <i class="fa-solid fa-circle-check me-2"></i> Selesai (Kembali ke Kelas)
                                </a>
                            <?php endif; ?>
                        <?php else: ?>
                            <button type="button" id="btnComplete" class="btn btn-secondary fw-bold px-4 py-2" disabled>
                                <i class="fa-solid fa-lock me-2"></i> Simak Hingga Selesai
                            </button>
                        <?php endif; ?>
                    <?php else: ?>
                        <a href="<?= base_url('classroom/' . $class['id']) ?>" class="btn btn-outline-primary fw-semibold px-4 py-2">
                            <i class="fa-solid fa-door-open me-2"></i> Ruang Belajar Kelas
                        </a>
                    <?php endif; ?>
                </div>

                <div>
                    <?php if (!empty($nextQuiz)): ?>
                        <?php if ($isStudent && !$isAlreadyCompleted): ?>
                            <button class="btn btn-secondary disabled opacity-50" disabled title="Selesaikan materi ini terlebih dahulu untuk membuka Kuis Modul">
                                <i class="fa-solid fa-file-circle-question me-1"></i> Kuis Modul <i class="fa-solid fa-lock ms-1"></i>
                            </button>
                        <?php else: ?>
                            <a href="<?= base_url('exam/start/' . $nextQuiz['id']) ?>" class="btn btn-danger fw-bold shadow-sm">
                                <i class="fa-solid fa-file-circle-question me-1"></i> <?= esc($nextQuiz['judul_tes']) ?> <i class="fa-solid fa-arrow-right ms-1"></i>
                            </a>
                        <?php endif; ?>
                    <?php elseif (!empty($nextMaterial)): ?>
                        <?php if ($isStudent && !$isAlreadyCompleted): ?>
                            <button class="btn btn-secondary disabled opacity-50" disabled title="Selesaikan materi ini terlebih dahulu untuk membuka materi berikutnya">
                                Materi Selanjutnya <i class="fa-solid fa-lock ms-1"></i>
                            </button>
                        <?php else: ?>
                            <a href="<?= base_url('learning/material/' . $nextMaterial['id']) ?>" class="btn btn-primary fw-semibold">
                                Materi Selanjutnya <i class="fa-solid fa-arrow-right ms-1"></i>
                            </a>
                        <?php endif; ?>
                    <?php else: ?>
                        <a href="<?= base_url('classroom/' . $class['id']) ?>" class="btn btn-outline-secondary">
                            Selesai &bull; Kembali ke Kelas <i class="fa-solid fa-check ms-1"></i>
                        </a>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Kolom Kanan: Info Narasumber Materi -->
        <div class="col-lg-3">
            <div class="card p-3 border-0 shadow-sm mb-4">
                <h6 class="fw-bold mb-3"><i class="fa-solid fa-user-tie text-danger me-2"></i> Narasumber Sesi</h6>
                <div class="d-flex align-items-center gap-3 mb-2">
                    <div class="rounded-circle bg-light border p-2 text-danger text-center" style="width: 45px; height: 45px;">
                        <i class="fa-solid fa-chalkboard-user"></i>
                    </div>
                    <div>
                        <div class="fw-bold small"><?= esc($material['instructor_name'] ?? 'Tim Narasumber') ?></div>
                        <div class="text-muted" style="font-size: 0.75rem;"><?= esc($material['instructor_instansi'] ?? '') ?></div>
                    </div>
                </div>
                <div class="small text-muted mt-2 border-top pt-2">
                    <i class="fa-solid fa-clock me-1"></i> Estimasi Waktu: <?= $material['durasi_menit'] ?> Menit
                </div>
            </div>

            <div class="card p-3 border-0 shadow-sm">
                <h6 class="fw-bold mb-2"><i class="fa-solid fa-circle-info text-primary me-2"></i> Status Pengawasan</h6>
                <div id="sideStatusText" class="small text-muted">
                    <?php if ($isStudent): ?>
                        <?php if ($isAlreadyCompleted): ?>
                            <div class="alert alert-success py-2 mb-0 small">
                                <i class="fa-solid fa-check-circle me-1"></i> Materi ini sudah ditandai selesai.
                            </div>
                        <?php else: ?>
                            <div class="alert alert-warning py-2 mb-0 small">
                                <i class="fa-solid fa-hourglass-half me-1"></i> Memantau aktivitas belajar. Tombol selesai terkunci sampai materi disimak penuh.
                            </div>
                        <?php endif; ?>
                    <?php else: ?>
                        <div class="alert alert-secondary py-2 mb-0 small">
                            <i class="fa-solid fa-user-shield me-1"></i> Mode Peninjauan Pengelola (<?= strtoupper($userRole) ?>). Anda tidak terdaftar sebagai peserta kelas ini.
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
    const userRole = "<?= session()->get('user_role') ?? 'guest' ?>";
    const isStudent = <?= ($isStudent ? 'true' : 'false') ?>;

<?php if ($isStudent): ?>
    const isAlreadyCompleted = <?= $isAlreadyCompleted ? 'true' : 'false' ?>;
    let isCompleted = isAlreadyCompleted;
    const ytVideoId = "<?= $ytVideoId ?? '' ?>";
    const mediaType = "<?= $material['tipe_media'] ?>";
    const completeUrl = "<?= base_url('learning/complete/' . $material['id'] . $nextParam) ?>";
    const hasNextQuiz = <?= (!empty($nextQuiz) ? 'true' : 'false') ?>;
    const nextText = "<?= $nextBtnLabel ?>";

    let ytPlayer = null;
    let isYtReady = false;
    let ytMaxWatched = 0;
    let ytCheckInterval = null;
    let warningTimer = null;

    function showWarningNotice(msg) {
        const toast = document.getElementById('videoWarningToast');
        const text = document.getElementById('videoWarningText');
        if (toast && text) {
            text.innerText = msg;
            toast.classList.remove('d-none');
            clearTimeout(warningTimer);
            warningTimer = setTimeout(function() {
                toast.classList.add('d-none');
            }, 3000);
        }
        const banner = document.getElementById('lockNoticeText');
        if (banner && !isCompleted) {
            banner.innerHTML = '<strong class="text-danger"><i class="fa-solid fa-triangle-exclamation me-1"></i> ' + msg + '</strong>';
        }
    }

    function unlockCompletion() {
        if (isCompleted) return;
        isCompleted = true;

        const btn = document.getElementById('btnComplete');
        const notice = document.getElementById('mediaLockNotice');
        const noticeIcon = document.getElementById('noticeIcon');
        const sideStatus = document.getElementById('sideStatusText');

        if (btn) {
            btn.removeAttribute('disabled');
            if (hasNextQuiz) {
                btn.className = 'btn btn-danger fw-bold px-4 py-2 shadow';
                btn.innerHTML = '<i class="fa-solid fa-file-circle-question me-2"></i> Tandai Selesai & Kerjakan Kuis';
            } else {
                btn.className = 'btn btn-success fw-bold px-4 py-2 shadow';
                btn.innerHTML = '<i class="fa-solid fa-circle-check me-2"></i> Tandai Selesai & ' + nextText;
            }
            btn.onclick = function() {
                window.location.href = completeUrl;
            };
        }

        if (notice) {
            notice.className = 'alert alert-success py-2 px-3 small mb-0 d-flex align-items-center gap-2 rounded-3 border-0 shadow-sm';
            notice.innerHTML = '<i class="fa-solid fa-circle-check text-success fs-5"></i> <span><strong>Selesai!</strong> Materi telah Anda simak sampai akhir. Silakan klik tombol <strong>Tandai Selesai</strong> untuk melanjutkan.</span>';
        }

        if (sideStatus) {
            sideStatus.innerHTML = '<div class="alert alert-success py-2 mb-0 small"><i class="fa-solid fa-check-circle me-1"></i> Materi selesai disimak! Silakan klik tombol lanjut.</div>';
        }
    }

    // --- PROTEKSI YOUTUBE EMBED ---
    function enforceYtNormalSpeed() {
        if (!isStudent || !ytPlayer || !isYtReady) return;
        try {
            if (typeof ytPlayer.getPlaybackRate === 'function') {
                const currentRate = ytPlayer.getPlaybackRate();
                if (currentRate > 1.0) {
                    ytPlayer.setPlaybackRate(1.0);
                    showWarningNotice('Mempercepat video tidak diizinkan! Kecepatan dikembalikan ke 1.0x.');
                }
            }
        } catch (e) {}
    }

    function initYouTubePlayer() {
        if (!ytVideoId || ytPlayer) return;

        try {
            ytPlayer = new YT.Player('ytPlayer', {
                width: '100%',
                height: '100%',
                videoId: ytVideoId,
                playerVars: {
                    'autoplay': 0,
                    'controls': 1,
                    'rel': 0,
                    'modestbranding': 1,
                    'playsinline': 1,
                    'enablejsapi': 1,
                    'origin': window.location.origin
                },
                events: {
                    'onReady': function(event) {
                        isYtReady = true;
                        if (isStudent) {
                            try {
                                event.target.setPlaybackRate(1.0);
                            } catch (e) {}
                        }
                    },
                    'onPlaybackRateChange': function(event) {
                        if (isStudent && event.data > 1.0) {
                            try {
                                event.target.setPlaybackRate(1.0);
                            } catch (e) {}
                            showWarningNotice('Mempercepat video tidak diizinkan! Kecepatan dikembalikan ke 1.0x.');
                        }
                    },
                    'onStateChange': function(event) {
                        if (isStudent) {
                            enforceYtNormalSpeed();
                        }
                        if (event.data === YT.PlayerState.ENDED) {
                            unlockCompletion();
                        }
                    }
                }
            });

            // Monitoring interval 200ms
            if (!ytCheckInterval) {
                ytCheckInterval = setInterval(function() {
                    if (ytPlayer && isYtReady) {
                        try {
                            // 1. Kunci Kecepatan 1.0x untuk akun siswa/peserta
                            if (isStudent) {
                                enforceYtNormalSpeed();
                            }

                            // 2. Anti-Skip Maju ke Depan untuk akun siswa/peserta
                            if (typeof ytPlayer.getCurrentTime === 'function' && typeof ytPlayer.getPlayerState === 'function') {
                                const state = ytPlayer.getPlayerState();
                                const curTime = ytPlayer.getCurrentTime();

                                if (state === YT.PlayerState.PLAYING) {
                                    if (isStudent && curTime > ytMaxWatched + 2.0) {
                                        ytPlayer.seekTo(ytMaxWatched, true);
                                        showWarningNotice('Anda tidak boleh melompati (skip) materi ke depan!');
                                    } else if (curTime > ytMaxWatched) {
                                        ytMaxWatched = curTime;
                                    }
                                }

                                // 3. Deteksi durasi video selesai
                                if (!isCompleted && typeof ytPlayer.getDuration === 'function') {
                                    const duration = ytPlayer.getDuration();
                                    if (duration > 0 && curTime >= duration - 1) {
                                        unlockCompletion();
                                    }
                                }
                            }
                        } catch (e) {}
                    }
                }, 200);
            }
        } catch (err) {
            console.error('Error in initYouTubePlayer:', err);
        }
    }

    // Callback resmi YouTube IFrame API
    window.onYouTubeIframeAPIReady = function() {
        initYouTubePlayer();
    };

    // Muat script YouTube IFrame API secara dinamis jika ada materi YouTube
    if (ytVideoId) {
        if (window.YT && window.YT.Player) {
            initYouTubePlayer();
        } else {
            const tag = document.createElement('script');
            tag.src = "https://www.youtube.com/iframe_api";
            const firstScriptTag = document.getElementsByTagName('script')[0];
            firstScriptTag.parentNode.insertBefore(tag, firstScriptTag);
        }
    }

    // --- PROTEKSI HTML5 VIDEO & AUDIO UPLOAD ---
    const html5Media = document.getElementById('lockedVideoPlayer') || document.getElementById('lockedAudioPlayer');
    if (html5Media) {
        let maxWatched = 0;

        if (isStudent) {
            // Larang percepat
            html5Media.addEventListener('ratechange', function() {
                if (html5Media.playbackRate > 1.0) {
                    html5Media.playbackRate = 1.0;
                    showWarningNotice('Mempercepat video/audio tidak diizinkan! Kecepatan dikembalikan ke 1.0x.');
                }
            });

            // Larang skip ke depan
            html5Media.addEventListener('timeupdate', function() {
                if (html5Media.currentTime > maxWatched + 1.5) {
                    html5Media.currentTime = maxWatched;
                    showWarningNotice('Anda tidak boleh melompati (skip) materi ke depan.');
                } else if (html5Media.currentTime > maxWatched) {
                    maxWatched = html5Media.currentTime;
                }
            });

            html5Media.addEventListener('seeking', function() {
                if (html5Media.currentTime > maxWatched + 0.5) {
                    html5Media.currentTime = maxWatched;
                    showWarningNotice('Anda tidak boleh melompati (skip) materi ke depan.');
                }
            });

            setInterval(function() {
                if (html5Media.playbackRate > 1.0) {
                    html5Media.playbackRate = 1.0;
                }
                if (!html5Media.paused && html5Media.currentTime > maxWatched + 1.5) {
                    html5Media.currentTime = maxWatched;
                }
            }, 200);
        }

        if (!isCompleted) {
            html5Media.addEventListener('ended', function() {
                unlockCompletion();
            });
        }
    }

    // --- DURASI BACA MINIMUM UNTUK DOKUMEN / SLIDE / PDF / GAMBAR ---
    if (!mediaType.includes('video') && mediaType !== 'audio_upload' && !isCompleted) {
        let readingTimeLeft = <?= $readingSeconds ?>;
        const countdownEl = document.getElementById('readingCountdown');

        const timer = setInterval(function() {
            readingTimeLeft--;
            if (countdownEl) {
                countdownEl.innerText = readingTimeLeft;
            }
            if (readingTimeLeft <= 0) {
                clearInterval(timer);
                unlockCompletion();
            }
        }, 1000);
    }
<?php endif; ?>
</script>
<?= $this->endSection() ?>
