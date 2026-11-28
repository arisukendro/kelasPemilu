<?php

namespace App\Models;

use CodeIgniter\Model;

class MaterialProgressModel extends Model
{
    protected $table            = 'material_progress';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $protectFields    = true;
    protected $allowedFields    = [
        'enrollment_id',
        'material_id',
        'is_completed',
        'completed_at',
    ];
}
