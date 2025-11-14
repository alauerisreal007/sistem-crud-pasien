<?php

namespace App\Models;

use CodeIgniter\Model;

class KecamatanModel extends Model
{
    protected $DBGroup          = 'default';
    protected $table            = 'kecamatan';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = ['nama_kecamatan', 'id_kota'];

    // Dates
    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
    protected $deletedField  = 'deleted_at';

    // Validation
    protected $validationRules      = [
        'nama_kecamatan' => 'required|min_length[3]|max_length[100]',
        'id_kota'   => 'required|integer'
    ];
    protected $validationMessages   = [
        'nama_kecamatan' => [
            'required' => 'Nama kecamatan wajib diisi.',
            'min_length' => 'Nama kecamatan minimal 3 karakter',
            'max_length' => 'Nama kecamatan maksimal 100 karakter'
        ],
        'id_kota' => ['required' => 'Kota wajib dipilih.']
    ];
    protected $skipValidation       = false;
}
