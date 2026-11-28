<?php

namespace App\Controllers;

use App\Models\ClassModel;
use App\Models\ClassInstructorModel;
use App\Models\ModuleModel;
use App\Models\MaterialModel;
use App\Models\EnrollmentModel;
use App\Models\MaterialProgressModel;
use App\Models\TestModel;
use App\Models\ExamAttemptModel;
use App\Models\AttendanceModel;
use App\Models\CertificateModel;
use App\Models\UserModel;

class Learning extends BaseController
{
    protected ClassModel $classModel;
    protected EnrollmentModel $enrollmentModel;
    protected MaterialModel $materialModel;

    public function __construct()
    {
        $this->classModel = new ClassModel();
        $this->enrollmentModel = new EnrollmentModel();
        $this->materialModel = new MaterialModel();
    }

    /**
     * Dapatkan daftar alur pembelajaran terurut (materi & kuis modul) untuk suatu kelas
     */
    protected function getLearningPath(int $classId, array $modules, array $quizzes): array
    {
        $quizzesByModule = [];
        foreach ($quizzes as $q) {
            if (!empty($q['module_id'])) {
                $quizzesByModule[$q['module_id']][] = $q;
            } else {
                $quizzesByModule['general'][] = $q;
            }
        }

        $path = [];
        foreach ($modules as $m) {
            if (!empty($m['materials'])) {
                foreach ($m['materials'] as $mat) {
                    $path[] = [
                        'type'      => 'material',
                        'id'        => (int)$mat['id'],
                        'module_id' => (int)$m['id'],
                        'title'     => $mat['judul_materi'],
                        'data'      => $mat,
                    ];
                }
            }
            if (!empty($quizzesByModule[$m['id']])) {
                foreach ($quizzesByModule[$m['id']] as $qz) {
                    $path[] = [
                        'type'      => 'quiz',
                        'id'        => (int)$qz['id'],
                        'module_id' => (int)$m['id'],
                        'title'     => $qz['judul_tes'],
                        'data'      => $qz,
                    ];
                }
            }
        }

        if (!empty($quizzesByModule['general'])) {
            foreach ($quizzesByModule['general'] as $qz) {
                $path[] = [
                    'type'      => 'quiz',
                    'id'        => (int)$qz['id'],
                    'module_id' => null,
                    'title'     => $qz['judul_tes'],
                    'data'      => $qz,
                ];
            }
        }

        return $path;
    }

    public function classroom($classId)
    {
        $currentUserId = (int)$this->session->get('user_id');
        $role          = $this->session->get('user_role');

        $class = $this->classModel->find($classId);
        if (!$class) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound('Kelas tidak ditemukan');
        }

        // Tentukan context peserta (Student Context)
        $enrollment = null;
        $viewingStudent = null;
        $allClassParticipants = [];
        $studentUserId = null;

        if ($role === 'peserta') {
            $studentUserId = $currentUserId;
            $enrollment = $this->enrollmentModel->where('class_id', $classId)->where('user_id', $studentUserId)->first();
            if (!$enrollment) {
                return redirect()->to(base_url('classes/detail/' . $class['slug']))->with('warning', 'Silakan daftar terlebih dahulu.');
            }
        } else {
            // Mode Supervisi Pengelola (Admin & Pemateri)
            $allClassParticipants = $this->enrollmentModel->getClassParticipants($classId);

            $targetUserId = (int)($this->request->getGet('user_id') ?: ($_GET['user_id'] ?? 0));
            if ($targetUserId > 0) {
                $enrollment = $this->enrollmentModel->where('class_id', $classId)->where('user_id', $targetUserId)->first();
            }

            // Jika tidak ada user_id atau tidak cocok, pilih peserta pertama yang terdaftar di kelas ini
            if (!$enrollment && !empty($allClassParticipants)) {
                $enrollment = $this->enrollmentModel->find($allClassParticipants[0]['id']);
            }

            if ($enrollment) {
                $studentUserId = (int)$enrollment['user_id'];
                $userModel = new UserModel();
                $viewingStudent = $userModel->find($studentUserId);
            }
        }

