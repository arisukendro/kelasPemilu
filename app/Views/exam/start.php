<?= $this->extend('layout/main') ?>

<?= $this->section('styles') ?>
<style>
    /* Mode Proteksi Integritas Ujian: Larang Seleksi Teks & Salin-Tempel */
    .exam-secure, .exam-secure * {
        -webkit-user-select: none !important;
        -moz-user-select: none !important;
        -ms-user-select: none !important;
        user-select: none !important;
        -webkit-touch-callout: none !important;
    }

    /* Variabel Skala Dinamis untuk Pembesaran & Pengecilan Huruf Soal (Ramah Disabilitas) */
    .exam-scalable-area {
        --exam-q-size: 1.25rem;
        --exam-opt-size: 1.02rem;
        --exam-radio-scale: 1.15;
        --exam-label-padding: 0.85rem 1.1rem;
    }
    .exam-scalable-area.exam-scale-1 { /* Kecil (85%) */
        --exam-q-size: 1.05rem;
        --exam-opt-size: 0.88rem;
        --exam-radio-scale: 1.0;
        --exam-label-padding: 0.65rem 0.85rem;
    }
    .exam-scalable-area.exam-scale-2 { /* Standar / Normal (100%) */
        --exam-q-size: 1.25rem;
        --exam-opt-size: 1.02rem;
        --exam-radio-scale: 1.15;
        --exam-label-padding: 0.85rem 1.1rem;
    }
    .exam-scalable-area.exam-scale-3 { /* Sedang (+25%) */
        --exam-q-size: 1.55rem;
        --exam-opt-size: 1.25rem;
        --exam-radio-scale: 1.35;
        --exam-label-padding: 1.05rem 1.25rem;
    }
    .exam-scalable-area.exam-scale-4 { /* Besar (+50%) */
        --exam-q-size: 1.9rem;
        --exam-opt-size: 1.5rem;
        --exam-radio-scale: 1.6;
        --exam-label-padding: 1.25rem 1.45rem;
    }
    .exam-scalable-area.exam-scale-5 { /* Ekstra Besar (+80% untuk Low Vision) */
        --exam-q-size: 2.35rem;
        --exam-opt-size: 1.8rem;
        --exam-radio-scale: 1.85;
        --exam-label-padding: 1.45rem 1.65rem;
    }

    .exam-question-text {
        font-size: var(--exam-q-size, 1.25rem) !important;
        line-height: 1.6 !important;
        transition: font-size 0.15s ease;
    }
    .exam-option-text {
        font-size: var(--exam-opt-size, 1.02rem) !important;
        line-height: 1.5 !important;
        transition: font-size 0.15s ease;
    }
    .exam-option-input {
        transform: scale(var(--exam-radio-scale, 1.15));
        transform-origin: center;
        margin-right: 6px;
        transition: transform 0.15s ease;
    }
    .exam-option-label {
        padding: var(--exam-label-padding, 0.85rem 1.1rem) !important;
        transition: padding 0.15s ease, background-color 0.15s ease;
    }
    .btn-speak-single-q {
        font-size: 0.75rem;
        transition: transform 0.15s ease;
    }
    .btn-speak-single-q:hover {
        transform: scale(1.05);
    }
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="bg-dark text-white py-2 py-md-3 border-bottom sticky-top" style="z-index: 1030;">
    <div class="container d-flex flex-wrap justify-content-between align-items-center gap-2">
        <div>
            <h5 class="fw-bold mb-0 text-truncate" style="max-width: 450px;"><?= esc($test['judul_tes']) ?></h5>
            <small class="text-white text-opacity-75"><?= esc($class['judul']) ?> &bull; Percobaan ke-<?= $attempt['attempt_ke'] ?></small>
        </div>
        <div class="d-flex align-items-center gap-2 flex-wrap">
            <!-- Kontrol Pengatur Ukuran Huruf Soal (A- / 100% / A+) -->
            <div class="d-flex align-items-center bg-secondary bg-opacity-25 rounded-3 p-1 border border-secondary border-opacity-50" title="Atur Ukuran Huruf Soal &amp; Jawaban">
                <span class="small me-2 text-white text-opacity-75 d-none d-sm-inline" style="font-size: 0.8rem;">
                    <i class="fa-solid fa-text-height me-1"></i> Huruf:
                </span>
                <div class="btn-group btn-group-sm" role="group" aria-label="Ukuran Huruf Soal">
                    <button type="button" class="btn btn-outline-light py-1 px-2 fw-bold" id="btnExamFontDec" title="Kecilkan Huruf (A-)" aria-label="Kecilkan Huruf">
                        <i class="fa-solid fa-minus" style="font-size: 0.7rem;"></i> A
                    </button>
                    <button type="button" class="btn btn-outline-light py-1 px-2 fw-bold text-nowrap" id="btnExamFontReset" title="Kembalikan Ukuran Standar (100%)" aria-label="Reset Ukuran Huruf">
                        <span id="examFontScaleLabel" style="font-size: 0.8rem;">100%</span>
                    </button>
                    <button type="button" class="btn btn-outline-light py-1 px-2 fw-bold" id="btnExamFontInc" title="Perbesar Huruf (A+)" aria-label="Perbesar Huruf">
                        A <i class="fa-solid fa-plus" style="font-size: 0.7rem;"></i>
                    </button>
                </div>
            </div>

            <!-- Timer Ujian -->
            <div class="bg-danger px-3 py-1 rounded-3 fw-bold fs-5 text-monospace" id="examTimer">
                <i class="fa-solid fa-clock me-1"></i> <span id="timeRemaining">--:--</span>
            </div>
        </div>
    </div>
