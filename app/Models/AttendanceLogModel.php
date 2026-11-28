<?php

namespace App\Models;

use CodeIgniter\Model;

class AttendanceLogModel extends Model
{
    protected $table            = 'attendance_logs';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $protectFields    = true;
    protected $allowedFields    = [
        'attendance_id',
        'user_id',
        'waktu_presensi',
        'status_kehadiran',
        'keterangan',
    ];
}
