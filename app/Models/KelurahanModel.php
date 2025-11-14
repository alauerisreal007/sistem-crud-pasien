<?php

namespace App\Models;

use CodeIgniter\Model;

class KelurahanModel extends Model
{
    protected $DBGroup          = 'default';
    protected $table            = 'kelurahan';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = ['nama_kelurahan', 'id_kecamatan'];

    // Dates
    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
    protected $deletedField  = 'deleted_at';

    // Validation
    protected $validationRules      = [
        'nama_kelurahan' => 'required|min_length[3]|max_length[100]',
        'id_kecamatan'   => 'required|integer'
    ];
    protected $validationMessages   = [
        'nama_kelurahan' => [
            'required' => 'Nama kelurahan wajib diisi.',
            'min_length' => 'Nama kelurahan minimal 3 karakter',
            'max_length' => 'Nama kelurahan maksimal 100 karakter'
        ],
        'id_kecamatan' => ['required' => 'Kecamatan wajib dipilih.']
    ];
    protected $skipValidation       = false;
}