</div>

<div class="container py-4 exam-secure">
    <?php if (!empty($isPreview)): ?>
        <div class="alert alert-primary py-3 px-3 mb-4 rounded-3 shadow-sm d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-2 border border-primary border-opacity-25">
            <div class="d-flex align-items-center gap-3">
                <div class="rounded-circle bg-primary bg-opacity-10 text-primary p-2 d-flex align-items-center justify-content-center" style="width: 44px; height: 44px; flex-shrink: 0;">
                    <i class="fa-solid fa-eye fs-4"></i>
                </div>
                <div>
                    <h6 class="fw-bold mb-0 text-primary">Mode Uji Coba Tampilan (Pratinjau)</h6>
                    <small class="text-muted">Anda sedang membuka soal dalam mode pratinjau sebagai <strong><?= ucfirst(session()->get('user_role')) ?></strong>. Waktu timer selalu berjalan dari awal dan tidak akan mengunci sesi Anda.</small>
                </div>
            </div>
            <a href="<?= base_url('dashboard/test-questions/' . $test['id']) ?>" class="btn btn-sm btn-outline-dark fw-bold">
                <i class="fa-solid fa-arrow-left me-1"></i> Kembali ke Bank Soal
            </a>
        </div>
    <?php endif; ?>

    <form action="<?= base_url('exam/submit/' . $attempt['id']) ?>" method="post" id="examForm" oncopy="return false;" oncut="return false;" onpaste="return false;">
        <?= csrf_field() ?>
        
        <div class="row g-4">
            <div class="col-lg-8 exam-scalable-area exam-scale-2" id="examQuestionsArea">
                <?php if (!empty($test['questions'])): ?>
                    <?php foreach ($test['questions'] as $idx => $q): ?>
                        <div class="card p-4 mb-4 border-0 shadow-sm" id="question_block_<?= $q['id'] ?>">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <div class="d-flex align-items-center gap-2">
                                    <span class="badge bg-secondary">Nomor <?= $idx + 1 ?></span>
                                    <button type="button" class="btn btn-sm btn-outline-primary py-0 px-2 fw-semibold rounded-pill btn-speak-single-q" data-q-id="<?= $q['id'] ?>" title="Dengarkan butir soal dan pilihan jawaban via audio" aria-label="Dengarkan Soal Nomor <?= $idx + 1 ?>">
                                        <i class="fa-solid fa-volume-high me-1"></i> <span class="d-none d-sm-inline">Dengarkan</span>
                                    </button>
                                </div>
                                <span class="small text-muted">Bobot: <?= $q['bobot_skor'] ?> Poin</span>
                            </div>

                            <p class="fs-5 fw-semibold text-dark mb-4 exam-question-text"><?= nl2br(esc($q['teks_soal'])) ?></p>

                            <!-- Lampiran Media Soal (Gambar, Audio, Video) -->
                            <?php if (!empty($q['tipe_media']) && $q['tipe_media'] !== 'none'): ?>
                                <div class="mb-4 p-2 bg-light rounded-3 border text-center">
                                    <?php if ($q['tipe_media'] === 'image' && !empty($q['media_file'])): ?>
                                        <img src="<?= base_url(esc($q['media_file'])) ?>" alt="Gambar Soal" class="img-fluid rounded shadow-sm" style="max-height: 380px;">
                                    <?php elseif ($q['tipe_media'] === 'audio' && !empty($q['media_file'])): ?>
                                        <audio controls class="w-100 my-2">
                                            <source src="<?= base_url(esc($q['media_file'])) ?>" type="audio/mpeg">
                                        </audio>
                                    <?php elseif ($q['tipe_media'] === 'video_upload' && !empty($q['media_file'])): ?>
                                        <video controls class="w-100 rounded" style="max-height: 350px;">
                                            <source src="<?= base_url(esc($q['media_file'])) ?>" type="video/mp4">
                                        </video>
                                    <?php elseif ($q['tipe_media'] === 'video_embed' && !empty($q['media_url'])): ?>
                                        <?php
                                            $ytEmbed = $q['media_url'];
                                            if (str_contains($ytEmbed, 'watch?v=')) {
                                                $ytEmbed = str_replace('watch?v=', 'embed/', $ytEmbed);
                                            } elseif (str_contains($ytEmbed, 'youtu.be/')) {
                                                $ytEmbed = str_replace('youtu.be/', 'youtube.com/embed/', $ytEmbed);
                                            }
                                        ?>
                                        <div class="ratio ratio-16x9 rounded overflow-hidden shadow-sm">
                                            <iframe src="<?= esc($ytEmbed) ?>" allowfullscreen></iframe>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            <?php endif; ?>

                            <div class="d-flex flex-column gap-2">
                                <?php if (!empty($q['options'])): ?>
                                    <?php foreach ($q['options'] as $opt): ?>
                                        <label class="p-3 border rounded-3 d-flex align-items-center gap-3 cursor-pointer hover-bg-light exam-option-label">
                                            <input type="radio" name="answers[<?= $q['id'] ?>]" value="<?= $opt['id'] ?>" class="form-check-input mt-0 fs-5 exam-option-input">
                                            <span class="text-dark exam-option-text"><?= esc($opt['teks_opsi']) ?></span>
                                        </label>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endforeach; ?>

                    <div class="card p-4 border-0 shadow-sm text-center">
                        <h5 class="fw-bold mb-2">Sudah Selesai Memeriksa Jawaban?</h5>
                        <p class="text-muted small mb-3">Pastikan seluruh pertanyaan telah dijawab dengan teliti sebelum mengirimkan jawaban.</p>
                        <button type="button" class="btn btn-primary btn-lg fw-bold px-5 mx-auto shadow-sm" onclick="openExamSubmitModal();">
                            <i class="fa-solid fa-paper-plane me-2"></i> Kumpulkan Jawaban Ujian
                        </button>
                    </div>

                <?php else: ?>
                    <div class="alert alert-warning">Belum ada pertanyaan pada tes ini.</div>
                <?php endif; ?>
            </div>

            <!-- Petunjuk & Navigasi Cepat -->
            <div class="col-lg-4">
                <div class="card p-4 border-0 shadow-sm sticky-top" style="top: 80px;">
                    <h6 class="fw-bold mb-3"><i class="fa-solid fa-info-circle text-primary me-2"></i> Ketentuan Ujian</h6>
                    <ul class="small text-muted ps-3 mb-3">
                        <li class="mb-2">Durasi pengerjaan: <strong><?= $test['durasi_menit'] ?> Menit</strong>.</li>
                        <li class="mb-2">Batas Kelulusan: <strong><?= $test['passing_grade'] ?> Poin</strong>.</li>
                        <li class="mb-2">Jika waktu habis, sistem otomatis mengumpulkan jawaban Anda.</li>
                    </ul>

                    <hr class="my-3">

                    <!-- Navigasi Butir Soal Cepat -->
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <h6 class="fw-bold mb-0 small text-dark">
                            <i class="fa-solid fa-list-ol text-primary me-1"></i> Lembar Butir Soal
                        </h6>
                        <span class="badge bg-light text-dark border small" id="sidebarAnsweredBadge">
                            0 / <?= count($test['questions'] ?? []) ?>
                        </span>
                    </div>

                    <?php if (!empty($test['questions'])): ?>
                        <div class="d-flex flex-wrap gap-2 mb-4" id="sidebarQuestionGrid" style="max-height: 220px; overflow-y: auto;">
                            <?php foreach ($test['questions'] as $qIdx => $qItem): ?>
                                <button type="button" class="btn btn-sm btn-outline-secondary q-nav-btn fw-semibold" id="q_nav_<?= $qItem['id'] ?>" onclick="scrollToQuestion(<?= $qItem['id'] ?>)" style="width: 38px; height: 38px; display: inline-flex; align-items: center; justify-content: center;" title="Nomor <?= $qIdx + 1 ?>">
                                    <?= $qIdx + 1 ?>
                                </button>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>

                    <button type="button" class="btn btn-primary w-100 fw-bold py-2 shadow-sm" onclick="openExamSubmitModal();">
                        <i class="fa-solid fa-paper-plane me-1"></i> Kumpulkan Ujian
                    </button>
                </div>
            </div>
        </div>
    </form>
