<?php

namespace App\Models;

use CodeIgniter\Model;

class CertificateModel extends Model
{
    protected $table            = 'certificates';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $protectFields    = true;
    protected $allowedFields    = [
        'nomor_sertifikat',
        'enrollment_id',
        'user_id',
        'class_id',
        'tipe_sertifikat',
        'peran_pengajar',
        'signer_name',
        'signer_position',
        'signer_position_line2',
        'signer_nip',
        'signer_city',
        'signer_signature',
        'signature_type',
        'signer_stamp',
        'stamp_size',
        'sig_size',
        'stamp_offset_x',
        'hash_verifikasi',
        'file_pdf',
        'tgl_terbit',
        'created_at',
    ];

    public function __construct()
    {
        parent::__construct();
        $this->ensureSchema();
    }

    protected function ensureSchema(): void
    {
        try {
            $db = \Config\Database::connect();
            $fields = $db->getFieldNames($this->table);

            if (!in_array('tipe_sertifikat', $fields)) {
                $db->query("ALTER TABLE `{$this->table}` ADD COLUMN `tipe_sertifikat` ENUM('peserta', 'pengajar') NOT NULL DEFAULT 'peserta' AFTER `class_id`");
            }
            if (!in_array('peran_pengajar', $fields)) {
                $db->query("ALTER TABLE `{$this->table}` ADD COLUMN `peran_pengajar` VARCHAR(100) NULL AFTER `tipe_sertifikat`");
            }
            if (!in_array('signer_name', $fields)) {
                $db->query("ALTER TABLE `{$this->table}` ADD COLUMN `signer_name` VARCHAR(150) NULL AFTER `peran_pengajar`");
            }
            if (!in_array('signer_position', $fields)) {
                $db->query("ALTER TABLE `{$this->table}` ADD COLUMN `signer_position` VARCHAR(255) NULL AFTER `signer_name`");
            }
            if (!in_array('signer_position_line2', $fields)) {
                $db->query("ALTER TABLE `{$this->table}` ADD COLUMN `signer_position_line2` VARCHAR(255) NULL AFTER `signer_position`");
            }
            if (!in_array('signer_nip', $fields)) {
                $db->query("ALTER TABLE `{$this->table}` ADD COLUMN `signer_nip` VARCHAR(50) NULL AFTER `signer_position_line2`");
            }
            if (!in_array('signer_city', $fields)) {
                $db->query("ALTER TABLE `{$this->table}` ADD COLUMN `signer_city` VARCHAR(100) NULL AFTER `signer_nip`");
            }
            if (!in_array('signer_signature', $fields)) {
                $db->query("ALTER TABLE `{$this->table}` ADD COLUMN `signer_signature` VARCHAR(255) NULL AFTER `signer_city`");
            }
            if (!in_array('signature_type', $fields)) {
                $db->query("ALTER TABLE `{$this->table}` ADD COLUMN `signature_type` VARCHAR(50) NULL AFTER `signer_signature`");
            }
            if (!in_array('signer_stamp', $fields)) {
                $db->query("ALTER TABLE `{$this->table}` ADD COLUMN `signer_stamp` VARCHAR(255) NULL AFTER `signature_type`");
            }
            if (!in_array('stamp_size', $fields)) {
                $db->query("ALTER TABLE `{$this->table}` ADD COLUMN `stamp_size` INT NULL AFTER `signer_stamp`");
            }
            if (!in_array('sig_size', $fields)) {
                $db->query("ALTER TABLE `{$this->table}` ADD COLUMN `sig_size` INT NULL AFTER `stamp_size`");
            }
            if (!in_array('stamp_offset_x', $fields)) {
                $db->query("ALTER TABLE `{$this->table}` ADD COLUMN `stamp_offset_x` INT NULL AFTER `sig_size`");
            }

            // Pastikan enrollment_id nullable
            $db->query("ALTER TABLE `{$this->table}` MODIFY `enrollment_id` INT NULL");

            // Backfill data penandatangan permanen untuk sertifikat yang sudah terbit sebelumnya
            $settingModel = new SettingModel();
            $curSignerName = $settingModel->getSetting('certificate_signer_name', 'Dr. Budi Santoso, M.Si.');
            $curSignerPos = $settingModel->getSetting('certificate_signer_position', 'Ketua Komisi Pemilihan Umum');
            $curSignerPos2 = $settingModel->getSetting('certificate_signer_position_line2', 'Kabupaten Cilacap');
            $curSignerNip = $settingModel->getSetting('certificate_signer_nip', '');
            $curSignerCity = $settingModel->getSetting('certificate_city', 'Cilacap');
            $curSignerSig = $settingModel->getSetting('certificate_signer_signature', '');
            $curSigType = $settingModel->getSetting('certificate_signature_type', 'upload');
            $curSignerStamp = $settingModel->getSetting('certificate_signer_stamp', '');
            $curStampSize = (int)$settingModel->getSetting('certificate_stamp_size', 85);
            $curSigSize = (int)$settingModel->getSetting('certificate_sig_size', 65);
            $curStampOffsetX = (int)$settingModel->getSetting('certificate_stamp_offset_x', 0);

            $db->table($this->table)->where('signer_name IS NULL')->update([
                'signer_name'           => $curSignerName,
                'signer_position'       => $curSignerPos,
                'signer_position_line2' => $curSignerPos2,
                'signer_nip'            => $curSignerNip,
                'signer_city'           => $curSignerCity,
                'signer_signature'      => $curSignerSig,
                'signature_type'        => $curSigType,
                'signer_stamp'          => $curSignerStamp,
                'stamp_size'            => $curStampSize,
                'sig_size'              => $curSigSize,
                'stamp_offset_x'        => $curStampOffsetX,
            ]);
        } catch (\Throwable $e) {
            log_message('error', 'Error ensuring certificates schema: ' . $e->getMessage());
        }
    }

