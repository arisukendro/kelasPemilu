<?php

namespace App\Services;

use App\Models\CertificateModel;
use App\Models\ClassModel;
use App\Models\ModuleModel;
use App\Models\UserModel;
use Dompdf\Dompdf;
use Dompdf\Options;

class CertificatePdfService
{
    /**
     * Dapatkan path absolut ke direktori public (FCPATH) secara andal
     */
    public static function getFcPath(): string
    {
        if (defined('FCPATH')) {
            return FCPATH;
        }
        if (defined('ROOTPATH')) {
            return ROOTPATH . 'public' . DIRECTORY_SEPARATOR;
        }
        return realpath(__DIR__ . '/../../public') . DIRECTORY_SEPARATOR;
    }

    public static function getAppIconBase64(): string
    {
        $w = 48; $h = 48;
        $im = imagecreatetruecolor($w, $h);
        imagesavealpha($im, true);
        $trans = imagecolorallocatealpha($im, 0, 0, 0, 127);
        imagefill($im, 0, 0, $trans);

        $red = imagecolorallocate($im, 220, 38, 38);
        $white = imagecolorallocate($im, 255, 255, 255);

        imagefilledrectangle($im, 4, 4, $w - 5, $h - 5, $red);

        imagesetthickness($im, 4);
        imageline($im, 14, 24, 22, 33, $white);
        imageline($im, 22, 33, 35, 15, $white);

        ob_start();
        imagepng($im);
        $data = ob_get_clean();

        return 'data:image/png;base64,' . base64_encode($data);
    }

    public static function getShieldIconBase64(): string
    {
        $w = 32; $h = 32;
        $im = imagecreatetruecolor($w, $h);
        imagesavealpha($im, true);
        $trans = imagecolorallocatealpha($im, 0, 0, 0, 127);
        imagefill($im, 0, 0, $trans);

        $red = imagecolorallocate($im, 220, 38, 38);
        $white = imagecolorallocate($im, 255, 255, 255);

        $points = [
            16, 2,
            28, 6,
            28, 16,
            16, 29,
            4, 16,
            4, 6
        ];
        imagefilledpolygon($im, $points, $red);

        imagesetthickness($im, 3);
        imageline($im, 10, 16, 14, 21, $white);
        imageline($im, 14, 21, 22, 10, $white);

        ob_start();
        imagepng($im);
        $data = ob_get_clean();

        return 'data:image/png;base64,' . base64_encode($data);
    }

    public static function getWatermarkBase64(): string
    {
        $w = 260; $h = 260;
        $im = imagecreatetruecolor($w, $h);
        imagesavealpha($im, true);
        $trans = imagecolorallocatealpha($im, 0, 0, 0, 127);
        imagefill($im, 0, 0, $trans);

        $softRed = imagecolorallocatealpha($im, 185, 28, 28, 121);
        $softWhite = imagecolorallocatealpha($im, 255, 255, 255, 121);

        imagefilledrectangle($im, 20, 20, $w - 21, $h - 21, $softRed);

        imagesetthickness($im, 20);
        imageline($im, 70, 135, 115, 185, $softWhite);
        imageline($im, 115, 185, 195, 80, $softWhite);

        ob_start();
        imagepng($im);
        $data = ob_get_clean();

        return 'data:image/png;base64,' . base64_encode($data);
    }