        // Cek prasyarat kelulusan kelas berelasi untuk peserta
        if ($role === 'peserta' && !empty($class['prerequisite_class_id'])) {
            $prereqClass = $this->classModel->find($class['prerequisite_class_id']);
            if ($prereqClass) {
                $prereqEnrollment = $this->enrollmentModel
                    ->where('class_id', $prereqClass['id'])
                    ->where('user_id', $currentUserId)
                    ->first();

                $isPrereqPassed = $prereqEnrollment && ($prereqEnrollment['is_graduated'] == 1 || $prereqEnrollment['status_belajar'] === 'completed');
                if (!$isPrereqPassed) {
                    return redirect()->to(base_url('classes/detail/' . $class['slug']))
                        ->with('error', 'Akses dibatasi! Anda wajib menyelesaikan dan LULUS pada kelas prasyarat: "' . $prereqClass['judul'] . '" terlebih dahulu.');
                }
            }
        }

        $instructorModel = new ClassInstructorModel();
        $instructors = $instructorModel->getInstructorsByClass($classId);

        $moduleModel = new ModuleModel();
        $modules = $moduleModel->getModulesWithMaterials($classId);

        // Pre-test, Post-test & Kuis Modul
        $testModel = new TestModel();
        $preTest = $testModel->where('class_id', $classId)->where('tipe_tes', 'pre_test')->first();
        $postTest = $testModel->where('class_id', $classId)->where('tipe_tes', 'post_test')->first();
        $quizzes = $testModel->where('class_id', $classId)->whereIn('tipe_tes', ['kuis', 'kuis_modul'])->findAll();

        // Attempt history PESERTA RESMI (Skor peserta tetap diutamakan, tidak terhapus/tertimpa oleh uji coba admin)
        $attemptModel = new ExamAttemptModel();
        $preTestAttempt = null;
        $postTestAttempt = null;
        $quizAttempts = [];

        if ($studentUserId) {
            $preTestAttempt = $preTest ? $attemptModel->where('test_id', $preTest['id'])
                                                      ->where('user_id', $studentUserId)
                                                      ->orderBy('id', 'DESC')
                                                      ->first() : null;

            $postTestAttempt = $postTest ? $attemptModel->where('test_id', $postTest['id'])
                                                        ->where('user_id', $studentUserId)
                                                        ->orderBy('id', 'DESC')
                                                        ->first() : null;

            foreach ($quizzes as $q) {
                $quizAttempts[$q['id']] = $attemptModel->where('test_id', $q['id'])
                                                       ->where('user_id', $studentUserId)
                                                       ->orderBy('id', 'DESC')
                                                       ->first();
            }
        }

        // Riwayat simulasi / uji coba mandiri Admin/Pemateri (jika ada)
        $adminPostTestAttempt = null;
        if ($role !== 'peserta' && $postTest) {
            $adminPostTestAttempt = $attemptModel->where('test_id', $postTest['id'])
                                                ->where('user_id', $currentUserId)
                                                ->orderBy('id', 'DESC')
                                                ->first();
        }

        // Progress check for each material
        $progressModel = new MaterialProgressModel();
        $completedMap = [];
        if ($enrollment) {
            $completedLogs = $progressModel->where('enrollment_id', $enrollment['id'])->where('is_completed', 1)->findAll();
            foreach ($completedLogs as $cl) {
                $completedMap[$cl['material_id']] = true;
            }
        }

        // Syarat wajib pre-test
        $wajibPretest = !isset($class['wajib_pretest']) || $class['wajib_pretest'] == 1;
        $isMaterialLocked = ($wajibPretest && $preTest && !$preTestAttempt && $this->session->get('user_role') === 'peserta');

        // Alur Pembelajaran Bertahap & Berurutan (Sequential Progression: Materi & Kuis Modul)
        $learningPath = $this->getLearningPath((int)$classId, $modules, $quizzes);

        $flatMaterials = [];
        foreach ($modules as $m) {
            foreach ($m['materials'] as $mat) {
                $flatMaterials[] = $mat;
            }
        }
        $totalMaterialsCount = count($flatMaterials);

        $unlockedMap = [];
        $quizUnlockedMap = [];
        $currentMaterialId = null;
        $currentQuizId = null;
        $activeModuleId = null;
        $allMaterialsCompleted = ($totalMaterialsCount > 0);

