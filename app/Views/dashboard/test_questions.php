<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="bg-white border-bottom py-4">
    <div class="container">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
            <div>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb small mb-1">
                        <li class="breadcrumb-item"><a href="<?= base_url('dashboard') ?>" class="text-decoration-none">Dashboard</a></li>
                        <li class="breadcrumb-item"><a href="<?= base_url('dashboard/tests') ?>" class="text-decoration-none">Manajemen Evaluasi</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Bank Soal</li>
                    </ol>
                </nav>
                <div class="d-flex align-items-center gap-2 mb-1">
                    <span class="badge bg-danger text-uppercase"><?= str_replace('_', ' ', $test['tipe_tes']) ?></span>
                    <h3 class="fw-bold text-dark mb-0"><?= esc($test['judul_tes']) ?></h3>
                </div>
                <small class="text-muted">
                    Kelas: <strong><?= esc($class['judul']) ?></strong> &bull; Batas Kelulusan: <strong><?= $test['passing_grade'] ?></strong> &bull; Durasi: <strong><?= $test['durasi_menit'] ?> Menit</strong>
                </small>
            </div>
            <div class="d-flex flex-wrap gap-2">
                <button type="button" class="btn btn-primary btn-sm fw-bold shadow-sm" data-bs-toggle="modal" data-bs-target="#modalImportBankSoal">
                    <i class="fa-solid fa-boxes-stacked me-1"></i> Ambil dari Bank Soal
                </button>
                <a href="<?= base_url('exam/start/' . $test['id'] . '?preview=1') ?>" target="_blank" class="btn btn-outline-primary btn-sm">
                    <i class="fa-solid fa-play me-1"></i> Uji Coba Tampilan
                </a>
                <a href="<?= base_url('dashboard/tests') ?>" class="btn btn-outline-secondary btn-sm">
                    <i class="fa-solid fa-arrow-left me-1"></i> Kembali ke Daftar Tes
                </a>
            </div>
        </div>
    </div>
</div>

