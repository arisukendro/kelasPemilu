<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="bg-white border-bottom py-4">
    <div class="container">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
            <div>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb small mb-1">
                        <li class="breadcrumb-item"><a href="<?= base_url('dashboard') ?>" class="text-decoration-none">Dashboard</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Manajemen Ujian &amp; Soal</li>
                    </ol>
                </nav>
                <h3 class="fw-bold text-dark mb-0">
                    <i class="fa-solid fa-file-circle-check text-primary me-2"></i> Manajemen Evaluasi (Pre-Test, Kuis, &amp; Post-Test)
                </h3>
                <small class="text-muted">Kelola butir soal, batas nilai kelulusan, durasi pengerjaan, dan kunci jawaban ujian.</small>
            </div>
            <div class="d-flex gap-2">
                <a href="<?= base_url('dashboard') ?>" class="btn btn-outline-secondary btn-sm">
                    <i class="fa-solid fa-arrow-left me-1"></i> Kembali ke Dashboard
                </a>
            </div>
        </div>
    </div>
</div>

<div class="container py-4">
    <!-- Filter Kelas -->
    <div class="card p-3 border-0 shadow-sm mb-4">
        <form action="<?= base_url('dashboard/tests') ?>" method="get" class="row g-2 align-items-center">
            <div class="col-md-8">
                <select name="class_id" class="form-select" onchange="this.form.submit()">
                    <option value="">-- Semua Program Kelas Pembelajaran --</option>
                    <?php foreach ($classes as $c): ?>
                        <option value="<?= $c['id'] ?>" <?= ($selectedClassId == $c['id']) ? 'selected' : '' ?>>
                            <?= esc($c['judul']) ?> (<?= esc($c['kode_kelas']) ?>)
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-4 d-flex gap-2">
                <button type="submit" class="btn btn-primary w-100 fw-semibold">
                    <i class="fa-solid fa-filter me-1"></i> Saring Kelas
                </button>
                <a href="<?= base_url('dashboard/tests') ?>" class="btn btn-outline-secondary" title="Reset">
                    <i class="fa-solid fa-rotate-left"></i>
                </a>
            </div>
        </form>
    </div>

    <!-- Daftar Tes -->
    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-header bg-white py-3 border-bottom d-flex flex-wrap justify-content-between align-items-center gap-2">
            <h6 class="fw-bold mb-0 text-dark">
                <i class="fa-solid fa-list-check text-danger me-2"></i> Daftar Sesi Ujian &amp; Kuis Terdaftar
            </h6>
            <div class="d-flex align-items-center gap-2">
                <span class="badge bg-light text-dark border"><?= count($tests) ?> Sesi Evaluasi</span>
                <button type="button" class="btn btn-danger btn-sm fw-bold shadow-sm" data-bs-toggle="modal" data-bs-target="#addTestModal">
                    <i class="fa-solid fa-plus me-1"></i> Tambah Kuis / Ujian Baru
                </button>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light small">
                    <tr>
                        <th style="width: 50px;">No</th>
                        <th>Sesi Evaluasi</th>
                        <th>Program Kelas / Modul</th>
                        <th>Tipe Tes</th>
                        <th>Kriteria &amp; Durasi</th>
                        <th>Bank Soal</th>
                        <th>Statistik Peserta</th>
                        <th class="text-end">Aksi Pengelolaan</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($tests)): ?>
                        <?php foreach ($tests as $idx => $t): ?>
                            <tr>
                                <td class="text-muted small"><?= $idx + 1 ?></td>
                                <td>
                                    <div class="fw-bold text-dark"><?= esc($t['judul_tes']) ?></div>
                                    <small class="text-muted">
                                        Max Attempt: <?= $t['max_attempt'] ?>x &bull; Acak Soal: <?= $t['acak_soal'] ? 'Ya' : 'Tidak' ?>
                                    </small>
                                </td>
                                <td>
                                    <div class="small fw-semibold text-dark"><?= esc($t['class_title']) ?></div>
                                    <?php if (!empty($t['judul_modul'])): ?>
                                        <small class="text-muted"><i class="fa-solid fa-folder me-1"></i><?= esc($t['judul_modul']) ?></small>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php if ($t['tipe_tes'] === 'pre_test'): ?>
                                        <span class="badge bg-danger py-2 px-3">PRE-TEST</span>
                                    <?php elseif ($t['tipe_tes'] === 'post_test'): ?>
                                        <span class="badge bg-success py-2 px-3">POST-TEST</span>
                                    <?php else: ?>
                                        <span class="badge bg-primary py-2 px-3">KUIS MODUL</span>
                                    <?php endif; ?>
                                </td>
                                <td class="small">
                                    <div>Passing: <strong><?= $t['passing_grade'] ?></strong> / 100</div>
                                    <div class="text-muted"><i class="fa-solid fa-clock me-1"></i><?= $t['durasi_menit'] ?> Menit</div>
                                </td>
                                <td>
                                    <span class="badge bg-light text-dark border fs-6">
                                        <?= $t['total_questions'] ?> Butir
                                    </span>
                                </td>
                                <td class="small">
                                    <div><?= $t['total_attempts'] ?> Percobaan</div>
                                    <div class="text-success fw-semibold"><i class="fa-solid fa-check me-1"></i><?= $t['total_passed'] ?> Lulus</div>
                                </td>
                                <td class="text-end">
                                    <div class="d-flex gap-1 justify-content-end">
                                        <a href="<?= base_url('dashboard/test-questions/' . $t['id']) ?>" class="btn btn-sm btn-primary fw-semibold" title="Kelola Butir Soal & Pilihan Ganda">
                                            <i class="fa-solid fa-list-ol me-1"></i> Kelola Soal
                                        </a>
                                        <button type="button" class="btn btn-sm btn-outline-warning text-dark" data-bs-toggle="modal" data-bs-target="#editTestModal<?= $t['id'] ?>" title="Edit Parameter Tes">
                                            <i class="fa-solid fa-sliders"></i>
                                        </button>
                                        <a href="<?= base_url('exam/start/' . $t['id'] . '?preview=1') ?>" target="_blank" class="btn btn-sm btn-outline-secondary" title="Pratinjau Tampilan Ujian">
                                            <i class="fa-solid fa-eye"></i>
                                        </a>
                                        <a href="<?= base_url('dashboard/delete-test/' . $t['id']) ?>" class="btn btn-sm btn-outline-danger" title="Hapus Sesi Evaluasi" onclick="return confirm('Apakah Anda yakin ingin menghapus tes ini? Seluruh butir soal terkait akan ikut terhapus.')">
                                            <i class="fa-solid fa-trash"></i>
                                        </a>
                                    </div>

                                    <!-- Modal Edit Parameter Tes -->
                                    <div class="modal fade text-start" id="editTestModal<?= $t['id'] ?>" tabindex="-1" aria-hidden="true">
                                        <div class="modal-dialog modal-dialog-centered">
                                            <div class="modal-content border-0 shadow-lg rounded-4">
                                                <div class="modal-header border-bottom">
                                                    <h5 class="modal-title fw-bold">
                                                        <i class="fa-solid fa-sliders text-primary me-2"></i> Pengaturan <?= esc($t['judul_tes']) ?>
                                                    </h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                </div>
                                                <form action="<?= base_url('dashboard/update-test-settings/' . $t['id']) ?>" method="post">
                                                    <?= csrf_field() ?>
                                                    <div class="modal-body p-4">
                                                        <div class="mb-3">
                                                            <label class="form-label small fw-bold">Judul Sesi Evaluasi</label>
                                                            <input type="text" name="judul_tes" class="form-control" value="<?= esc($t['judul_tes']) ?>" required>
                                                        </div>
                                                        <div class="row g-2 mb-3">
                                                            <div class="col-6">
                                                                <label class="form-label small fw-bold">Batas Kelulusan (Nilai Minimum)</label>
                                                                <input type="number" name="passing_grade" class="form-control" value="<?= $t['passing_grade'] ?>" min="0" max="100" required>
                                                            </div>
                                                            <div class="col-6">
                                                                <label class="form-label small fw-bold">Durasi (Menit)</label>
                                                                <input type="number" name="durasi_menit" class="form-control" value="<?= $t['durasi_menit'] ?>" min="1" max="180" required>
                                                            </div>
                                                        </div>
                                                        <div class="row g-2 mb-3">
                                                            <div class="col-6">
                                                                <label class="form-label small fw-bold">Maks. Percobaan (Attempt)</label>
                                                                <input type="number" name="max_attempt" class="form-control" value="<?= $t['max_attempt'] ?>" min="1" max="10" required>
                                                            </div>
                                                            <div class="col-6 d-flex align-items-end">
                                                                <div class="form-check form-switch mb-2">
                                                                    <input class="form-check-input" type="checkbox" name="acak_soal" value="1" id="shuffle_<?= $t['id'] ?>" <?= $t['acak_soal'] ? 'checked' : '' ?>>
                                                                    <label class="form-check-label small fw-bold" for="shuffle_<?= $t['id'] ?>">Acak Urutan Soal</label>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="modal-footer border-top">
                                                        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                                                        <button type="submit" class="btn btn-primary fw-bold px-4">Simpan Perubahan</button>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="8" class="text-center py-4 text-muted">Belum ada sesi ujian pada kelas ini.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal Tambah Sesi Kuis / Evaluasi Baru -->
