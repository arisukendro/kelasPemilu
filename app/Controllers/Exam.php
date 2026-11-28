<?php

namespace App\Controllers;

use App\Models\TestModel;
use App\Models\QuestionModel;
use App\Models\QuestionOptionModel;
use App\Models\ExamAttemptModel;
use App\Models\ExamAnswerModel;
use App\Models\EnrollmentModel;
use App\Models\ClassModel;

class Exam extends BaseController
{
    protected TestModel $testModel;
    protected ExamAttemptModel $attemptModel;
    protected EnrollmentModel $enrollmentModel;

    public function __construct()
    {
        $this->testModel = new TestModel();
        $this->attemptModel = new ExamAttemptModel();
        $this->enrollmentModel = new EnrollmentModel();
    }

    public function start($testId)
    {
        $userId = $this->session->get('user_id');
        $test = $this->testModel->find($testId);
        if (!$test) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound('Tes tidak ditemukan');
        }

        $classModel = new ClassModel();
        $class = $classModel->find($test['class_id']);

        $userRole = $this->session->get('user_role');
        $isPreview = ($this->request->getGet('preview') == 1 || in_array($userRole, ['admin', 'pemateri']));
        $durationSeconds = ((int)$test['durasi_menit']) * 60;

        $enrollment = $this->enrollmentModel->where('class_id', $test['class_id'])->where('user_id', $userId)->first();
        if (!$enrollment && $userRole === 'peserta') {
            return redirect()->to(base_url('classes/detail/' . $class['slug']))->with('error', 'Silakan mendaftar kelas ini terlebih dahulu.');
        }

        // Cek syarat kelulusan materi modul sebelum mengikuti Kuis Modul bagi peserta
        if (in_array($test['tipe_tes'], ['kuis', 'kuis_modul']) && !empty($test['module_id']) && $userRole === 'peserta' && !$isPreview) {
            $materialModel = new \App\Models\MaterialModel();
            $moduleMaterials = $materialModel->where('module_id', $test['module_id'])->findAll();
            if (!empty($moduleMaterials) && $enrollment) {
                $progressModel = new \App\Models\MaterialProgressModel();
                foreach ($moduleMaterials as $modMat) {
                    $done = $progressModel->where('enrollment_id', $enrollment['id'])
                                          ->where('material_id', $modMat['id'])
                                          ->where('is_completed', 1)
                                          ->first();
                    if (!$done) {
                        return redirect()->to(base_url('classroom/' . $test['class_id']))
                            ->with('error', 'Akses Kuis Modul belum dibuka! Anda wajib menyelesaikan seluruh materi pada modul ini terlebih dahulu.');
                    }
                }
            }
        }

        // Cek syarat kelulusan seluruh materi sebelum mengikuti Post-Test bagi peserta
        if ($test['tipe_tes'] === 'post_test' && $userRole === 'peserta' && !$isPreview) {
            $moduleModel = new \App\Models\ModuleModel();
            $allModules = $moduleModel->getModulesWithMaterials($test['class_id']);
            $totalMaterialsCount = 0;
            foreach ($allModules as $m) {
                $totalMaterialsCount += count($m['materials'] ?? []);
            }

            if ($totalMaterialsCount > 0 && $enrollment) {
                $progressModel = new \App\Models\MaterialProgressModel();
                $completedCount = $progressModel->where('enrollment_id', $enrollment['id'])
                                                ->where('is_completed', 1)
                                                ->countAllResults();
                if ($completedCount < $totalMaterialsCount) {
                    return redirect()->to(base_url('classroom/' . $test['class_id']))
                        ->with('error', 'Akses Post-Test belum dibuka! Anda wajib menyelesaikan seluruh materi pembelajaran terlebih dahulu (' . $completedCount . ' dari ' . $totalMaterialsCount . ' materi telah diselesaikan).');
                }
            }
        }

        // Cek attempt yang masih berjalan
        $activeAttempt = $this->attemptModel->where('test_id', $testId)
                                            ->where('user_id', $userId)
                                            ->where('status', 'sedang_mengerjakan')
                                            ->orderBy('id', 'DESC')
                                            ->first();

