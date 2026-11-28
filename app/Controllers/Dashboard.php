<?php

namespace App\Controllers;

use App\Models\UserModel;
use App\Models\ClassModel;
use App\Models\ClassInstructorModel;
use App\Models\ModuleModel;
use App\Models\MaterialModel;
use App\Models\EnrollmentModel;
use App\Models\CertificateModel;
use App\Models\AttendanceModel;
use App\Models\TestModel;
use App\Models\QuestionModel;
use App\Models\QuestionOptionModel;
use App\Models\ExamAttemptModel;
use App\Models\SettingModel;

class Dashboard extends BaseController
{
    public function index()
    {
        $role = $this->session->get('user_role');
        $userId = $this->session->get('user_id');

        $userModel = new UserModel();
        $user = $userModel->find($userId);

        $classModel = new ClassModel();
        $enrollmentModel = new EnrollmentModel();
        $certModel = new CertificateModel();

        if ($role === 'admin') {
            // Admin stats
            $totalClasses = $classModel->countAllResults();
            $totalStudents = $userModel->where('role', 'peserta')->countAllResults();
            $totalInstructors = $userModel->where('role', 'pemateri')->countAllResults();
            $totalCerts = $certModel->countAllResults();

            // Breakdown peserta by category
            $siswaCount = $userModel->where('role', 'peserta')->where('kategori_peserta', 'siswa')->countAllResults();
            $magangCount = $userModel->where('role', 'peserta')->where('kategori_peserta', 'mahasiswa_magang')->countAllResults();
            $umumCount = $userModel->where('role', 'peserta')->where('kategori_peserta', 'umum')->countAllResults();

            $classes = $classModel->orderBy('id', 'DESC')->findAll();
            $recentEnrollments = $enrollmentModel->select('class_enrollments.*, users.nama_lengkap, users.kategori_peserta, classes.judul')
                                                 ->join('users', 'users.id = class_enrollments.user_id')
                                                 ->join('classes', 'classes.id = class_enrollments.class_id')
                                                 ->orderBy('class_enrollments.id', 'DESC')
                                                 ->findAll(10);

            $materialModel = new MaterialModel();
            $allMaterials = $materialModel->select('materials.*, modules.judul_modul, classes.judul as class_title, users.nama_lengkap as instructor_name')
                                          ->join('modules', 'modules.id = materials.module_id')
                                          ->join('classes', 'classes.id = modules.class_id')
                                          ->join('users', 'users.id = materials.instructor_id', 'left')
                                          ->orderBy('materials.id', 'DESC')
                                          ->findAll(15);

            return view('dashboard/admin', [
                'user'              => $user,
                'totalClasses'      => $totalClasses,
                'totalStudents'     => $totalStudents,
                'totalInstructors'  => $totalInstructors,
                'totalCerts'        => $totalCerts,
                'siswaCount'        => $siswaCount,
                'magangCount'       => $magangCount,
                'umumCount'         => $umumCount,
                'classes'           => $classes,
                'recentEnrollments' => $recentEnrollments,
                'allMaterials'      => $allMaterials,
            ]);
        } elseif ($role === 'pemateri') {
            // Instructor dashboard: ambil kelas yang diampu atau dibuat oleh user ini
            $instructorModel = new ClassInstructorModel();
            $assignedClassIds = $instructorModel->where('user_id', $userId)->findColumn('class_id') ?: [];

            $classBuilder = $classModel->builder();
            if (!empty($assignedClassIds)) {
                $classBuilder->groupStart()
                             ->whereIn('id', $assignedClassIds)
                             ->orWhere('created_by', $userId)
                             ->groupEnd();
            } else {
                $classBuilder->where('created_by', $userId);
            }
            $classesData = $classBuilder->orderBy('id', 'DESC')->get()->getResultArray();

            $myClasses = [];
            $today = date('Y-m-d');
            foreach ($classesData as $c) {
                $instRel = $instructorModel->where('class_id', $c['id'])->where('user_id', $userId)->first();
                $peran = $instRel ? $instRel['peran_narasumber'] : ($c['created_by'] == $userId ? 'Pembuat Kelas (Creator)' : 'Narasumber Pengampu');

                // Sertifikat pengajar bisa digenerate setelah kelas dibuka (tidak harus menunggu berakhir jadwal)
                $isStarted = empty($c['tgl_mulai']) || ($today >= $c['tgl_mulai']);
                $isEnded = !empty($c['tgl_selesai']) && ($today > $c['tgl_selesai']);

                $instructorCert = $certModel->where('class_id', $c['id'])
                                            ->where('user_id', $userId)
                                            ->where('tipe_sertifikat', 'pengajar')
                                            ->first();

                $myClasses[] = [
                    'class_id'         => $c['id'],
                    'judul'            => $c['judul'],
                    'slug'             => $c['slug'],
                    'tipe_kelas'       => $c['tipe_kelas'],
                    'level'            => $c['level'],
                    'kode_kelas'       => $c['kode_kelas'],
                    'tgl_mulai'        => $c['tgl_mulai'],
                    'tgl_selesai'      => $c['tgl_selesai'],
                    'is_published'     => (int)$c['is_published'],
                    'peran_narasumber' => $peran,
                    'is_started'       => $isStarted,
                    'is_ended'         => $isEnded,
                    'instructor_cert'  => $instructorCert,
                ];
            }

            $materialModel = new MaterialModel();
            $myMaterials = $materialModel->where('instructor_id', $userId)->orderBy('id', 'DESC')->findAll(10);

            return view('dashboard/pemateri', [
                'user'        => $user,
                'myClasses'   => $myClasses,
                'myMaterials' => $myMaterials,
            ]);
        } else {
            // Participant dashboard
            $enrollments = $enrollmentModel->getUserEnrollments($userId);
            $certificates = $certModel->select('certificates.*, classes.judul, classes.slug')
                                      ->join('classes', 'classes.id = certificates.class_id')
                                      ->where('certificates.user_id', $userId)
                                      ->findAll();

            return view('dashboard/peserta', [
                'user'         => $user,
                'enrollments'  => $enrollments,
                'certificates' => $certificates,
            ]);
        }
    }

    public function addMaterial($moduleId = null)
    {
        if (!in_array($this->session->get('user_role'), ['admin', 'pemateri'])) {
            return redirect()->to(base_url('dashboard'))->with('error', 'Akses ditolak.');
        }

        $moduleModel = new ModuleModel();
        $classModel = new ClassModel();

        if ($this->request->is('post')) {
            $moduleId = $this->request->getPost('module_id') ?: $moduleId;
            $tipeMedia = $this->request->getPost('tipe_media');
            $sourceUrl = $this->request->getPost('source_url');
            $filePath = null;

            // Handle file upload jika tipe media adalah upload file
            $file = $this->request->getFile('file_upload');
            if ($file && $file->isValid() && !$file->hasMoved()) {
                $targetDir = FCPATH . 'uploads/materials';
                if (!is_dir($targetDir)) {
                    @mkdir($targetDir, 0777, true);
                }
                @chmod($targetDir, 0777);
                try {
                    $newName = $file->getRandomName();
                    $file->move($targetDir, $newName);
                    $filePath = 'uploads/materials/' . $newName;
                } catch (\Throwable $e) {
                    return redirect()->back()->with('error', 'Gagal memindahkan file materi: ' . $e->getMessage());
                }
            }

            $materialModel = new MaterialModel();
            $materialModel->insert([
                'module_id'     => $moduleId,
                'instructor_id' => $this->session->get('user_id'),
                'judul_materi'  => $this->request->getPost('judul_materi'),
                'tipe_media'    => $tipeMedia,
                'source_url'    => $sourceUrl,
                'file_path'     => $filePath,
                'deskripsi'     => $this->request->getPost('deskripsi'),
                'durasi_menit'  => (int)$this->request->getPost('durasi_menit') ?: 10,
                'urutan'        => (int)$this->request->getPost('urutan') ?: 1,
                'is_preview'    => $this->request->getPost('is_preview') ? 1 : 0,
            ]);

            $module = $moduleModel->find($moduleId);
            $redirectUrl = ($module && !empty($module['class_id'])) ? base_url('classroom/' . $module['class_id']) : base_url('dashboard');
            return redirect()->to($redirectUrl)->with('success', 'Materi berhasil ditambahkan!');
        }

        if (!$moduleId) {
            $moduleId = $this->request->getGet('module_id');
        }

        $selectedModule = null;
        $nextUrutan = 1;
        if ($moduleId) {
            $selectedModule = $moduleModel->select('modules.*, classes.judul as class_title, classes.id as class_id')
                                          ->join('classes', 'classes.id = modules.class_id')
                                          ->where('modules.id', $moduleId)
                                          ->first();

            if ($selectedModule) {
                $materialModel = new MaterialModel();
                $lastMaterial = $materialModel->where('module_id', $moduleId)
                                              ->selectMax('urutan')
                                              ->first();
                $nextUrutan = ($lastMaterial && isset($lastMaterial['urutan'])) ? ((int)$lastMaterial['urutan'] + 1) : 1;
            }
        }

        $modules = [];
        if (!$selectedModule) {
            $modules = $moduleModel->select('modules.*, classes.judul as class_title')
                                   ->join('classes', 'classes.id = modules.class_id')
                                   ->findAll();
        }

        return view('dashboard/add_material', [
            'modules'          => $modules,
            'selectedModuleId' => $moduleId,
            'selectedModule'   => $selectedModule,
            'nextUrutan'       => $nextUrutan,
        ]);
    }

