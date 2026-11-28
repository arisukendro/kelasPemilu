<?php

namespace App\Models;

use CodeIgniter\Model;

class AttendanceModel extends Model
{
    protected $table            = 'attendances';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $protectFields    = true;
    protected $allowedFields    = [
        'class_id',
        'judul_pertemuan',
        'tanggal',
        'jam_mulai',
        'jam_selesai',
        'kode_presensi',
        'tipe_presensi',
        'created_at',
    ];

    public function getAttendancesByClass($classId, $userId = null)
    {
        $attendances = $this->where('class_id', $classId)
                            ->orderBy('tanggal', 'ASC')
                            ->findAll();

        if ($userId) {
            $logModel = new AttendanceLogModel();
            foreach ($attendances as &$att) {
                $att['log'] = $logModel->where('attendance_id', $att['id'])
                                       ->where('user_id', $userId)
                                       ->first();
            }
        }

        return $attendances;
    }
}
