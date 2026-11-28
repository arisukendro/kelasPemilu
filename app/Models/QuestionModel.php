<?php

namespace App\Models;

use CodeIgniter\Model;

class QuestionModel extends Model
{
    protected $table            = 'questions';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $protectFields    = true;
    protected $allowedFields    = [
        'test_id',
        'teks_soal',
        'gambar_soal',
        'tipe_media',
        'media_file',
        'media_url',
        'bobot_skor',
        'level',
        'penjelasan',
        'urutan',
    ];
}
