<?php

namespace App\Controllers;

use App\Models\AttendanceModel;
use App\Models\AttendanceLogModel;
use App\Models\ClassModel;

class AttendanceController extends BaseController
{
    protected AttendanceModel $attendanceModel;
    protected AttendanceLogModel $logModel;

    public function __construct()
    {
        $this->attendanceModel = new AttendanceModel();
        $this->logModel = new AttendanceLogModel();
    }

    public function checkin($attendanceId)
    {
        $userId = $this->session->get('user_id');
        $attendance = $this->attendanceModel->find($attendanceId);
        if (!$attendance) {
            return redirect()->back()->with('error', 'Sesi presensi tidak ditemukan.');
        }

        // Cek apakah sudah pernah presensi
        $existing = $this->logModel->where('attendance_id', $attendanceId)->where('user_id', $userId)->first();
        if ($existing) {
            return redirect()->back()->with('info', 'Anda sudah melakukan presensi pada sesi ini.');
        }

        // Validasi kode jika ada
        if (!empty($attendance['kode_presensi'])) {
            $inputCode = strtoupper(trim($this->request->getPost('kode_presensi')));
            if ($inputCode !== strtoupper($attendance['kode_presensi'])) {
                return redirect()->back()->with('error', 'Kode presensi salah! Silakan tanyakan kepada narasumber/pengajar.');
            }
        }

        $this->logModel->insert([
            'attendance_id'    => $attendanceId,
            'user_id'          => $userId,
            'waktu_presensi'   => date('Y-m-d H:i:s'),
            'status_kehadiran' => 'hadir',
            'keterangan'       => 'Presensi mandiri oleh peserta',
        ]);

        return redirect()->back()->with('success', 'Presensi berhasil dicatat! Kehadiran Anda telah terkonfirmasi.');
    }
}
