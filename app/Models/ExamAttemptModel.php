<?php

namespace App\Models;

use CodeIgniter\Model;

class ExamAttemptModel extends Model
{
    protected $table            = 'exam_attempts';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $protectFields    = true;
    protected $allowedFields    = [
        'test_id',
        'user_id',
        'enrollment_id',
        'attempt_ke',
        'waktu_mulai',
        'waktu_selesai',
        'total_soal',
        'total_benar',
        'skor_akhir',
        'status',
        'is_passed',
    ];
}
