<?php

namespace App\Controllers;

use App\Models\KotaModel;
use App\Models\ProvinsiModel;
use App\Models\KecamatanModel;
use App\Controllers\BaseController;

class KecamatanController extends BaseController
{
    protected $provinsiModel;
    protected $kotaModel;
    protected $kecamatanModel;
    public function __construct()
    {
        $this->provinsiModel = new ProvinsiModel();
        $this->kotaModel = new KotaModel();
        $this->kecamatanModel = new KecamatanModel();
    }
    public function index()
    {
        $data = [
            'kecamatans' => $this->kecamatanModel->orderBy('id', 'DESC')->findAll()
        ];

        return view ('kecamatan/index', $data);
    }

    public function create()
    {
        $data = [
            'kotas' => $this->kotaModel->findAll()
        ];

        return view ('kecamatan/form', $data);
    }

    public function store()
    {
        $this->kecamatanModel->save([
            'nama_kecamatan' => $this->request->getPost('nama_kecamatan'),
            'id_kota' => $this->request->getPost('id_kota')
        ]);

        session()->setFlashdata('success', 'Data kecamatan berhasil ditambahkan.');
        return redirect()->to('/kecamatan');
    }

    public function edit($id)
    {
        $kecamatan = $this->kecamatanModel->find($id);

        if (!$kecamatan) {
            return redirect()->to('/kecamatan')->with('error', "Kecamatan dengan ID $id tidak ditemukan.");
        }

        $data = [
            'kecamatan' => $kecamatan,
            'kotas' => $this->kotaModel->findAll()
        ];

        return view('kecamatan/form', $data);
    }

    public function update($id)
    {
        $this->kecamatanModel->update($id,[
            'nama_kecamatan' => $this->request->getPost('nama_kecamatan'),
            'id_kota' => $this->request->getPost('id_kota')
        ]);

        session()->setFlashdata('success', 'Data kota berhasil diperbarui.');
        return redirect()->to('/kecamatan');
    }

    public function delete($id)
    {
        $this->kecamatanModel->delete($id);

        session()->setFlashdata('success', 'Data kota berhasil dihapus.');
        return redirect()->to('/kecamatan');
    }
}

