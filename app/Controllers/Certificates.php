<?php

namespace App\Controllers;

use App\Models\CertificateModel;
use App\Models\EnrollmentModel;
use App\Models\ClassModel;
use App\Models\ClassInstructorModel;
use App\Models\UserModel;

class Certificates extends BaseController
{
    protected CertificateModel $certModel;

    public function __construct()
    {
        $this->certModel = new CertificateModel();
    }

    public function regenerateAll()
    {
        $all = $this->certModel->findAll();
        $results = [];
        foreach ($all as $c) {
            $path = \App\Services\CertificatePdfService::generatePdf($c['id'], true);
            $results[] = [
                'id' => $c['id'],
                'nomor' => $c['nomor_sertifikat'],
                'path' => $path
            ];
        }
        return $this->response->setJSON($results);
    }

    public function download($certId)
    {
        $userId = $this->session->get('user_id');
        $certificate = $this->certModel->find($certId);
        if (!$certificate) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound('Sertifikat tidak ditemukan');
        }

        // Validasi kepemilikan sertifikat atau admin/pemateri
        if ($certificate['user_id'] != $userId && !in_array($this->session->get('user_role'), ['admin', 'pemateri'])) {
            return redirect()->to(base_url('dashboard'))->with('error', 'Anda tidak memiliki hak akses mengunduh sertifikat ini.');
        }

        $pdfRelPath = \App\Services\CertificatePdfService::getPdfPath($certificate);
        if (!$pdfRelPath || !file_exists(FCPATH . $pdfRelPath)) {
            return redirect()->back()->with('error', 'Berkas PDF sertifikat tidak ditemukan atau gagal diproses.');
        }

