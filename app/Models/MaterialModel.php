<?php

namespace App\Models;

use CodeIgniter\Model;

class MaterialModel extends Model
{
    protected $table            = 'materials';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $protectFields    = true;
    protected $allowedFields    = [
        'module_id',
        'instructor_id',
        'judul_materi',
        'tipe_media',
        'source_url',
        'file_path',
        'deskripsi',
        'durasi_menit',
        'urutan',
        'is_preview',
        'created_at',
        'updated_at',
    ];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    public function getMaterialWithInstructor($materialId)
    {
        return $this->select('materials.*, users.nama_lengkap as instructor_name, users.instansi as instructor_instansi')
                    ->join('users', 'users.id = materials.instructor_id', 'left')
                    ->where('materials.id', $materialId)
                    ->first();
    }

    public function getMaterialsByModule($moduleId)
    {
        return $this->select('materials.*, users.nama_lengkap as instructor_name, users.instansi as instructor_instansi')
                    ->join('users', 'users.id = materials.instructor_id', 'left')
                    ->where('materials.module_id', $moduleId)
                    ->orderBy('materials.urutan', 'ASC')
                    ->findAll();
    }
}
