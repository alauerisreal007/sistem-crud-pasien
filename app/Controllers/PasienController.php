<?php

namespace App\Controllers;

use App\Models\KotaModel;
use App\Models\PasienModel;
use App\Models\ProvinsiModel;
use App\Models\KecamatanModel;
use App\Models\KelurahanModel;
use App\Controllers\BaseController;

class PasienController extends BaseController
{
    protected $pasienModel;
    protected $provinsiModel;
    protected $kotaModel;
    protected $kecamatanModel;
    protected $kelurahanModel;

    public function __construct()
    {
        $this->pasienModel      = new PasienModel();
        $this->provinsiModel    = new ProvinsiModel();
        $this->kotaModel        = new KotaModel();
        $this->kecamatanModel   = new KecamatanModel();
        $this->kelurahanModel   = new KelurahanModel();
    }
    public function index()
    {
        $filters = [
            'provinsi'  => $this->request->getGet('provinsi'),
            'kota'      => $this->request->getGet('kota'),
            'kecamatan' => $this->request->getGet('kecamatan'),
            'kelurahan' => $this->request->getGet('kelurahan')
        ];

        $data['pasiens'] = $this->pasienModel->getFilterData($filters);
        $data['provinsi'] = $this->provinsiModel->findAll();

        $data['title']              = 'Daftar Pasien';
        $data['selectedProvinsi']   = $filters['provinsi'];
        $data['selectedKota']       = $filters['kota'];
        $data['selectedKecamatan']  = $filters['kecamatan'];
        $data['selectedKelurahan']  = $filters['kelurahan'];

        return view ('pasien/index', $data);
    }

    public function create()
    {
        $data = [
            'title'     => 'Tambah Pasien',
            'provinsi'  => $this->provinsiModel->findAll(),
            'kota'      => $this->kotaModel->findAll(),
            'kecamatan' => $this->kecamatanModel->findAll(),
            'kelurahan' => $this->kelurahanModel->findAll()
        ];

        return view ('pasien/form', $data);
    }

    public function store()
    {
        $this->pasienModel->save([
            'nama'          => $this->request->getPost('nama'),
            'tanggal_lahir' => $this->request->getPost('tanggal_lahir'),
            'jenis_kelamin' => $this->request->getPost('jenis_kelamin'),
            'alamat'        => $this->request->getPost('alamat'),
            'id_provinsi'   => $this->request->getPost('id_provinsi'),
            'id_kota'       => $this->request->getPost('id_kota'),
            'id_kecamatan'  => $this->request->getPost('id_kecamatan'),
            'id_kelurahan'  => $this->request->getPost('id_kelurahan'),
        ]);

        session()->setFlashdata('success', 'Data pasien berhasil ditambahkan.');
        return redirect()->to('/pasien');
    }

    public function edit($id)
    {
        $pasien = $this->pasienModel->find($id);

        if (!$pasien) {
            return redirect()->to('/pasien')->with('error', 'Data pasien tidak ditemukan.');
        }
        $data = [
            'title'         => 'Edit Pasien',
            'pasien'        => $this->pasienModel->find($id),
            'provinsis'     => $this->provinsiModel->findAll(),
            'kotas'         => $this->kotaModel->findAll(),
            'kecamatans'    => $this->kecamatanModel->findAll(),
            'kelurahans'    => $this->kelurahanModel->findAll(),
        ];

        return view('pasien/edit', $data);
    }

    public function update($id)
    {
        $this->pasienModel->update($id, [
            'nama'          => $this->request->getPost('nama'),
            'tanggal_lahir' => $this->request->getPost('tanggal_lahir'),
            'jenis_kelamin' => $this->request->getPost('jenis_kelamin'),
            'alamat'        => $this->request->getPost('alamat'),
            'id_provinsi'   => $this->request->getPost('id_provinsi'),
            'id_kota'       => $this->request->getPost('id_kota'),
            'id_kecamatan'  => $this->request->getPost('id_kecamatan'),
            'id_kelurahan'  => $this->request->getPost('id_kelurahan'),
        ]);

        session()->setFlashdata('success', 'Data pasien berhasil diperbarui.');
        return redirect()->to('/pasien');
    }

    public function delete($id)
    {
        $this->pasienModel->delete($id);

        session()->setFlashdata('success', 'Data pasien berhasil dihapus.');
        return redirect()->to('/pasien');
    }
}