    public function editMaterial($materialId)
    {
        $role = $this->session->get('user_role');
        $userId = $this->session->get('user_id');

        if (!in_array($role, ['admin', 'pemateri'])) {
            return redirect()->to(base_url('dashboard'))->with('error', 'Akses ditolak.');
        }

        $materialModel = new MaterialModel();
        $material = $materialModel->find($materialId);
        if (!$material) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound('Materi tidak ditemukan');
        }

        // Jika bukan admin dan bukan pembuat materi
        if ($role === 'pemateri' && $material['instructor_id'] != $userId) {
            return redirect()->to(base_url('dashboard'))->with('error', 'Anda hanya dapat mengubah materi yang Anda buat.');
        }

        $moduleModel = new ModuleModel();

        if ($this->request->is('post')) {
            $moduleId = $this->request->getPost('module_id');
            $tipeMedia = $this->request->getPost('tipe_media');
            $sourceUrl = $this->request->getPost('source_url');
            $filePath = $material['file_path'];

            // Handle file replacement
            $file = $this->request->getFile('file_upload');
            if ($file && $file->isValid() && !$file->hasMoved()) {
                if ($filePath && file_exists(FCPATH . $filePath)) {
                    @unlink(FCPATH . $filePath);
                }
                $targetDir = FCPATH . 'uploads/materials';
                if (!is_dir($targetDir)) {
                    @mkdir($targetDir, 0777, true);
                }
                @chmod($targetDir, 0777);
                try {
                    $newName = $file->getRandomName();
                    $file->move($targetDir, $newName);
                    $filePath = 'uploads/materials/' . $newName;
                } catch (\Throwable $e) {
                    return redirect()->back()->with('error', 'Gagal memindahkan file materi: ' . $e->getMessage());
                }
            }

            $materialModel->update($materialId, [
                'module_id'    => $moduleId,
                'judul_materi' => $this->request->getPost('judul_materi'),
                'tipe_media'   => $tipeMedia,
                'source_url'   => $sourceUrl,
                'file_path'    => $filePath,
                'deskripsi'    => $this->request->getPost('deskripsi'),
                'durasi_menit' => (int)$this->request->getPost('durasi_menit') ?: 10,
                'urutan'       => (int)$this->request->getPost('urutan') ?: 1,
                'is_preview'   => $this->request->getPost('is_preview') ? 1 : 0,
            ]);

            $module = $moduleModel->find($moduleId);
            return redirect()->to(base_url('classroom/' . $module['class_id']))->with('success', 'Materi berhasil diperbarui!');
        }

        $modules = $moduleModel->select('modules.*, classes.judul as class_title')
                               ->join('classes', 'classes.id = modules.class_id')
                               ->findAll();