</div>

<!-- Modal Konfirmasi Pengumpulan Ujian yang Informatif -->
<div class="modal fade" id="examSubmitConfirmModal" tabindex="-1" aria-labelledby="examSubmitConfirmModalLabel" aria-hidden="true" data-bs-backdrop="static">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
            <div class="modal-header bg-dark text-white border-bottom py-3">
                <div class="d-flex align-items-center gap-2">
                    <div class="p-2 bg-primary bg-opacity-25 rounded-circle text-primary">
                        <i class="fa-solid fa-clipboard-check fs-5"></i>
                    </div>
                    <div>
                        <h5 class="modal-title fw-bold mb-0" id="examSubmitConfirmModalLabel">Konfirmasi Pengumpulan Ujian</h5>
                        <small class="text-white text-opacity-75"><?= esc($test['judul_tes']) ?> &bull; <?= esc($class['judul']) ?></small>
                    </div>
                </div>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            
            <div class="modal-body p-4">
                <!-- Ringkasan Statistik Pengerjaan Soal -->
                <div class="row g-3 mb-4 text-center">
                    <div class="col-4">
                        <div class="p-3 bg-light rounded-3 border">
                            <div class="small text-muted fw-semibold mb-1">Total Soal</div>
                            <div class="fs-4 fw-bold text-dark" id="modalTotalQuestions"><?= count($test['questions'] ?? []) ?></div>
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="p-3 bg-success bg-opacity-10 rounded-3 border border-success border-opacity-25">
                            <div class="small text-success fw-bold mb-1"><i class="fa-solid fa-check-circle me-1"></i> Sudah Dijawab</div>
                            <div class="fs-4 fw-bold text-success" id="modalAnsweredCount">0</div>
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="p-3 bg-danger bg-opacity-10 rounded-3 border border-danger border-opacity-25" id="modalUnansweredBox">
                            <div class="small text-danger fw-bold mb-1"><i class="fa-solid fa-circle-xmark me-1"></i> Belum Dijawab</div>
                            <div class="fs-4 fw-bold text-danger" id="modalUnansweredCount"><?= count($test['questions'] ?? []) ?></div>
                        </div>
                    </div>
                </div>

                <!-- Alert Kondisional Status Soal (Hanya muncul salah satu secara eksklusif) -->
                <div id="modalAlertWarning" class="alert alert-warning py-3 px-3 rounded-3 mb-4 align-items-center gap-3 border border-warning d-none">
                    <i class="fa-solid fa-triangle-exclamation fs-3 text-warning flex-shrink-0"></i>
                    <div>
                        <strong class="text-dark">Perhatian! Masih ada soal yang belum Anda jawab.</strong>
                        <div class="small text-secondary mt-1">
                            Sebanyak <span id="alertUnansweredText" class="fw-bold text-danger">0</span> butir pertanyaan masih kosong. Butir soal yang tidak dijawab akan bernilai <strong>0 poin</strong>. Anda disarankan memeriksa kembali sebelum mengumpulkan.
                        </div>
                    </div>
                </div>

                <div id="modalAlertSuccess" class="alert alert-success py-3 px-3 rounded-3 mb-4 align-items-center gap-3 border border-success d-none">
                    <i class="fa-solid fa-circle-check fs-3 text-success flex-shrink-0"></i>
                    <div>
                        <strong class="text-success">Bagus! Semua pertanyaan telah Anda jawab.</strong>
                        <div class="small text-secondary mt-1">
                            Seluruh <?= count($test['questions'] ?? []) ?> soal telah memiliki pilihan jawaban. Pastikan Anda telah yakin dengan jawaban Anda sebelum mengonfirmasi pengumpulan akhir.
                        </div>
                    </div>
                </div>

                <!-- Peta Butir Soal yang Belum Dijawab Saja -->
                <div class="mb-3 d-none" id="modalUnansweredSection">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="small fw-bold text-danger">
                            <i class="fa-solid fa-triangle-exclamation me-1"></i> Butir Soal yang Belum Dijawab:
                        </span>
                        <span class="badge bg-danger-subtle text-danger border border-danger-subtle fw-semibold" id="modalUnansweredBadge">
                            0 Soal Belum Diisi
                        </span>
                    </div>
                    <div class="p-3 bg-light rounded-3 border d-flex flex-wrap gap-2 justify-content-start" id="modalQuestionGrid" style="max-height: 160px; overflow-y: auto;">
                        <!-- Generated dinamis via JS: Hanya butir soal belum dijawab -->
                    </div>
                    <small class="text-muted fst-italic mt-1 d-block" style="font-size: 0.75rem;">
                        <i class="fa-solid fa-circle-info me-1"></i> Klik nomor soal di atas untuk langsung beralih dan melengkapi jawaban tersebut.
                    </small>
                </div>

                <!-- Sisa Waktu & Catatan Penguncian -->
                <div class="p-3 bg-white rounded-3 border d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-2">
                    <div class="d-flex align-items-center gap-2">
                        <i class="fa-solid fa-stopwatch text-danger fs-4"></i>
                        <div>
                            <div class="small text-muted">Sisa Waktu Pengerjaan:</div>
                            <div class="fw-bold text-dark fs-6" id="modalRemainingTime">--:--</div>
                        </div>
                    </div>
                    <div class="small text-secondary text-sm-end">
                        <i class="fa-solid fa-lock me-1 text-danger"></i> Setelah dikumpulkan, lembar jawaban akan dievaluasi dan dikunci permanen.
                    </div>
                </div>
            </div>

            <div class="modal-footer bg-light border-top py-3 px-4 d-flex justify-content-between">
                <button type="button" class="btn btn-outline-secondary px-4 fw-semibold" data-bs-dismiss="modal">
                    <i class="fa-solid fa-arrow-left me-1"></i> Periksa Kembali Jawaban
                </button>
                <button type="button" class="btn btn-primary px-4 fw-bold shadow-sm" id="btnConfirmFinalSubmit" onclick="submitExamNow();">
                    <i class="fa-solid fa-paper-plane me-1"></i> Ya, Kumpulkan Jawaban Ujian
                </button>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
    // 1. Countdown Timer logic (Berdasarkan sisa detik dari server)
    let remainingSeconds = <?= (int)($remainingSeconds ?? ($test['durasi_menit'] * 60)) ?>;
    const isPreviewMode = <?= !empty($isPreview) ? 'true' : 'false' ?>;
    let timerSubmitted = false;

    function updateTimer() {
        if (remainingSeconds <= 0) {
            document.getElementById('timeRemaining').innerText = "00:00";
            if (!isPreviewMode && !timerSubmitted) {
                timerSubmitted = true;
                alert("Waktu ujian telah habis! Sistem akan mengirimkan jawaban Anda secara otomatis.");
                document.getElementById('examForm').submit();
            }
            return;
        }

        const minutes = Math.floor(remainingSeconds / 60);
        const seconds = remainingSeconds % 60;
        document.getElementById('timeRemaining').innerText = 
            (minutes < 10 ? "0" + minutes : minutes) + ":" + (seconds < 10 ? "0" + seconds : seconds);
        remainingSeconds--;
    }

    updateTimer();
    const timerInterval = setInterval(updateTimer, 1000);

    // 2. Proteksi Pengamanan Ujian (Senyap tanpa notifikasi/popup)
    // Blokir Klik Kanan secara senyap
    document.addEventListener('contextmenu', function(e) {
        e.preventDefault();
        return false;
    });

    // Blokir Salin (Copy), Potong (Cut), Tempel (Paste) secara senyap
    ['copy', 'cut', 'paste', 'dragstart'].forEach(function(evt) {
        document.addEventListener(evt, function(e) {
            e.preventDefault();
            return false;
        });
    });

    // Blokir Tombol Pintasan Keyboard (Ctrl+C, Ctrl+V, Ctrl+U, dll.) secara senyap
    document.addEventListener('keydown', function(e) {
        const key = e.key.toLowerCase();
        const isCtrlOrMeta = e.ctrlKey || e.metaKey;

        // Cegah Ctrl+C, Ctrl+V, Ctrl+X, Ctrl+A, Ctrl+U, Ctrl+P, Ctrl+S
        if (isCtrlOrMeta && ['c', 'v', 'x', 'a', 'u', 'p', 's'].includes(key)) {
            e.preventDefault();
            return false;
        }

        // Cegah F12 & DevTools (Ctrl+Shift+I / J / C) secara senyap
        if (e.key === 'F12' || (isCtrlOrMeta && e.shiftKey && ['i', 'j', 'c'].includes(key))) {
            e.preventDefault();
            return false;
        }
    });

    // 3. Manajemen Status Pengerjaan Soal & Modal Konfirmasi Pengumpulan
    const questionList = <?= json_encode(array_map(function($idx, $q) {
        return ['idx' => $idx + 1, 'id' => (int)$q['id']];
    }, array_keys($test['questions'] ?? []), $test['questions'] ?? [])) ?>;

    function getExamAnswerStats() {
        let answeredCount = 0;
        let unansweredCount = 0;
        const details = [];

        questionList.forEach(function(item) {
            const isChecked = document.querySelector('input[name="answers[' + item.id + ']"]:checked') !== null;
            if (isChecked) {
                answeredCount++;
                details.push({ ...item, isAnswered: true });
            } else {
                unansweredCount++;
                details.push({ ...item, isAnswered: false });
            }
        });

        return {
            total: questionList.length,
            answered: answeredCount,
            unanswered: unansweredCount,
            details: details
        };
    }

    function updateQuestionGridStatus() {
        const stats = getExamAnswerStats();

        // Update badge sidebar
        const badge = document.getElementById('sidebarAnsweredBadge');
        if (badge) {
            badge.innerText = stats.answered + ' / ' + stats.total;
        }

        // Update tombol navigasi sidebar
        stats.details.forEach(function(item) {
            const btn = document.getElementById('q_nav_' + item.id);
            if (btn) {
                if (item.isAnswered) {
                    btn.className = 'btn btn-sm btn-success text-white fw-bold q-nav-btn';
                    btn.innerHTML = '<i class="fa-solid fa-check" style="font-size: 0.65rem;"></i> ' + item.idx;
                } else {
                    btn.className = 'btn btn-sm btn-outline-secondary fw-semibold q-nav-btn';
                    btn.innerText = item.idx;
                }
            }
        });
    }

    // Pasang listener perubahan jawaban pada seluruh opsi radio
    document.querySelectorAll('input[type="radio"][name^="answers["]').forEach(function(radio) {
        radio.addEventListener('change', updateQuestionGridStatus);
    });

    function scrollToQuestion(qId) {
        const modalEl = document.getElementById('examSubmitConfirmModal');
        if (modalEl) {
            const modalInstance = bootstrap.Modal.getInstance(modalEl);
            if (modalInstance) {
                modalInstance.hide();
            }
        }

        const target = document.getElementById('question_block_' + qId);
        if (target) {
            target.scrollIntoView({ behavior: 'smooth', block: 'center' });
            target.classList.add('border-primary', 'shadow');
            setTimeout(function() {
                target.classList.remove('border-primary', 'shadow');
            }, 2000);
        }
    }

    function openExamSubmitModal() {
        const stats = getExamAnswerStats();

        // 1. Update counter angka
        document.getElementById('modalTotalQuestions').innerText = stats.total;
        document.getElementById('modalAnsweredCount').innerText = stats.answered;
        document.getElementById('modalUnansweredCount').innerText = stats.unanswered;

        // 2. Alert status pengerjaan & Peta butir soal (Hanya muncul salah satu secara eksklusif)
        const alertWarning = document.getElementById('modalAlertWarning');
        const alertSuccess = document.getElementById('modalAlertSuccess');
        const unansweredBox = document.getElementById('modalUnansweredBox');
        const unansweredSection = document.getElementById('modalUnansweredSection');
        const unansweredBadge = document.getElementById('modalUnansweredBadge');
        const grid = document.getElementById('modalQuestionGrid');

        if (stats.unanswered > 0) {
            // Tampilkan HANYA alert peringatan bahwa masih ada soal kosong
            alertWarning.classList.remove('d-none');
            alertWarning.classList.add('d-flex');
            alertSuccess.classList.remove('d-flex');
            alertSuccess.classList.add('d-none');

            document.getElementById('alertUnansweredText').innerText = stats.unanswered;
            unansweredBox.className = 'p-3 bg-danger bg-opacity-10 rounded-3 border border-danger border-opacity-25';

            // Tampilkan peta butir soal yang belum dijawab
            if (unansweredSection) {
                unansweredSection.classList.remove('d-none');
            }
            if (unansweredBadge) {
                unansweredBadge.innerText = stats.unanswered + ' Butir Belum Diisi';
            }

            // 3. Render HANYA butir soal yang BELUM dijawab
            if (grid) {
                grid.innerHTML = '';
                stats.details.forEach(function(item) {
                    if (!item.isAnswered) {
                        const el = document.createElement('button');
                        el.type = 'button';
                        el.className = 'btn btn-sm btn-outline-danger fw-bold py-1 px-3 d-flex align-items-center gap-1';
                        el.title = 'Klik untuk langsung menuju soal nomor ' + item.idx;
                        el.innerHTML = '<i class="fa-solid fa-pen-to-square me-1"></i> Nomor ' + item.idx;
                        el.onclick = function() {
                            scrollToQuestion(item.id);
                        };
                        grid.appendChild(el);
                    }
                });
            }
        } else {
            // Tampilkan HANYA alert sukses bahwa semua pertanyaan telah dijawab
            alertWarning.classList.remove('d-flex');
            alertWarning.classList.add('d-none');
            alertSuccess.classList.remove('d-none');
            alertSuccess.classList.add('d-flex');

            unansweredBox.className = 'p-3 bg-light rounded-3 border';

            // Sembunyikan seluruh bagian peta butir soal karena semua soal telah terisi
            if (unansweredSection) {
                unansweredSection.classList.add('d-none');
            }
            if (grid) {
                grid.innerHTML = '';
            }
        }

        // 4. Update waktu tersisa
        const timeRemainingEl = document.getElementById('timeRemaining');
        if (timeRemainingEl) {
            document.getElementById('modalRemainingTime').innerText = timeRemainingEl.innerText;
        }

        // 5. Tampilkan Modal Bootstrap
        const modalEl = document.getElementById('examSubmitConfirmModal');
        let modalInstance = bootstrap.Modal.getInstance(modalEl);
        if (!modalInstance) {
            modalInstance = new bootstrap.Modal(modalEl);
        }
        modalInstance.show();
    }

    function submitExamNow() {
        const btn = document.getElementById('btnConfirmFinalSubmit');
        if (btn) {
            btn.disabled = true;
            btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span> Mengirimkan Jawaban...';
        }
        document.getElementById('examForm').submit();
    }

    // Jalankan kalkulasi awal saat halaman selesai dimuat
    document.addEventListener('DOMContentLoaded', function() {
        updateQuestionGridStatus();
        applyExamFontScale(currentExamScale);
    });

    // ==============================================================
    // KONTROL UKURAN HURUF SOAL UJIAN (RAMAH DISABILITAS & LOW VISION)
    // ==============================================================
    const EXAM_FONT_STORAGE_KEY = 'kp_exam_font_scale_level';
    const fontScaleConfigs = {
        1: { label: '85%', cls: 'exam-scale-1' },
        2: { label: '100%', cls: 'exam-scale-2' }, // Default
        3: { label: '125%', cls: 'exam-scale-3' },
        4: { label: '150%', cls: 'exam-scale-4' },
        5: { label: '180%', cls: 'exam-scale-5' }
    };
    let currentExamScale = parseInt(localStorage.getItem(EXAM_FONT_STORAGE_KEY)) || 2;

    function applyExamFontScale(level) {
        if (level < 1) level = 1;
        if (level > 5) level = 5;
        currentExamScale = level;
        localStorage.setItem(EXAM_FONT_STORAGE_KEY, level);

        const area = document.getElementById('examQuestionsArea');
        if (area) {
            // Hapus class skala lama
            Object.values(fontScaleConfigs).forEach(function(item) {
                area.classList.remove(item.cls);
            });
            // Tambahkan class skala baru
            const target = fontScaleConfigs[level] || fontScaleConfigs[2];
            area.classList.add(target.cls);
        }

        const label = document.getElementById('examFontScaleLabel');
        if (label) {
            label.innerText = fontScaleConfigs[level] ? fontScaleConfigs[level].label : '100%';
        }
    }

    const btnDec = document.getElementById('btnExamFontDec');
    const btnReset = document.getElementById('btnExamFontReset');
    const btnInc = document.getElementById('btnExamFontInc');

    if (btnDec) {
        btnDec.addEventListener('click', function() {
            applyExamFontScale(currentExamScale - 1);
        });
    }
    if (btnReset) {
        btnReset.addEventListener('click', function() {
            applyExamFontScale(2);
        });
    }
    if (btnInc) {
        btnInc.addEventListener('click', function() {
            applyExamFontScale(currentExamScale + 1);
        });
    }

    // Terapkan skala tersimpan segera
    applyExamFontScale(currentExamScale);

    // ==============================================================
    // TEXT-TO-SPEECH BUTIR SOAL & OPSI JAWABAN (AUDIO BAHASA INDONESIA)
    // ==============================================================
    let speakingQId = null;

    document.querySelectorAll('.btn-speak-single-q').forEach(function(btn) {
        btn.addEventListener('click', function(e) {
            e.preventDefault();
            e.stopPropagation();

            const qId = this.getAttribute('data-q-id');
            const block = document.getElementById('question_block_' + qId);
            if (!block) return;

            // Jika sedang membacakan soal yang sama, hentikan
            if (speakingQId === qId && window.speechSynthesis && window.speechSynthesis.speaking) {
                if (typeof stopAllSpeech === 'function') stopAllSpeech();
                resetSpeakButtons();
                speakingQId = null;
                return;
            }

            resetSpeakButtons();
            speakingQId = qId;

            this.classList.remove('btn-outline-primary');
            this.classList.add('btn-danger');
            this.innerHTML = '<i class="fa-solid fa-stop me-1"></i> <span class="d-none d-sm-inline">Berhenti</span>';

            // Ambil nomor soal, teks pertanyaan, dan daftar opsi jawaban
            const badge = block.querySelector('.badge');
            const questionText = block.querySelector('.exam-question-text');
            const options = block.querySelectorAll('.exam-option-text');

            const numText = badge ? badge.innerText.trim() : 'Soal';
            const qText = questionText ? questionText.innerText.trim() : '';

            let speechContent = 'Pertanyaan ' + numText + '... ' + qText + '... ';

            if (options.length > 0) {
                speechContent += 'Pilihan jawaban:... ';
                const letters = ['A', 'B', 'C', 'D', 'E'];
                options.forEach(function(opt, optIdx) {
                    const ltr = letters[optIdx] || (optIdx + 1);
                    speechContent += 'Pilihan ' + ltr + '... ' + opt.innerText.trim() + '... ';
                });
            }

            if (typeof speakText === 'function') {
                speakText(speechContent, function() {
                    resetSpeakButtons();
                    speakingQId = null;
                });
            }
        });
    });

    function resetSpeakButtons() {
        document.querySelectorAll('.btn-speak-single-q').forEach(function(b) {
            b.classList.remove('btn-danger');
            b.classList.add('btn-outline-primary');
            b.innerHTML = '<i class="fa-solid fa-volume-high me-1"></i> <span class="d-none d-sm-inline">Dengarkan</span>';
        });
        speakingQId = null;
    }

    window.addEventListener('kp:tts-stopped', function() {
        resetSpeakButtons();
    });
</script>
<?= $this->endSection() ?>