        // Jika attempt sebelumnya sudah melebihi batas waktu (kedaluwarsa)
        if ($activeAttempt) {
            $elapsed = time() - strtotime($activeAttempt['waktu_mulai']);
            if ($isPreview) {
                // Untuk mode pratinjau oleh pengajar/admin, reset waktu_mulai agar pengajar selalu mulai dari awal
                $this->attemptModel->update($activeAttempt['id'], [
                    'waktu_mulai' => date('Y-m-d H:i:s'),
                ]);
                $activeAttempt['waktu_mulai'] = date('Y-m-d H:i:s');
            } elseif ($elapsed >= $durationSeconds + 15) {
                // Untuk peserta yang waktunya telah habis saat meninggalkan halaman
                $this->attemptModel->update($activeAttempt['id'], [
                    'status'        => 'selesai',
                    'waktu_selesai' => date('Y-m-d H:i:s', strtotime($activeAttempt['waktu_mulai']) + $durationSeconds),
                ]);
                return redirect()->to(base_url('exam/result/' . $activeAttempt['id']))->with('warning', 'Waktu pengerjaan ujian Anda sebelumnya telah berakhir.');
            }
        }

        // Cek jumlah attempt yang sudah selesai
        $completedAttempts = $this->attemptModel->where('test_id', $testId)
                                                ->where('user_id', $userId)
                                                ->where('status', 'selesai')
                                                ->countAllResults();

        if (!$activeAttempt && $completedAttempts >= $test['max_attempt'] && !$isPreview) {
            return redirect()->to(base_url('classroom/' . $test['class_id']))->with('warning', 'Anda sudah mencapai batas maksimum percobaan (' . $test['max_attempt'] . 'x).');
        }

        if (!$activeAttempt) {
            // Buat attempt baru
            $attemptId = $this->attemptModel->insert([
                'test_id'       => $testId,
                'user_id'       => $userId,
                'enrollment_id' => $enrollment ? $enrollment['id'] : null,
                'attempt_ke'    => $completedAttempts + 1,
                'waktu_mulai'   => date('Y-m-d H:i:s'),
                'status'        => 'sedang_mengerjakan',
            ]);
            $attempt = $this->attemptModel->find($attemptId);
        } else {
            $attempt = $activeAttempt;
        }

        // Hitung sisa detik secara akurat dari sisi server
        if ($isPreview) {
            $remainingSeconds = $durationSeconds;
        } else {
            $elapsedSeconds = max(0, time() - strtotime($attempt['waktu_mulai']));
            $remainingSeconds = max(0, $durationSeconds - $elapsedSeconds);
        }

        // Ambil soal & opsi
        $testWithQuestions = $this->testModel->getTestWithQuestions($testId, (bool)$test['acak_soal']);

