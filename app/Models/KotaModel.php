<?php

namespace App\Models;

use CodeIgniter\Model;

class KotaModel extends Model
{
    protected $DBGroup          = 'default';
    protected $table            = 'kota';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = ['nama_kota', 'id_provinsi'];

    // Dates
    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
    protected $deletedField  = 'deleted_at';

    // Validation
    protected $validationRules      = [
        'nama_kota' => 'required|min_length[3]|max_length[100]',
        'id_provinsi'   => 'required|integer'
    ];
    protected $validationMessages   = [
        'nama_kota' => [
            'required' => 'Nama kota wajib diisi.',
            'min_length' => 'Nama kota minimal 3 karakter',
            'max_length' => 'Nama kota maksimal 100 karakter'
        ],
        'id_provinsi' => ['required' => 'Provinsi wajib dipilih.']
    ];
    protected $skipValidation       = false;
}
