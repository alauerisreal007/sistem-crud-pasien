<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\KotaModel;
use App\Models\ProvinsiModel;

class KotaController extends BaseController
{
    protected $provinsiModel;
    protected $kotaModel;
    public function __construct()
    {
        $this->kotaModel = new KotaModel();
        $this->provinsiModel = new ProvinsiModel();
    }
    public function index()
    {
        $data = [
            'kotas' => $this->kotaModel->orderBy('id', 'DESC')->findAll()
        ];

        return view ('provinsi/index', $data);
    }

    public function create()
    {
        $data = [
            'provinsis' => $this->provinsiModel->findAll()
        ];

        return view ('provinsi/form', $data);
    }

    public function store()
    {
        $this->kotaModel->save([
            'nama_kota' => $this->request->getPost('nama_kota'),
            'id_provinsi' => $this->request->getPost('id_provinsi')
        ]);

        session()->setFlashdata('success', 'Data kota berhasil ditambahkan.');
        return redirect()->to('/kota');
    }

    public function edit($id)
    {
        $kota = $this->kotaModel->find($id);

        if (!$kota) {
            return redirect()->to('/kota')->with('error', "Kota dengan ID $id tidak ditemukan.");
        }

        $data = [
            'kota' => $kota,
            'provinsis' => $this->provinsiModel->findAll()
        ];

        return view('kota/form', $data);
    }

    public function update($id)
    {
        $this->kotaModel->update($id,[
            'nama_kota' => $this->request->getPost('nama_kota'),
            'id_provinsi' => $this->request->getPost('id_provinsi')
        ]);

        session()->setFlashdata('success', 'Data kota berhasil diperbarui.');
        return redirect()->to('/kota');
    }

    public function delete($id)
    {
        $this->kotaModel->delete($id);

        session()->setFlashdata('success', 'Data kota berhasil dihapus.');
        return redirect()->to('/kota');
    }
}