        if ($role !== 'peserta') {
            // Pengelola (Admin & Pemateri) memiliki akses bebas untuk seluruh materi dan kuis
            foreach ($learningPath as $item) {
                if ($item['type'] === 'material') {
                    $unlockedMap[$item['id']] = true;
                } else {
                    $quizUnlockedMap[$item['id']] = true;
                }
            }
            $allMaterialsCompleted = true;
        } else {
            // Peserta harus mengikuti materi dan kuis secara bertahap & terurut
            $canUnlockNext = !$isMaterialLocked; // Jika pre-test wajib belum selesai, seluruh materi & kuis terkunci
            foreach ($learningPath as $item) {
                $itemId = $item['id'];
                if ($item['type'] === 'material') {
                    $isDone = isset($completedMap[$itemId]);
                    if ($canUnlockNext) {
                        $unlockedMap[$itemId] = true;
                        if (!$isDone && $currentMaterialId === null && $currentQuizId === null) {
                            $currentMaterialId = $itemId;
                            $activeModuleId = $item['module_id'];
                        }
                    } else {
                        $unlockedMap[$itemId] = false;
                    }

                    // Materi berikutnya hanya bisa dibuka jika materi saat ini telah selesai
                    if (!$isDone) {
                        $canUnlockNext = false;
                        $allMaterialsCompleted = false;
                    }
                } elseif ($item['type'] === 'quiz') {
                    $qAtt = $quizAttempts[$itemId] ?? null;
                    $isDone = ($qAtt && $qAtt['status'] === 'selesai');
                    if ($canUnlockNext) {
                        $quizUnlockedMap[$itemId] = true;
                        if (!$isDone && $currentMaterialId === null && $currentQuizId === null) {
                            $currentQuizId = $itemId;
                            $activeModuleId = $item['module_id'];
                        }
                    } else {
                        $quizUnlockedMap[$itemId] = false;
                    }

                    // Modul berikutnya hanya bisa dibuka jika kuis modul saat ini telah diselesaikan
                    if (!$isDone) {
                        $canUnlockNext = false;
                    }
                }
            }
        }

        // Presensi
        $attendanceModel = new AttendanceModel();
        $attendances = $attendanceModel->getAttendancesByClass($classId, $studentUserId ?? $currentUserId);

        $totalSessions = count($attendances);
        $attendedCount = 0;
        foreach ($attendances as $att) {
            if (!empty($att['log'])) {
                $attendedCount++;
            }
        }
        $attendancePercent = ($totalSessions > 0) ? round(($attendedCount / $totalSessions) * 100) : 100;

        // Sertifikat Peserta
        $certModel = new CertificateModel();
        $certificate = $enrollment ? $certModel->where('enrollment_id', $enrollment['id'])->first() : null;

        // Cek apakah memenuhi syarat kelulusan otomatis (hanya untuk peserta yang sah)
        $isEligibleForCert = false;
        if ($enrollment && $postTestAttempt && $postTestAttempt['is_passed']) {
            $isAttendanceMet = true;
            // Kelas terjadwal mensyaratkan minimal presensi sesi jika sesi pertemuan tersedia
            if (($class['tipe_kelas'] ?? '') === 'scheduled_cohort' && !empty($class['min_kehadiran_persen']) && $totalSessions > 0) {
                if ($attendancePercent < (int)$class['min_kehadiran_persen']) {
                    $isAttendanceMet = false;
                }
            }

            if ($isAttendanceMet) {
                $isEligibleForCert = true;
                if (!$certificate) {
                    $certificate = $certModel->generateCertificate($enrollment['id']);
                }
            }
        }