    /**
     * Format nomor sertifikat berdasarkan template nomenklatur
     */
    public static function renderNumberTemplate($template, $sequenceNumber, $class = [], $issueDate = null)
    {
        $timestamp = $issueDate ? strtotime($issueDate) : time();
        if (!$timestamp) $timestamp = time();

        $monthNum = (int) date('n', $timestamp);
        $romanMonths = [
            1 => 'I', 2 => 'II', 3 => 'III', 4 => 'IV', 5 => 'V', 6 => 'VI',
            7 => 'VII', 8 => 'VIII', 9 => 'IX', 10 => 'X', 11 => 'XI', 12 => 'XII'
        ];
        $monthRoman = $romanMonths[$monthNum] ?? 'I';

        $seq = (int) $sequenceNumber;
        $classCode = !empty($class['kode_kelas']) ? $class['kode_kelas'] : 'KP';

        $search = [
            '{NO}',
            '{NOMOR}',
            '{NO_2}',
            '{NOMOR_2}',
            '{NO_3}',
            '{NOMOR_3}',
            '{NO_4}',
            '{NOMOR_4}',
            '{NO_5}',
            '{NOMOR_5}',
            '{BULAN}',
            '{MM}',
            '{BULAN_ANGKA}',
            '{M}',
            '{ROMAWI}',
            '{BULAN_ROMAWI}',
            '{TAHUN}',
            '{YYYY}',
            '{YY}',
            '{TANGGAL}',
            '{DD}',
            '{KODE_KELAS}',
            '{CLASS_ID}',
        ];

        $replace = [
            (string) $seq,
            (string) $seq,
            sprintf('%02d', $seq),
            sprintf('%02d', $seq),
            sprintf('%03d', $seq),
            sprintf('%03d', $seq),
            sprintf('%04d', $seq),
            sprintf('%04d', $seq),
            sprintf('%05d', $seq),
            sprintf('%05d', $seq),
            date('m', $timestamp),
            date('m', $timestamp),
            (string) $monthNum,
            (string) $monthNum,
            $monthRoman,
            $monthRoman,
            date('Y', $timestamp),
            date('Y', $timestamp),
            date('y', $timestamp),
            date('d', $timestamp),
            date('d', $timestamp),
            $classCode,
            !empty($class['id']) ? (string) $class['id'] : '1',
        ];

        return str_replace($search, $replace, $template);
    }

    /**
     * Hitung nomor sertifikat berikutnya sesuai pengaturan kelas / global
     */
    public function generateFormattedNumber($class, $issueDate = null)
    {
        $settingModel = new SettingModel();

        // 1. Format template (Prioritas: format di kelas -> setting default global -> fallback baku)
        $template = !empty($class['format_nomor_sertifikat']) 
            ? trim($class['format_nomor_sertifikat']) 
            : $settingModel->getSetting('certificate_format_default', '{NO_3}/PP.05.1-Pu/3301/{ROMAWI}/{TAHUN}');

        if (empty($template)) {
            $template = '{NO_3}/PP.05.1-Pu/3301/{ROMAWI}/{TAHUN}';
        }

        // 2. Nomor awal / urutan
        $startNumber = !empty($class['nomor_awal_sertifikat']) 
            ? (int) $class['nomor_awal_sertifikat'] 
            : (int) $settingModel->getSetting('certificate_start_number_default', 1);

        if ($startNumber < 1) {
            $startNumber = 1;
        }

        // 3. Hitung jumlah sertifikat yang sudah terbit di kelas ini
        $existingCount = $this->where('class_id', $class['id'])->countAllResults();
        $sequenceNumber = $startNumber + $existingCount;

        return self::renderNumberTemplate($template, $sequenceNumber, $class, $issueDate);
    }

