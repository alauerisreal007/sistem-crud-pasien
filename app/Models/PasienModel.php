<?php

namespace App\Models;

use CodeIgniter\Model;

class PasienModel extends Model
{
    protected $DBGroup          = 'default';
    protected $table            = 'pasien';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $protectFields    = true;
    protected $allowedFields    = [
        'nama',
        'tanggal_lahir',
        'jenis_kelamin',
        'alamat',
        'id_provinsi',
        'id_kota',
        'id_kecamatan',
        'id_kelurahan',
        'created_at',
        'updated_at'
    ];

    // Dates
    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
    protected $deletedField  = 'deleted_at';

    // Validation
    protected $validationRules      = [
        'nama'              => 'required|min_length[3]|max_length[100]',
        'tanggal_lahir'     => 'required|valid_date',
        'jenis_kelamin'     => 'required|in_list[Laki-laki,Perempuan]',
        'alamat'            => 'required|min_length[5]',
        'id_provinsi'       => 'required|integer',
        'id_kota'           => 'required|integer',
        'id_kecamatan'      => 'required|integer',
        'id_kelurahan'      => 'required|integer'
    ];
    protected $validationMessages   = [
        'nama'          => [
            'required'      => 'Nama pasien wajib diisi.',
            'min_length'    => 'Nama minimal 3 karakter',
            'max_length'    => 'Nama maksimal 100 karakter'
        ],
        'tanggal_lahir' => [
            'required'      => 'Tanggal lahir wajib diisi.',
            'valid_date'    => 'Format tanggal lahir tidak valid.'
        ],
        'jenis_kelamin' => [
            'required'      => 'Jenis kelamin wajib dipilih.',
            'in_list'       => 'Jenis kelamin harus L (Laki-laki) atau P (Perempuan)'
        ],
        'alamat'        => [
            'required'      => 'Alamat wajib diisi.',
            'min_length'    => 'Alamat minimal 5 karakter'
        ],
        'id_provinsi'       => ['required' => 'Provinsi wajib dipilih.'],
        'id_kota'           => ['required' => 'Kota wajib dipilih.'],
        'id_kecamatan'      => ['required' => 'Kecamatan wajib dipilih.'],
        'id_kelurahan'      => ['required' => 'Kelurahan wajib dipilih.']
    ];
    protected $skipValidation       = false;
    protected $cleanValidationRules = true;

    public function getFilterData($filters = [])
    {
        $builder = $this->select(
            'pasien.*,
            provinsi.nama_provinsi,
            kota.nama_kota,
            kecamatan.nama_kecamatan,
            kelurahan.nama_kelurahan'
        )
        ->join('provinsi', 'provinsi.id = pasien.id_provinsi', 'left')
        ->join('kota', 'kota.id = pasien.id_kota', 'left')
        ->join('kecamatan', 'kecamatan.id = pasien.id_kecamatan', 'left')
        ->join('kelurahan', 'kelurahan.id = pasien.id_kelurahan', 'left');

        if (!empty($filters['provinsi'])) {
            $builder->where('pasien.id_provinsi', $filters['provinsi']);
        }
        
        if (!empty($filters['kota'])) {
            $builder->where('pasien.id_kota', $filters['kota']);
        }

        if (!empty($filters['kecamatan'])) {
            $builder->where('pasien.id_kecamatan', $filters['kecamatan']);
        }

        if (!empty($filters['kelurahan'])) {
            $builder->where('pasien.id_kelurahan', $filters['kelurahan']);
        }

        return $builder->orderBy('pasien.id', 'DESC')->findAll();
    }
}
