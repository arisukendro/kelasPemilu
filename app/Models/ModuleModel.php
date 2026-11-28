<?php

namespace App\Models;

use CodeIgniter\Model;

class ModuleModel extends Model
{
    protected $table            = 'modules';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $protectFields    = true;
    protected $allowedFields    = [
        'class_id',
        'judul_modul',
        'deskripsi',
        'urutan',
        'created_at',
        'updated_at',
    ];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    public function getModulesWithMaterials($classId)
    {
        $modules = $this->where('class_id', $classId)
                        ->orderBy('urutan', 'ASC')
                        ->findAll();

        $materialModel = new MaterialModel();
        foreach ($modules as &$mod) {
            $mod['materials'] = $materialModel->getMaterialsByModule($mod['id']);
        }

        return $modules;
    }
}