    public function generateCertificate($enrollmentId)
    {
        $enrollmentModel = new EnrollmentModel();
        $enrollment = $enrollmentModel->find($enrollmentId);
        if (!$enrollment) return null;

        // Cek jika sertifikat sudah ada
        $existing = $this->where('enrollment_id', $enrollmentId)->first();
        if ($existing) return $existing;

        $classModel = new ClassModel();
        $class = $classModel->find($enrollment['class_id']);

        $userModel = new UserModel();
        $user = $userModel->find($enrollment['user_id']);

        // Generate nomor sertifikat sesuai nomenklatur
        $certNo = $this->generateFormattedNumber($class);
        $hash = hash('sha256', $certNo . '|' . $user['id'] . '|' . $class['id'] . '|' . time());

        // Snapshot data penandatangan resmi saat ini agar sertifikat bersifat permanen/kebal perubahan setting di masa depan
        $settingModel = new SettingModel();
        $signerName = $settingModel->getSetting('certificate_signer_name', 'Dr. Budi Santoso, M.Si.');
        $signerPosition = $settingModel->getSetting('certificate_signer_position', 'Ketua Komisi Pemilihan Umum');
        $signerPosition2 = $settingModel->getSetting('certificate_signer_position_line2', 'Kabupaten Cilacap');
        $signerNip = $settingModel->getSetting('certificate_signer_nip', '');
        $signerCity = $settingModel->getSetting('certificate_city', 'Cilacap');
        $signerSignature = $settingModel->getSetting('certificate_signer_signature', '');
        $signatureType = $settingModel->getSetting('certificate_signature_type', 'upload');
        $signerStamp = $settingModel->getSetting('certificate_signer_stamp', '');
        $stampSize = (int)$settingModel->getSetting('certificate_stamp_size', 85);
        $sigSize = (int)$settingModel->getSetting('certificate_sig_size', 65);
        $stampOffsetX = (int)$settingModel->getSetting('certificate_stamp_offset_x', 0);

        $certData = [
            'nomor_sertifikat'      => $certNo,
            'enrollment_id'         => $enrollmentId,
            'user_id'               => $user['id'],
            'class_id'              => $class['id'],
            'tipe_sertifikat'       => 'peserta',
            'peran_pengajar'        => null,
            'signer_name'           => $signerName,
            'signer_position'       => $signerPosition,
            'signer_position_line2' => $signerPosition2,
            'signer_nip'            => $signerNip,
            'signer_city'           => $signerCity,
            'signer_signature'      => $signerSignature,
            'signature_type'        => $signatureType,
            'signer_stamp'          => $signerStamp,
            'stamp_size'            => $stampSize,
            'sig_size'              => $sigSize,
            'stamp_offset_x'        => $stampOffsetX,
            'hash_verifikasi'       => $hash,
            'tgl_terbit'            => date('Y-m-d'),
            'created_at'            => date('Y-m-d H:i:s'),
        ];

        $insertId = $this->insert($certData);
        $certData['id'] = $insertId;

        // Auto-generate berkas fisik PDF statis ke folder terstruktur
        $pdfPath = \App\Services\CertificatePdfService::generatePdf($certData);
        if ($pdfPath) {
            $certData['file_pdf'] = $pdfPath;
        }

        // Tandai enrollment lulus
        $enrollmentModel->update($enrollmentId, [
            'is_graduated'   => 1,
            'status_belajar' => 'completed',
            'tgl_selesai'    => date('Y-m-d H:i:s'),
        ]);

        return $certData;
    }

