<?php

namespace App\Models;

use CodeIgniter\Model;

class ClassInstructorModel extends Model
{
    protected $table            = 'class_instructors';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $protectFields    = true;
    protected $allowedFields    = [
        'class_id',
        'user_id',
        'peran_narasumber',
        'urutan',
        'created_at',
    ];

    public function getInstructorsByClass($classId)
    {
        return $this->select('class_instructors.*, users.nama_lengkap, users.instansi, users.bio, users.foto_profil, users.tanda_tangan')
                    ->join('users', 'users.id = class_instructors.user_id')
                    ->where('class_instructors.class_id', $classId)
                    ->orderBy('class_instructors.urutan', 'ASC')
                    ->findAll();
    }

    public function getClassesByInstructor($userId)
    {
        return $this->select('classes.*, class_instructors.peran_narasumber, class_instructors.urutan')
                    ->join('classes', 'classes.id = class_instructors.class_id')
                    ->where('class_instructors.user_id', $userId)
                    ->where('classes.is_published', 1)
                    ->orderBy('classes.id', 'DESC')
                    ->findAll();
    }
}