<div class="container py-4">
    <div class="row g-4">
        <!-- Kolom Kiri: Form Tambah Butir Soal Baru -->
        <div class="col-lg-5">
            <div class="card p-4 border-0 shadow-sm rounded-4 sticky-top" style="top: 85px;">
                <h5 class="fw-bold text-primary mb-3 pb-2 border-bottom d-flex align-items-center gap-2">
                    <i class="fa-solid fa-plus-circle text-danger"></i> Tambah Butir Soal Baru (Manual)
                </h5>

                <form action="<?= base_url('dashboard/test-questions/' . $test['id']) ?>" method="post" enctype="multipart/form-data">
                    <?= csrf_field() ?>

                    <div class="mb-3">
                        <label class="form-label small fw-bold">Pertanyaan / Teks Soal <span class="text-danger">*</span></label>
                        <textarea name="teks_soal" class="form-control" rows="3" placeholder="Tuliskan pertanyaan evaluasi di sini..." required></textarea>
                    </div>

                    <!-- Lampiran Media Pembelajaran Soal (Gambar, Audio, Video) -->
                    <div class="mb-3 p-3 bg-light rounded-3 border">
                        <label class="form-label small fw-bold text-dark mb-1">
                            <i class="fa-solid fa-photo-film text-danger me-1"></i> Lampirkan Media Soal (Opsional)
                        </label>
                        <select name="tipe_media" id="tipeMediaSelect" class="form-select form-select-sm mb-2" onchange="toggleMediaInput()">
                            <option value="none">-- Tanpa Media (Hanya Teks) --</option>
                            <option value="image">Gambar / Foto / Infografis (Upload JPG/PNG)</option>
                            <option value="audio">Audio / Rekaman Suara / Podcast (Upload MP3)</option>
                            <option value="video_embed">Video Embed YouTube / Tautan Streaming</option>
                            <option value="video_upload">Video Lokal (Upload Berkas MP4)</option>
                        </select>

                        <!-- Input File Upload -->
                        <div id="mediaFileBlock" class="d-none">
                            <label class="form-label small fw-semibold text-muted mb-1" id="fileLabel">Pilih Berkas Media:</label>
                            <input type="file" name="media_file" id="mediaFileInput" class="form-control form-control-sm">
                            <small class="text-muted d-block mt-1" id="fileHelpText">Maksimal ukuran berkas 15MB.</small>
                        </div>

                        <!-- Input URL Embed -->
                        <div id="mediaUrlBlock" class="d-none">
                            <label class="form-label small fw-semibold text-muted mb-1">Tautan / URL Video YouTube:</label>
                            <input type="url" name="media_url" class="form-control form-control-sm" placeholder="Contoh: https://www.youtube.com/watch?v=...">
                            <small class="text-muted d-block mt-1">Salin link YouTube yang berkaitan dengan studi kasus soal.</small>
                        </div>
                    </div>

                    <div class="row g-2 mb-3">
                        <div class="col-sm-6">
                            <label class="form-label small fw-bold">Bobot Skor</label>
                            <input type="number" name="bobot_skor" class="form-control" value="20" min="1" max="100" required>
                            <small class="text-muted">Poin jika benar.</small>
                        </div>
                        <div class="col-sm-6">
                            <label class="form-label small fw-bold">Level Soal <span class="text-danger">*</span></label>
                            <select name="level" class="form-select" required>
                                <option value="pemula" selected>🟢 Pemula (Dasar)</option>
                                <option value="menengah">🟡 Menengah (Sedang)</option>
                                <option value="mahir">🔴 Mahir (Kasus/Analisis)</option>
                            </select>
                            <small class="text-muted">Tingkat kesulitan.</small>
                        </div>
                    </div>

                    <label class="form-label small fw-bold mb-2">Pilihan Ganda &amp; Kunci Jawaban Benar <span class="text-danger">*</span></label>
                    <div class="small text-muted mb-2">Pilih radio button di samping opsi yang merupakan <strong>kunci jawaban yang benar</strong>:</div>

                    <div class="d-flex flex-column gap-2 mb-3">
                        <!-- Opsi A -->
                        <div class="input-group">
                            <span class="input-group-text bg-light">
                                <input class="form-check-input mt-0 me-1" type="radio" name="correct_option" value="A" checked required>
                                <strong>A</strong>
                            </span>
                            <input type="text" name="options[A]" class="form-control" placeholder="Pilihan jawaban A" required>
                        </div>

                        <!-- Opsi B -->
                        <div class="input-group">
                            <span class="input-group-text bg-light">
                                <input class="form-check-input mt-0 me-1" type="radio" name="correct_option" value="B" required>
                                <strong>B</strong>
                            </span>
                            <input type="text" name="options[B]" class="form-control" placeholder="Pilihan jawaban B" required>
                        </div>

                        <!-- Opsi C -->
                        <div class="input-group">
                            <span class="input-group-text bg-light">
                                <input class="form-check-input mt-0 me-1" type="radio" name="correct_option" value="C" required>
                                <strong>C</strong>
                            </span>
                            <input type="text" name="options[C]" class="form-control" placeholder="Pilihan jawaban C" required>
                        </div>

                        <!-- Opsi D -->
                        <div class="input-group">
                            <span class="input-group-text bg-light">
                                <input class="form-check-input mt-0 me-1" type="radio" name="correct_option" value="D" required>
                                <strong>D</strong>
                            </span>
                            <input type="text" name="options[D]" class="form-control" placeholder="Pilihan jawaban D" required>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-bold">Pembahasan / Penjelasan Soal (Opsional)</label>
                        <textarea name="penjelasan" class="form-control" rows="2" placeholder="Penjelasan dasar hukum atau teori yang ditampilkan setelah ujian selesai..."></textarea>
                    </div>

                    <button type="submit" class="btn btn-primary w-100 fw-bold py-2 shadow-sm">
                        <i class="fa-solid fa-save me-1"></i> Simpan Butir Soal
                    </button>
                </form>
            </div>
        </div>

        <!-- Kolom Kanan: Daftar Butir Soal yang Sudah Terdaftar -->
        <div class="col-lg-7">
            <div class="card p-4 border-0 shadow-sm rounded-4">
                <div class="d-flex justify-content-between align-items-center mb-3 pb-2 border-bottom">
                    <div>
                        <h5 class="fw-bold mb-0 text-dark">
                            <i class="fa-solid fa-layer-group text-primary me-2"></i> Butir Soal Pada Sesi Ini
                        </h5>
                        <small class="text-muted"><?= count($questions) ?> butir soal terdaftar</small>
                    </div>
                    <span class="badge bg-secondary-subtle text-secondary border px-3 py-2 fw-bold"><?= count($questions) ?> Butir Soal</span>
                </div>

                <?php if (!empty($questions)): ?>
                    <div class="d-flex flex-column gap-3">
                        <?php foreach ($questions as $idx => $q): ?>
                            <div class="p-3 border rounded-3 bg-white shadow-sm">
                                <div class="d-flex justify-content-between align-items-start mb-2">
                                    <div class="d-flex align-items-center gap-2">
                                        <span class="badge bg-secondary">Nomor <?= $idx + 1 ?></span>
                                        <?php
                                            $lvl = $q['level'] ?? 'pemula';
                                            if ($lvl === 'mahir') {
                                                echo '<span class="badge bg-danger-subtle text-danger border border-danger-subtle small"><i class="fa-solid fa-circle-dot me-1"></i> Mahir</span>';
                                            } elseif ($lvl === 'menengah') {
                                                echo '<span class="badge bg-warning-subtle text-warning-emphasis border border-warning-subtle small"><i class="fa-solid fa-circle-dot me-1"></i> Menengah</span>';
                                            } else {
                                                echo '<span class="badge bg-success-subtle text-success border border-success-subtle small"><i class="fa-solid fa-circle-dot me-1"></i> Pemula</span>';
                                            }
                                        ?>
                                    </div>
                                    <div class="d-flex align-items-center gap-2">
                                        <?php if (!empty($q['tipe_media']) && $q['tipe_media'] !== 'none'): ?>
                                            <span class="badge bg-danger bg-opacity-10 text-danger border border-danger text-uppercase small">
                                                <i class="fa-solid fa-paperclip me-1"></i> <?= str_replace('_', ' ', $q['tipe_media']) ?>
                                            </span>
                                        <?php endif; ?>
                                        <span class="small badge bg-light text-dark border">Bobot: <?= $q['bobot_skor'] ?> Poin</span>
                                        <a href="<?= base_url('dashboard/delete-question/' . $q['id']) ?>" class="btn btn-sm btn-outline-danger p-1 px-2" title="Hapus Soal" onclick="return confirm('Apakah Anda yakin ingin menghapus butir soal ini?')">
                                            <i class="fa-solid fa-trash small"></i>
                                        </a>
                                    </div>
                                </div>

                                <p class="fw-bold text-dark mb-2"><?= nl2br(esc($q['teks_soal'])) ?></p>

                                <!-- Tampilan Media Lampiran Soal jika ada -->
                                <?php if (!empty($q['tipe_media']) && $q['tipe_media'] !== 'none'): ?>
                                    <div class="my-3 p-2 bg-light rounded border text-center">
                                        <?php if ($q['tipe_media'] === 'image' && !empty($q['media_file'])): ?>
                                            <img src="<?= base_url(esc($q['media_file'])) ?>" alt="Gambar Soal" class="img-fluid rounded shadow-sm" style="max-height: 250px;">
                                        <?php elseif ($q['tipe_media'] === 'audio' && !empty($q['media_file'])): ?>
                                            <audio controls class="w-100 mt-2">
                                                <source src="<?= base_url(esc($q['media_file'])) ?>" type="audio/mpeg">
                                            </audio>
                                        <?php elseif ($q['tipe_media'] === 'video_upload' && !empty($q['media_file'])): ?>
                                            <video controls class="w-100 rounded" style="max-height: 280px;">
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

                                <!-- Opsi Jawaban -->
                                <div class="d-flex flex-column gap-2 mb-2">
                                    <?php if (!empty($q['options'])): ?>
                                        <?php 
                                            $labels = ['A', 'B', 'C', 'D', 'E'];
                                            foreach ($q['options'] as $oIdx => $opt): 
                                                $letter = $labels[$oIdx] ?? chr(65 + $oIdx);
                                        ?>
                                            <div class="p-2 px-3 rounded-2 border d-flex justify-content-between align-items-center <?= $opt['is_correct'] ? 'bg-success bg-opacity-10 border-success text-success fw-bold' : 'bg-light text-dark' ?>">
                                                <span>
                                                    <span class="me-2 fw-bold"><?= $letter ?>.</span>
                                                    <?= esc($opt['teks_opsi']) ?>
                                                </span>
                                                <?php if ($opt['is_correct']): ?>
                                                    <span class="badge bg-success small"><i class="fa-solid fa-check me-1"></i> KUNCI BENAR</span>
                                                <?php endif; ?>
                                            </div>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </div>

                                <?php if (!empty($q['penjelasan'])): ?>
                                    <div class="alert alert-light border small text-muted py-2 px-3 mb-0 mt-2">
                                        <i class="fa-solid fa-lightbulb text-warning me-1"></i> <strong>Pembahasan:</strong> <?= esc($q['penjelasan']) ?>
                                    </div>
                                <?php endif; ?>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <div class="text-center py-5 text-muted">
                        <i class="fa-solid fa-clipboard-question fs-1 text-secondary mb-3 d-block"></i>
                        <h6>Belum ada butir soal pada sesi evaluasi ini</h6>
                        <p class="small text-muted mb-3">Anda dapat menambahkan butir baru lewat form di samping kiri, atau mengambil dari Bank Soal yang telah dibuat sebelumnya.</p>
                        <button type="button" class="btn btn-primary btn-sm fw-bold shadow-sm" data-bs-toggle="modal" data-bs-target="#modalImportBankSoal">
                            <i class="fa-solid fa-boxes-stacked me-1"></i> Buka Bank Soal &amp; Impor Pertanyaan
                        </button>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<!-- Modal Ambil Soal dari Bank Soal Sebelumnya -->
