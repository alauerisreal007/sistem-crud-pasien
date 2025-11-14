<?php

namespace App\Controllers;

use App\Models\KotaModel;
use App\Models\ProvinsiModel;
use App\Models\KecamatanModel;
use App\Models\KelurahanModel;
use App\Controllers\BaseController;

class KelurahanController extends BaseController
{
    protected $provinsiModel;
    protected $kotaModel;
    protected $kecamatanModel;
    protected $kelurahanModel;
    public function __construct()
    {
        $this->provinsiModel = new ProvinsiModel();
        $this->kotaModel = new KotaModel();
        $this->kecamatanModel = new KecamatanModel();
        $this->kelurahanModel = new KelurahanModel();
    }
    public function index()
    {
        $data = [
            'kelurahans' => $this->kelurahanModel->orderBy('id', 'DESC')->findAll()
        ];

        return view ('kelurahan/index', $data);
    }

    public function create()
    {
        $data = [
            'kecamatans' => $this->kecamatanModel->findAll()
        ];

        return view ('kelurahan/form', $data);
    }

    public function store()
    {
        $this->kelurahanModel->save([
            'nama_kelurahan' => $this->request->getPost('nama_kelurahan'),
            'id_kecamatan' => $this->request->getPost('id_kecamatan')
        ]);

        session()->setFlashdata('success', 'Data kecamatan berhasil ditambahkan.');
        return redirect()->to('/kelurahan');
    }

    public function edit($id)
    {
        $kelurahan = $this->kelurahanModel->find($id);

        if (!$kelurahan) {
            return redirect()->to('/kelurahan')->with('error', "Kecamatan dengan ID $id tidak ditemukan.");
        }

        $data = [
            'kelurahan' => $kelurahan,
            'kecamatans' => $this->kecamatanModel->findAll()
        ];

        return view('kelurahan/form', $data);
    }

    public function update($id)
    {
        $this->kelurahanModel->update($id,[
            'nama_kelurahan' => $this->request->getPost('nama_kelurahan'),
            'id_kecamatan' => $this->request->getPost('id_kecamatan')
        ]);

        session()->setFlashdata('success', 'Data kota berhasil diperbarui.');
        return redirect()->to('/kelurahan');
    }

    public function delete($id)
    {
        $this->kelurahanModel->delete($id);

        session()->setFlashdata('success', 'Data kota berhasil dihapus.');
        return redirect()->to('/kelurahan');
    }
}