        return view('learning/classroom', [
            'class'                 => $class,
            'enrollment'            => $enrollment,
            'viewingStudent'        => $viewingStudent,
            'allClassParticipants' => $allClassParticipants,
            'adminPostTestAttempt'  => $adminPostTestAttempt,
            'isAdminSupervisor'     => ($role !== 'peserta'),
            'hasUserIdParam'        => (!empty($targetUserId) && $targetUserId > 0),
            'instructors'           => $instructors,
            'modules'               => $modules,
            'preTest'               => $preTest,
            'preTestAttempt'        => $preTestAttempt,
            'postTest'              => $postTest,
            'postTestAttempt'       => $postTestAttempt,
            'completedMap'          => $completedMap,
            'unlockedMap'           => $unlockedMap,
            'quizUnlockedMap'       => $quizUnlockedMap,
            'currentMaterialId'     => $currentMaterialId,
            'currentQuizId'         => $currentQuizId,
            'activeModuleId'        => $activeModuleId,
            'allMaterialsCompleted' => $allMaterialsCompleted,
            'totalMaterialsCount'   => $totalMaterialsCount,
            'attendances'           => $attendances,
            'attendancePercent'     => $attendancePercent,
            'totalSessions'         => $totalSessions,
            'attendedCount'         => $attendedCount,
            'certificate'           => $certificate,
            'isEligibleForCert'     => $isEligibleForCert,
            'wajibPretest'          => $wajibPretest,
            'isMaterialLocked'      => $isMaterialLocked,
            'quizzes'               => $quizzes,
            'quizAttempts'          => $quizAttempts,
        ]);
    }

    public function material($materialId)
    {
        $userId = $this->session->get('user_id');
        $material = $this->materialModel->getMaterialWithInstructor($materialId);
        if (!$material) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound('Materi tidak ditemukan');
        }

        $moduleModel = new ModuleModel();
        $module = $moduleModel->find($material['module_id']);
        $classId = $module['class_id'];
        $class = $this->classModel->find($classId);

        $enrollment = $this->enrollmentModel->where('class_id', $classId)->where('user_id', $userId)->first();
        if (!$enrollment && $this->session->get('user_role') === 'peserta') {
            return redirect()->to(base_url('classes/detail/' . $class['slug']))->with('error', 'Silakan mendaftar kelas ini terlebih dahulu.');
        }

        // Cek syarat wajib pre-test jika pengguna adalah peserta
        $wajibPretest = !isset($class['wajib_pretest']) || $class['wajib_pretest'] == 1;
        if ($wajibPretest && $this->session->get('user_role') === 'peserta') {
            $testModel = new TestModel();
            $preTest = $testModel->where('class_id', $classId)->where('tipe_tes', 'pre_test')->first();
            if ($preTest) {
                $attemptModel = new ExamAttemptModel();
                $preAttempt = $attemptModel->where('test_id', $preTest['id'])->where('user_id', $userId)->first();
                if (!$preAttempt) {
                    return redirect()->to(base_url('classroom/' . $classId))->with('error', 'Anda wajib menyelesaikan Pre-Test terlebih dahulu sebelum dapat mengakses modul materi.');
                }
            }
        }

        // Tandai akses / periksa progres
        $progressModel = new MaterialProgressModel();
        $progress = null;
        if ($enrollment) {
            $progress = $progressModel->where('enrollment_id', $enrollment['id'])->where('material_id', $materialId)->first();
        }

        // Cari prev & next item (materi maupun kuis modul)
        $allModules = $moduleModel->getModulesWithMaterials($classId);
        $testModel = new TestModel();
        $quizzes = $testModel->where('class_id', $classId)->whereIn('tipe_tes', ['kuis', 'kuis_modul'])->findAll();
        $learningPath = $this->getLearningPath($classId, $allModules, $quizzes);

        $prevMaterial = null;
        $nextMaterial = null;
        $nextQuiz = null;
        $nextItem = null;
        $currentMatIndex = -1;

        for ($i = 0; $i < count($learningPath); $i++) {
            if ($learningPath[$i]['type'] === 'material' && $learningPath[$i]['id'] == $materialId) {
                $currentMatIndex = $i;
                break;
            }
        }

        if ($currentMatIndex >= 0) {
            // Cari materi sebelumnya
            for ($i = $currentMatIndex - 1; $i >= 0; $i--) {
                if ($learningPath[$i]['type'] === 'material') {
                    $prevMaterial = $learningPath[$i]['data'];
                    break;
                }
            }
            // Cari item berikutnya (bisa berupa materi atau kuis modul)
            if ($currentMatIndex < count($learningPath) - 1) {
                $nextItem = $learningPath[$currentMatIndex + 1];
                if ($nextItem['type'] === 'material') {
                    $nextMaterial = $nextItem['data'];
                } elseif ($nextItem['type'] === 'quiz') {
                    $nextQuiz = $nextItem['data'];
                }
            }
        }

        // Cek alur bertahap & berurutan (Sequential Progression: Materi & Kuis) bagi peserta
        if ($this->session->get('user_role') === 'peserta' && $enrollment && $currentMatIndex > 0) {
            $attemptModel = new ExamAttemptModel();
            for ($i = 0; $i < $currentMatIndex; $i++) {
                $prevItem = $learningPath[$i];
                if ($prevItem['type'] === 'material') {
                    $prevDone = $progressModel->where('enrollment_id', $enrollment['id'])
                                              ->where('material_id', $prevItem['id'])
                                              ->where('is_completed', 1)
                                              ->first();
                    if (!$prevDone) {
                        return redirect()->to(base_url('classroom/' . $classId))
                            ->with('error', 'Akses materi dibatasi! Anda wajib mengikuti alur belajar secara bertahap dan menyelesaikan materi: "' . $prevItem['title'] . '" terlebih dahulu.');
                    }
                } elseif ($prevItem['type'] === 'quiz') {
                    $quizDone = $attemptModel->where('test_id', $prevItem['id'])
                                             ->where('user_id', $userId)
                                             ->where('status', 'selesai')
                                             ->first();
                    if (!$quizDone) {
                        return redirect()->to(base_url('classroom/' . $classId))
                            ->with('error', 'Akses modul berikutnya dibatasi! Anda wajib menyelesaikan kuis modul: "' . $prevItem['title'] . '" terlebih dahulu.');
                    }
                }
            }
        }

        return view('learning/material', [
            'material'     => $material,
            'module'       => $module,
            'class'        => $class,
            'enrollment'   => $enrollment,
            'progress'     => $progress,
            'prevMaterial' => $prevMaterial,
            'nextMaterial' => $nextMaterial,
            'nextQuiz'     => $nextQuiz,
            'nextItem'     => $nextItem,
        ]);
    }

    public function completeMaterial($materialId)
    {
        $userId = $this->session->get('user_id');
        $userRole = $this->session->get('user_role');

        $material = $this->materialModel->find($materialId);
        if (!$material) {
            return redirect()->back();
        }

        $moduleModel = new ModuleModel();
        $module = $moduleModel->find($material['module_id']);
        $classId = $module ? $module['class_id'] : 1;

        $nextQuizId = $this->request->getGet('next_quiz');
        $nextId = $this->request->getGet('next');

        if ($userRole === 'admin') {
            if ($nextQuizId) {
                return redirect()->to(base_url('exam/start/' . (int)$nextQuizId));
            }
            if ($nextId) {
                return redirect()->to(base_url('learning/material/' . (int)$nextId));
            }
            return redirect()->to(base_url('classroom/' . $classId));
        }

        $enrollment = $this->enrollmentModel->where('class_id', $classId)->where('user_id', $userId)->first();
        if ($enrollment) {
            $progressModel = new MaterialProgressModel();
            $existing = $progressModel->where('enrollment_id', $enrollment['id'])->where('material_id', $materialId)->first();

            if (!$existing) {
                $progressModel->insert([
                    'enrollment_id' => $enrollment['id'],
                    'material_id'   => $materialId,
                    'is_completed'  => 1,
                    'completed_at'  => date('Y-m-d H:i:s'),
                ]);
            } else {
                $progressModel->update($existing['id'], [
                    'is_completed' => 1,
                    'completed_at' => date('Y-m-d H:i:s'),
                ]);
            }

            // Hitung ulang progress
            $this->enrollmentModel->updateProgress($enrollment['id']);
        }

        if ($nextQuizId) {
            return redirect()->to(base_url('exam/start/' . (int)$nextQuizId))
                ->with('success', 'Materi modul selesai! Silakan lanjutkan dengan mengerjakan Kuis Modul.');
        }

        if ($nextId) {
            return redirect()->to(base_url('learning/material/' . (int)$nextId))->with('success', 'Materi selesai! Melanjutkan ke materi berikutnya.');
        }

        return redirect()->to(base_url('classroom/' . $classId))->with('success', 'Materi berhasil diselesaikan!');
    }
}