<div class="modal fade" id="modalImportBankSoal" tabindex="-1" aria-labelledby="modalImportBankSoalLabel" aria-hidden="true" data-bs-backdrop="static">
    <div class="modal-dialog modal-dialog-centered modal-xl modal-dialog-scrollable">
        <form action="<?= base_url('dashboard/import-questions/' . $test['id']) ?>" method="post" id="formImportBankSoal" class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
            <?= csrf_field() ?>
            <div class="modal-header bg-dark text-white py-3">
                <div class="d-flex align-items-center gap-2">
                    <div class="p-2 bg-primary bg-opacity-25 rounded-circle text-primary">
                        <i class="fa-solid fa-boxes-stacked fs-5"></i>
                    </div>
                    <div>
                        <h5 class="modal-title fw-bold mb-0" id="modalImportBankSoalLabel">Pilih Soal dari Bank Soal</h5>
                        <small class="text-white text-opacity-75">Pilih butir pertanyaan dari tes atau kelas lain untuk ditambahkan ke sesi ini.</small>
                    </div>
                </div>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>

            <div class="modal-body p-4">
                <!-- Filter & Pencarian Soal -->
                <div class="row g-2 mb-3 p-3 bg-light rounded-3 border">
                    <div class="col-md-5">
                        <label class="form-label small fw-bold text-dark mb-1">
                            <i class="fa-solid fa-search me-1 text-primary"></i> Cari Kata Kunci Pertanyaan:
                        </label>
                        <input type="text" id="bankSearchInput" class="form-control form-control-sm" placeholder="Ketik kata kunci atau teks soal..." oninput="filterBankQuestions()">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label small fw-bold text-dark mb-1">
                            <i class="fa-solid fa-signal me-1 text-primary"></i> Tingkat Kesulitan / Level:
                        </label>
                        <select id="bankLevelFilter" class="form-select form-select-sm" onchange="filterBankQuestions()">
                            <option value="all">-- Semua Level Soal --</option>
                            <option value="pemula">🟢 Pemula (Dasar)</option>
                            <option value="menengah">🟡 Menengah (Sedang)</option>
                            <option value="mahir">🔴 Mahir (Kasus/Analisis)</option>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small fw-bold text-dark mb-1">
                            <i class="fa-solid fa-graduation-cap me-1 text-primary"></i> Sesi Asal / Kelas:
                        </label>
                        <select id="bankTestFilter" class="form-select form-select-sm" onchange="filterBankQuestions()">
                            <option value="all">-- Semua Sesi / Kelas Asal --</option>
                            <?php
                                $uniqueTests = [];
                                if (!empty($bankQuestions)) {
                                    foreach ($bankQuestions as $bq) {
                                        $tId = $bq['test_id'];
                                        if (!isset($uniqueTests[$tId])) {
                                            $uniqueTests[$tId] = '[' . esc($bq['class_title']) . '] ' . esc($bq['judul_tes']);
                                        }
                                    }
                                }
                                foreach ($uniqueTests as $uId => $uLabel):
                            ?>
                                <option value="<?= $uId ?>"><?= $uLabel ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>

                <!-- Toolbar Pemilihan Soal dengan Tombol Tambahkan di Atas -->
                <div class="d-flex flex-wrap justify-content-between align-items-center mb-3 pb-2 border-bottom px-1 gap-2 sticky-top bg-white pt-1" style="top: -16px; z-index: 5;">
                    <div class="d-flex align-items-center gap-3">
                        <div class="form-check mb-0">
                            <input class="form-check-input" type="checkbox" id="selectAllBankQuestions" onchange="toggleSelectAllBank(this.checked)" style="cursor: pointer; transform: scale(1.15);">
                            <label class="form-check-label small fw-bold text-dark ms-1" for="selectAllBankQuestions" style="cursor: pointer;">
                                Pilih Semua Soal yang Tampil
                            </label>
                        </div>
                        <span class="badge bg-primary rounded-pill px-3 py-1" id="selectedBadgeText">0 soal dipilih</span>
                    </div>
                    <div>
                        <button type="submit" class="btn btn-success fw-bold px-3 py-2 shadow-sm btn-submit-bank" disabled>
                            <i class="fa-solid fa-circle-plus me-1"></i> Tambahkan (<span class="btn-submit-count">0</span>) Soal Terpilih
                        </button>
                    </div>
                </div>

                <!-- Daftar Kartu Butir Bank Soal -->
                <div id="bankQuestionListContainer">
                    <?php if (!empty($bankQuestions)): ?>
                        <?php foreach ($bankQuestions as $bIdx => $bq): ?>
                            <?php
                                $bLvl = $bq['level'] ?? 'pemula';
                                if ($bLvl === 'mahir') {
                                    $bBadge = '<span class="badge bg-danger-subtle text-danger border border-danger-subtle small"><i class="fa-solid fa-circle-dot me-1"></i> Mahir</span>';
                                } elseif ($bLvl === 'menengah') {
                                    $bBadge = '<span class="badge bg-warning-subtle text-warning-emphasis border border-warning-subtle small"><i class="fa-solid fa-circle-dot me-1"></i> Menengah</span>';
                                } else {
                                    $bBadge = '<span class="badge bg-success-subtle text-success border border-success-subtle small"><i class="fa-solid fa-circle-dot me-1"></i> Pemula</span>';
                                }
                            ?>
                            <div class="bank-item-card border rounded-3 p-3 mb-3 bg-white transition-all shadow-sm"
                                 data-level="<?= esc($bLvl) ?>"
                                 data-test-id="<?= esc($bq['test_id']) ?>"
                                 data-text="<?= esc(strtolower($bq['teks_soal'])) ?>"
                                 id="bank_card_<?= $bq['id'] ?>"
                                 onclick="toggleCardCheck(event, <?= $bq['id'] ?>)"
                                 style="cursor: pointer;">
                                <div class="d-flex align-items-start gap-3">
                                    <div class="pt-1">
                                        <input class="form-check-input bank-checkbox" type="checkbox" name="selected_questions[]" value="<?= $bq['id'] ?>" id="chk_bank_<?= $bq['id'] ?>" onchange="updateBankSelectionCount()" onclick="event.stopPropagation()" style="transform: scale(1.3); cursor: pointer;">
                                    </div>
                                    <div class="flex-grow-1">
                                        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-2">
                                            <div class="d-flex align-items-center gap-2 flex-wrap">
                                                <?= $bBadge ?>
                                                <span class="badge bg-secondary-subtle text-secondary border border-secondary-subtle small">
                                                    <i class="fa-solid fa-graduation-cap me-1"></i> <?= esc($bq['class_title']) ?> &bull; <?= esc($bq['judul_tes']) ?>
                                                </span>
                                                <?php if (!empty($bq['tipe_media']) && $bq['tipe_media'] !== 'none'): ?>
                                                    <span class="badge bg-light text-dark border small text-uppercase">
                                                        <i class="fa-solid fa-paperclip me-1 text-danger"></i> <?= str_replace('_', ' ', $bq['tipe_media']) ?>
                                                    </span>
                                                <?php endif; ?>
                                                <span class="badge bg-light text-muted border small">Bobot: <?= $bq['bobot_skor'] ?> Poin</span>
                                            </div>
                                            <!-- Tombol Tambahkan Butir Ini Langsung -->
                                            <button type="button" class="btn btn-sm btn-outline-success fw-bold text-nowrap py-1 px-3 shadow-sm" onclick="importSingleQuestion(event, <?= $bq['id'] ?>)" title="Langsung tambahkan butir soal ini ke ujian">
                                                <i class="fa-solid fa-plus me-1"></i> Tambahkan Soal Ini
                                            </button>
                                        </div>

                                        <div class="fw-bold text-dark mb-2 fs-6">
                                            <?= nl2br(esc($bq['teks_soal'])) ?>
                                        </div>

                                        <!-- Opsi Jawaban Bank Soal Singkat -->
                                        <?php if (!empty($bq['options'])): ?>
                                            <div class="row g-2 mt-1">
                                                <?php 
                                                    $bLabels = ['A', 'B', 'C', 'D', 'E'];
                                                    foreach ($bq['options'] as $oIdx => $opt): 
                                                        $letter = $bLabels[$oIdx] ?? chr(65 + $oIdx);
                                                ?>
                                                    <div class="col-md-6">
                                                        <div class="p-2 rounded border small <?= $opt['is_correct'] ? 'bg-success bg-opacity-10 border-success text-success fw-bold' : 'bg-light text-secondary' ?>">
                                                            <span class="fw-bold me-1"><?= $letter ?>.</span> <?= esc($opt['teks_opsi']) ?>
                                                            <?php if ($opt['is_correct']): ?>
                                                                <i class="fa-solid fa-check ms-1 text-success"></i>
                                                            <?php endif; ?>
                                                        </div>
                                                    </div>
                                                <?php endforeach; ?>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <div class="text-center py-5 text-muted">
                            <i class="fa-solid fa-box-open fs-1 mb-2 d-block text-secondary"></i>
                            <p class="mb-0">Belum ada butir soal lain yang tersimpan di Bank Soal.</p>
                        </div>
                    <?php endif; ?>
                    
                    <div id="noMatchBankAlert" class="text-center py-5 text-muted d-none">
                        <i class="fa-solid fa-magnifying-glass fs-2 mb-2 d-block text-secondary"></i>
                        <p class="mb-0">Tidak ada butir soal yang sesuai dengan kata kunci atau filter pencarian.</p>
                    </div>
                </div>
            </div>

            <!-- Modal Footer (Fixed di bagian bawah, selalu terlihat) -->
            <div class="modal-footer bg-light py-3 px-4 d-flex justify-content-between align-items-center">
                <button type="button" class="btn btn-outline-secondary px-4 fw-semibold" data-bs-dismiss="modal">
                    Batal
                </button>
                <button type="submit" class="btn btn-success px-4 py-2 fw-bold shadow-sm btn-submit-bank" disabled>
                    <i class="fa-solid fa-circle-plus me-1"></i> Tambahkan (<span class="btn-submit-count">0</span>) Soal Terpilih
                </button>
            </div>
        </form>
    </div>
