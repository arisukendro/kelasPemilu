<?php

namespace App\Models;

use CodeIgniter\Model;

class EnrollmentModel extends Model
{
    protected $table            = 'class_enrollments';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $protectFields    = true;
    protected $allowedFields    = [
        'class_id',
        'user_id',
        'status_belajar',
        'progress_persen',
        'pre_test_score',
        'post_test_score',
        'is_graduated',
        'tgl_enroll',
        'tgl_selesai',
    ];

    public function getUserEnrollments($userId)
    {
        return $this->select('class_enrollments.*, classes.judul, classes.slug, classes.thumbnail, classes.min_passing_grade, classes.min_kehadiran_persen, classes.level, classes.tipe_kelas, classes.tgl_mulai as class_tgl_mulai, classes.tgl_selesai as class_tgl_selesai')
                    ->join('classes', 'classes.id = class_enrollments.class_id')
                    ->where('class_enrollments.user_id', $userId)
                    ->orderBy('class_enrollments.id', 'DESC')
                    ->findAll();
    }

    public function updateProgress($enrollmentId)
    {
        $enrollment = $this->find($enrollmentId);
        if (!$enrollment) return;

        $db = \Config\Database::connect();
        // Total materials in class
        $totalMaterials = $db->table('materials')
                            ->join('modules', 'modules.id = materials.module_id')
                            ->where('modules.class_id', $enrollment['class_id'])
                            ->countAllResults();

        // Completed materials
        $completedMaterials = $db->table('material_progress')
                                ->where('enrollment_id', $enrollmentId)
                                ->where('is_completed', 1)
                                ->countAllResults();

        $percent = ($totalMaterials > 0) ? round(($completedMaterials / $totalMaterials) * 100) : 0;
        
        $updateData = ['progress_persen' => $percent];
        if ($percent > 0 && $enrollment['status_belajar'] === 'enrolled') {
            $updateData['status_belajar'] = 'in_progress';
        }

        $this->update($enrollmentId, $updateData);
    }

    /**
     * Ambil daftar peserta untuk kelas tertentu lengkap dengan info user & sertifikat
     */
    public function getClassParticipants($classId)
    {
        return $this->select('class_enrollments.*, users.nama_lengkap, users.email, users.kategori_peserta, users.instansi, users.no_telepon, certificates.nomor_sertifikat, certificates.id as certificate_id')
                    ->join('users', 'users.id = class_enrollments.user_id')
                    ->join('certificates', 'certificates.enrollment_id = class_enrollments.id', 'left')
                    ->where('class_enrollments.class_id', $classId)
                    ->orderBy('class_enrollments.id', 'DESC')
                    ->findAll();
    }

    /**
     * Ambil seluruh peserta terdaftar di semua kelas dengan filter opsional
     */
    public function getAllParticipants($kategori = null, $classId = null)
    {
        $builder = $this->select('class_enrollments.*, users.nama_lengkap, users.email, users.kategori_peserta, users.instansi, users.no_telepon, classes.judul as class_title, classes.kode_kelas, classes.slug as class_slug, certificates.nomor_sertifikat, certificates.id as certificate_id')
                        ->join('users', 'users.id = class_enrollments.user_id')
                        ->join('classes', 'classes.id = class_enrollments.class_id')
                        ->join('certificates', 'certificates.enrollment_id = class_enrollments.id', 'left')
                        ->orderBy('class_enrollments.id', 'DESC');

        if ($kategori) {
            $builder->where('users.kategori_peserta', $kategori);
        }
        if ($classId) {
            $builder->where('class_enrollments.class_id', $classId);
        }

        return $builder->findAll();
    }
}