    /**
     * Generate berkas PDF statis untuk sertifikat dan simpan ke folder terstruktur:
     * uploads/certificates/{tipe}/{tahun}/{bulan}/sertifikat_{hash}.pdf
     *
     * @param int|array $certificateOrId ID sertifikat atau array record sertifikat
     * @param bool $force Jika true, generate ulang meskipun berkas sudah ada
     * @return string|null Path relatif berkas PDF (misal: uploads/certificates/peserta/2026/11/sertifikat_xxx.pdf)
     */
    public static function generatePdf($certificateOrId, bool $force = false): ?string
    {
        $certModel = new CertificateModel();

        if (is_array($certificateOrId)) {
            $certificate = $certificateOrId;
        } else {
            $certificate = $certModel->find((int)$certificateOrId);
        }

        if (!$certificate) {
            log_message('error', '[CertificatePdfService] Sertifikat ID tidak ditemukan: ' . json_encode($certificateOrId));
            return null;
        }

        $fcPath = self::getFcPath();

        // Cek jika berkas sudah ada sebelumnya dan tidak dipaksa regenerate
        if (!$force && !empty($certificate['file_pdf'])) {
            $existingPath = $fcPath . ltrim($certificate['file_pdf'], '/\\');
            if (file_exists($existingPath) && filesize($existingPath) > 1000) {
                return $certificate['file_pdf'];
            }
        }

        try {
            $userModel = new UserModel();
            $classModel = new ClassModel();
            $moduleModel = new ModuleModel();

            $user = $userModel->find($certificate['user_id']);
            $class = $classModel->find($certificate['class_id']);
            $modules = $moduleModel->getModulesWithMaterials($certificate['class_id']);

            $isInstructor = (($certificate['tipe_sertifikat'] ?? 'peserta') === 'pengajar');

            // Format Tanggal Indonesia
            $indoMonths = [
                1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
                5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
                9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'
            ];
            $formatTglIndo = function ($dateStr) use ($indoMonths) {
                if (empty($dateStr)) return '';
                $t = strtotime($dateStr);
                return date('j', $t) . ' ' . $indoMonths[(int)date('n', $t)] . ' ' . date('Y', $t);
            };

            $tglTerbitIndo = $formatTglIndo($certificate['tgl_terbit'] ?? date('Y-m-d'));

            // Konversi Gambar Stempel ke Data URI Base64 (Aman & Mandiri)
            $stampBase64 = null;
            if (!empty($certificate['signer_stamp'])) {
                $stampPath = $fcPath . ltrim($certificate['signer_stamp'], '/\\');
                if (file_exists($stampPath)) {
                    $mime = mime_content_type($stampPath) ?: 'image/png';
                    $stampBase64 = 'data:' . $mime . ';base64,' . base64_encode(file_get_contents($stampPath));
                }
            }

            // Konversi Gambar Tanda Tangan ke Data URI Base64
            $sigBase64 = null;
            if (!empty($certificate['signer_signature']) && ($certificate['signature_type'] ?? 'upload') === 'upload') {
                $sigPath = $fcPath . ltrim($certificate['signer_signature'], '/\\');
                if (file_exists($sigPath)) {
                    $mime = mime_content_type($sigPath) ?: 'image/png';
                    $sigBase64 = 'data:' . $mime . ';base64,' . base64_encode(file_get_contents($sigPath));
                }
            }

            // Dapatkan Gambar QR Code Verifikasi (Disimpan sebagai Base64)
            $qrBase64 = null;
            $verifyUrl = base_url('verifikasi?nomor=' . urlencode($certificate['nomor_sertifikat']));
            $qrApiUrl = 'https://api.qrserver.com/v1/create-qr-code/?size=110x110&margin=0&data=' . urlencode($verifyUrl);

            // Coba ambil QR image via curl/file_get_contents dengan timeout cepat
            $ctx = stream_context_create([
                'http' => ['timeout' => 3],
                'ssl'  => ['verify_peer' => false, 'verify_peer_name' => false]
            ]);
            $qrContent = @file_get_contents($qrApiUrl, false, $ctx);
            if ($qrContent) {
                $qrBase64 = 'data:image/png;base64,' . base64_encode($qrContent);
            }

            // Generate App Icon, Shield Icon, and Watermark Base64
            $appIconBase64 = self::getAppIconBase64();
            $shieldIconBase64 = self::getShieldIconBase64();
            $watermarkBase64 = self::getWatermarkBase64();

            // Siapkan Data Tampilan
            $viewData = [
                'title'             => ($isInstructor ? 'Sertifikat Penghargaan' : 'Sertifikat Kelulusan') . ' - ' . ($user['nama_lengkap'] ?? 'Peserta'),
                'certificate'       => $certificate,
                'isInstructor'      => $isInstructor,
                'recipientName'     => $user['nama_lengkap'] ?? 'Peserta Terdaftar',
                'recipientInstansi' => $user['instansi'] ?? '',
                'recipientKategori' => $user['kategori_peserta'] ?? '',
                'user'              => $user,
                'peranPengajar'     => $certificate['peran_pengajar'] ?: 'Narasumber / Pengampu',
                'class'             => $class ?: ['judul' => 'Kelas Kepemiluan', 'level' => 'Umum'],
                'modules'           => $modules ?: [],
                'signerName'        => $certificate['signer_name'] ?? 'Dr. Budi Santoso, M.Si.',
                'signerPosition'    => $certificate['signer_position'] ?? 'Ketua Komisi Pemilihan Umum',
                'signerPosition2'   => $certificate['signer_position_line2'] ?? 'Kabupaten Cilacap',
                'signerNip'         => $certificate['signer_nip'] ?? '',
                'signerCity'        => $certificate['signer_city'] ?? 'Cilacap',
                'signatureType'     => $certificate['signature_type'] ?? 'upload',
                'stampOffsetX'      => (int)($certificate['stamp_offset_x'] ?? 0),
                'stampBase64'       => $stampBase64,
                'sigBase64'         => $sigBase64,
                'qrBase64'          => $qrBase64,
                'appIconBase64'     => $appIconBase64,
                'shieldIconBase64'  => $shieldIconBase64,
                'watermarkBase64'   => $watermarkBase64,
                'formatTglIndo'     => $formatTglIndo,
                'tglTerbitIndo'     => $tglTerbitIndo,
            ];

            // Render Template HTML PDF
            $html = view('certificates/pdf_template', $viewData);

            // Inisialisasi Dompdf
            $options = new Options();
            $options->set('isRemoteEnabled', true);
            $options->set('isHtml5ParserEnabled', true);
            $options->set('defaultFont', 'Helvetica');
            $options->set('dpi', 150);

            $dompdf = new Dompdf($options);
            $dompdf->loadHtml($html);
            $dompdf->setPaper('A4', 'landscape');
            $dompdf->render();

            $pdfOutput = $dompdf->output();
            if (empty($pdfOutput)) {
                throw new \RuntimeException('Gagal menghasilkan buffer binary PDF.');
            }

            // Struktur Folder Penyimpanan: uploads/certificates/{tipe}/{tahun}/{bulan}/
            $type = $isInstructor ? 'pengajar' : 'peserta';
            $issueTime = !empty($certificate['tgl_terbit']) ? strtotime($certificate['tgl_terbit']) : time();
            $year = date('Y', $issueTime);
            $month = date('m', $issueTime);

            $relativeDir = 'uploads/certificates/' . $type . '/' . $year . '/' . $month . '/';
            $absoluteDir = $fcPath . $relativeDir;

            if (!is_dir($absoluteDir)) {
                mkdir($absoluteDir, 0775, true);
            }

            $cleanNomor = preg_replace('/[^a-zA-Z0-9_-]/', '_', $certificate['nomor_sertifikat']);
            $fileName = 'sertifikat_' . $cleanNomor . '.pdf';
            $absoluteFilePath = $absoluteDir . $fileName;
            $relativeFilePath = $relativeDir . $fileName;

            file_put_contents($absoluteFilePath, $pdfOutput);

            // Update ke database
            $certModel->update($certificate['id'], [
                'file_pdf' => $relativeFilePath
            ]);

            return $relativeFilePath;
        } catch (\Throwable $e) {
            log_message('error', '[CertificatePdfService] Gagal generate PDF sertifikat #' . ($certificate['id'] ?? '?') . ': ' . $e->getMessage() . "\n" . $e->getTraceAsString());
            return null;
        }
    }

    /**
     * Dapatkan path fisik berkas PDF yang valid (menghasilkan berkas jika belum ada)
     */
    public static function getPdfPath($certificateOrId): ?string
    {
        return self::generatePdf($certificateOrId, false);
    }
}