</div>

<script>
function toggleMediaInput() {
    const sel = document.getElementById('tipeMediaSelect').value;
    const fileBlock = document.getElementById('mediaFileBlock');
    const urlBlock = document.getElementById('mediaUrlBlock');
    const fileInput = document.getElementById('mediaFileInput');
    const fileLabel = document.getElementById('fileLabel');
    const fileHelp = document.getElementById('fileHelpText');

    fileBlock.classList.add('d-none');
    urlBlock.classList.add('d-none');

    if (sel === 'image') {
        fileBlock.classList.remove('d-none');
        fileLabel.innerText = 'Pilih Berkas Gambar (JPG, PNG, GIF, SVG):';
        fileInput.accept = 'image/*';
        fileHelp.innerText = 'Unggah infografis, foto bukti, atau ilustrasi soal.';
    } else if (sel === 'audio') {
        fileBlock.classList.remove('d-none');
        fileLabel.innerText = 'Pilih Berkas Audio (MP3, WAV, OGG):';
        fileInput.accept = 'audio/*';
        fileHelp.innerText = 'Unggah rekaman audio, cuplikan suara narasumber, atau podcast soal.';
    } else if (sel === 'video_upload') {
        fileBlock.classList.remove('d-none');
        fileLabel.innerText = 'Pilih Berkas Video (MP4, WebM):';
        fileInput.accept = 'video/*';
        fileHelp.innerText = 'Unggah berkas video lokal.';
    } else if (sel === 'video_embed') {
        urlBlock.classList.remove('d-none');
    }
}