    /**
     * Terbitkan sertifikat apresiasi / penghargaan untuk pengajar/narasumber
     * Dapat diterbitkan jika periode kelas telah berakhir (atau disetujui admin)
     */
    public function generateInstructorCertificate($classId, $instructorUserId, $forceAdmin = false)
    {
        $classModel = new ClassModel();
        $class = $classModel->find($classId);
        if (!$class) return null;

        $classInstructorModel = new ClassInstructorModel();
        $instRecord = $classInstructorModel->where('class_id', $classId)
                                           ->where('user_id', $instructorUserId)
                                           ->first();
        // Cek jika pengajar adalah pembuat kelas tapi belum tercatat di class_instructors
        if (!$instRecord) {
            if ($class['created_by'] == $instructorUserId) {
                $classInstructorModel->insert([
                    'class_id'         => $classId,
                    'user_id'          => $instructorUserId,
                    'peran_narasumber' => 'Narasumber Pengampu',
                    'urutan'           => 1,
                ]);
            } else {
                return null;
            }
        }

        // Sertifikat pengajar bisa digenerate setelah kelas dibuka (tidak harus menunggu berakhir jadwal)
        $today = date('Y-m-d');
        $isStarted = empty($class['tgl_mulai']) || ($today >= $class['tgl_mulai']);
        if (!$isStarted && !$forceAdmin) {
            return null; // Periode kelas belum dibuka
        }

        // Cek jika sudah pernah dibuat
        $existing = $this->where('class_id', $classId)
                         ->where('user_id', $instructorUserId)
                         ->where('tipe_sertifikat', 'pengajar')
                         ->first();
        if ($existing) {
            return $existing;
        }

        $userModel = new UserModel();
        $instructor = $userModel->find($instructorUserId);
        if (!$instructor) return null;

        $settingModel = new SettingModel();
        $template = $settingModel->getSetting('certificate_instructor_format', '{NO_3}/PGR.05.1-Pu/3301/{ROMAWI}/{TAHUN}');
        if (empty($template)) {
            $template = '{NO_3}/PGR.05.1-Pu/3301/{ROMAWI}/{TAHUN}';
        }

        $existingCount = $this->where('tipe_sertifikat', 'pengajar')->countAllResults();
        $sequenceNumber = 1 + $existingCount;
        $certNo = self::renderNumberTemplate($template, $sequenceNumber, $class);

        $hash = hash('sha256', $certNo . '|' . $instructorUserId . '|' . $classId . '|INSTRUCTOR|' . time());

        // Snapshot data penandatangan resmi saat ini agar sertifikat pengajar bersifat permanen
        $signerName = $settingModel->getSetting('certificate_signer_name', 'Dr. Budi Santoso, M.Si.');
        $signerPosition = $settingModel->getSetting('certificate_signer_position', 'Ketua Komisi Pemilihan Umum');
        $signerPosition2 = $settingModel->getSetting('certificate_signer_position_line2', 'Kabupaten Cilacap');
        $signerNip = $settingModel->getSetting('certificate_signer_nip', '');
        $signerCity = $settingModel->getSetting('certificate_city', 'Cilacap');
        $signerSignature = $settingModel->getSetting('certificate_signer_signature', '');
        $signatureType = $settingModel->getSetting('certificate_signature_type', 'upload');
        $signerStamp = $settingModel->getSetting('certificate_signer_stamp', '');
        $stampSize = (int)$settingModel->getSetting('certificate_stamp_size', 85);
        $sigSize = (int)$settingModel->getSetting('certificate_sig_size', 65);
        $stampOffsetX = (int)$settingModel->getSetting('certificate_stamp_offset_x', 0);

        $certData = [
            'nomor_sertifikat'      => $certNo,
            'enrollment_id'         => null,
            'user_id'               => $instructorUserId,
            'class_id'              => $classId,
            'tipe_sertifikat'       => 'pengajar',
            'peran_pengajar'        => $instRecord['peran_narasumber'] ?: 'Narasumber',
            'signer_name'           => $signerName,
            'signer_position'       => $signerPosition,
            'signer_position_line2' => $signerPosition2,
            'signer_nip'            => $signerNip,
            'signer_city'           => $signerCity,
            'signer_signature'      => $signerSignature,
            'signature_type'        => $signatureType,
            'signer_stamp'          => $signerStamp,
            'stamp_size'            => $stampSize,
            'sig_size'              => $sigSize,
            'stamp_offset_x'        => $stampOffsetX,
            'hash_verifikasi'       => $hash,
            'tgl_terbit'            => date('Y-m-d'),
            'created_at'            => date('Y-m-d H:i:s'),
        ];

        $insertId = $this->insert($certData);
        $certData['id'] = $insertId;

        // Auto-generate berkas fisik PDF statis ke folder terstruktur
        $pdfPath = \App\Services\CertificatePdfService::generatePdf($certData);
        if ($pdfPath) {
            $certData['file_pdf'] = $pdfPath;
        }

        return $certData;
    }
}