        $downloadName = 'Sertifikat_' . preg_replace('/[^a-zA-Z0-9_-]/', '_', $certificate['nomor_sertifikat']) . '.pdf';
        return $this->response->download(FCPATH . $pdfRelPath, null)->setFileName($downloadName);
    }

    public function view($certId)
    {
        $userId = $this->session->get('user_id');
        $certificate = $this->certModel->find($certId);
        if (!$certificate) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound('Sertifikat tidak ditemukan');
        }

        // Validasi kepemilikan sertifikat atau admin/pemateri
        if ($certificate['user_id'] != $userId && !in_array($this->session->get('user_role'), ['admin', 'pemateri'])) {
            return redirect()->to(base_url('dashboard'))->with('error', 'Anda tidak memiliki hak akses melihat sertifikat ini.');
        }

        // 1. Dapatkan berkas fisik PDF (otomatis generate jika belum ada)
        $filePdf = \App\Services\CertificatePdfService::getPdfPath($certificate);
        $fcPath = \App\Services\CertificatePdfService::getFcPath();
        $fullPath = !empty($filePdf) ? ($fcPath . ltrim($filePdf, '/\\')) : null;

        // Jika file belum ada atau ukurannya korup (<1000 byte), paksa generate ulang
        if (empty($fullPath) || !file_exists($fullPath) || filesize($fullPath) < 1000) {
            $filePdf = \App\Services\CertificatePdfService::generatePdf($certificate['id'], true);
            $fullPath = !empty($filePdf) ? ($fcPath . ltrim($filePdf, '/\\')) : null;
        }

        if (empty($fullPath) || !file_exists($fullPath)) {
            return redirect()->back()->with('error', 'Berkas PDF sertifikat tidak ditemukan atau gagal diproses.');
        }

        // 2. Langsung tampilkan dokumen PDF di peramban secara inline (tanpa view HTML lagi)
        $downloadName = 'Sertifikat_' . preg_replace('/[^a-zA-Z0-9_-]/', '_', $certificate['nomor_sertifikat']) . '.pdf';

        return $this->response
            ->setHeader('Content-Type', 'application/pdf')
            ->setHeader('Content-Disposition', 'inline; filename="' . $downloadName . '"')
            ->setHeader('Content-Length', (string) filesize($fullPath))
            ->setHeader('Cache-Control', 'private, max-age=3600, must-revalidate')
            ->setBody(file_get_contents($fullPath));
    }

    /**
     * Terbitkan atau buka sertifikat narasumber/pengajar untuk kelas yang diampu
     */
    public function claimInstructor($classId, $targetUserId = null)
    {
        $role = $this->session->get('user_role');
        $currentUserId = $this->session->get('user_id');

        if (!in_array($role, ['admin', 'pemateri'])) {
            return redirect()->to(base_url('dashboard'))->with('error', 'Akses ditolak.');
        }

        $instructorUserId = ($role === 'admin' && !empty($targetUserId)) ? (int)$targetUserId : $currentUserId;

        $classInstructorModel = new ClassInstructorModel();
        $isAssigned = $classInstructorModel->where('class_id', $classId)
                                           ->where('user_id', $instructorUserId)
                                           ->first();

        $classModel = new \App\Models\ClassModel();
        $classData = $classModel->find($classId);
        if (!$classData) {
            return redirect()->to(base_url('dashboard'))->with('error', 'Kelas tidak ditemukan.');
        }

        if (!$isAssigned && $classData['created_by'] != $instructorUserId && $role !== 'admin') {
            return redirect()->to(base_url('dashboard'))->with('error', 'Tenaga pengajar tidak terdaftar sebagai narasumber pada kelas ini.');
        }

        $cert = $this->certModel->generateInstructorCertificate($classId, $instructorUserId, ($role === 'admin'));

        if (!$cert) {
            return redirect()->to(base_url('dashboard'))->with('warning', 'Sertifikat pengajar belum dapat diterbitkan karena kelas belum dibuka / jadwal pelaksanaan belum dimulai.');
        }

        return redirect()->to(base_url('certificate/view/' . $cert['id']));
    }

    public function verify(...$params)
    {
        $nomor = trim((string)$this->request->getGet('nomor'));
        if ($nomor === '') {
            if (!empty($params)) {
                $nomor = trim(implode('/', $params));
            } else {
                $uri = $this->request->getUri();
                $path = trim($uri->getPath(), '/');
                if (str_starts_with($path, 'verifikasi/')) {
                    $nomor = trim(urldecode(substr($path, strlen('verifikasi/'))));
                }
            }
        }

        $certificate = null;
        $student = null;
        $class = null;

        $settingModel = new \App\Models\SettingModel();
        $signerName = $settingModel->getSetting('certificate_signer_name', 'Dr. Budi Santoso, M.Si.');
        $signerPosition = $settingModel->getSetting('certificate_signer_position', 'Ketua Komisi Pemilihan Umum');
        $signerPosition2 = $settingModel->getSetting('certificate_signer_position_line2', 'Kabupaten Cilacap');

        if ($nomor !== '') {
            $certificate = $this->certModel->groupStart()
                                           ->where('nomor_sertifikat', $nomor)
                                           ->orWhere('hash_verifikasi', $nomor)
                                           ->groupEnd()
                                           ->first();

            if ($certificate) {
                $userModel = new UserModel();
                $student = $userModel->find($certificate['user_id']);

                $classModel = new ClassModel();
                $class = $classModel->find($certificate['class_id']);

                if (!empty($certificate['signer_name'])) {
                    $signerName = $certificate['signer_name'];
                }
                if (!empty($certificate['signer_position'])) {
                    $signerPosition = $certificate['signer_position'];
                    $signerPosition2 = $certificate['signer_position_line2'] ?? '';
                }
            }
        }

        return view('certificates/verify', [
            'query'           => $nomor,
            'certificate'     => $certificate,
            'student'         => $student,
            'class'           => $class,
            'signerName'      => $signerName,
            'signerPosition'  => $signerPosition,
            'signerPosition2' => $signerPosition2,
            'isInstructor'    => ($certificate && ($certificate['tipe_sertifikat'] ?? 'peserta') === 'pengajar'),
        ]);
    }
}