        return view('dashboard/edit_material', [
            'material' => $material,
            'modules'  => $modules,
        ]);
    }

    public function deleteMaterial($materialId)
    {
        $role = $this->session->get('user_role');
        $userId = $this->session->get('user_id');

        if (!in_array($role, ['admin', 'pemateri'])) {
            return redirect()->to(base_url('dashboard'))->with('error', 'Akses ditolak.');
        }

        $materialModel = new MaterialModel();
        $material = $materialModel->find($materialId);
        if (!$material) {
            return redirect()->back()->with('error', 'Materi tidak ditemukan.');
        }

        if ($role === 'pemateri' && $material['instructor_id'] != $userId) {
            return redirect()->back()->with('error', 'Anda tidak memiliki hak untuk menghapus materi ini.');
        }

        // Hapus file fisik jika ada
        if (!empty($material['file_path']) && file_exists(FCPATH . $material['file_path'])) {
            @unlink(FCPATH . $material['file_path']);
        }

        $moduleModel = new ModuleModel();
        $module = $moduleModel->find($material['module_id']);
        $classId = $module ? $module['class_id'] : null;

        $materialModel->delete($materialId);

        if ($classId) {
            return redirect()->to(base_url('classroom/' . $classId))->with('success', 'Materi berhasil dihapus!');
        }

        return redirect()->to(base_url('dashboard'))->with('success', 'Materi berhasil dihapus!');
    }

    public function classes()
    {
        $role = $this->session->get('user_role');
        $userId = $this->session->get('user_id');

        if (!in_array($role, ['admin', 'pemateri'])) {
            return redirect()->to(base_url('dashboard'))->with('error', 'Akses ditolak.');
        }

        $keyword  = trim((string)$this->request->getGet('q'));
        $status   = trim((string)$this->request->getGet('status')); // 'all', 'published', 'draft'
        $level    = trim((string)$this->request->getGet('level'));

        $classModel = new ClassModel();
        $builder = $classModel->builder();

        if ($keyword !== '') {
            $builder->groupStart()
                    ->like('judul', $keyword)
                    ->orLike('kode_kelas', $keyword)
                    ->orLike('deskripsi', $keyword)
                    ->groupEnd();
        }

        if ($status === 'published') {
            $builder->where('is_published', 1);
        } elseif ($status === 'draft') {
            $builder->where('is_published', 0);
        }

        if ($level !== '' && in_array($level, ['pemula', 'menengah', 'mahir'])) {
            $builder->where('level', $level);
        }

        $classes = $builder->orderBy('id', 'DESC')->get()->getResultArray();

        $instructorModel = new ClassInstructorModel();
        $enrollmentModel = new EnrollmentModel();
        $moduleModel = new ModuleModel();

        $today = date('Y-m-d');
        foreach ($classes as &$c) {
            $c['instructors'] = $instructorModel->getInstructorsByClass($c['id']);
            $c['total_peserta'] = $enrollmentModel->where('class_id', $c['id'])->countAllResults();
            $c['total_modul'] = $moduleModel->where('class_id', $c['id'])->countAllResults();

            // Status waktu
            $c['is_started'] = empty($c['tgl_mulai']) || ($today >= $c['tgl_mulai']);
            $c['is_ended'] = !empty($c['tgl_selesai']) && ($today > $c['tgl_selesai']);

            // Prerequisite judul
            if (!empty($c['prerequisite_class_id'])) {
                $prereq = $classModel->select('id, judul, kode_kelas')->find($c['prerequisite_class_id']);
                $c['prerequisite_judul'] = $prereq['judul'] ?? null;
            } else {
                $c['prerequisite_judul'] = null;
            }
        }

        // Statistik keseluruhan kelas
        $totalClasses = $classModel->countAllResults();
        $publishedCount = $classModel->where('is_published', 1)->countAllResults();
        $draftCount = $classModel->where('is_published', 0)->countAllResults();
        $totalEnrollments = $enrollmentModel->countAllResults();

        return view('dashboard/classes', [
            'classes'          => $classes,
            'keyword'          => $keyword,
            'status'           => $status,
            'level'            => $level,
            'totalClasses'     => $totalClasses,
            'publishedCount'   => $publishedCount,
            'draftCount'       => $draftCount,
            'totalEnrollments' => $totalEnrollments,
        ]);
    }

    public function addClass()
    {
        $role = $this->session->get('user_role');
        $userId = $this->session->get('user_id');

        if (!in_array($role, ['admin', 'pemateri'])) {
            return redirect()->to(base_url('dashboard'))->with('error', 'Akses ditolak.');
        }

        $classModel = new ClassModel();
        $userModel = new UserModel();

        if ($this->request->is('post')) {
            $judul = trim($this->request->getPost('judul'));
            $kodeKelas = trim($this->request->getPost('kode_kelas'));
            if (empty($kodeKelas)) {
                $kodeKelas = 'KP-' . strtoupper(substr(uniqid(), -6));
            }

            // Slug
            $slug = url_title($judul, '-', true);
            $checkSlug = $classModel->where('slug', $slug)->first();
            if ($checkSlug) {
                $slug .= '-' . rand(100, 999);
            }

            // Handle thumbnail upload
            $thumbnailPath = null;
            $file = $this->request->getFile('thumbnail');
            if ($file && $file->isValid() && !$file->hasMoved()) {
                $targetDir = FCPATH . 'uploads/thumbnails';
                if (!is_dir($targetDir)) {
                    @mkdir($targetDir, 0777, true);
                }
                @chmod($targetDir, 0777);
                try {
                    $newName = $file->getRandomName();
                    $file->move($targetDir, $newName);
                    $thumbnailPath = 'uploads/thumbnails/' . $newName;
                } catch (\Throwable $e) {
                    log_message('error', 'Gagal upload thumbnail: ' . $e->getMessage());
                }
            }

            $tglMulai = $this->request->getPost('tgl_mulai') ?: null;
            $isUnlimited = !empty($this->request->getPost('tgl_selesai_unlimited'));
            $tglSelesai = $isUnlimited ? null : ($this->request->getPost('tgl_selesai') ?: null);
            $wajibPretest = $this->request->getPost('wajib_pretest') !== null ? (int)$this->request->getPost('wajib_pretest') : 1;

            $tipeKelas = $this->request->getPost('tipe_kelas') ?: 'self_paced';
            $minKehadiran = ($tipeKelas === 'self_paced') ? 0 : ((int)($this->request->getPost('min_kehadiran_persen') ?: 80));

            $insertData = [
                'kode_kelas'           => $kodeKelas,
                'judul'                => $judul,
                'slug'                 => $slug,
                'deskripsi'            => $this->request->getPost('deskripsi'),
                'thumbnail'            => $thumbnailPath,
                'tipe_kelas'           => $tipeKelas,
                'level'                => $this->request->getPost('level') ?: 'pemula',
                'min_passing_grade'    => (int)$this->request->getPost('min_passing_grade') ?: 70,
                'min_kehadiran_persen' => $minKehadiran,
                'wajib_pretest'        => $wajibPretest,
                'prerequisite_class_id'=> $this->request->getPost('prerequisite_class_id') ? (int)$this->request->getPost('prerequisite_class_id') : null,
                'tgl_mulai'            => $tglMulai,
                'tgl_selesai'          => $tglSelesai,
                'is_published'         => $this->request->getPost('is_published') ? 1 : 0,
                'created_by'           => $userId,
            ];

            if ($role === 'admin') {
                $insertData['format_nomor_sertifikat'] = trim($this->request->getPost('format_nomor_sertifikat') ?: '') ?: null;
                $insertData['nomor_awal_sertifikat']   = (int) ($this->request->getPost('nomor_awal_sertifikat') ?: 1);
            }

            $classId = $classModel->insert($insertData);

            // Assign instructors
            $instructorModel = new ClassInstructorModel();
            $instructors = $this->request->getPost('instructors'); // array of user_id
            $roles = $this->request->getPost('instructor_roles'); // array of roles e.g. "Pemateri Utama"

            if (!empty($instructors) && is_array($instructors)) {
                foreach ($instructors as $idx => $instId) {
                    $instRole = $roles[$instId] ?? 'Narasumber';
                    $instructorModel->insert([
                        'class_id'         => $classId,
                        'user_id'          => $instId,
                        'peran_narasumber' => $instRole,
                        'urutan'           => $idx + 1,
                    ]);
                }
            } else {
                // Default pembuat kelas jadi pengampu jika pemateri
                if ($role === 'pemateri') {
                    $instructorModel->insert([
                        'class_id'         => $classId,
                        'user_id'          => $userId,
                        'peran_narasumber' => 'Narasumber Pengampu',
                        'urutan'           => 1,
                    ]);
                }
            }

            // Inisialisasi Modul Awal agar kelas siap menerima materi
            $moduleModel = new ModuleModel();
            $moduleModel->insert([
                'class_id'    => $classId,
                'judul_modul' => 'Modul 1: Pendahuluan & Materi Utama',
                'deskripsi'   => 'Sesi pengenalan dan fondasi pembelajaran kelas ini.',
                'urutan'      => 1,
            ]);

            return redirect()->to(base_url('classroom/' . $classId))->with('success', 'Kelas baru berhasil dibuat! Anda dapat langsung menambahkan materi.');
        }

        // Ambil semua daftar pemateri untuk dipilih
        $instructorsList = $userModel->where('role', 'pemateri')->orderBy('nama_lengkap', 'ASC')->findAll();
        $allClasses = $classModel->where('is_published', 1)->orderBy('judul', 'ASC')->findAll();

        return view('dashboard/add_class', [
            'instructorsList' => $instructorsList,
            'allClasses'      => $allClasses,
        ]);
    }

    public function editClass($classId)
    {
        $role = $this->session->get('user_role');
        $userId = $this->session->get('user_id');

        if (!in_array($role, ['admin', 'pemateri'])) {
            return redirect()->to(base_url('dashboard'))->with('error', 'Akses ditolak.');
        }

        $classModel = new ClassModel();
        $class = $classModel->find($classId);
        if (!$class) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound('Kelas tidak ditemukan');
        }

        $instructorModel = new ClassInstructorModel();
        $currentInstructors = $instructorModel->where('class_id', $classId)->findAll();
        $currentInstructorIds = array_column($currentInstructors, 'user_id');
        $currentInstructorRoles = [];
        foreach ($currentInstructors as $ci) {
            $currentInstructorRoles[$ci['user_id']] = $ci['peran_narasumber'];
        }

        // Jika pemateri, pastikan dia adalah salah satu narasumber kelas ini
        if ($role === 'pemateri' && !in_array($userId, $currentInstructorIds) && $class['created_by'] != $userId) {
            return redirect()->to(base_url('dashboard'))->with('error', 'Anda tidak memiliki hak akses mengubah kelas ini.');
        }

        $userModel = new UserModel();

        if ($this->request->is('post')) {
            $judul = trim($this->request->getPost('judul'));
            $kodeKelas = trim($this->request->getPost('kode_kelas')) ?: $class['kode_kelas'];

            // Handle thumbnail update
            $thumbnailPath = $class['thumbnail'];
            $file = $this->request->getFile('thumbnail');
            if ($file && $file->isValid() && !$file->hasMoved()) {
                if ($thumbnailPath && file_exists(FCPATH . $thumbnailPath)) {
                    @unlink(FCPATH . $thumbnailPath);
                }
                $targetDir = FCPATH . 'uploads/thumbnails';
                if (!is_dir($targetDir)) {
                    @mkdir($targetDir, 0777, true);
                }
                @chmod($targetDir, 0777);
                try {
                    $newName = $file->getRandomName();
                    $file->move($targetDir, $newName);
                    $thumbnailPath = 'uploads/thumbnails/' . $newName;
                } catch (\Throwable $e) {
                    log_message('error', 'Gagal update thumbnail: ' . $e->getMessage());
                }
            }

            $tglMulai = $this->request->getPost('tgl_mulai') ?: null;
            $isUnlimited = !empty($this->request->getPost('tgl_selesai_unlimited'));
            $tglSelesai = $isUnlimited ? null : ($this->request->getPost('tgl_selesai') ?: null);
            $wajibPretest = $this->request->getPost('wajib_pretest') !== null ? (int)$this->request->getPost('wajib_pretest') : 1;

            $tipeKelas = $this->request->getPost('tipe_kelas') ?: 'self_paced';
            $minKehadiran = ($tipeKelas === 'self_paced') ? 0 : ((int)($this->request->getPost('min_kehadiran_persen') ?: 80));

            $updateData = [
                'kode_kelas'           => $kodeKelas,
                'judul'                => $judul,
                'deskripsi'            => $this->request->getPost('deskripsi'),
                'thumbnail'            => $thumbnailPath,
                'tipe_kelas'           => $tipeKelas,
                'level'                => $this->request->getPost('level') ?: 'pemula',
                'min_passing_grade'    => (int)$this->request->getPost('min_passing_grade') ?: 70,
                'min_kehadiran_persen' => $minKehadiran,
                'wajib_pretest'        => $wajibPretest,
                'prerequisite_class_id'=> $this->request->getPost('prerequisite_class_id') ? (int)$this->request->getPost('prerequisite_class_id') : null,
                'tgl_mulai'            => $tglMulai,
                'tgl_selesai'          => $tglSelesai,
                'is_published'         => $this->request->getPost('is_published') ? 1 : 0,
            ];

            // Pengaturan nomenklatur sertifikat hanya boleh diubah oleh admin
            if ($role === 'admin') {
                $updateData['format_nomor_sertifikat'] = trim($this->request->getPost('format_nomor_sertifikat') ?: '') ?: null;
                $updateData['nomor_awal_sertifikat']   = (int) ($this->request->getPost('nomor_awal_sertifikat') ?: 1);
            }

            $classModel->update($classId, $updateData);

            // Update instructors (jika admin)
            if ($role === 'admin') {
                $instructors = $this->request->getPost('instructors');
                $roles = $this->request->getPost('instructor_roles');

                $instructorModel->where('class_id', $classId)->delete();
                if (!empty($instructors) && is_array($instructors)) {
                    foreach ($instructors as $idx => $instId) {
                        $instRole = $roles[$instId] ?? 'Narasumber';
                        $instructorModel->insert([
                            'class_id'         => $classId,
                            'user_id'          => $instId,
                            'peran_narasumber' => $instRole,
                            'urutan'           => $idx + 1,
                        ]);
                    }
                }
            }

            return redirect()->to(base_url('classroom/' . $classId))->with('success', 'Pengaturan kelas berhasil diperbarui!');
        }

        $instructorsList = $userModel->where('role', 'pemateri')->orderBy('nama_lengkap', 'ASC')->findAll();
        $allClasses = $classModel->where('id !=', $classId)->orderBy('judul', 'ASC')->findAll();

        return view('dashboard/edit_class', [
            'class'                  => $class,
            'allClasses'             => $allClasses,
            'instructorsList'        => $instructorsList,
            'currentInstructorIds'   => $currentInstructorIds,
            'currentInstructorRoles' => $currentInstructorRoles,
        ]);
    }

    public function deleteClass($classId)
    {
        $role = $this->session->get('user_role');
        if ($role !== 'admin') {
            return redirect()->to(base_url('dashboard'))->with('error', 'Hanya administrator yang dapat menghapus program kelas.');
        }

        $classModel = new ClassModel();
        $class = $classModel->find($classId);
        if (!$class) {
            return redirect()->back()->with('error', 'Kelas tidak ditemukan.');
        }

        // Hapus thumbnail jika ada
        if (!empty($class['thumbnail']) && file_exists(FCPATH . $class['thumbnail'])) {
            @unlink(FCPATH . $class['thumbnail']);
        }

        $classModel->delete($classId);
        return redirect()->to(base_url('dashboard'))->with('success', 'Kelas berhasil dihapus!');
    }

    public function participants()
    {
        $role = $this->session->get('user_role');
        if (!in_array($role, ['admin', 'pemateri'])) {
            return redirect()->to(base_url('dashboard'))->with('error', 'Akses ditolak.');
        }

        $classId = $this->request->getGet('class_id');
        $kategori = $this->request->getGet('kategori');

        $classModel = new ClassModel();
        $userModel = new UserModel();
        $enrollmentModel = new EnrollmentModel();

        $classes = $classModel->orderBy('judul', 'ASC')->findAll();
        $targetClass = !empty($classId) ? $classModel->find($classId) : null;

        $db = \Config\Database::connect();
        if (!empty($classId)) {
            // Filter pendaftaran khusus kelas tertentu
            $builder = $db->table('class_enrollments')
                          ->select('class_enrollments.*, users.id as user_id, users.nama_lengkap, users.email, users.kategori_peserta, users.instansi, users.no_telepon, users.created_at as tgl_daftar_akun, classes.judul as class_title, classes.kode_kelas, classes.slug as class_slug, certificates.nomor_sertifikat, certificates.id as certificate_id')
                          ->join('users', 'users.id = class_enrollments.user_id')
                          ->join('classes', 'classes.id = class_enrollments.class_id')
                          ->join('certificates', 'certificates.enrollment_id = class_enrollments.id', 'left')
                          ->where('class_enrollments.class_id', $classId)
                          ->orderBy('class_enrollments.id', 'DESC');
            if ($kategori) {
                $builder->where('users.kategori_peserta', $kategori);
            }
            $participants = $builder->get()->getResultArray();
        } else {
            // Semua peserta terdaftar di sistem: 1 baris per akun peserta unik
            $builder = $db->table('users')
                          ->select('users.id as user_id, users.nama_lengkap, users.email, users.kategori_peserta, users.instansi, users.no_telepon, users.created_at as tgl_daftar_akun, 
                                    COUNT(class_enrollments.id) as total_kelas, 
                                    SUM(CASE WHEN class_enrollments.is_graduated = 1 THEN 1 ELSE 0 END) as total_lulus,
                                    AVG(class_enrollments.progress_persen) as avg_progress')
                          ->where('users.role', 'peserta')
                          ->join('class_enrollments', 'class_enrollments.user_id = users.id', 'left')
                          ->groupBy(['users.id', 'users.nama_lengkap', 'users.email', 'users.kategori_peserta', 'users.instansi', 'users.no_telepon', 'users.created_at'])
                          ->orderBy('users.id', 'DESC');
            if ($kategori) {
                $builder->where('users.kategori_peserta', $kategori);
            }
            $participants = $builder->get()->getResultArray();
        }

        $totalRegisteredStudents = $userModel->where('role', 'peserta')->countAllResults();
        $totalEnrollments = $enrollmentModel->countAllResults();
        $totalGraduated = $enrollmentModel->where('is_graduated', 1)->countAllResults();

        return view('dashboard/participants', [
            'participants'            => $participants,
            'classes'                 => $classes,
            'selectedClassId'         => $classId,
            'selectedKategori'        => $kategori,
            'targetClass'             => $targetClass,
            'totalRegisteredStudents' => $totalRegisteredStudents,
            'totalEnrollments'        => $totalEnrollments,
            'totalGraduated'          => $totalGraduated,
        ]);
    }

    public function classParticipants($classId)
    {
        $role = $this->session->get('user_role');
        if (!in_array($role, ['admin', 'pemateri'])) {
            return redirect()->to(base_url('dashboard'))->with('error', 'Akses ditolak.');
        }

        $classModel = new ClassModel();
        $class = $classModel->find($classId);
        if (!$class) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound('Kelas tidak ditemukan');
        }

        $userModel = new UserModel();
        $enrollmentModel = new EnrollmentModel();
        $participants = $enrollmentModel->getClassParticipants($classId);

        $totalRegisteredStudents = $userModel->where('role', 'peserta')->countAllResults();
        $totalEnrollments = count($participants);
        $totalGraduated = 0;

        $preScores = [];
        $postScores = [];
        $preCount = 0;
        $postCount = 0;
        $gainTotal = 0;
        $gainCount = 0;

        foreach ($participants as $p) {
            if (!empty($p['is_graduated'])) $totalGraduated++;

            if ($p['pre_test_score'] !== null) {
                $preScores[] = (float)$p['pre_test_score'];
                $preCount++;
            }
            if ($p['post_test_score'] !== null) {
                $postScores[] = (float)$p['post_test_score'];
                $postCount++;
            }
            if ($p['pre_test_score'] !== null && $p['post_test_score'] !== null) {
                $gainTotal += ((float)$p['post_test_score'] - (float)$p['pre_test_score']);
                $gainCount++;
            }
        }

        $examStats = [
            'total_enrolled'  => $totalEnrollments,
            'pre_count'       => $preCount,
            'pre_avg'         => !empty($preScores) ? round(array_sum($preScores) / count($preScores), 1) : null,
            'pre_max'         => !empty($preScores) ? max($preScores) : null,
            'pre_min'         => !empty($preScores) ? min($preScores) : null,
            'post_count'      => $postCount,
            'post_avg'        => !empty($postScores) ? round(array_sum($postScores) / count($postScores), 1) : null,
            'post_max'        => !empty($postScores) ? max($postScores) : null,
            'post_min'        => !empty($postScores) ? min($postScores) : null,
            'graduated_count' => $totalGraduated,
            'pass_rate'       => ($postCount > 0) ? round(($totalGraduated / $postCount) * 100, 1) : 0,
            'avg_gain'        => ($gainCount > 0) ? round($gainTotal / $gainCount, 1) : null,
        ];

        return view('dashboard/participants', [
            'participants'            => $participants,
            'classes'                 => [$class],
            'selectedClassId'         => $classId,
            'selectedKategori'        => null,
            'targetClass'             => $class,
            'totalRegisteredStudents' => $totalRegisteredStudents,
            'totalEnrollments'        => $totalEnrollments,
            'totalGraduated'          => $totalGraduated,
            'examStats'               => $examStats,
        ]);
    }

    public function participantDetail($userId)
    {
        $role = $this->session->get('user_role');
        if (!in_array($role, ['admin', 'pemateri'])) {
            return redirect()->to(base_url('dashboard'))->with('error', 'Akses ditolak.');
        }

        $userModel = new UserModel();
        $student = $userModel->find($userId);
        if (!$student || $student['role'] !== 'peserta') {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound('Data peserta tidak ditemukan.');
        }

        $db = \Config\Database::connect();
        $enrolledClasses = $db->table('class_enrollments')
            ->select('class_enrollments.*, classes.judul as class_title, classes.kode_kelas, classes.slug as class_slug, classes.tipe_kelas, classes.level, classes.min_passing_grade, certificates.id as certificate_id, certificates.nomor_sertifikat, certificates.tgl_terbit as cert_issue_date')
            ->join('classes', 'classes.id = class_enrollments.class_id')
            ->join('certificates', 'certificates.enrollment_id = class_enrollments.id', 'left')
            ->where('class_enrollments.user_id', $userId)
            ->orderBy('class_enrollments.id', 'DESC')
            ->get()
            ->getResultArray();

        $totalClasses = count($enrolledClasses);
        $totalGraduated = 0;
        $totalCertificates = 0;
        $postScores = [];

        foreach ($enrolledClasses as $ec) {
            if (!empty($ec['is_graduated'])) {
                $totalGraduated++;
            }
            if (!empty($ec['certificate_id'])) {
                $totalCertificates++;
            }
            if ($ec['post_test_score'] !== null) {
                $postScores[] = (float)$ec['post_test_score'];
            }
        }

        $avgPostScore = !empty($postScores) ? round(array_sum($postScores) / count($postScores), 1) : null;

        return view('dashboard/participant_detail', [
            'student'           => $student,
            'enrolledClasses'   => $enrolledClasses,
            'totalClasses'      => $totalClasses,
            'totalGraduated'    => $totalGraduated,
            'totalCertificates' => $totalCertificates,
            'avgPostScore'      => $avgPostScore,
        ]);
    }

    public function instructors()
    {
        $role = $this->session->get('user_role');
        if (!in_array($role, ['admin', 'pemateri'])) {
            return redirect()->to(base_url('dashboard'))->with('error', 'Akses ditolak.');
        }

        $userModel = new UserModel();
        $classInstructorModel = new ClassInstructorModel();
        $materialModel = new MaterialModel();

        // Handle tambah pengajar baru (hanya admin)
        if ($this->request->is('post')) {
            if ($role !== 'admin') {
                return redirect()->to(base_url('dashboard/instructors'))->with('error', 'Hanya administrator yang dapat mendaftarkan narasumber baru.');
            }

            $nama = trim($this->request->getPost('nama_lengkap'));
            $email = trim($this->request->getPost('email'));
            $password = $this->request->getPost('password') ?: 'password123';
            $instansi = trim($this->request->getPost('instansi'));
            $telepon = trim($this->request->getPost('no_telepon'));
            $bio = trim($this->request->getPost('bio'));

            // Cek duplikasi email
            $existing = $userModel->where('email', $email)->first();
            if ($existing) {
                return redirect()->back()->withInput()->with('error', 'Email ' . $email . ' sudah terdaftar di sistem.');
            }

            // Handle optional photo upload
            $photoPath = null;
            $filePhoto = $this->request->getFile('foto_profil');
            if ($filePhoto && $filePhoto->isValid() && !$filePhoto->hasMoved()) {
                $targetDir = FCPATH . 'uploads/instructors';
                if (!is_dir($targetDir)) {
                    @mkdir($targetDir, 0777, true);
                }
                @chmod($targetDir, 0777);
                try {
                    $newName = $filePhoto->getRandomName();
                    $filePhoto->move($targetDir, $newName);
                    $photoPath = 'uploads/instructors/' . $newName;
                } catch (\Throwable $e) {
                    log_message('error', 'Gagal upload foto pengajar: ' . $e->getMessage());
                }
            }

            // Handle optional PNG signature upload
            $signaturePath = null;
            $fileSig = $this->request->getFile('tanda_tangan');
            if ($fileSig && $fileSig->isValid() && !$fileSig->hasMoved()) {
                $targetDir = FCPATH . 'uploads/signatures';
                if (!is_dir($targetDir)) {
                    @mkdir($targetDir, 0777, true);
                }
                @chmod($targetDir, 0777);
                try {
                    $newName = $fileSig->getRandomName();
                    $fileSig->move($targetDir, $newName);
                    $signaturePath = 'uploads/signatures/' . $newName;
                } catch (\Throwable $e) {
                    log_message('error', 'Gagal upload tanda tangan: ' . $e->getMessage());
                }
            }

            $userModel->insert([
                'nama_lengkap'  => $nama,
                'email'         => $email,
                'password_hash' => password_hash($password, PASSWORD_BCRYPT),
                'role'          => 'pemateri',
                'instansi'      => $instansi,
                'no_telepon'    => $telepon,
                'foto_profil'   => $photoPath,
                'tanda_tangan'  => $signaturePath,
                'bio'           => $bio,
                'status'        => 'aktif',
            ]);

            return redirect()->to(base_url('dashboard/instructors'))->with('success', 'Narasumber baru (' . $nama . ') berhasil ditambahkan!');
        }

        $search = trim((string)$this->request->getGet('q'));
        $perPage = (int)($this->request->getGet('per_page') ?: 4);
        if ($perPage < 1 || $perPage > 50) $perPage = 4;

        $userModel->where('role', 'pemateri');
        if ($search !== '') {
            $userModel->groupStart()
                      ->like('nama_lengkap', $search)
                      ->orLike('email', $search)
                      ->orLike('instansi', $search)
                      ->groupEnd();
        }

        $instructors = $userModel->orderBy('nama_lengkap', 'ASC')->paginate($perPage, 'instructors');
        $pager = $userModel->pager;

        // Ambil jumlah kelas yang diampu dan total materi untuk masing-masing pengajar
        $db = \Config\Database::connect();
        foreach ($instructors as &$ins) {
            $ins['total_classes'] = $db->table('class_instructors')
                                       ->where('user_id', $ins['id'])
                                       ->countAllResults();

            $ins['total_materials'] = $materialModel->where('instructor_id', $ins['id'])->countAllResults();
        }

        $totalInstructors = $userModel->where('role', 'pemateri')->countAllResults();

        return view('dashboard/instructors', [
            'instructors'      => $instructors,
            'pager'            => $pager,
            'search'           => $search,
            'perPage'          => $perPage,
            'totalInstructors' => $totalInstructors,
        ]);
    }

    public function instructorClasses($instructorId)
    {
        $role = $this->session->get('user_role');
        if (!in_array($role, ['admin', 'pemateri'])) {
            return redirect()->to(base_url('dashboard'))->with('error', 'Akses ditolak.');
        }

        $userModel = new UserModel();
        $instructor = $userModel->find($instructorId);
        if (!$instructor || $instructor['role'] !== 'pemateri') {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound('Data tenaga pengajar / narasumber tidak ditemukan.');
        }

        $db = \Config\Database::connect();
        $classes = $db->table('class_instructors')
                      ->select('classes.*, class_instructors.peran_narasumber, class_instructors.urutan as urutan_pengajar, class_instructors.created_at as tgl_ditugaskan')
                      ->join('classes', 'classes.id = class_instructors.class_id')
                      ->where('class_instructors.user_id', $instructorId)
                      ->orderBy('classes.id', 'DESC')
                      ->get()
                      ->getResultArray();

        $materialModel = new MaterialModel();
        $enrollmentModel = new EnrollmentModel();

        foreach ($classes as &$cls) {
            // Total materi yang dibuat narasumber ini di kelas ini
            $cls['instructor_materials_count'] = $db->table('materials')
                                                    ->join('modules', 'modules.id = materials.module_id')
                                                    ->where('modules.class_id', $cls['id'])
                                                    ->where('materials.instructor_id', $instructorId)
                                                    ->countAllResults();

            // Total materi seluruhnya di kelas ini
            $cls['total_materials_count'] = $db->table('materials')
                                               ->join('modules', 'modules.id = materials.module_id')
                                               ->where('modules.class_id', $cls['id'])
                                               ->countAllResults();

            // Total peserta terdaftar di kelas ini
            $cls['total_students_count'] = $enrollmentModel->where('class_id', $cls['id'])->countAllResults();
        }

        $totalClasses = count($classes);
        $totalMaterialsAll = $materialModel->where('instructor_id', $instructorId)->countAllResults();

        return view('dashboard/instructor_classes', [
            'instructor'        => $instructor,
            'classes'           => $classes,
            'totalClasses'      => $totalClasses,
            'totalMaterialsAll' => $totalMaterialsAll,
        ]);
    }

    public function updateInstructorSignature($instructorId)
    {
        $role = $this->session->get('user_role');
        $userId = $this->session->get('user_id');

        if ($role !== 'admin' && ($role === 'pemateri' && $userId != $instructorId)) {
            return redirect()->to(base_url('dashboard'))->with('error', 'Akses ditolak.');
        }

        $userModel = new UserModel();
        $instructor = $userModel->find($instructorId);
        if (!$instructor) {
            return redirect()->back()->with('error', 'Narasumber tidak ditemukan.');
        }

        $fileSig = $this->request->getFile('tanda_tangan');
        if ($fileSig && $fileSig->isValid() && !$fileSig->hasMoved()) {
            if (!empty($instructor['tanda_tangan']) && file_exists(FCPATH . $instructor['tanda_tangan'])) {
                @unlink(FCPATH . $instructor['tanda_tangan']);
            }

            $targetDir = FCPATH . 'uploads/signatures';
            if (!is_dir($targetDir)) {
                @mkdir($targetDir, 0777, true);
            }
            @chmod($targetDir, 0777);

            try {
                $newName = $fileSig->getRandomName();
                $fileSig->move($targetDir, $newName);
                $userModel->update($instructorId, [
                    'tanda_tangan' => 'uploads/signatures/' . $newName,
                ]);

                return redirect()->back()->with('success', 'Tanda tangan digital (PNG) untuk ' . $instructor['nama_lengkap'] . ' berhasil diperbarui!');
            } catch (\Throwable $e) {
                return redirect()->back()->with('error', 'Gagal memindahkan file tanda tangan: ' . $e->getMessage());
            }
        }

        return redirect()->back()->with('error', 'Gagal mengunggah berkas tanda tangan. Pastikan format berkas gambar valid (PNG).');
    }

    /**
     * Edit / Perbarui Data Tenaga Pengajar
     */
    public function editInstructor($instructorId)
    {
        $role = $this->session->get('user_role');
        $userId = $this->session->get('user_id');

        // Hanya admin atau pengajar yang bersangkutan yang bisa mengedit
        if ($role !== 'admin' && ($role === 'pemateri' && $userId != $instructorId)) {
            return redirect()->to(base_url('dashboard/instructors'))->with('error', 'Akses ditolak.');
        }

        $userModel = new UserModel();
        $instructor = $userModel->find($instructorId);
        if (!$instructor || $instructor['role'] !== 'pemateri') {
            return redirect()->back()->with('error', 'Narasumber tidak ditemukan.');
        }

        $nama = trim($this->request->getPost('nama_lengkap'));
        $email = trim($this->request->getPost('email'));
        $instansi = trim($this->request->getPost('instansi'));
        $telepon = trim($this->request->getPost('no_telepon'));
        $bio = trim($this->request->getPost('bio'));
        $status = $this->request->getPost('status') ?: 'aktif';

        if (empty($nama) || empty($email)) {
            return redirect()->back()->with('error', 'Nama lengkap dan email tidak boleh kosong.');
        }

        // Cek duplikasi email pada user lain
        $existing = $userModel->where('email', $email)->where('id !=', $instructorId)->first();
        if ($existing) {
            return redirect()->back()->with('error', 'Email ' . $email . ' sudah digunakan oleh akun lain.');
        }

        $updateData = [
            'nama_lengkap' => $nama,
            'email'        => $email,
            'instansi'     => $instansi,
            'no_telepon'   => $telepon,
            'bio'          => $bio,
            'status'       => $status,
        ];

        // Jika mengisi password baru
        $password = $this->request->getPost('password');
        if (!empty($password)) {
            $updateData['password_hash'] = password_hash($password, PASSWORD_BCRYPT);
        }

        // Handle upload/ganti foto profil (opsional)
        $filePhoto = $this->request->getFile('foto_profil');
        if ($filePhoto && $filePhoto->isValid() && !$filePhoto->hasMoved()) {
            if (!empty($instructor['foto_profil']) && file_exists(FCPATH . $instructor['foto_profil'])) {
                @unlink(FCPATH . $instructor['foto_profil']);
            }

            $targetDir = FCPATH . 'uploads/instructors';
            if (!is_dir($targetDir)) {
                @mkdir($targetDir, 0777, true);
            }
            @chmod($targetDir, 0777);

            try {
                $newName = $filePhoto->getRandomName();
                $filePhoto->move($targetDir, $newName);
                $updateData['foto_profil'] = 'uploads/instructors/' . $newName;
            } catch (\Throwable $e) {
                log_message('error', 'Gagal upload foto pengajar edit: ' . $e->getMessage());
            }
        }

        // Handle upload/ganti tanda tangan (opsional)
        $fileSig = $this->request->getFile('tanda_tangan');
        if ($fileSig && $fileSig->isValid() && !$fileSig->hasMoved()) {
            if (!empty($instructor['tanda_tangan']) && file_exists(FCPATH . $instructor['tanda_tangan'])) {
                @unlink(FCPATH . $instructor['tanda_tangan']);
            }

            $targetDir = FCPATH . 'uploads/signatures';
            if (!is_dir($targetDir)) {
                @mkdir($targetDir, 0777, true);
            }
            @chmod($targetDir, 0777);

            try {
                $newName = $fileSig->getRandomName();
                $fileSig->move($targetDir, $newName);
                $updateData['tanda_tangan'] = 'uploads/signatures/' . $newName;
            } catch (\Throwable $e) {
                log_message('error', 'Gagal upload tanda tangan edit: ' . $e->getMessage());
            }
        }

        $userModel->skipValidation(true)->update($instructorId, $updateData);

        return redirect()->to(base_url('dashboard/instructors'))->with('success', 'Data tenaga pengajar (' . $nama . ') berhasil diperbarui!');
    }

    /**
     * Hapus Tenaga Pengajar dari Sistem
     */
    public function deleteInstructor($instructorId)
    {
        $role = $this->session->get('user_role');
        $currentUserId = $this->session->get('user_id');

        // Hanya superadmin yang dapat menghapus pengajar
        if ($role !== 'admin') {
            return redirect()->to(base_url('dashboard/instructors'))->with('error', 'Hanya administrator yang memiliki wewenang menghapus tenaga pengajar.');
        }

        // Tidak boleh menghapus diri sendiri
        if ($currentUserId == $instructorId) {
            return redirect()->to(base_url('dashboard/instructors'))->with('error', 'Anda tidak dapat menghapus akun Anda sendiri.');
        }

        $userModel = new UserModel();
        $instructor = $userModel->find($instructorId);
        if (!$instructor || $instructor['role'] !== 'pemateri') {
            return redirect()->back()->with('error', 'Tenaga pengajar tidak ditemukan.');
        }

        $db = \Config\Database::connect();

        // 1. Lepaskan penugasan instruktur di seluruh kelas
        $db->table('class_instructors')->where('user_id', $instructorId)->delete();

        // 2. Jika ada materi yang dia buat, alihkan kepemilikan materi ke akun admin saat ini agar materi tidak hilang
        $materialModel = new MaterialModel();
        $materialModel->where('instructor_id', $instructorId)->set(['instructor_id' => $currentUserId])->update();

        // 3. Hapus berkas tanda tangan fisik jika ada
        if (!empty($instructor['tanda_tangan']) && file_exists(FCPATH . $instructor['tanda_tangan'])) {
            @unlink(FCPATH . $instructor['tanda_tangan']);
        }

        // 4. Hapus user dari database
        $userModel->delete($instructorId);

        return redirect()->to(base_url('dashboard/instructors'))->with('success', 'Tenaga pengajar (' . $instructor['nama_lengkap'] . ') berhasil dihapus dari sistem.');
    }

    public function tests()
    {
        $role = $this->session->get('user_role');
        $userId = $this->session->get('user_id');

        if (!in_array($role, ['admin', 'pemateri'])) {
            return redirect()->to(base_url('dashboard'))->with('error', 'Akses ditolak.');
        }

        $classId = $this->request->getGet('class_id');
        $testModel = new TestModel();
        $classModel = new ClassModel();
        $questionModel = new QuestionModel();
        $attemptModel = new ExamAttemptModel();

        $classes = $classModel->orderBy('judul', 'ASC')->findAll();

        $builder = $testModel->select('tests.*, classes.judul as class_title, classes.kode_kelas, modules.judul_modul')
                             ->join('classes', 'classes.id = tests.class_id')
                             ->join('modules', 'modules.id = tests.module_id', 'left')
                             ->orderBy('classes.id', 'DESC')
                             ->orderBy('tests.tipe_tes', 'ASC');

        if ($classId) {
            $builder->where('tests.class_id', $classId);
        }

        $tests = $builder->findAll();

        foreach ($tests as &$t) {
            $t['total_questions'] = $questionModel->where('test_id', $t['id'])->countAllResults();
            $t['total_attempts'] = $attemptModel->where('test_id', $t['id'])->countAllResults();
            $t['total_passed'] = $attemptModel->where('test_id', $t['id'])->where('is_passed', 1)->countAllResults();
        }

        return view('dashboard/tests', [
            'tests'           => $tests,
            'classes'         => $classes,
            'selectedClassId' => $classId,
        ]);
    }

    public function testQuestions($testId)
    {
        $role = $this->session->get('user_role');
        if (!in_array($role, ['admin', 'pemateri'])) {
            return redirect()->to(base_url('dashboard'))->with('error', 'Akses ditolak.');
        }

        $testModel = new TestModel();
        $classModel = new ClassModel();
        $questionModel = new QuestionModel();
        $optionModel = new QuestionOptionModel();

        $test = $testModel->find($testId);
        if (!$test) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound('Tes / Ujian tidak ditemukan');
        }

        $class = $classModel->find($test['class_id']);

        // Handle tambah butir soal baru
        if ($this->request->is('post')) {
            $teksSoal = trim($this->request->getPost('teks_soal'));
            $bobotSkor = (int)$this->request->getPost('bobot_skor') ?: 10;
            $level = $this->request->getPost('level') ?: 'pemula';
            if (!in_array($level, ['pemula', 'menengah', 'mahir'])) {
                $level = 'pemula';
            }
            $penjelasan = trim($this->request->getPost('penjelasan'));
            $tipeMedia = $this->request->getPost('tipe_media') ?: 'none';
            $mediaUrl = trim($this->request->getPost('media_url') ?: '');
            $options = $this->request->getPost('options');
            $correctKey = $this->request->getPost('correct_option');

            // Handle file upload media jika tipe image, audio, atau video_upload
            $mediaFilePath = null;
            $fileMedia = $this->request->getFile('media_file');
            if ($fileMedia && $fileMedia->isValid() && !$fileMedia->hasMoved()) {
                $targetDir = FCPATH . 'uploads/questions';
                if (!is_dir($targetDir)) {
                    @mkdir($targetDir, 0777, true);
                }
                @chmod($targetDir, 0777);

                try {
                    $newName = $fileMedia->getRandomName();
                    $fileMedia->move($targetDir, $newName);
                    $mediaFilePath = 'uploads/questions/' . $newName;
                } catch (\Throwable $e) {
                    return redirect()->back()->with('error', 'Gagal memindahkan file media: ' . $e->getMessage());
                }
            }

            if (!empty($teksSoal) && !empty($options) && is_array($options)) {
                $countQ = $questionModel->where('test_id', $testId)->countAllResults();
                $qId = $questionModel->insert([
                    'test_id'     => $testId,
                    'teks_soal'   => $teksSoal,
                    'tipe_media'  => $tipeMedia,
                    'media_file'  => $mediaFilePath,
                    'media_url'   => $mediaUrl ?: null,
                    'gambar_soal' => ($tipeMedia === 'image' && $mediaFilePath) ? $mediaFilePath : null,
                    'bobot_skor'  => $bobotSkor,
                    'level'       => $level,
                    'penjelasan'  => $penjelasan,
                    'urutan'      => $countQ + 1,
                ]);

                $optIndex = 1;
                foreach ($options as $key => $optText) {
                    if (trim($optText) === '') continue;
                    $isCorrect = ($key === $correctKey) ? 1 : 0;
                    $optionModel->insert([
                        'question_id' => $qId,
                        'teks_opsi'   => trim($optText),
                        'is_correct'  => $isCorrect,
                        'urutan'      => $optIndex++,
                    ]);
                }

                return redirect()->to(base_url('dashboard/test-questions/' . $testId))->with('success', 'Butir soal baru berhasil ditambahkan!');
            }
        }

        // Ambil seluruh soal pada sesi evaluasi ini beserta opsinya
        $questions = $questionModel->where('test_id', $testId)->orderBy('urutan', 'ASC')->orderBy('id', 'ASC')->findAll();
        foreach ($questions as &$q) {
            $q['options'] = $optionModel->where('question_id', $q['id'])->orderBy('urutan', 'ASC')->findAll();
        }

        // Ambil bank soal dari seluruh sesi evaluasi lain untuk fitur impor & pilih soal
        $bankQuestions = $questionModel->select('questions.*, tests.judul_tes, tests.tipe_tes, classes.judul as class_title')
                                      ->join('tests', 'tests.id = questions.test_id')
                                      ->join('classes', 'classes.id = tests.class_id')
                                      ->where('questions.test_id !=', $testId)
                                      ->orderBy('questions.id', 'DESC')
                                      ->findAll();

        foreach ($bankQuestions as &$bq) {
            $bq['options'] = $optionModel->where('question_id', $bq['id'])->orderBy('urutan', 'ASC')->findAll();
        }

        return view('dashboard/test_questions', [
            'test'          => $test,
            'class'         => $class,
            'questions'     => $questions,
            'bankQuestions' => $bankQuestions,
        ]);
    }

    public function importQuestions($testId)
    {
        $role = $this->session->get('user_role');
        if (!in_array($role, ['admin', 'pemateri'])) {
            return redirect()->to(base_url('dashboard'))->with('error', 'Akses ditolak.');
        }

        $testModel = new TestModel();
        $test = $testModel->find($testId);
        if (!$test) {
            return redirect()->back()->with('error', 'Tes/evaluasi tidak ditemukan.');
        }

        $selectedIds = $this->request->getPost('selected_questions');
        if (empty($selectedIds) || !is_array($selectedIds)) {
            return redirect()->to(base_url('dashboard/test-questions/' . $testId))->with('warning', 'Pilih minimal satu butir soal untuk diimpor.');
        }

        $questionModel = new QuestionModel();
        $optionModel = new QuestionOptionModel();

        $countCurrent = $questionModel->where('test_id', $testId)->countAllResults();
        $importedCount = 0;

        foreach ($selectedIds as $sourceQId) {
            $sourceQ = $questionModel->find((int)$sourceQId);
            if (!$sourceQ) continue;

            $countCurrent++;
            $newQId = $questionModel->insert([
                'test_id'     => $testId,
                'teks_soal'   => $sourceQ['teks_soal'],
                'tipe_media'  => $sourceQ['tipe_media'] ?? 'none',
                'media_file'  => $sourceQ['media_file'] ?? null,
                'media_url'   => $sourceQ['media_url'] ?? null,
                'gambar_soal' => $sourceQ['gambar_soal'] ?? null,
                'bobot_skor'  => $sourceQ['bobot_skor'] ?? 10,
                'level'       => $sourceQ['level'] ?? 'pemula',
                'penjelasan'  => $sourceQ['penjelasan'] ?? null,
                'urutan'      => $countCurrent,
            ]);

            $sourceOptions = $optionModel->where('question_id', $sourceQ['id'])->orderBy('urutan', 'ASC')->findAll();
            foreach ($sourceOptions as $opt) {
                $optionModel->insert([
                    'question_id' => $newQId,
                    'teks_opsi'   => $opt['teks_opsi'],
                    'gambar_opsi' => $opt['gambar_opsi'] ?? null,
                    'is_correct'  => $opt['is_correct'],
                    'urutan'      => $opt['urutan'],
                ]);
            }

            $importedCount++;
        }

        return redirect()->to(base_url('dashboard/test-questions/' . $testId))->with('success', "Berhasil menambahkan {$importedCount} butir soal dari Bank Soal ke dalam evaluasi ini!");
    }

    public function updateTestSettings($testId)
    {
        $role = $this->session->get('user_role');
        if (!in_array($role, ['admin', 'pemateri'])) {
            return redirect()->to(base_url('dashboard'))->with('error', 'Akses ditolak.');
        }

        $testModel = new TestModel();
        $test = $testModel->find($testId);
        if (!$test) {
            return redirect()->back()->with('error', 'Tes tidak ditemukan.');
        }

        $testModel->update($testId, [
            'judul_tes'     => $this->request->getPost('judul_tes') ?: $test['judul_tes'],
            'durasi_menit'  => (int)$this->request->getPost('durasi_menit') ?: $test['durasi_menit'],
            'passing_grade' => (int)$this->request->getPost('passing_grade'),
            'max_attempt'   => (int)$this->request->getPost('max_attempt') ?: $test['max_attempt'],
            'acak_soal'     => $this->request->getPost('acak_soal') ? 1 : 0,
        ]);

        return redirect()->back()->with('success', 'Pengaturan evaluasi tes berhasil diperbarui!');
    }

    public function deleteQuestion($questionId)
    {
        $role = $this->session->get('user_role');
        if (!in_array($role, ['admin', 'pemateri'])) {
            return redirect()->to(base_url('dashboard'))->with('error', 'Akses ditolak.');
        }

        $questionModel = new QuestionModel();
        $optionModel = new QuestionOptionModel();

        $question = $questionModel->find($questionId);
        if (!$question) {
            return redirect()->back()->with('error', 'Soal tidak ditemukan.');
        }

        if (!empty($question['media_file']) && file_exists(FCPATH . $question['media_file'])) {
            @unlink(FCPATH . $question['media_file']);
        }

        $testId = $question['test_id'];
        $optionModel->where('question_id', $questionId)->delete();
        $questionModel->delete($questionId);

        return redirect()->to(base_url('dashboard/test-questions/' . $testId))->with('success', 'Butir soal berhasil dihapus!');
    }

    /**
     * Halaman Pengaturan Nomenklatur & Penomoran Sertifikat
     */
    public function certificateSettings()
    {
        $role = $this->session->get('user_role');
        if ($role !== 'admin') {
            return redirect()->to(base_url('dashboard'))->with('error', 'Akses ditolak. Pengaturan sertifikat hanya dapat diakses oleh Administrator.');
        }

        $settingModel = new SettingModel();
        $classModel = new ClassModel();
        $certModel = new CertificateModel();

        if ($this->request->is('post')) {
            $actionType = $this->request->getPost('action_type') ?: 'update_format';

            if ($actionType === 'update_signer') {
                $signerName = trim((string) $this->request->getPost('certificate_signer_name'));
                $signerPosition = trim((string) $this->request->getPost('certificate_signer_position'));
                $signerPosition2 = trim((string) $this->request->getPost('certificate_signer_position_line2'));
                $signerNip = trim((string) $this->request->getPost('certificate_signer_nip'));
                $signerCity = trim((string) $this->request->getPost('certificate_city') ?: 'Cilacap');
                $signatureType = trim((string) $this->request->getPost('certificate_signature_type') ?: 'upload');

                $sigSize = max(35, min(120, (int) ($this->request->getPost('certificate_sig_size') ?: 65)));
                $stampSize = max(45, min(150, (int) ($this->request->getPost('certificate_stamp_size') ?: 85)));
                $stampOffsetX = max(-150, min(150, (int) ($this->request->getPost('certificate_stamp_offset_x') ?? 0)));

                $settingModel->setSetting('certificate_signer_name', $signerName);
                $settingModel->setSetting('certificate_signer_position', $signerPosition);
                $settingModel->setSetting('certificate_signer_position_line2', $signerPosition2);
                $settingModel->setSetting('certificate_signer_nip', $signerNip);
                $settingModel->setSetting('certificate_city', $signerCity);
                $settingModel->setSetting('certificate_signature_type', $signatureType);
                $settingModel->setSetting('certificate_sig_size', (string) $sigSize);
                $settingModel->setSetting('certificate_stamp_size', (string) $stampSize);
                $settingModel->setSetting('certificate_stamp_offset_x', (string) $stampOffsetX);

                // 1. Cek Hapus Tanda Tangan
                if ($this->request->getPost('delete_signature') === '1') {
                    // Catatan: File fisik lama tidak di-unlink agar sertifikat yang telah diterbitkan tetap utuh
                    $settingModel->setSetting('certificate_signer_signature', '');
                }

                // 2. Upload Berkas Tanda Tangan (PNG/Gambar)
                $fileSig = $this->request->getFile('tanda_tangan');
                if ($fileSig && $fileSig->isValid() && !$fileSig->hasMoved()) {
                    $targetDir = FCPATH . 'uploads/signatures';
                    if (!is_dir($targetDir)) {
                        @mkdir($targetDir, 0777, true);
                    }
                    @chmod($targetDir, 0777);

                    $newName = $fileSig->getRandomName();
                    $fileSig->move($targetDir, $newName);
                    $settingModel->setSetting('certificate_signer_signature', 'uploads/signatures/' . $newName);
                    $settingModel->setSetting('certificate_signature_type', 'upload');
                }

                // 3. Simpan Tanda Tangan Digital dari Canvas Pad
                $canvasData = $this->request->getPost('digital_canvas_data');
                if ($signatureType === 'digital_canvas' && !empty($canvasData) && str_starts_with($canvasData, 'data:image/png;base64,')) {
                    $targetDir = FCPATH . 'uploads/signatures';
                    if (!is_dir($targetDir)) {
                        @mkdir($targetDir, 0777, true);
                    }
                    @chmod($targetDir, 0777);

                    $rawBase64 = substr($canvasData, strpos($canvasData, ',') + 1);
                    $decoded = base64_decode($rawBase64);
                    if ($decoded !== false) {
                        $canvasFileName = 'sig_digital_' . time() . '_' . bin2hex(random_bytes(4)) . '.png';
                        file_put_contents($targetDir . '/' . $canvasFileName, $decoded);
                        $settingModel->setSetting('certificate_signer_signature', 'uploads/signatures/' . $canvasFileName);
                    }
                }

                // 4. Cek Hapus Stempel
                if ($this->request->getPost('delete_stamp') === '1') {
                    // Catatan: File fisik lama tidak di-unlink agar sertifikat yang telah diterbitkan tetap utuh
                    $settingModel->setSetting('certificate_signer_stamp', '');
                }

                // 5. Upload Berkas Stempel Resmi (PNG)
                $fileStamp = $this->request->getFile('stempel');
                if ($fileStamp && $fileStamp->isValid() && !$fileStamp->hasMoved()) {
                    $stampDir = FCPATH . 'uploads/stamps';
                    if (!is_dir($stampDir)) {
                        @mkdir($stampDir, 0777, true);
                    }
                    @chmod($stampDir, 0777);

                    $newStampName = $fileStamp->getRandomName();
                    $fileStamp->move($stampDir, $newStampName);
                    $settingModel->setSetting('certificate_signer_stamp', 'uploads/stamps/' . $newStampName);
                }

                return redirect()->to(base_url('dashboard/certificate-settings#tabSigner'))->with('success', 'Pengaturan penandatangan & stempel resmi sertifikat berhasil disimpan!');
            }

            // Format penomoran
            $defaultFormat = trim($this->request->getPost('certificate_format_default') ?: '');
            $defaultStartNumber = (int) ($this->request->getPost('certificate_start_number_default') ?: 1);

            $settingModel->setSetting('certificate_format_default', $defaultFormat ?: '{NO_3}/PP.05.1-Pu/3301/{ROMAWI}/{TAHUN}');
            $settingModel->setSetting('certificate_start_number_default', (string) max(1, $defaultStartNumber));

            return redirect()->to(base_url('dashboard/certificate-settings#tabNumbering'))->with('success', 'Pengaturan nomenklatur sertifikat global berhasil disimpan!');
        }

        $defaultFormat = $settingModel->getSetting('certificate_format_default', '{NO_3}/PP.05.1-Pu/3301/{ROMAWI}/{TAHUN}');
        $defaultStartNumber = (int) $settingModel->getSetting('certificate_start_number_default', 1);

        $signerName = $settingModel->getSetting('certificate_signer_name', 'Dr. Budi Santoso, M.Si.');
        $signerPosition = $settingModel->getSetting('certificate_signer_position', 'Ketua Komisi Pemilihan Umum');
        $signerPosition2 = $settingModel->getSetting('certificate_signer_position_line2', null);

        // Jika setting baris 2 belum pernah disimpan & posisi masih teks gabungan lama
        if ($signerPosition2 === null) {
            if ($signerPosition === 'Ketua Komisi Pemilihan Umum Kabupaten Cilacap') {
                $signerPosition = 'Ketua Komisi Pemilihan Umum';
                $signerPosition2 = 'Kabupaten Cilacap';
            } else {
                $signerPosition2 = '';
            }
        }

        $signerNip = $settingModel->getSetting('certificate_signer_nip', '');
        $signerCity = $settingModel->getSetting('certificate_city', 'Cilacap');
        $signerSignature = $settingModel->getSetting('certificate_signer_signature', '');
        $signatureType = $settingModel->getSetting('certificate_signature_type', 'upload');
        $signerStamp = $settingModel->getSetting('certificate_signer_stamp', '');
        $sigSize = (int) $settingModel->getSetting('certificate_sig_size', 65);
        $stampSize = (int) $settingModel->getSetting('certificate_stamp_size', 85);
        $stampOffsetX = (int) $settingModel->getSetting('certificate_stamp_offset_x', 0);

        $classes = $classModel->orderBy('id', 'DESC')->findAll();
        foreach ($classes as &$cls) {
            $cls['total_issued'] = $certModel->where('class_id', $cls['id'])->countAllResults();
            $effectiveFormat = !empty($cls['format_nomor_sertifikat']) ? $cls['format_nomor_sertifikat'] : $defaultFormat;
            $effectiveStart = !empty($cls['nomor_awal_sertifikat']) ? (int)$cls['nomor_awal_sertifikat'] : $defaultStartNumber;
            $nextSeq = $effectiveStart + $cls['total_issued'];
            $cls['preview_next_number'] = CertificateModel::renderNumberTemplate($effectiveFormat, $nextSeq, $cls);
        }

        return view('dashboard/certificate_settings', [
            'defaultFormat'      => $defaultFormat,
            'defaultStartNumber' => $defaultStartNumber,
            'signerName'         => $signerName,
            'signerPosition'     => $signerPosition,
            'signerPosition2'    => $signerPosition2,
            'signerNip'          => $signerNip,
            'signerCity'         => $signerCity,
            'signerSignature'    => $signerSignature,
            'signatureType'      => $signatureType,
            'signerStamp'        => $signerStamp,
            'sigSize'            => $sigSize,
            'stampSize'          => $stampSize,
            'stampOffsetX'       => $stampOffsetX,
            'classes'            => $classes,
        ]);
    }

    /**
     * Update Pengaturan Sertifikat Khusus untuk Kelas Tertentu
     */
    public function updateClassCertSetting($classId)
    {
        $role = $this->session->get('user_role');
        if ($role !== 'admin') {
            return redirect()->to(base_url('dashboard'))->with('error', 'Akses ditolak.');
        }

        $classModel = new ClassModel();
        $class = $classModel->find($classId);
        if (!$class) {
            return redirect()->back()->with('error', 'Kelas tidak ditemukan.');
        }

        $format = trim($this->request->getPost('format_nomor_sertifikat') ?: '');
        $startNumber = (int) ($this->request->getPost('nomor_awal_sertifikat') ?: 1);

        $classModel->update($classId, [
            'format_nomor_sertifikat' => $format ?: null, // null = mewarisi format global
            'nomor_awal_sertifikat'   => max(1, $startNumber),
        ]);

        return redirect()->to(base_url('dashboard/certificate-settings'))->with('success', 'Pengaturan format sertifikat untuk kelas "' . $class['judul'] . '" berhasil diperbarui!');
    }

    /**
     * Tambah Sesi Kuis / Evaluasi Baru
     */
    public function addTest()
    {
        $role = $this->session->get('user_role');
        if (!in_array($role, ['admin', 'pemateri'])) {
            return redirect()->to(base_url('dashboard'))->with('error', 'Akses ditolak.');
        }

        $classId = (int)$this->request->getPost('class_id');
        $moduleId = $this->request->getPost('module_id') ? (int)$this->request->getPost('module_id') : null;
        $tipeTes = $this->request->getPost('tipe_tes') ?: 'kuis';
        $judulTes = trim($this->request->getPost('judul_tes') ?? '');
        $durasiMenit = (int)$this->request->getPost('durasi_menit') ?: 15;
        $passingGrade = (int)$this->request->getPost('passing_grade') ?: 70;
        $maxAttempt = (int)$this->request->getPost('max_attempt') ?: 3;
        $acakSoal = $this->request->getPost('acak_soal') ? 1 : 0;

        if (!$classId || empty($judulTes)) {
            return redirect()->back()->with('error', 'Program kelas dan judul evaluasi wajib diisi.');
        }

        $testModel = new TestModel();
        $testId = $testModel->insert([
            'class_id'      => $classId,
            'module_id'     => $moduleId,
            'tipe_tes'      => $tipeTes,
            'judul_tes'     => $judulTes,
            'durasi_menit'  => $durasiMenit,
            'passing_grade' => $passingGrade,
            'max_attempt'   => $maxAttempt,
            'acak_soal'     => $acakSoal,
            'is_active'     => 1,
        ]);

        return redirect()->to(base_url('dashboard/test-questions/' . $testId))->with('success', 'Sesi ' . strtoupper(str_replace('_', ' ', $tipeTes)) . ' berhasil dibuat! Silakan tambahkan butir soal di bawah ini.');
    }

    /**
     * Hapus Sesi Tes / Kuis
     */
    public function deleteTest($testId)
    {
        $role = $this->session->get('user_role');
        if (!in_array($role, ['admin', 'pemateri'])) {
            return redirect()->to(base_url('dashboard'))->with('error', 'Akses ditolak.');
        }

        $testModel = new TestModel();
        $test = $testModel->find($testId);
        if (!$test) {
            return redirect()->back()->with('error', 'Tes tidak ditemukan.');
        }

        $testModel->delete($testId);
        return redirect()->back()->with('success', 'Sesi evaluasi/kuis berhasil dihapus.');
    }

    /**
     * Tambah Modul Pembelajaran Baru (Modul 1, Modul 2, dsb)
     */
    public function addModule()
    {
        $role = $this->session->get('user_role');
        if (!in_array($role, ['admin', 'pemateri'])) {
            return redirect()->to(base_url('dashboard'))->with('error', 'Akses ditolak.');
        }

        $classId = (int)$this->request->getPost('class_id');
        $judulModul = trim($this->request->getPost('judul_modul') ?? '');
        $deskripsi = trim($this->request->getPost('deskripsi') ?? '');
        $urutan = (int)$this->request->getPost('urutan') ?: 1;

        if (!$classId || empty($judulModul)) {
            return redirect()->back()->with('error', 'Judul modul wajib diisi.');
        }

        $moduleModel = new ModuleModel();
        $moduleModel->insert([
            'class_id'    => $classId,
            'judul_modul' => $judulModul,
            'deskripsi'   => $deskripsi,
            'urutan'      => $urutan,
        ]);

        return redirect()->back()->with('success', 'Modul pembelajaran berhasil ditambahkan!');
    }

    /**
     * Edit Modul Pembelajaran
     */
    public function editModule($moduleId)
    {
        $role = $this->session->get('user_role');
        if (!in_array($role, ['admin', 'pemateri'])) {
            return redirect()->to(base_url('dashboard'))->with('error', 'Akses ditolak.');
        }

        $moduleModel = new ModuleModel();
        $module = $moduleModel->find($moduleId);
        if (!$module) {
            return redirect()->back()->with('error', 'Modul tidak ditemukan.');
        }

        $judulModul = trim($this->request->getPost('judul_modul') ?? '');
        $deskripsi = trim($this->request->getPost('deskripsi') ?? '');
        $urutan = (int)$this->request->getPost('urutan') ?: $module['urutan'];

        $moduleModel->update($moduleId, [
            'judul_modul' => $judulModul ?: $module['judul_modul'],
            'deskripsi'   => $deskripsi,
            'urutan'      => $urutan,
        ]);

        return redirect()->back()->with('success', 'Modul pembelajaran berhasil diperbarui!');
    }

    /**
     * Hapus Modul Pembelajaran
     */
    public function deleteModule($moduleId)
    {
        $role = $this->session->get('user_role');
        if (!in_array($role, ['admin', 'pemateri'])) {
            return redirect()->to(base_url('dashboard'))->with('error', 'Akses ditolak.');
        }

        $moduleModel = new ModuleModel();
        $module = $moduleModel->find($moduleId);
        if (!$module) {
            return redirect()->back()->with('error', 'Modul tidak ditemukan.');
        }

        // Cek apakah ada materi di dalamnya
        $materialModel = new MaterialModel();
        $materialCount = $materialModel->where('module_id', $moduleId)->countAllResults();
        if ($materialCount > 0) {
            return redirect()->back()->with('error', 'Modul tidak dapat dihapus karena masih memuat ' . $materialCount . ' materi. Hapus atau pindahkan materi terlebih dahulu.');
        }

        $moduleModel->delete($moduleId);
        return redirect()->back()->with('success', 'Modul berhasil dihapus!');
    }
}
