<?php

namespace App\Models;

use CodeIgniter\Model;

class UserModel extends Model
{
    protected $table            = 'users';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'nama_lengkap',
        'email',
        'password_hash',
        'role',
        'kategori_peserta',
        'instansi',
        'identitas_nomor',
        'no_telepon',
        'foto_profil',
        'tanda_tangan',
        'bio',
        'status',
        'created_at',
        'updated_at',
    ];

    protected bool $allowEmptyInserts = false;

    // Dates
    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    // Validation
    protected $validationRules      = [
        'nama_lengkap' => 'required|min_length[3]|max_length[150]',
        'email'        => 'required|valid_email|is_unique[users.email,id,{id}]',
    ];

    public function __construct()
    {
        parent::__construct();
        $this->ensureSchema();
    }

    protected function ensureSchema(): void
    {
        try {
            $db = \Config\Database::connect();
            $fields = $db->getFieldNames($this->table);
            if (!in_array('foto_profil', $fields)) {
                $db->query("ALTER TABLE `{$this->table}` ADD COLUMN `foto_profil` VARCHAR(255) NULL AFTER `no_telepon`");
            }
        } catch (\Throwable $e) {
            log_message('error', 'Error ensuring users columns: ' . $e->getMessage());
        }
    }
}