// Klik pada kartu soal untuk mencentang/membatalkan centang
function toggleCardCheck(e, qId) {
    if (e.target.tagName === 'INPUT' || e.target.tagName === 'BUTTON' || e.target.closest('button')) {
        return;
    }
    const chk = document.getElementById('chk_bank_' + qId);
    if (chk) {
        chk.checked = !chk.checked;
        updateBankSelectionCount();
    }
}

// Tambahkan butir soal tunggal secara langsung
function importSingleQuestion(e, qId) {
    e.stopPropagation();
    document.querySelectorAll('.bank-checkbox').forEach(function(chk) {
        chk.checked = (parseInt(chk.value) === parseInt(qId));
    });
    updateBankSelectionCount();
    document.getElementById('formImportBankSoal').submit();
}

// Fitur Pencarian & Filter Bank Soal
function filterBankQuestions() {
    const searchInput = document.getElementById('bankSearchInput');
    const levelSelect = document.getElementById('bankLevelFilter');
    const testSelect = document.getElementById('bankTestFilter');

    const keyword = (searchInput ? searchInput.value : '').trim().toLowerCase();
    const level = levelSelect ? levelSelect.value : 'all';
    const testId = testSelect ? testSelect.value : 'all';

    const cards = document.querySelectorAll('.bank-item-card');
    let visibleCount = 0;

    cards.forEach(function(card) {
        const cardText = card.getAttribute('data-text') || '';
        const cardLevel = card.getAttribute('data-level') || '';
        const cardTestId = card.getAttribute('data-test-id') || '';

        const matchText = !keyword || cardText.includes(keyword);
        const matchLevel = (level === 'all') || (cardLevel === level);
        const matchTest = (testId === 'all') || (cardTestId === testId);

        if (matchText && matchLevel && matchTest) {
            card.style.display = '';
            visibleCount++;
        } else {
            card.style.display = 'none';
        }
    });

    const visibleTextEl = document.getElementById('visibleCountText');
    if (visibleTextEl) visibleTextEl.innerText = visibleCount;

    const noMatchAlert = document.getElementById('noMatchBankAlert');
    if (noMatchAlert) {
        if (visibleCount === 0 && cards.length > 0) {
            noMatchAlert.classList.remove('d-none');
        } else {
            noMatchAlert.classList.add('d-none');
        }
    }

    updateBankSelectionCount();
}