        return view('exam/start', [
            'test'             => $testWithQuestions,
            'class'            => $class,
            'attempt'          => $attempt,
            'remainingSeconds' => $remainingSeconds,
            'isPreview'        => $isPreview,
        ]);
    }

    public function submit($attemptId)
    {
        $userId = $this->session->get('user_id');
        $attempt = $this->attemptModel->find($attemptId);

        if (!$attempt || $attempt['user_id'] != $userId) {
            return redirect()->to(base_url('dashboard'))->with('error', 'Sesi ujian tidak valid.');
        }

        if ($attempt['status'] === 'selesai') {
            return redirect()->to(base_url('exam/result/' . $attemptId));
        }

        $test = $this->testModel->find($attempt['test_id']);
        $answers = $this->request->getPost('answers'); // array question_id => option_id

        $questionModel = new QuestionModel();
        $optionModel = new QuestionOptionModel();
        $answerModel = new ExamAnswerModel();

        $questions = $questionModel->where('test_id', $test['id'])->findAll();
        $totalQuestions = count($questions);
        $totalCorrect = 0;
        $totalWeight = 0;
        $earnedWeight = 0;

        foreach ($questions as $q) {
            $totalWeight += $q['bobot_skor'];
            $selectedOptId = isset($answers[$q['id']]) ? (int)$answers[$q['id']] : null;
            $isCorrect = 0;

            if ($selectedOptId) {
                $option = $optionModel->find($selectedOptId);
                if ($option && $option['is_correct']) {
                    $isCorrect = 1;
                    $totalCorrect++;
                    $earnedWeight += $q['bobot_skor'];
                }
            }

            $answerModel->insert([
                'attempt_id'         => $attemptId,
                'question_id'        => $q['id'],
                'selected_option_id' => $selectedOptId,
                'is_correct'         => $isCorrect,
            ]);
        }

        $finalScore = ($totalWeight > 0) ? round(($earnedWeight / $totalWeight) * 100, 2) : 0;
        $isPassed = ($finalScore >= $test['passing_grade']) ? 1 : 0;

        $this->attemptModel->update($attemptId, [
            'waktu_selesai' => date('Y-m-d H:i:s'),
            'total_soal'    => $totalQuestions,
            'total_benar'   => $totalCorrect,
            'skor_akhir'    => $finalScore,
            'status'        => 'selesai',
            'is_passed'     => $isPassed,
        ]);

        // Update score di enrollment jika pre-test / post-test
        if ($attempt['enrollment_id']) {
            if ($test['tipe_tes'] === 'pre_test') {
                $this->enrollmentModel->update($attempt['enrollment_id'], [
                    'pre_test_score' => $finalScore,
                ]);
            } elseif ($test['tipe_tes'] === 'post_test') {
                $this->enrollmentModel->update($attempt['enrollment_id'], [
                    'post_test_score' => $finalScore,
                ]);
            }
        }

        return redirect()->to(base_url('exam/result/' . $attemptId));
    }

    public function result($attemptId)
    {
        $userId = $this->session->get('user_id');
        $attempt = $this->attemptModel->find($attemptId);
        if (!$attempt || ($attempt['user_id'] != $userId && $this->session->get('user_role') === 'peserta')) {
            return redirect()->to(base_url('dashboard'));
        }

        $test = $this->testModel->find($attempt['test_id']);
        $classModel = new ClassModel();
        $class = $classModel->find($test['class_id']);

        $userModel = new \App\Models\UserModel();
        $student = $userModel->find($attempt['user_id']);
        $isSupervisor = (in_array($this->session->get('user_role'), ['admin', 'pemateri']) && $attempt['user_id'] != $userId);

        $answerModel = new ExamAnswerModel();
        $answers = $answerModel->select('exam_answers.*, questions.teks_soal, questions.penjelasan, questions.tipe_media, questions.media_file, questions.media_url, question_options.teks_opsi as selected_text')
                               ->join('questions', 'questions.id = exam_answers.question_id')
                               ->join('question_options', 'question_options.id = exam_answers.selected_option_id', 'left')
                               ->where('exam_answers.attempt_id', $attemptId)
                               ->findAll();

        $optionModel = new \App\Models\QuestionOptionModel();
        foreach ($answers as &$ans) {
            $correctOption = $optionModel->where('question_id', $ans['question_id'])
                                         ->where('is_correct', 1)
                                         ->first();
            $ans['correct_option_text'] = $correctOption ? $correctOption['teks_opsi'] : null;
        }

        // Cari materi berikutnya jika ini adalah kuis modul
        $nextMaterial = null;
        if (in_array($test['tipe_tes'], ['kuis', 'kuis_modul']) && !empty($test['module_id'])) {
            $moduleModel = new \App\Models\ModuleModel();
            $allModules = $moduleModel->getModulesWithMaterials($test['class_id']);
            $quizzes = $this->testModel->where('class_id', $test['class_id'])->whereIn('tipe_tes', ['kuis', 'kuis_modul'])->findAll();

            $quizzesByMod = [];
            foreach ($quizzes as $q) {
                if (!empty($q['module_id'])) {
                    $quizzesByMod[$q['module_id']][] = $q;
                }
            }

            $learningPath = [];
            foreach ($allModules as $m) {
                foreach ($m['materials'] as $mat) {
                    $learningPath[] = ['type' => 'material', 'id' => $mat['id'], 'data' => $mat];
                }
                if (!empty($quizzesByMod[$m['id']])) {
                    foreach ($quizzesByMod[$m['id']] as $qz) {
                        $learningPath[] = ['type' => 'quiz', 'id' => $qz['id'], 'data' => $qz];
                    }
                }
            }

            for ($i = 0; $i < count($learningPath); $i++) {
                if ($learningPath[$i]['type'] === 'quiz' && $learningPath[$i]['id'] == $test['id']) {
                    if ($i < count($learningPath) - 1 && $learningPath[$i + 1]['type'] === 'material') {
                        $nextMaterial = $learningPath[$i + 1]['data'];
                    }
                    break;
                }
            }
        }

        return view('exam/result', [
            'attempt'      => $attempt,
            'test'         => $test,
            'class'        => $class,
            'answers'      => $answers,
            'nextMaterial' => $nextMaterial,
            'isSupervisor' => $isSupervisor,
            'student'      => $student,
        ]);
    }
}
