<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="text-center mb-4">
                <div class="d-inline-flex p-3 bg-danger bg-opacity-10 text-danger rounded-circle mb-2">
                    <i class="fa-solid fa-qrcode fs-2"></i>
                </div>
                <h3 class="fw-bold">Verifikasi Keaslian Sertifikat</h3>
                <p class="text-muted small mb-0">Validasi kredensial kelulusan peserta &amp; sertifikat narasumber Kelas Pemilu KPU Kabupaten Cilacap</p>
            </div>

            <!-- Box Input Pencarian & Tombol Kamera -->
            <div class="card p-4 border-0 shadow-sm mb-4 rounded-4">
                <form action="<?= base_url('verifikasi') ?>" method="get" id="verifyForm">
                    <label class="form-label fw-semibold text-dark">
                        <i class="fa-solid fa-magnifying-glass text-danger me-1"></i> Masukkan Nomor Sertifikat:
                    </label>
                    <div class="input-group mb-3">
                        <input type="text" name="nomor" id="inputNomorSertifikat" class="form-control" placeholder="Contoh: 001/KP.01-DASAR/3301/XI/2026" value="<?= esc($query ?? '') ?>" required>
                        <button type="submit" class="btn btn-primary fw-semibold px-4">
                            <i class="fa-solid fa-search me-1"></i> Periksa
                        </button>
                    </div>
                </form>

                <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 pt-2 border-top">
                    <div class="small text-muted">
                        <i class="fa-solid fa-circle-info me-1 text-primary"></i> Anda dapat mengetik manual atau memindai langsung menggunakan kamera perangkat.
                    </div>
                    <div>
                        <button type="button" class="btn btn-danger fw-semibold shadow-sm" id="btnToggleScanner">
                            <i class="fa-solid fa-camera me-1"></i> Pindai Barcode / Scan QR
                        </button>
                    </div>
                </div>
            </div>

            <!-- Kamera Scanner Container (Muncul saat tombol diklik) -->
            <div class="card border-0 shadow-sm mb-4 rounded-4 overflow-hidden" id="scannerCard" style="display: none;">
                <div class="card-header bg-dark text-white p-3 d-flex justify-content-between align-items-center">
                    <div class="fw-semibold small d-flex align-items-center gap-2">
                        <i class="fa-solid fa-camera text-danger fs-5"></i>
                        <span>Pemindai QR Code Kamera</span>
                    </div>
                    <button type="button" class="btn btn-sm btn-outline-light py-0 px-2" id="btnCloseScanner" title="Tutup Kamera">
                        <i class="fa-solid fa-xmark"></i> Tutup
                    </button>
                </div>
                <div class="card-body p-4 text-center bg-light">
                    <!-- Dropdown Pilihan Kamera jika perangkat memiliki lebih dari 1 kamera -->
                    <div class="row justify-content-center mb-3" id="cameraSelectRow" style="display: none;">
                        <div class="col-md-8 col-lg-6">
                            <div class="input-group input-group-sm">
                                <span class="input-group-text bg-white"><i class="fa-solid fa-video"></i></span>
                                <select class="form-select" id="cameraSelect">
                                    <option value="">Memuat pilihan kamera...</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <!-- Area Viewfinder Kamera -->
                    <div class="position-relative d-inline-block w-100" style="max-width: 480px;">
                        <div id="qr-reader" class="rounded-3 overflow-hidden border bg-black shadow-sm" style="min-height: 280px;"></div>
                        <div id="scannerStatusMessage" class="small text-muted mt-2">
                            Arahkan kamera ke QR Code yang tertera pada sertifikat fisik atau digital.
                        </div>
                    </div>

                    <!-- Opsi Unggah Gambar QR Code -->
                    <div class="mt-3 pt-3 border-top">
                        <div class="small text-muted mb-2">Atau jika kamera tidak dapat diakses, unggah file foto/screenshot QR Code:</div>
                        <div class="d-inline-block" style="max-width: 350px; width: 100%;">
                            <input type="file" id="qrFileInput" accept="image/*" class="form-control form-control-sm">
                        </div>
                    </div>
                </div>
            </div>

            <!-- Result Box -->
            <?php if (!empty($query)): ?>
                <?php if ($certificate): ?>
                    <div class="card p-4 border-0 shadow-sm border-start border-4 border-success rounded-4">
                        <div class="d-flex align-items-center gap-3 mb-3">
                            <div class="p-3 bg-success bg-opacity-10 text-success rounded-circle">
                                <i class="fa-solid fa-shield-check fs-2"></i>
                            </div>
                            <div>
                                <span class="badge bg-success mb-1">TERVERIFIKASI ASLI</span>
                                <h5 class="fw-bold mb-0 text-success">
                                    <?= !empty($isInstructor) ? 'Sertifikat Penghargaan Narasumber Resmi' : 'Sertifikat Kelulusan Resmi & Sah' ?>
                                </h5>
                            </div>
                        </div>

                        <div class="table-responsive">
                            <table class="table table-sm table-borderless mb-0">
                                <tr>
                                    <td class="text-muted" style="width: 170px;">Jenis Sertifikat:</td>
                                    <td class="fw-bold text-danger">
                                        <?= !empty($isInstructor) ? 'Sertifikat Penghargaan Tenaga Pengajar' : 'Sertifikat Kelulusan Peserta' ?>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="text-muted">Nomor Sertifikat:</td>
                                    <td class="fw-bold text-dark font-monospace"><?= esc($certificate['nomor_sertifikat']) ?></td>
                                </tr>
                                <tr>
                                    <td class="text-muted">Nama Penerima:</td>
                                    <td class="fw-bold fs-6 text-dark"><?= esc(format_nama_gelar($student['nama_lengkap'])) ?></td>
                                </tr>
                                <?php if (!empty($isInstructor)): ?>
                                    <tr>
                                        <td class="text-muted">Peran Narasumber:</td>
                                        <td><span class="badge bg-danger"><?= esc($certificate['peran_pengajar'] ?: 'Narasumber') ?></span></td>
                                    </tr>
                                <?php endif; ?>
                                <tr>
                                    <td class="text-muted">Asal Instansi:</td>
                                    <td><?= esc($student['instansi'] ?: '-') ?> <?= !empty($student['kategori_peserta']) ? '(' . ucfirst(str_replace('_', ' ', $student['kategori_peserta'])) . ')' : '' ?></td>
                                </tr>
                                <tr>
                                    <td class="text-muted"><?= !empty($isInstructor) ? 'Kelas yang Diampu:' : 'Program Kelas:' ?></td>
                                    <td class="fw-semibold text-danger"><?= esc($class['judul']) ?></td>
                                </tr>
                                <tr>
                                    <td class="text-muted">Tanggal Terbit:</td>
                                    <td><?= date('d F Y', strtotime($certificate['tgl_terbit'])) ?></td>
                                </tr>
                                <tr>
                                    <td class="text-muted">Penandatangan Resmi:</td>
                                    <td class="text-dark fw-semibold"><?= esc($signerName ?? 'Ketua KPU') ?> <span class="text-muted small">(<?= esc($signerPosition ?? 'Ketua KPU') ?><?= !empty($signerPosition2) ? ' ' . esc($signerPosition2) : '' ?>)</span></td>
                                </tr>
                                <tr>
                                    <td class="text-muted">Status Keabsahan:</td>
                                    <td>
                                        <span class="badge bg-success">
                                            <?= !empty($isInstructor) ? 'Narasumber Sah & Terverifikasi' : 'Lulus Resmi' ?>
                                        </span>
                                    </td>
                                </tr>
                            </table>
                        </div>

                        <div class="mt-4 pt-3 border-top d-flex flex-wrap justify-content-between align-items-center gap-2">
                            <div>
                                <?php if (!empty($certificate['file_pdf'])): ?>
                                    <a href="<?= base_url(esc($certificate['file_pdf'])) ?>" target="_blank" class="btn btn-sm btn-success fw-bold shadow-sm">
                                        <i class="fa-solid fa-file-pdf me-1"></i> Unduh Berkas PDF Resmi (Arsip)
                                    </a>
                                <?php endif; ?>
                            </div>
                            <div>
                                <a href="<?= base_url('certificate/view/' . $certificate['id']) ?>" class="btn btn-sm btn-outline-danger fw-semibold" target="_blank">
                                    <i class="fa-solid fa-eye me-1"></i> Tinjau Tampilan Sertifikat Lengkap
                                </a>
                            </div>
                        </div>
                    </div>
                <?php else: ?>
                    <div class="card p-4 border-0 shadow-sm border-start border-4 border-danger text-center rounded-4">
                        <div class="p-3 bg-danger bg-opacity-10 text-danger rounded-circle d-inline-flex mx-auto mb-2">
                            <i class="fa-solid fa-triangle-exclamation fs-2"></i>
                        </div>
                        <h5 class="fw-bold text-danger mb-1">Sertifikat Tidak Ditemukan</h5>
                        <p class="small text-muted mb-0">Nomor sertifikat "<strong><?= esc($query) ?></strong>" tidak terdaftar di pangkalan data resmi Kelas Pemilu KPU Kabupaten Cilacap.</p>
                    </div>
                <?php endif; ?>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- Library Html5-Qrcode untuk Scan Barcode/QR Kamera -->
