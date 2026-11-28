<?php

namespace App\Controllers;

use App\Models\ClassModel;
use App\Models\ClassInstructorModel;
use App\Models\ModuleModel;
use App\Models\EnrollmentModel;
use App\Models\TestModel;

class Classes extends BaseController
{
    protected ClassModel $classModel;
    protected EnrollmentModel $enrollmentModel;

    public function __construct()
    {
        $this->classModel = new ClassModel();
        $this->enrollmentModel = new EnrollmentModel();
    }

    public function index()
    {
        $keyword = $this->request->getGet('q');
        $level   = $this->request->getGet('level');
        $tipe    = $this->request->getGet('tipe');

        $builder = $this->classModel->where('is_published', 1);

        if (!empty($keyword)) {
            $builder->groupStart()
                    ->like('judul', $keyword)
                    ->orLike('deskripsi', $keyword)
                    ->groupEnd();
        }

        if (!empty($level)) {
            $builder->where('level', $level);
        }

        if (!empty($tipe)) {
            $builder->where('tipe_kelas', $tipe);
        }

        $classes = $builder->orderBy('id', 'DESC')->findAll();

        $instructorModel = new ClassInstructorModel();
        foreach ($classes as &$class) {
            $class['instructors'] = $instructorModel->getInstructorsByClass($class['id']);
            $class['total_peserta'] = $this->enrollmentModel->where('class_id', $class['id'])->countAllResults();

            if (!empty($class['prerequisite_class_id'])) {
                $prereq = $this->classModel->select('id, judul, slug')->find($class['prerequisite_class_id']);
                $class['prerequisite_judul'] = $prereq['judul'] ?? null;
                $class['prerequisite_slug'] = $prereq['slug'] ?? null;
            } else {
                $class['prerequisite_judul'] = null;
            }
        }

        return view('classes/index', [
            'classes' => $classes,
            'keyword' => $keyword,
            'level'   => $level,
            'tipe'    => $tipe,
        ]);
    }

    public function detail($slug)
    {
        $class = $this->classModel->where('slug', $slug)->first();
        if (!$class) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound('Kelas tidak ditemukan');
        }

