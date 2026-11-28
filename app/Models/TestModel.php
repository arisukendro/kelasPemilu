<?php

namespace App\Models;

use CodeIgniter\Model;

class TestModel extends Model
{
    protected $table            = 'tests';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $protectFields    = true;
    protected $allowedFields    = [
        'class_id',
        'module_id',
        'tipe_tes',
        'judul_tes',
        'durasi_menit',
        'passing_grade',
        'acak_soal',
        'max_attempt',
        'is_active',
        'created_at',
        'updated_at',
    ];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    public function __construct()
    {
        parent::__construct();
        $this->ensureSchema();
    }

    protected function ensureSchema(): void
    {
        try {
            $db = \Config\Database::connect();
            $db->query("ALTER TABLE `{$this->table}` MODIFY COLUMN `tipe_tes` VARCHAR(50) NOT NULL DEFAULT 'kuis'");
        } catch (\Throwable $e) {
            log_message('error', 'Error ensuring test columns: ' . $e->getMessage());
        }
    }

    public function getTestWithQuestions($testId, $shuffle = true)
    {
        $test = $this->find($testId);
        if (!$test) return null;

        $questionModel = new QuestionModel();
        $optionModel = new QuestionOptionModel();

        $questions = $questionModel->where('test_id', $testId)->findAll();
        if ($shuffle && $test['acak_soal']) {
            shuffle($questions);
        }

        foreach ($questions as &$q) {
            $options = $optionModel->where('question_id', $q['id'])->findAll();
            if ($shuffle && $test['acak_soal']) {
                shuffle($options);
            }
            $q['options'] = $options;
        }

        $test['questions'] = $questions;
        return $test;
    }
}
