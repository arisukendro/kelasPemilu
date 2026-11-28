<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <?php if (!empty($isSupervisor)): ?>
                <div class="alert alert-primary border-0 shadow-sm py-2 px-3 mb-4 rounded-3 d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-2">
                    <div class="d-flex align-items-center gap-2">
                        <i class="fa-solid fa-user-graduate fs-5 text-primary"></i>
                        <div class="text-start">
                            <span class="badge bg-primary me-1">Mode Review Pengelola</span>
                            <strong>Lembar Jawaban: <?= esc($student['nama_lengkap'] ?? 'Peserta') ?></strong>
                            <span class="text-muted small ms-1">(<?= esc($student['email'] ?? '') ?>)</span>
                        </div>
                    </div>
                    <a href="<?= base_url('classroom/' . $class['id'] . '?user_id=' . $attempt['user_id']) ?>" class="btn btn-sm btn-outline-primary fw-semibold">
                        <i class="fa-solid fa-arrow-left me-1"></i> Kembali ke Ruang Belajar
                    </a>
                </div>
            <?php endif; ?>

            <div class="card p-4 p-md-5 border-0 shadow-sm text-center mb-4">
                <div class="mb-3">
                    <?php if ($attempt['is_passed'] || $test['tipe_tes'] === 'pre_test'): ?>
                        <div class="d-inline-flex p-3 rounded-circle bg-success bg-opacity-10 text-success">
                            <i class="fa-solid fa-circle-check fs-1"></i>
                        </div>
                    <?php else: ?>
                        <div class="d-inline-flex p-3 rounded-circle bg-warning bg-opacity-10 text-warning">
                            <i class="fa-solid fa-triangle-exclamation fs-1"></i>
                        </div>
                    <?php endif; ?>
                </div>

                <h3 class="fw-bold mb-1"><?= esc($test['judul_tes']) ?></h3>
                <p class="text-muted small mb-4">Kelas: <?= esc($class['judul']) ?></p>

                <div class="d-inline-block p-4 bg-light rounded-4 border mx-auto mb-4" style="min-width: 250px;">
                    <div class="small text-muted text-uppercase fw-bold mb-1">
                        <?= !empty($isSupervisor) ? 'Skor Akhir Peserta' : 'Skor Akhir Anda' ?>
                    </div>
                    <div class="display-3 fw-extrabold <?= ($attempt['is_passed'] || $test['tipe_tes'] === 'pre_test') ? 'text-success' : 'text-danger' ?>">
                        <?= $attempt['skor_akhir'] ?>
                    </div>
                    <div class="small text-muted mt-1">
                        Batas Kelulusan: <strong><?= $test['passing_grade'] ?></strong> &bull; Benar <?= $attempt['total_benar'] ?> dari <?= $attempt['total_soal'] ?> Soal
                    </div>
                </div>

                <div>
                    <?php if ($test['tipe_tes'] === 'pre_test'): ?>
                        <div class="alert alert-info py-2 small mb-4">
                            <?= !empty($isSupervisor) ? 'Hasil Pre-Test peserta berhasil dicatat sebagai tolok ukur awal pemahaman sebelum mempelajari materi.' : 'Hasil Tes Awal (Pre-Test) berhasil dicatat. Skor ini menjadi tolok ukur awal pengetahuan Anda sebelum mempelajari materi.' ?>
                        </div>
                    <?php elseif ($attempt['is_passed']): ?>
                        <div class="alert alert-success py-2 small mb-4">
                            <i class="fa-solid fa-award me-1"></i> <?= !empty($isSupervisor) ? 'Peserta berhasil melampaui batas nilai kelulusan (' . $test['passing_grade'] . ').' : 'Selamat! Anda telah melampaui batas nilai kelulusan.' ?>
                        </div>
                    <?php else: ?>
                        <div class="alert alert-warning py-2 small mb-4">
                            <?= !empty($isSupervisor) ? 'Nilai peserta belum mencapai batas kelulusan (' . $test['passing_grade'] . '). Peserta perlu mengikuti ujian perbaikan (remedial).' : 'Nilai Anda belum mencapai batas kelulusan (' . $test['passing_grade'] . '). Silakan tinjau kembali materi modul dan ikuti ujian perbaikan (remedial).' ?>
                        </div>
                    <?php endif; ?>

                    <div class="d-flex justify-content-center flex-wrap gap-3">
                        <a href="<?= !empty($isSupervisor) ? base_url('classroom/' . $class['id'] . '?user_id=' . $attempt['user_id']) : base_url('classroom/' . $class['id']) ?>" class="btn btn-primary fw-semibold px-4">
                            <i class="fa-solid fa-chalkboard-user me-1"></i> Kembali ke Ruang Belajar <?= !empty($isSupervisor) ? 'Peserta' : '' ?>
                        </a>
                        <?php if (!empty($nextMaterial) && ($attempt['is_passed'] || $test['tipe_tes'] === 'pre_test')): ?>
                            <a href="<?= base_url('learning/material/' . $nextMaterial['id']) ?>" class="btn btn-success fw-bold px-4 shadow-sm">
                                <i class="fa-solid fa-circle-play me-1"></i> Lanjut: <?= esc($nextMaterial['judul_materi']) ?> <i class="fa-solid fa-arrow-right ms-1"></i>
                            </a>
                        <?php endif; ?>
                        <?php if (empty($isSupervisor) && !$attempt['is_passed'] && $test['tipe_tes'] !== 'pre_test'): ?>
                            <a href="<?= base_url('exam/start/' . $test['id']) ?>" class="btn btn-outline-danger fw-semibold px-4">
                                <i class="fa-solid fa-rotate-right me-1"></i> Coba Lagi (Remedial)
                            </a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <!-- Pembahasan Jawaban -->
            <?php if (!empty($answers)): ?>
                <div class="card p-4 border-0 shadow-sm">
                    <h5 class="fw-bold mb-3"><i class="fa-solid fa-list-check text-primary me-2"></i> Pembahasan Soal &amp; Jawaban</h5>
                    <div class="d-flex flex-column gap-3">
                        <?php foreach ($answers as $idx => $ans): ?>
                            <div class="p-3 border rounded-3 <?= $ans['is_correct'] ? 'border-success bg-success bg-opacity-10' : 'border-danger bg-danger bg-opacity-10' ?>">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <span class="badge <?= $ans['is_correct'] ? 'bg-success' : 'bg-danger' ?>">Soal #<?= $idx + 1 ?></span>
                                    <span class="small fw-bold <?= $ans['is_correct'] ? 'text-success' : 'text-danger' ?>">
                                        <?= $ans['is_correct'] ? '<i class="fa-solid fa-check"></i> Benar' : '<i class="fa-solid fa-xmark"></i> Salah' ?>
                                    </span>
                                </div>
                                <p class="fw-semibold text-dark mb-2"><?= nl2br(esc($ans['teks_soal'])) ?></p>

                                <?php if (!empty($ans['tipe_media']) && $ans['tipe_media'] !== 'none'): ?>
                                    <div class="my-2 p-2 bg-white rounded border text-center">
                                        <?php if ($ans['tipe_media'] === 'image' && !empty($ans['media_file'])): ?>
                                            <img src="<?= base_url(esc($ans['media_file'])) ?>" alt="Gambar Soal" class="img-fluid rounded" style="max-height: 250px;">
                                        <?php elseif ($ans['tipe_media'] === 'audio' && !empty($ans['media_file'])): ?>
                                            <audio controls class="w-100 my-1"><source src="<?= base_url(esc($ans['media_file'])) ?>" type="audio/mpeg"></audio>
                                        <?php elseif ($ans['tipe_media'] === 'video_upload' && !empty($ans['media_file'])): ?>
                                            <video controls class="w-100 rounded" style="max-height: 250px;"><source src="<?= base_url(esc($ans['media_file'])) ?>" type="video/mp4"></video>
                                        <?php elseif ($ans['tipe_media'] === 'video_embed' && !empty($ans['media_url'])): ?>
                                            <div class="ratio ratio-16x9 rounded overflow-hidden">
                                                <iframe src="<?= esc($ans['media_url']) ?>" allowfullscreen></iframe>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                <?php endif; ?>

                                <div class="small text-muted mb-2">
                                    <?= !empty($isSupervisor) ? 'Jawaban Peserta:' : 'Jawaban Anda:' ?> <strong><?= esc($ans['selected_text'] ?: '(Tidak dijawab)') ?></strong>
                                    <?php if (!$ans['is_correct'] && !empty($ans['correct_option_text'])): ?>
                                        <div class="mt-1 text-success fw-semibold">
                                            <i class="fa-solid fa-circle-check me-1"></i> Kunci Jawaban Benar: <strong><?= esc($ans['correct_option_text']) ?></strong>
                                        </div>
                                    <?php endif; ?>
                                </div>
                                <?php if (!empty($ans['penjelasan'])): ?>
                                    <div class="p-2 bg-white rounded border small text-secondary">
                                        <i class="fa-solid fa-lightbulb text-warning me-1"></i> <strong>Pembahasan:</strong> <?= esc($ans['penjelasan']) ?>
                                    </div>
                                <?php endif; ?>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