function toggleSelectAllBank(isChecked) {
    const cards = document.querySelectorAll('.bank-item-card');
    cards.forEach(function(card) {
        if (card.style.display !== 'none') {
            const chk = card.querySelector('.bank-checkbox');
            if (chk) chk.checked = isChecked;
        }
    });
    updateBankSelectionCount();
}

function updateBankSelectionCount() {
    const checked = document.querySelectorAll('.bank-checkbox:checked');
    const count = checked.length;
    const selectedBadge = document.getElementById('selectedBadgeText');
    const submitBtns = document.querySelectorAll('.btn-submit-bank');
    const submitCounts = document.querySelectorAll('.btn-submit-count');

    if (selectedBadge) selectedBadge.innerText = count + ' soal dipilih';
    submitCounts.forEach(function(el) {
        el.innerText = count;
    });
    submitBtns.forEach(function(btn) {
        btn.disabled = (count === 0);
    });

    // Berikan efek visual penanda kartu yang terpilih
    document.querySelectorAll('.bank-item-card').forEach(function(card) {
        const chk = card.querySelector('.bank-checkbox');
        if (chk && chk.checked) {
            card.classList.add('border-primary', 'bg-primary-subtle');
            card.classList.remove('bg-white');
        } else {
            card.classList.remove('border-primary', 'bg-primary-subtle');
            card.classList.add('bg-white');
        }
    });
}
</script>
<?= $this->endSection() ?>
