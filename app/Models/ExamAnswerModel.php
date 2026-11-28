<?php

namespace App\Models;

use CodeIgniter\Model;

class ExamAnswerModel extends Model
{
    protected $table            = 'exam_answers';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $protectFields    = true;
    protected $allowedFields    = [
        'attempt_id',
        'question_id',
        'selected_option_id',
        'is_correct',
    ];
}
