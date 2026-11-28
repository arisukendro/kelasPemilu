<?php

namespace App\Models;

use CodeIgniter\Model;

class ClassModel extends Model
{
    protected $table            = 'classes';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $protectFields    = true;
    protected $allowedFields    = [
        'kode_kelas',
        'judul',
        'slug',
        'deskripsi',
        'thumbnail',
        'tipe_kelas',
        'level',
        'min_passing_grade',
        'min_kehadiran_persen',
        'wajib_pretest',
        'prerequisite_class_id',
        'format_nomor_sertifikat',
        'nomor_awal_sertifikat',
        'tgl_mulai',
        'tgl_selesai',
        'is_published',
        'created_by',
        'created_at',
        'updated_at',
    ];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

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
            if (!in_array('wajib_pretest', $fields)) {
                $db->query("ALTER TABLE `{$this->table}` ADD COLUMN `wajib_pretest` TINYINT(1) NOT NULL DEFAULT 1 AFTER `min_kehadiran_persen`");
            }
            if (!in_array('prerequisite_class_id', $fields)) {
                $db->query("ALTER TABLE `{$this->table}` ADD COLUMN `prerequisite_class_id` INT NULL DEFAULT NULL AFTER `min_kehadiran_persen`");
            }
            if (!in_array('format_nomor_sertifikat', $fields)) {
                $db->query("ALTER TABLE `{$this->table}` ADD COLUMN `format_nomor_sertifikat` VARCHAR(255) NULL AFTER `min_kehadiran_persen`");
            }
            if (!in_array('nomor_awal_sertifikat', $fields)) {
                $db->query("ALTER TABLE `{$this->table}` ADD COLUMN `nomor_awal_sertifikat` INT NOT NULL DEFAULT 1 AFTER `format_nomor_sertifikat`");
            }
            // Sinkronkan kelas mandiri agar nilai min_kehadiran_persen = 0 (fleksibel)
            $db->query("UPDATE `{$this->table}` SET `min_kehadiran_persen` = 0 WHERE `tipe_kelas` = 'self_paced' AND `min_kehadiran_persen` > 0");
        } catch (\Throwable $e) {
            log_message('error', 'Error ensuring classes columns: ' . $e->getMessage());
        }
    }

    /**
     * Ambil kelas beserta daftar narasumbernya
     */
    public function getClassesWithInstructors($limit = null)
    {
        $builder = $this->select('classes.*, users.nama_lengkap as pembuat_nama')
                        ->join('users', 'users.id = classes.created_by', 'left')
                        ->where('classes.is_published', 1)
                        ->orderBy('classes.id', 'DESC');

        if ($limit) {
            $builder->limit($limit);
        }

        $classes = $builder->findAll();

        $instructorModel = new ClassInstructorModel();
        $enrollmentModel = new EnrollmentModel();

        // Siapkan lookup untuk kelas prasyarat
        $allClassTitles = [];
        foreach ($classes as $c) {
            $allClassTitles[$c['id']] = $c['judul'];
        }

        foreach ($classes as &$class) {
            $class['instructors'] = $instructorModel->getInstructorsByClass($class['id']);
            $class['total_peserta'] = $enrollmentModel->where('class_id', $class['id'])->countAllResults();

            // Prasyarat
            if (!empty($class['prerequisite_class_id'])) {
                if (isset($allClassTitles[$class['prerequisite_class_id']])) {
                    $class['prerequisite_judul'] = $allClassTitles[$class['prerequisite_class_id']];
                } else {
                    $prereq = $this->select('id, judul, slug')->find($class['prerequisite_class_id']);
                    $class['prerequisite_judul'] = $prereq['judul'] ?? null;
                    $class['prerequisite_slug'] = $prereq['slug'] ?? null;
                }
            } else {
                $class['prerequisite_judul'] = null;
            }
        }

        return $classes;
    }
}