<script src="<?= base_url('assets/js/html5-qrcode.min.js') ?>"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    var html5QrCode = null;
    var isScanning = false;
    var btnToggleScanner = document.getElementById('btnToggleScanner');
    var btnCloseScanner = document.getElementById('btnCloseScanner');
    var scannerCard = document.getElementById('scannerCard');
    var cameraSelectRow = document.getElementById('cameraSelectRow');
    var cameraSelect = document.getElementById('cameraSelect');
    var qrFileInput = document.getElementById('qrFileInput');
    var statusMsg = document.getElementById('scannerStatusMessage');

    // Suara notifikasi singkat saat berhasil scan (Web Audio API synthetic beep)
    function playBeep() {
        try {
            var audioCtx = new (window.AudioContext || window.webkitAudioContext)();
            var osc = audioCtx.createOscillator();
            var gain = audioCtx.createGain();
            osc.connect(gain);
            gain.connect(audioCtx.destination);
            osc.type = 'sine';
            osc.frequency.setValueAtTime(880, audioCtx.currentTime); // 880Hz (A5)
            gain.gain.setValueAtTime(0.2, audioCtx.currentTime);
            gain.gain.exponentialRampToValueAtTime(0.0001, audioCtx.currentTime + 0.25);
            osc.start();
            osc.stop(audioCtx.currentTime + 0.25);
        } catch (e) {}
    }

    // Handler ketika QR / Barcode berhasil terbaca
    function onScanSuccess(decodedText) {
        playBeep();
        if (statusMsg) {
            statusMsg.innerHTML = '<span class="text-success fw-bold"><i class="fa-solid fa-circle-check me-1"></i> QR Berhasil Dibaca! Mengalihkan...</span>';
        }
        stopScanner().then(function () {
            processDecodedResult(decodedText);
        });
    }

    function processDecodedResult(text) {
        text = text.trim();

        // 1. Jika URL dengan query param ?nomor=
        var urlMatch = text.match(/[?&]nomor=([^&#]*)/);
        if (urlMatch && urlMatch[1]) {
            var extractedNomor = decodeURIComponent(urlMatch[1]);
            document.getElementById('inputNomorSertifikat').value = extractedNomor;
            document.getElementById('verifyForm').submit();
            return;
        }

        // 2. Jika URL dengan segment /verifikasi/...
        var verifIdx = text.indexOf('/verifikasi/');
        if (verifIdx !== -1) {
            var afterVerif = text.substring(verifIdx + '/verifikasi/'.length);
            if (afterVerif) {
                document.getElementById('inputNomorSertifikat').value = decodeURIComponent(afterVerif);
                document.getElementById('verifyForm').submit();
                return;
            }
        }

        // 3. Jika URL domain lain
        if (text.startsWith('http://') || text.startsWith('https://')) {
            try {
                var urlObj = new URL(text);
                var paramNomor = urlObj.searchParams.get('nomor');
                if (paramNomor) {
                    document.getElementById('inputNomorSertifikat').value = paramNomor;
                    document.getElementById('verifyForm').submit();
                    return;
                }
            } catch (e) {}
        }

        // 4. Plain text nomor sertifikat
        document.getElementById('inputNomorSertifikat').value = text;
        document.getElementById('verifyForm').submit();
    }

    function startScanner(cameraId) {
        if (!html5QrCode) {
            html5QrCode = new Html5Qrcode('qr-reader');
        }

        var config = {
            fps: 10,
            qrbox: { width: 250, height: 250 },
            aspectRatio: 1.0
        };

        var cameraConfig = cameraId ? { deviceId: { exact: cameraId } } : { facingMode: "environment" };

        if (statusMsg) {
            statusMsg.innerHTML = '<span class="text-primary"><i class="fa-solid fa-spinner fa-spin me-1"></i> Mengaktifkan kamera...</span>';
        }

        html5QrCode.start(cameraConfig, config, onScanSuccess)
            .then(function () {
                isScanning = true;
                if (statusMsg) {
                    statusMsg.innerHTML = '<span class="text-muted"><i class="fa-solid fa-expand me-1 text-danger"></i> Arahkan QR Code tepat ke dalam kotak bidik.</span>';
                }
            })
            .catch(function (err) {
                isScanning = false;
                if (statusMsg) {
                    statusMsg.innerHTML = '<span class="text-danger"><i class="fa-solid fa-triangle-exclamation me-1"></i> Tidak dapat mengakses kamera: ' + (err.message || err) + '. Pastikan izin kamera telah diberikan atau gunakan opsi unggah file foto di bawah.</span>';
                }
            });
    }

    function stopScanner() {
        if (html5QrCode && isScanning) {
            return html5QrCode.stop().then(function () {
                isScanning = false;
            }).catch(function () {
                isScanning = false;
            });
        }
        return Promise.resolve();
    }

    // Toggle Tombol Kamera
    if (btnToggleScanner) {
        btnToggleScanner.addEventListener('click', function () {
            if (scannerCard.style.display === 'none') {
                scannerCard.style.display = 'block';
                scannerCard.scrollIntoView({ behavior: 'smooth', block: 'nearest' });

                // Dapatkan daftar kamera perangkat
                Html5Qrcode.getCameras().then(function (devices) {
                    if (devices && devices.length) {
                        if (devices.length > 1) {
                            cameraSelectRow.style.display = 'flex';
                            cameraSelect.innerHTML = '';
                            devices.forEach(function (device, index) {
                                var opt = document.createElement('option');
                                opt.value = device.id;
                                opt.text = device.label || ('Kamera ' + (index + 1));
                                cameraSelect.appendChild(opt);
                            });

                            cameraSelect.onchange = function () {
                                stopScanner().then(function () {
                                    startScanner(cameraSelect.value);
                                });
                            };
                        }
                        startScanner(devices[0].id);
                    } else {
                        startScanner(null);
                    }
                }).catch(function () {
                    startScanner(null);
                });
            } else {
                stopScanner().then(function () {
                    scannerCard.style.display = 'none';
                });
            }
        });
    }

    if (btnCloseScanner) {
        btnCloseScanner.addEventListener('click', function () {
            stopScanner().then(function () {
                scannerCard.style.display = 'none';
            });
        });
    }

    // Pindai dari File Gambar
    if (qrFileInput) {
        qrFileInput.addEventListener('change', function (e) {
            if (e.target.files.length === 0) return;
            var file = e.target.files[0];

            if (!html5QrCode) {
                html5QrCode = new Html5Qrcode('qr-reader');
            }

            if (statusMsg) {
                statusMsg.innerHTML = '<span class="text-primary"><i class="fa-solid fa-spinner fa-spin me-1"></i> Membaca file gambar...</span>';
            }

            stopScanner().then(function () {
                return html5QrCode.scanFile(file, true);
            }).then(function (decodedText) {
                onScanSuccess(decodedText);
            }).catch(function (err) {
                if (statusMsg) {
                    statusMsg.innerHTML = '<span class="text-danger"><i class="fa-solid fa-circle-xmark me-1"></i> Tidak ditemukan QR Code yang valid pada file gambar ini. Silakan coba file lain.</span>';
                }
            });
        });
    }
});
</script>
<?= $this->endSection() ?>
