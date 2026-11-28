<?php

namespace App\Models;

use CodeIgniter\Model;

class SettingModel extends Model
{
    protected $table            = 'app_settings';
    protected $primaryKey       = 'setting_key';
    protected $useAutoIncrement = false;
    protected $returnType       = 'array';
    protected $protectFields    = true;
    protected $allowedFields    = [
        'setting_key',
        'setting_value',
        'updated_at',
    ];

    public function __construct()
    {
        parent::__construct();
        $this->ensureSchema();
    }

    /**
     * Pastikan tabel app_settings dan kolom kelas sudah tersedia
     */
    public function ensureSchema()
    {
        $db = \Config\Database::connect();

        // 1. Pastikan tabel app_settings ada
        $db->query("CREATE TABLE IF NOT EXISTS `app_settings` (
            `setting_key` VARCHAR(100) NOT NULL PRIMARY KEY,
            `setting_value` TEXT NULL,
            `updated_at` DATETIME NULL
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;");

        // 2. Pastikan kolom format_nomor_sertifikat & nomor_awal_sertifikat ada di tabel classes
        try {
            $fields = $db->getFieldNames('classes');
            if (!in_array('format_nomor_sertifikat', $fields)) {
                $db->query("ALTER TABLE `classes` ADD COLUMN `format_nomor_sertifikat` VARCHAR(255) NULL AFTER `min_kehadiran_persen`");
            }
            if (!in_array('nomor_awal_sertifikat', $fields)) {
                $db->query("ALTER TABLE `classes` ADD COLUMN `nomor_awal_sertifikat` INT NOT NULL DEFAULT 1 AFTER `format_nomor_sertifikat`");
            }
            if (!in_array('prerequisite_class_id', $fields)) {
                $db->query("ALTER TABLE `classes` ADD COLUMN `prerequisite_class_id` INT NULL DEFAULT NULL AFTER `min_kehadiran_persen`");
            }
        } catch (\Throwable $e) {
            log_message('error', 'Error ensuring classes columns: ' . $e->getMessage());
        }
    }

    /**
     * Ambil nilai setting berdasarkan key
     */
    public function getSetting(string $key, $default = null)
    {
        $row = $this->where('setting_key', $key)->first();
        if ($row) {
            return $row['setting_value'];
        }
        return $default;
    }

    /**
     * Simpan atau update nilai setting
     */
    public function setSetting(string $key, $value): bool
    {
        $existing = $this->where('setting_key', $key)->first();
        if ($existing) {
            return $this->update($key, [
                'setting_value' => $value,
                'updated_at'    => date('Y-m-d H:i:s'),
            ]);
        }

        return (bool) $this->insert([
            'setting_key'   => $key,
            'setting_value' => $value,
            'updated_at'    => date('Y-m-d H:i:s'),
        ]);
    }
}