        $userRole = $this->session->get('user_role');
        if (empty($class['is_published']) && !in_array($userRole, ['admin', 'pemateri'])) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound('Kelas tidak ditemukan');
        }

        $instructorModel = new ClassInstructorModel();
        $instructors = $instructorModel->getInstructorsByClass($class['id']);

        $moduleModel = new ModuleModel();
        $modules = $moduleModel->getModulesWithMaterials($class['id']);

        $testModel = new TestModel();
        $preTest = $testModel->where('class_id', $class['id'])->where('tipe_tes', 'pre_test')->first();
        $postTest = $testModel->where('class_id', $class['id'])->where('tipe_tes', 'post_test')->first();

        // Cek status periode berlaku kelas (tgl_mulai dan tgl_selesai)
        $today = date('Y-m-d');
        $periodStatus = 'open'; // 'open', 'upcoming', 'closed'
        $periodMessage = '';

        if (!empty($class['tgl_mulai']) && $today < $class['tgl_mulai']) {
            $periodStatus = 'upcoming';
            $periodMessage = 'Pendaftaran kelas ini baru dibuka pada tanggal ' . date('d F Y', strtotime($class['tgl_mulai'])) . '.';
        } elseif (!empty($class['tgl_selesai']) && $today > $class['tgl_selesai']) {
            $periodStatus = 'closed';
            $periodMessage = 'Pendaftaran kelas ini telah ditutup pada tanggal ' . date('d F Y', strtotime($class['tgl_selesai'])) . '.';
        }

        // Cek status enrollment jika user login
        $isEnrolled = false;
        $enrollment = null;
        $userRole = null;
        if ($this->session->get('is_logged_in')) {
            $userId = $this->session->get('user_id');
            $userRole = $this->session->get('user_role');
            $enrollment = $this->enrollmentModel->where('class_id', $class['id'])->where('user_id', $userId)->first();
            $isEnrolled = ($enrollment !== null);
        }

        // Cek relasi kelas prasyarat
        $prereqClass = null;
        $isPrereqPassed = true;
        $prereqEnrollment = null;

        if (!empty($class['prerequisite_class_id'])) {
            $prereqClass = $this->classModel->find($class['prerequisite_class_id']);
            if ($prereqClass) {
                if ($this->session->get('is_logged_in')) {
                    if (in_array($userRole, ['admin', 'pemateri'])) {
                        $isPrereqPassed = true;
                    } else {
                        $prereqEnrollment = $this->enrollmentModel
                            ->where('class_id', $prereqClass['id'])
                            ->where('user_id', $this->session->get('user_id'))
                            ->first();

                        $isPrereqPassed = $prereqEnrollment && ($prereqEnrollment['is_graduated'] == 1 || $prereqEnrollment['status_belajar'] === 'completed');
                    }
                } else {
                    $isPrereqPassed = false;
                }
            }
        }

        $totalPeserta = $this->enrollmentModel->where('class_id', $class['id'])->countAllResults();

        // Data nilai ujian & statistik peserta untuk Admin / Pengampu
        $examStats = null;
        $participantScores = [];

        if (in_array($userRole, ['admin', 'pemateri'])) {
            $participantScores = $this->enrollmentModel->getClassParticipants($class['id']);

            $preScores = [];
            $postScores = [];
            $graduatedCount = 0;
            $preCount = 0;
            $postCount = 0;
            $gainTotal = 0;
            $gainCount = 0;

            foreach ($participantScores as $ps) {
                if ($ps['pre_test_score'] !== null) {
                    $preScores[] = (float)$ps['pre_test_score'];
                    $preCount++;
                }
                if ($ps['post_test_score'] !== null) {
                    $postScores[] = (float)$ps['post_test_score'];
                    $postCount++;
                }
                if (!empty($ps['is_graduated']) || ($ps['post_test_score'] !== null && (float)$ps['post_test_score'] >= (float)$class['min_passing_grade'])) {
                    $graduatedCount++;
                }
                if ($ps['pre_test_score'] !== null && $ps['post_test_score'] !== null) {
                    $gainTotal += ((float)$ps['post_test_score'] - (float)$ps['pre_test_score']);
                    $gainCount++;
                }
            }

            $examStats = [
                'total_enrolled'  => count($participantScores),
                'pre_count'       => $preCount,
                'pre_avg'         => !empty($preScores) ? round(array_sum($preScores) / count($preScores), 1) : null,
                'pre_max'         => !empty($preScores) ? max($preScores) : null,
                'pre_min'         => !empty($preScores) ? min($preScores) : null,
                'post_count'      => $postCount,
                'post_avg'        => !empty($postScores) ? round(array_sum($postScores) / count($postScores), 1) : null,
                'post_max'        => !empty($postScores) ? max($postScores) : null,
                'post_min'        => !empty($postScores) ? min($postScores) : null,
                'graduated_count' => $graduatedCount,
                'pass_rate'       => ($postCount > 0) ? round(($graduatedCount / $postCount) * 100, 1) : 0,
                'avg_gain'        => ($gainCount > 0) ? round($gainTotal / $gainCount, 1) : null,
            ];
        }

        return view('classes/detail', [
            'class'             => $class,
            'instructors'       => $instructors,
            'modules'           => $modules,
            'preTest'           => $preTest,
            'postTest'          => $postTest,
            'isEnrolled'        => $isEnrolled,
            'enrollment'        => $enrollment,
            'userRole'          => $userRole,
            'periodStatus'      => $periodStatus,
            'periodMessage'     => $periodMessage,
            'prereqClass'       => $prereqClass,
            'isPrereqPassed'    => $isPrereqPassed,
            'prereqEnrollment'  => $prereqEnrollment,
            'totalPeserta'      => $totalPeserta,
            'examStats'         => $examStats,
            'participantScores' => $participantScores,
        ]);
    }

    public function enroll($classId)
    {
        if (!$this->session->get('is_logged_in')) {
            return redirect()->to(base_url('auth/login'))->with('error', 'Silakan login terlebih dahulu untuk mengikuti kelas.');
        }

        $userId = $this->session->get('user_id');
        $userRole = $this->session->get('user_role');
        $class = $this->classModel->find($classId);

        if (!$class) {
            return redirect()->back()->with('error', 'Kelas tidak ditemukan.');
        }

        // Pengajar dan Admin langsung diarahkan ke Ruang Belajar tanpa mendaftar sebagai peserta
        if ($userRole === 'admin') {
            return redirect()->to(base_url('classroom/' . $classId))->with('info', 'Administrator tidak dapat mendaftar sebagai peserta kelas. Anda dapat langsung mengelola dan meninjau kelas di Ruang Belajar.');
        }

        if ($userRole === 'pemateri') {
            return redirect()->to(base_url('classroom/' . $classId))->with('info', 'Anda masuk ke ruang belajar dengan hak akses Pengajar/Narasumber.');
        }

        if (empty($class['is_published'])) {
            return redirect()->to(base_url('classes'))->with('error', 'Kelas ini masih berstatus draft dan belum dibuka untuk pendaftaran.');
        }

        // Validasi Prasyarat Kelulusan Kelas Berelasi
        if (!empty($class['prerequisite_class_id'])) {
            $prereqClass = $this->classModel->find($class['prerequisite_class_id']);
            if ($prereqClass) {
                $prereqEnrollment = $this->enrollmentModel
                    ->where('class_id', $prereqClass['id'])
                    ->where('user_id', $userId)
                    ->first();

                $isPrereqPassed = $prereqEnrollment && ($prereqEnrollment['is_graduated'] == 1 || $prereqEnrollment['status_belajar'] === 'completed');

                if (!$isPrereqPassed) {
                    return redirect()->to(base_url('classes/detail/' . $class['slug']))
                        ->with('error', 'Akses ditolak! Anda wajib menyelesaikan dan LULUS pada kelas prasyarat: "' . $prereqClass['judul'] . '" sebelum dapat mengikuti kelas ini.');
                }
            }
        }

        // Validasi periode pendaftaran kelas
        $today = date('Y-m-d');
        if (!empty($class['tgl_mulai']) && $today < $class['tgl_mulai']) {
            return redirect()->back()->with('error', 'Pendaftaran belum dibuka! Kelas ini baru dapat diikuti mulai tanggal ' . date('d F Y', strtotime($class['tgl_mulai'])) . '.');
        }
        if (!empty($class['tgl_selesai']) && $today > $class['tgl_selesai']) {
            return redirect()->back()->with('error', 'Pendaftaran sudah ditutup! Batas pendaftaran kelas ini telah berakhir pada tanggal ' . date('d F Y', strtotime($class['tgl_selesai'])) . '.');
        }

        $existing = $this->enrollmentModel->where('class_id', $classId)->where('user_id', $userId)->first();
        if ($existing) {
            return redirect()->to(base_url('classroom/' . $classId))->with('info', 'Anda sudah terdaftar di kelas ini.');
        }

        $this->enrollmentModel->insert([
            'class_id'        => $classId,
            'user_id'         => $userId,
            'status_belajar'  => 'enrolled',
            'progress_persen' => 0,
            'tgl_enroll'      => date('Y-m-d H:i:s'),
        ]);

        return redirect()->to(base_url('classroom/' . $classId))->with('success', 'Selamat! Anda berhasil terdaftar di kelas: ' . $class['judul']);
    }

    /**
     * Halaman Publik Profil Narasumber & Daftar Kelas yang Diampu
     */
    public function instructorDetail($id)
    {
        $userModel = new \App\Models\UserModel();
        $instructor = $userModel->where('id', $id)->first();

        if (!$instructor || !in_array($instructor['role'], ['pemateri', 'admin']) || ($instructor['status'] ?? 'aktif') !== 'aktif') {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound('Narasumber tidak ditemukan.');
        }

        $db = \Config\Database::connect();
        $instructorModel = new ClassInstructorModel();
        $moduleModel = new ModuleModel();
        $materialModel = new \App\Models\MaterialModel();

        // Ambil kelas yang diampu dari class_instructors
        $classes = $instructorModel->getClassesByInstructor($id);

        // Ambil juga kelas yang dibuat langsung oleh user ini jika ada yang belum terhubung di class_instructors
        $assignedClassIds = array_column($classes, 'id');
        $createdClasses = $this->classModel->where('created_by', $id)
                                          ->where('is_published', 1)
                                          ->orderBy('id', 'DESC')
                                          ->findAll();
        foreach ($createdClasses as $cc) {
            if (!in_array($cc['id'], $assignedClassIds)) {
                $cc['peran_narasumber'] = 'Pengampu Utama';
                $cc['urutan'] = 1;
                $classes[] = $cc;
                $assignedClassIds[] = $cc['id'];
            }
        }

        $totalPesertaKumulatif = 0;
        foreach ($classes as &$cls) {
            $cls['total_peserta'] = $this->enrollmentModel->where('class_id', $cls['id'])->countAllResults();
            $totalPesertaKumulatif += $cls['total_peserta'];

            $cls['total_modules'] = $moduleModel->where('class_id', $cls['id'])->countAllResults();
            $cls['total_materials'] = $db->table('materials')
                                         ->join('modules', 'modules.id = materials.module_id')
                                         ->where('modules.class_id', $cls['id'])
                                         ->countAllResults();

            // Ambil semua instruktur di kelas ini
            $cls['all_instructors'] = $instructorModel->getInstructorsByClass($cls['id']);
        }
        unset($cls);

        // Total materi yang secara spesifik dibuat/diampu oleh narasumber ini
        $totalMateriPribadi = $materialModel->where('instructor_id', $id)->countAllResults();

        return view('classes/instructor_detail', [
            'instructor'            => $instructor,
            'classes'               => $classes,
            'totalClasses'          => count($classes),
            'totalPesertaKumulatif' => $totalPesertaKumulatif,
            'totalMateriPribadi'    => $totalMateriPribadi,
            'title'                 => 'Profil ' . format_nama_gelar($instructor['nama_lengkap']) . ' - Narasumber Kelas Pemilu',
        ]);
    }
}
