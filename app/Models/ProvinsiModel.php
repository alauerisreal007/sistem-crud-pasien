<?php

namespace App\Models;

use CodeIgniter\Model;

class ProvinsiModel extends Model
{
    protected $DBGroup          = 'default';
    protected $table            = 'provinsi';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = ['nama_provinsi'];

    // Dates
    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
    protected $deletedField  = 'deleted_at';

    // Validation
    protected $validationRules      = ['nama_provinsi' => 'required|min_length[3]|max_length[100]'];
    protected $validationMessages   = [
        'required' => 'Nama provinsi wajib diisi.',
        'min_length' => 'Nama provinsi minimal 3 karakter',
        'max_length' => 'Nama provinsi maksimal 100 karakter'
    ];
    protected $skipValidation       = false;
}
