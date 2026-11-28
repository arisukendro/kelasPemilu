<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card p-4 p-md-5 border-0 shadow-sm">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div>
                        <h4 class="fw-bold mb-1">Tambah Materi Multimedia</h4>
                        <p class="text-muted small mb-0">Dukungan format Slide, Dokumen PDF, Gambar, Video, dan Audio Podcast</p>
                    </div>
                    <?php if (!empty($selectedModule)): ?>
                        <a href="<?= base_url('classroom/' . $selectedModule['class_id']) ?>" class="btn btn-outline-secondary btn-sm">
                            <i class="fa-solid fa-arrow-left me-1"></i> Batal &amp; Kembali ke Kelas
                        </a>
                    <?php else: ?>
                        <a href="<?= base_url('dashboard') ?>" class="btn btn-outline-secondary btn-sm">Batal</a>
                    <?php endif; ?>
                </div>

                <form action="<?= base_url('dashboard/add-material' . (!empty($selectedModule['id']) ? '/' . $selectedModule['id'] : '')) ?>" method="post" enctype="multipart/form-data">
                    <?= csrf_field() ?>

                    <?php if (!empty($selectedModule)): ?>
                        <input type="hidden" name="module_id" value="<?= esc($selectedModule['id']) ?>">
                        <div class="mb-4">
                            <label class="form-label fw-semibold text-secondary small text-uppercase mb-2">
                                <i class="fa-solid fa-lock text-primary me-1"></i> Modul Pembelajaran (Terkunci)
                            </label>
                            <div class="p-3 rounded-3 border bg-light d-flex align-items-center justify-content-between">
                                <div class="d-flex align-items-center gap-3">
                                    <div class="rounded-3 bg-danger text-white d-flex align-items-center justify-content-center shadow-sm" style="width: 44px; height: 44px; flex-shrink: 0;">
                                        <i class="fa-solid fa-layer-group fs-5"></i>
                                    </div>
                                    <div>
                                        <div class="fw-bold text-dark fs-6"><?= esc($selectedModule['judul_modul']) ?></div>
                                        <div class="text-muted small">
                                            <i class="fa-solid fa-graduation-cap me-1 text-danger"></i> Kelas: <span class="fw-semibold text-dark"><?= esc($selectedModule['class_title']) ?></span>
                                        </div>
                                    </div>
                                </div>
                                <span class="badge bg-secondary-subtle text-secondary border border-secondary-subtle px-3 py-2 rounded-pill small">
                                    <i class="fa-solid fa-lock me-1"></i> Terkunci
                                </span>
                            </div>
                        </div>
                    <?php else: ?>
                        <div class="mb-3">
                            <label for="module_id" class="form-label fw-semibold">Pilih Modul Pembelajaran *</label>
                            <select name="module_id" id="module_id" class="form-select" required>
                                <option value="">-- Pilih Modul &amp; Kelas --</option>
                                <?php if (!empty($modules)): ?>
                                    <?php foreach ($modules as $mod): ?>
                                        <option value="<?= $mod['id'] ?>" <?= ($selectedModuleId == $mod['id']) ? 'selected' : '' ?>>
                                            [<?= esc($mod['class_title']) ?>] &bull; <?= esc($mod['judul_modul']) ?>
                                        </option>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </select>
                        </div>
                    <?php endif; ?>

                    <div class="mb-3">
                        <label for="judul_materi" class="form-label fw-semibold">Judul Materi *</label>
                        <input type="text" name="judul_materi" id="judul_materi" class="form-control" placeholder="Contoh: Pengawasan Partisipatif di TPS" required>
                    </div>

                    <div class="mb-3">
                        <label for="tipe_media" class="form-label fw-semibold">Tipe Media Pembelajaran *</label>
                        <select name="tipe_media" id="tipe_media" class="form-select" required onchange="toggleMediaInput(this.value)">
                            <option value="video_embed">Video Embed (YouTube / Vimeo / Drive)</option>
                            <option value="video_upload">Video Upload (MP4)</option>
                            <option value="audio_embed">Audio / Podcast Embed (SoundCloud / Spotify)</option>
                            <option value="audio_upload">Audio Upload (MP3 / WAV)</option>
                            <option value="slide">Slide Presentasi (Google Slides / PPT Embed / Upload)</option>
                            <option value="pdf">Dokumen PDF (Regulasi / Modul Bacaan)</option>
                            <option value="image">Gambar / Infografis Pemilu</option>
                        </select>
                    </div>

                    <!-- Input URL Embed -->
                    <div class="mb-3" id="inputUrlGroup">
                        <label for="source_url" class="form-label fw-semibold">URL Sumber (Embed Link)</label>
                        <input type="url" name="source_url" id="source_url" class="form-control" placeholder="https://www.youtube.com/watch?v=...">
                        <small class="text-muted">Masukkan URL video YouTube, Google Drive, atau link slide/audio embed.</small>
                    </div>

                    <!-- Input File Upload -->
                    <div class="mb-3" id="inputFileGroup">
                        <label for="file_upload" class="form-label fw-semibold">Unggah File (PDF, PPTX, MP4, MP3, Gambar)</label>
                        <input type="file" name="file_upload" id="file_upload" class="form-control">
                        <small class="text-muted d-block">Maksimal ukuran file: 500MB.</small>
                        <small class="text-primary d-block mt-1">
                            <i class="fa-solid fa-lightbulb text-warning me-1"></i> <strong>Tips Slide:</strong> Agar slide presentasi langsung tampil per-halaman di browser tanpa terunduh otomatis, unggah slide dalam format <strong>.PDF</strong> (Save As PDF dari PowerPoint) atau gunakan tautan embed Google Slides.
                        </small>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label for="durasi_menit" class="form-label fw-semibold">Estimasi Durasi (Menit)</label>
                            <input type="number" name="durasi_menit" id="durasi_menit" class="form-control" value="15" min="1">
                        </div>
                        <div class="col-md-6">
                            <label for="urutan" class="form-label fw-semibold">Urutan Materi dalam Modul</label>
                            <input type="number" name="urutan" id="urutan" class="form-control" value="<?= esc($nextUrutan ?? 1) ?>" min="1">
                        </div>
                    </div>

                    <div class="mb-4">
                        <label for="deskripsi" class="form-label fw-semibold">Deskripsi / Catatan Tambahan</label>
                        <textarea name="deskripsi" id="deskripsi" class="form-control" rows="3" placeholder="Poin-poin penting yang perlu diperhatikan peserta..."></textarea>
                    </div>

                    <button type="submit" class="btn btn-primary w-100 py-2 fw-semibold">
                        <i class="fa-solid fa-cloud-arrow-up me-1"></i> Simpan & Publikasikan Materi
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
    function toggleMediaInput(type) {
        const urlGroup = document.getElementById('inputUrlGroup');
        const fileGroup = document.getElementById('inputFileGroup');

        if (type.includes('upload') || type === 'pdf' || type === 'image') {
            fileGroup.classList.remove('d-none');
        }
        if (type.includes('embed') || type === 'slide') {
            urlGroup.classList.remove('d-none');
        }
    }
</script>
<?= $this->endSection() ?>