<div class="modal fade" id="addTestModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <div class="modal-header border-bottom">
                <h5 class="modal-title fw-bold">
                    <i class="fa-solid fa-plus-circle text-danger me-2"></i> Tambah Kuis / Sesi Evaluasi Baru
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="<?= base_url('dashboard/add-test') ?>" method="post">
                <?= csrf_field() ?>
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Pilih Program Kelas</label>
                        <select name="class_id" class="form-select" required>
                            <option value="">-- Pilih Kelas --</option>
                            <?php foreach ($classes as $c): ?>
                                <option value="<?= $c['id'] ?>" <?= ($selectedClassId == $c['id']) ? 'selected' : '' ?>>
                                    <?= esc($c['judul']) ?> (<?= esc($c['kode_kelas']) ?>)
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-bold">Tipe Sesi Evaluasi</label>
                        <select name="tipe_tes" class="form-select" required>
                            <option value="kuis" selected>Kuis Pembelajaran / Kuis Modul</option>
                            <option value="pre_test">Pre-Test (Evaluasi Awal)</option>
                            <option value="post_test">Post-Test (Ujian Akhir Kelulusan)</option>
                        </select>
                        <small class="text-muted">Kuis dapat disisipkan untuk menguji materi antar modul.</small>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-bold">Judul Sesi Evaluasi / Kuis</label>
                        <input type="text" name="judul_tes" class="form-control" placeholder="Contoh: Kuis Modul 1: Penyelenggaraan Pemilu" required>
                    </div>

                    <div class="row g-2 mb-3">
                        <div class="col-6">
                            <label class="form-label small fw-bold">Batas Kelulusan (Passing Grade)</label>
                            <input type="number" name="passing_grade" class="form-control" value="70" min="0" max="100" required>
                        </div>
                        <div class="col-6">
                            <label class="form-label small fw-bold">Durasi (Menit)</label>
                            <input type="number" name="durasi_menit" class="form-control" value="15" min="1" max="180" required>
                        </div>
                    </div>

                    <div class="row g-2 mb-3">
                        <div class="col-6">
                            <label class="form-label small fw-bold">Maks. Percobaan (Attempt)</label>
                            <input type="number" name="max_attempt" class="form-control" value="3" min="1" max="10" required>
                        </div>
                        <div class="col-6 d-flex align-items-end">
                            <div class="form-check form-switch mb-2">
                                <input class="form-check-input" type="checkbox" name="acak_soal" value="1" id="shuffle_new" checked>
                                <label class="form-check-label small fw-bold" for="shuffle_new">Acak Urutan Soal</label>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-top">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-danger fw-bold px-4">
                        <i class="fa-solid fa-save me-1"></i> Buat Sesi Tes
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
