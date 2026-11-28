<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-6 col-lg-5">
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                <div class="card-header bg-white border-bottom p-4 text-center">
                    <div class="d-inline-flex align-items-center justify-content-center bg-danger bg-opacity-10 text-danger rounded-circle mb-3" style="width: 56px; height: 56px;">
                        <i class="fa-solid fa-key fs-4"></i>
                    </div>
                    <h4 class="fw-bold mb-1">Ganti Kata Sandi</h4>
                    <p class="text-muted small mb-0">Perbarui kata sandi akun Anda untuk menjaga keamanan akses</p>
                </div>
                <div class="card-body p-4">
                    <?php if (session()->getFlashdata('errors')): ?>
                        <div class="alert alert-danger py-2 small">
                            <ul class="mb-0 ps-3">
                                <?php foreach (session()->getFlashdata('errors') as $err): ?>
                                    <li><?= esc($err) ?></li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    <?php endif; ?>

                    <form action="<?= base_url('auth/change-password') ?>" method="post">
                        <?= csrf_field() ?>

                        <div class="mb-3">
                            <label for="current_password" class="form-label small fw-bold">Kata Sandi Saat Ini</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-end-0 text-muted"><i class="fa-solid fa-lock"></i></span>
                                <input type="password" name="current_password" id="current_password" class="form-control border-start-0 border-end-0" placeholder="Masukkan kata sandi lama Anda" required autocomplete="current-password">
                                <button class="btn btn-outline-secondary btn-toggle-password" type="button" data-toggle-password="current_password" title="Tampilkan kata sandi">
                                    <i class="fa-solid fa-eye"></i>
                                </button>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="new_password" class="form-label small fw-bold">Kata Sandi Baru</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-end-0 text-muted"><i class="fa-solid fa-shield-halved"></i></span>
                                <input type="password" name="new_password" id="new_password" class="form-control border-start-0 border-end-0" placeholder="Minimal 6 karakter" required autocomplete="new-password">
                                <button class="btn btn-outline-secondary btn-toggle-password" type="button" data-toggle-password="new_password" title="Tampilkan kata sandi">
                                    <i class="fa-solid fa-eye"></i>
                                </button>
                            </div>
                            <div class="form-text small text-muted">Gunakan kombinasi huruf, angka, dan simbol agar lebih kuat.</div>
                        </div>

                        <div class="mb-4">
                            <label for="confirm_password" class="form-label small fw-bold">Konfirmasi Kata Sandi Baru</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-end-0 text-muted"><i class="fa-solid fa-circle-check"></i></span>
                                <input type="password" name="confirm_password" id="confirm_password" class="form-control border-start-0 border-end-0" placeholder="Ulangi kata sandi baru" required autocomplete="new-password">
                                <button class="btn btn-outline-secondary btn-toggle-password" type="button" data-toggle-password="confirm_password" title="Tampilkan kata sandi">
                                    <i class="fa-solid fa-eye"></i>
                                </button>
                            </div>
                        </div>

                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-danger py-2 fw-semibold shadow-sm">
                                <i class="fa-solid fa-floppy-disk me-1"></i> Simpan Kata Sandi
                            </button>
                            <a href="<?= base_url('dashboard') ?>" class="btn btn-light py-2 text-secondary">
                                <i class="fa-solid fa-arrow-left me-1"></i> Kembali ke Dashboard
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
