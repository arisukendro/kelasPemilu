<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="bg-white border-bottom py-4">
    <div class="container">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
            <div>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb small mb-1">
                        <li class="breadcrumb-item"><a href="<?= base_url('dashboard') ?>" class="text-decoration-none">Dashboard</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Data Kelas</li>
                    </ol>
                </nav>
                <h3 class="fw-bold text-dark mb-0">
                    <i class="fa-solid fa-graduation-cap text-danger me-2"></i> Data Program Kelas
                </h3>
                <small class="text-muted">
                    Kelola seluruh data program kelas pembelajaran, silabus modul, narasumber pengampu, dan status publikasi.
                </small>
            </div>
            <div class="d-flex gap-2">
                <a href="<?= base_url('dashboard/add-class') ?>" class="btn btn-danger fw-bold shadow-sm">
                    <i class="fa-solid fa-plus me-1"></i> Buat Kelas Baru
                </a>
                <a href="<?= base_url('dashboard') ?>" class="btn btn-outline-secondary">
                    <i class="fa-solid fa-gauge me-1"></i> Dashboard
                </a>
            </div>
        </div>
    </div>
</div>

<div class="container py-4">
    <!-- Ringkasan Metrik Kelas -->
    <div class="row g-3 mb-4">
        <div class="col-md-3 col-sm-6">
            <div class="card p-3 border-0 shadow-sm d-flex flex-row align-items-center gap-3">
                <div class="rounded-circle bg-primary bg-opacity-10 text-primary p-3 fs-3">
                    <i class="fa-solid fa-book"></i>
                </div>
                <div>
                    <div class="small text-muted fw-semibold">Total Seluruh Kelas</div>
                    <div class="fs-4 fw-bold text-dark"><?= $totalClasses ?> Kelas</div>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-sm-6">
            <div class="card p-3 border-0 shadow-sm d-flex flex-row align-items-center gap-3">
                <div class="rounded-circle bg-success bg-opacity-10 text-success p-3 fs-3">
                    <i class="fa-solid fa-globe"></i>
                </div>
                <div>
                    <div class="small text-muted fw-semibold">Kelas Publik (Tayang)</div>
                    <div class="fs-4 fw-bold text-success"><?= $publishedCount ?> Kelas</div>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-sm-6">
            <div class="card p-3 border-0 shadow-sm d-flex flex-row align-items-center gap-3">
                <div class="rounded-circle bg-warning bg-opacity-10 text-warning p-3 fs-3">
                    <i class="fa-solid fa-file-pen"></i>
                </div>
                <div>
                    <div class="small text-muted fw-semibold">Kelas Draft (Belum Tayang)</div>
                    <div class="fs-4 fw-bold text-warning"><?= $draftCount ?> Kelas</div>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-sm-6">
            <div class="card p-3 border-0 shadow-sm d-flex flex-row align-items-center gap-3">
                <div class="rounded-circle bg-info bg-opacity-10 text-info p-3 fs-3">
                    <i class="fa-solid fa-users"></i>
                </div>
                <div>
                    <div class="small text-muted fw-semibold">Total Peserta Terdaftar</div>
                    <div class="fs-4 fw-bold text-dark"><?= $totalEnrollments ?> Peserta</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Filter & Pencarian Kelas -->
    <div class="card p-3 border-0 shadow-sm mb-4">
        <form action="<?= base_url('dashboard/classes') ?>" method="get" class="row g-3 align-items-center">
            <div class="col-md-5">
                <label class="form-label small fw-bold text-muted mb-1">Cari Judul / Kode Kelas:</label>
                <div class="input-group input-group-sm">
                    <span class="input-group-text bg-white"><i class="fa-solid fa-magnifying-glass text-muted"></i></span>
                    <input type="text" name="q" class="form-control" placeholder="Ketik kata kunci judul, kode KP-..." value="<?= esc($keyword) ?>">
                </div>
            </div>

            <div class="col-md-3">
                <label class="form-label small fw-bold text-muted mb-1">Status Publikasi:</label>
                <select name="status" class="form-select form-select-sm" onchange="this.form.submit()">
                    <option value="">-- Semua Status Publikasi --</option>
                    <option value="published" <?= ($status === 'published') ? 'selected' : '' ?>>Publik (Tayang di Katalog)</option>
                    <option value="draft" <?= ($status === 'draft') ? 'selected' : '' ?>>Draft (Belum Dipublikasikan)</option>
                </select>
            </div>

            <div class="col-md-2">
                <label class="form-label small fw-bold text-muted mb-1">Tingkat Level:</label>
                <select name="level" class="form-select form-select-sm" onchange="this.form.submit()">
                    <option value="">-- Semua Level --</option>
                    <option value="pemula" <?= ($level === 'pemula') ? 'selected' : '' ?>>Pemula</option>
                    <option value="menengah" <?= ($level === 'menengah') ? 'selected' : '' ?>>Menengah</option>
                    <option value="mahir" <?= ($level === 'mahir') ? 'selected' : '' ?>>Mahir</option>
                </select>
            </div>

            <div class="col-md-2 d-flex align-items-end gap-2">
                <button type="submit" class="btn btn-primary btn-sm w-100 fw-semibold">
                    <i class="fa-solid fa-filter me-1"></i> Filter
                </button>
                <a href="<?= base_url('dashboard/classes') ?>" class="btn btn-outline-secondary btn-sm" title="Reset Filter">
                    <i class="fa-solid fa-rotate-left"></i>
                </a>
            </div>
        </form>
    </div>

    <!-- Tabel Data Seluruh Kelas -->
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white py-3 border-bottom d-flex justify-content-between align-items-center">
            <h6 class="fw-bold mb-0 text-dark">
                <i class="fa-solid fa-table-list text-primary me-2"></i> Daftar Program Kelas Pembelajaran
            </h6>
            <div class="d-flex align-items-center gap-2">
                <span class="badge bg-light text-dark border"><?= count($classes) ?> Kelas Ditemukan</span>
                <a href="<?= base_url('dashboard/add-class') ?>" class="btn btn-sm btn-outline-danger fw-semibold">
                    <i class="fa-solid fa-plus me-1"></i> Tambah Kelas
                </a>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light small">
                    <tr>
                        <th style="width: 50px;">No</th>
                        <th>Program Kelas</th>
                        <th>Level &amp; Format</th>
                        <th>Masa Berlaku / Jadwal</th>
                        <th>Narasumber Pengampu</th>
                        <th class="text-center">Peserta</th>
                        <th class="text-center">Status</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($classes)): ?>
                        <?php foreach ($classes as $idx => $c): ?>
                            <tr>
                                <td class="text-muted small"><?= $idx + 1 ?></td>
                                <td>
                                    <div class="d-flex align-items-center gap-3">
                                        <?php if (!empty($c['thumbnail']) && file_exists(FCPATH . $c['thumbnail'])): ?>
                                            <img src="<?= base_url(esc($c['thumbnail'])) ?>" alt="Sampul" class="rounded object-fit-cover shadow-sm border" style="width: 60px; height: 42px;">
                                        <?php else: ?>
                                            <div class="rounded bg-light d-flex align-items-center justify-content-center text-secondary border" style="width: 60px; height: 42px;">
                                                <i class="fa-solid fa-graduation-cap"></i>
                                            </div>
                                        <?php endif; ?>
                                        <div>
                                            <div class="fw-bold text-dark mb-0"><?= esc($c['judul']) ?></div>
                                            <div class="d-flex align-items-center gap-2 small">
                                                <span class="badge bg-light text-muted border font-monospace"><?= esc($c['kode_kelas']) ?></span>
                                                <span class="text-muted">&bull; <?= $c['total_modul'] ?> Modul</span>
                                                <?php if (!empty($c['prerequisite_judul'])): ?>
                                                    <span class="badge bg-warning bg-opacity-10 text-dark border border-warning" title="Prasyarat">
                                                        <i class="fa-solid fa-link me-1"></i> Syarat: <?= esc($c['prerequisite_judul']) ?>
                                                    </span>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                    </div>
                                </td>

                                <td>
                                    <span class="badge bg-secondary mb-1"><?= strtoupper($c['level']) ?></span>
                                    <div class="small text-muted">
                                        <?= ($c['tipe_kelas'] === 'self_paced') ? 'Belajar Mandiri' : 'Terjadwal' ?>
                                    </div>
                                </td>

                                <td class="small">
                                    <?php if (!empty($c['tgl_mulai']) && !empty($c['tgl_selesai'])): ?>
                                        <div><i class="fa-solid fa-calendar me-1 text-primary"></i> <?= date('d/m/Y', strtotime($c['tgl_mulai'])) ?></div>
                                        <div class="text-muted">s.d. <?= date('d/m/Y', strtotime($c['tgl_selesai'])) ?></div>
                                    <?php elseif (!empty($c['tgl_mulai'])): ?>
                                        <div><i class="fa-solid fa-calendar me-1 text-success"></i> <?= date('d/m/Y', strtotime($c['tgl_mulai'])) ?></div>
                                        <span class="badge bg-success bg-opacity-10 text-success border border-success mt-1">
                                            <i class="fa-solid fa-infinity me-1"></i> Berlaku Selamanya
                                        </span>
                                    <?php else: ?>
                                        <span class="badge bg-success bg-opacity-10 text-success border border-success">
                                            <i class="fa-solid fa-infinity me-1"></i> Berlaku Selamanya
                                        </span>
                                    <?php endif; ?>
                                </td>

                                <td class="small">
                                    <?php if (!empty($c['instructors'])): ?>
                                        <div class="d-flex flex-column gap-1">
                                            <?php foreach (array_slice($c['instructors'], 0, 2) as $inst): ?>
                                                <div>
                                                    <i class="fa-solid fa-user-tie text-muted me-1"></i>
                                                    <span class="fw-semibold text-dark"><?= esc($inst['nama_lengkap']) ?></span>
                                                </div>
                                            <?php endforeach; ?>
                                            <?php if (count($c['instructors']) > 2): ?>
                                                <small class="text-muted">+<?= count($c['instructors']) - 2 ?> narasumber lainnya</small>
                                            <?php endif; ?>
                                        </div>
                                    <?php else: ?>
                                        <span class="text-muted fst-italic">Belum diatur</span>
                                    <?php endif; ?>
                                </td>

                                <td class="text-center">
                                    <a href="<?= base_url('dashboard/class-participants/' . $c['id']) ?>" class="badge bg-light text-primary border text-decoration-none px-2 py-1 fs-6" title="Klik untuk lihat peserta">
                                        <i class="fa-solid fa-users me-1"></i> <?= $c['total_peserta'] ?>
                                    </a>
                                </td>

                                <td class="text-center">
                                    <?php if (!empty($c['is_published'])): ?>
                                        <span class="badge bg-success bg-opacity-10 text-success border border-success py-1 px-2">
                                            <i class="fa-solid fa-globe me-1"></i> Publik
                                        </span>
                                    <?php else: ?>
                                        <span class="badge bg-warning bg-opacity-25 text-dark border border-warning py-1 px-2">
                                            <i class="fa-solid fa-file-pen me-1"></i> Draft (Belum Tayang)
                                        </span>
                                    <?php endif; ?>
                                </td>

                                <td class="text-end">
                                    <div class="d-flex gap-1 justify-content-end">
                                        <a href="<?= base_url('dashboard/class-participants/' . $c['id']) ?>" class="btn btn-sm btn-outline-primary" title="Daftar Peserta Kelas">
                                            <i class="fa-solid fa-users"></i>
                                        </a>
                                        <a href="<?= base_url('dashboard/edit-class/' . $c['id']) ?>" class="btn btn-sm btn-outline-warning text-dark" title="Edit Pengaturan Kelas">
                                            <i class="fa-solid fa-pen"></i>
                                        </a>
                                        <a href="<?= base_url('classroom/' . $c['id']) ?>" class="btn btn-sm btn-primary" title="Buka Ruang Belajar Kelas">
                                            <i class="fa-solid fa-door-open"></i>
                                        </a>
                                        <?php if (session()->get('user_role') === 'admin'): ?>
                                            <button type="button" class="btn btn-sm btn-outline-danger" title="Hapus Kelas" data-bs-toggle="modal" data-bs-target="#deleteModal<?= $c['id'] ?>">
                                                <i class="fa-solid fa-trash"></i>
                                            </button>
                                        <?php endif; ?>
                                    </div>

                                    <?php if (session()->get('user_role') === 'admin'): ?>
                                        <!-- Modal Konfirmasi Hapus Kelas -->
                                        <div class="modal fade text-start" id="deleteModal<?= $c['id'] ?>" tabindex="-1" aria-hidden="true">
                                            <div class="modal-dialog modal-dialog-centered">
                                                <div class="modal-content border-0 shadow-lg rounded-4">
                                                    <div class="modal-header border-bottom">
                                                        <h5 class="modal-title fw-bold text-danger">
                                                            <i class="fa-solid fa-triangle-exclamation me-2"></i> Konfirmasi Hapus Kelas
                                                        </h5>
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                    </div>
                                                    <div class="modal-body p-4">
                                                        <p class="mb-2">Apakah Anda yakin ingin menghapus kelas berikut secara permanen?</p>
                                                        <div class="p-3 bg-light rounded-3 border mb-3">
                                                            <div class="fw-bold text-dark"><?= esc($c['judul']) ?></div>
                                                            <small class="text-muted">Kode: <?= esc($c['kode_kelas']) ?> &bull; Peserta: <?= $c['total_peserta'] ?></small>
                                                        </div>
                                                        <div class="alert alert-danger py-2 small mb-0 border-0">
                                                            <i class="fa-solid fa-circle-exclamation me-1"></i> Perhatian: Seluruh data modul, materi, ujian, presensi, dan riwayat peserta pada kelas ini akan ikut terhapus.
                                                        </div>
                                                    </div>
                                                    <div class="modal-footer border-top">
                                                        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                                                        <a href="<?= base_url('dashboard/delete-class/' . $c['id']) ?>" class="btn btn-danger fw-bold px-3">
                                                            <i class="fa-solid fa-trash me-1"></i> Ya, Hapus Kelas Ini
                                                        </a>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="8" class="text-center py-5 text-muted">
                                <i class="fa-solid fa-folder-open fs-2 d-block mb-2 text-secondary"></i>
                                Tidak ada data program kelas yang cocok dengan kriteria filter.
                                <div class="mt-3">
                                    <a href="<?= base_url('dashboard/add-class') ?>" class="btn btn-sm btn-danger fw-semibold">
                                        <i class="fa-solid fa-plus me-1"></i> Buat Program Kelas Baru
                                    </a>
                                </div>
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
