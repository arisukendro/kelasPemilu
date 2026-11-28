<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-6 col-lg-5">
            <div class="card p-4 p-md-5 shadow-sm border-0">
                <div class="text-center mb-4">
                    <div class="d-inline-flex p-3 bg-danger bg-opacity-10 text-danger rounded-circle mb-2">
                        <i class="fa-solid fa-lock-open fs-3"></i>
                    </div>
                    <h3 class="fw-bold">Masuk ke Kelas</h3>
                    <p class="text-muted small">Akses modul pembelajaran dan sertifikat Anda</p>
                </div>

                <form action="<?= base_url('auth/login') ?>" method="post">
                    <?= csrf_field() ?>
                    <div class="mb-3">
                        <label for="email" class="form-label fw-semibold">Alamat Email</label>
                        <div class="input-group">
                            <span class="input-group-text bg-white"><i class="fa-solid fa-envelope text-muted"></i></span>
                            <input type="email" name="email" id="email" class="form-control" placeholder="nama@email.com" value="<?= old('email') ?>" required autofocus>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="password" class="form-label fw-semibold">Kata Sandi</label>
                        <div class="input-group">
                            <span class="input-group-text bg-white"><i class="fa-solid fa-key text-muted"></i></span>
                            <input type="password" name="password" id="password" class="form-control" placeholder="••••••••" required>
                            <button class="btn btn-toggle-password" type="button" data-toggle-password="password" aria-label="Tampilkan kata sandi" title="Tampilkan kata sandi">
                                <i class="fa-solid fa-eye text-muted"></i>
                            </button>
                        </div>
                    </div>

                    <!-- CAPTCHA Keamanan -->
                    <div class="mb-4">
                        <label for="captcha" class="form-label fw-semibold d-flex justify-content-between align-items-center mb-1">
                            <span>Kode Keamanan (CAPTCHA)</span>
                            <button type="button" class="btn btn-link btn-sm text-decoration-none p-0 text-danger fw-semibold" id="btnRefreshCaptcha" title="Ganti kode captcha">
                                <i class="fa-solid fa-arrows-rotate me-1"></i> Ganti Kode
                            </button>
                        </label>
                        <div class="d-flex align-items-center gap-2 mb-2">
                            <div class="border rounded p-1 bg-white shadow-sm flex-grow-1 text-center" style="min-height: 52px; display: flex; align-items: center; justify-content: center;">
                                <img src="<?= base_url('auth/captcha') ?>?t=<?= time() ?>" id="captchaImage" alt="Kode Keamanan CAPTCHA" class="img-fluid rounded" style="max-height: 46px; cursor: pointer;" title="Klik gambar untuk ganti kode">
                            </div>
                            <button type="button" class="btn btn-outline-secondary px-3" id="btnRefreshCaptchaIcon" title="Muat ulang kode" style="height: 52px;">
                                <i class="fa-solid fa-arrows-rotate"></i>
                            </button>
                        </div>
                        <div class="input-group">
                            <span class="input-group-text bg-white"><i class="fa-solid fa-shield-halved text-muted"></i></span>
                            <input type="text" name="captcha" id="captcha" class="form-control text-uppercase" placeholder="Ketik kode di atas" maxlength="6" autocomplete="off" required>
                        </div>
                        <div class="form-text small text-muted">Ketik 5 karakter yang tertera pada gambar (tidak sensitif huruf besar/kecil).</div>
                    </div>

                    <button type="submit" class="btn btn-primary w-100 py-2 fw-semibold">
                        <i class="fa-solid fa-arrow-right-to-bracket me-2"></i> Masuk Sekarang
                    </button>
                </form>

                <div class="mt-4 pt-3 border-top text-center small text-muted">
                    Belum memiliki akun? <a href="<?= base_url('auth/register') ?>" class="text-danger fw-semibold text-decoration-none">Daftar Akun Baru</a>
                </div>


            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        var captchaImg = document.getElementById('captchaImage');
        var btnRefresh = document.getElementById('btnRefreshCaptcha');
        var btnRefreshIcon = document.getElementById('btnRefreshCaptchaIcon');

        function refreshCaptcha() {
            if (captchaImg) {
                var icons = document.querySelectorAll('#btnRefreshCaptcha i, #btnRefreshCaptchaIcon i');
                icons.forEach(function (icon) {
                    icon.classList.add('fa-spin');
                });

                var newImg = new Image();
                newImg.onload = function () {
                    captchaImg.src = this.src;
                    icons.forEach(function (icon) {
                        icon.classList.remove('fa-spin');
                    });
                };
                newImg.onerror = function () {
                    icons.forEach(function (icon) {
                        icon.classList.remove('fa-spin');
                    });
                };
                newImg.src = '<?= base_url('auth/captcha') ?>?t=' + Date.now();
            }

            var captchaInput = document.getElementById('captcha');
            if (captchaInput) {
                captchaInput.value = '';
                captchaInput.focus();
            }
        }

        if (btnRefresh) btnRefresh.addEventListener('click', refreshCaptcha);
        if (btnRefreshIcon) btnRefreshIcon.addEventListener('click', refreshCaptcha);
        if (captchaImg) captchaImg.addEventListener('click', refreshCaptcha);
    });
</script>
<?= $this->endSection() ?>
