<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card p-4 p-md-5 border-0 shadow-sm">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div>
                        <span class="badge bg-danger mb-1">Manajemen Konten</span>
                        <h4 class="fw-bold mb-1">Ubah / Edit Materi Pembelajaran</h4>
                        <p class="text-muted small mb-0"><?= esc($material['judul_materi']) ?></p>
                    </div>
                    <a href="javascript:history.back()" class="btn btn-outline-secondary btn-sm">
                        <i class="fa-solid fa-arrow-left me-1"></i> Kembali
                    </a>
                </div>

                <form action="<?= base_url('dashboard/edit-material/' . $material['id']) ?>" method="post" enctype="multipart/form-data">
                    <?= csrf_field() ?>

                    <div class="mb-3">
                        <label for="module_id" class="form-label fw-semibold">Pilih Modul & Kelas *</label>
                        <select name="module_id" id="module_id" class="form-select" required>
                            <?php if (!empty($modules)): ?>
                                <?php foreach ($modules as $mod): ?>
                                    <option value="<?= $mod['id'] ?>" <?= ($material['module_id'] == $mod['id']) ? 'selected' : '' ?>>
                                        [<?= esc($mod['class_title']) ?>] &bull; <?= esc($mod['judul_modul']) ?>
                                    </option>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="judul_materi" class="form-label fw-semibold">Judul Materi *</label>
                        <input type="text" name="judul_materi" id="judul_materi" class="form-control" value="<?= esc($material['judul_materi']) ?>" required>
                    </div>

                    <div class="mb-3">
                        <label for="tipe_media" class="form-label fw-semibold">Tipe Media Pembelajaran *</label>
                        <select name="tipe_media" id="tipe_media" class="form-select" required onchange="toggleMediaInput(this.value)">
                            <option value="video_embed" <?= $material['tipe_media'] === 'video_embed' ? 'selected' : '' ?>>Video Embed (YouTube / Vimeo / Drive)</option>
                            <option value="video_upload" <?= $material['tipe_media'] === 'video_upload' ? 'selected' : '' ?>>Video Upload (MP4)</option>
                            <option value="audio_embed" <?= $material['tipe_media'] === 'audio_embed' ? 'selected' : '' ?>>Audio / Podcast Embed (SoundCloud / Spotify)</option>
                            <option value="audio_upload" <?= $material['tipe_media'] === 'audio_upload' ? 'selected' : '' ?>>Audio Upload (MP3 / WAV)</option>
                            <option value="slide" <?= $material['tipe_media'] === 'slide' ? 'selected' : '' ?>>Slide Presentasi (Google Slides / PPT Embed / Upload)</option>
                            <option value="pdf" <?= $material['tipe_media'] === 'pdf' ? 'selected' : '' ?>>Dokumen PDF (Regulasi / Modul Bacaan)</option>
                            <option value="image" <?= $material['tipe_media'] === 'image' ? 'selected' : '' ?>>Gambar / Infografis Pemilu</option>
                        </select>
                    </div>

                    <!-- Input URL Embed -->
                    <div class="mb-3" id="inputUrlGroup">
                        <label for="source_url" class="form-label fw-semibold">URL Sumber (Embed Link)</label>
                        <input type="url" name="source_url" id="source_url" class="form-control" placeholder="https://www.youtube.com/watch?v=..." value="<?= esc($material['source_url']) ?>">
                        <small class="text-muted">Masukkan tautan video YouTube, embed slide, atau streaming audio.</small>
                    </div>

                    <!-- Input File Upload -->
                    <div class="mb-3" id="inputFileGroup">
                        <label for="file_upload" class="form-label fw-semibold">Ganti File Unggahan (Opsional)</label>
                        <input type="file" name="file_upload" id="file_upload" class="form-control">
                        <?php if (!empty($material['file_path'])): ?>
                            <div class="small text-success mt-1">
                                <i class="fa-solid fa-file-check me-1"></i> File saat ini: <code><?= esc($material['file_path']) ?></code> (Biarkan kosong jika tidak ingin mengganti file).
                            </div>
                        <?php endif; ?>
                        <small class="text-primary d-block mt-1">
                            <i class="fa-solid fa-lightbulb text-warning me-1"></i> <strong>Tips Slide:</strong> Agar slide presentasi langsung tampil per-halaman di browser tanpa terunduh otomatis, unggah slide dalam format <strong>.PDF</strong> (Save As PDF dari PowerPoint) atau gunakan tautan embed Google Slides.
                        </small>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label for="durasi_menit" class="form-label fw-semibold">Estimasi Durasi (Menit)</label>
                            <input type="number" name="durasi_menit" id="durasi_menit" class="form-control" value="<?= esc($material['durasi_menit']) ?>" min="1">
                        </div>
                        <div class="col-md-6">
                            <label for="urutan" class="form-label fw-semibold">Urutan Materi dalam Modul</label>
                            <input type="number" name="urutan" id="urutan" class="form-control" value="<?= esc($material['urutan']) ?>" min="1">
                        </div>
                    </div>

                    <div class="mb-4">
                        <label for="deskripsi" class="form-label fw-semibold">Deskripsi / Poin Penjelasan Materi</label>
                        <textarea name="deskripsi" id="deskripsi" class="form-control" rows="4"><?= esc($material['deskripsi']) ?></textarea>
                    </div>

                    <div class="d-flex justify-content-between align-items-center">
                        <a href="<?= base_url('dashboard/delete-material/' . $material['id']) ?>" class="btn btn-outline-danger" onclick="return confirm('Apakah Anda yakin ingin menghapus materi ini secara permanen?')">
                            <i class="fa-solid fa-trash me-1"></i> Hapus Materi Ini
                        </a>
                        <button type="submit" class="btn btn-primary fw-semibold px-4">
                            <i class="fa-solid fa-save me-1"></i> Simpan Perubahan
                        </button>
                    </div>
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
