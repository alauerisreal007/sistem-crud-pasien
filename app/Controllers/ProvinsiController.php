<?php

namespace App\Controllers;

use App\Models\ProvinsiModel;
use App\Controllers\BaseController;

class ProvinsiController extends BaseController
{
    protected $provinsiModel;

    public function __construct()
    {
        $this->provinsiModel = new ProvinsiModel();
    }

    public function index()
    {
        $data = ['provinsis' => $this->provinsiModel->orderBy('id', 'DESC')-> findAll()];

        return view ('provinsi/index', $data);
    }

    public function create()
    {
        return view ('provinsi/form');
    }

    public function store()
    {
        $this->provinsiModel->save([
            'nama_provinsi' => $this->request->getPost('nama_provinsi')
        ]);

        session()->setFlashdata('success', 'Data provinsi berhasil ditambahkan.');
        return redirect()->to('/provinsi');
    }

    public function edit($id)
    {
        $provinsi = $this->provinsiModel->find($id);

        if (!$provinsi) {
            return redirect()->to('/provinsi')->with('error', "Provinsi dengan ID $id tidak ditemukan.");
        }

        $data['provinsi'] = $provinsi;
        return view ('provinsi/form', $data);
    }

    public function update($id)
    {
        $namaProvinsi = $this->request->getPost('nama_provinsi');

        if (!empty($namaProvinsi)) {
            session()->setFlashdata('error', 'Nama provinsi wajib diisi.');
            return redirect()->back()->withInput();
        }

        $this->provinsiModel->update($id,[
            'nama_provinsi' => $namaProvinsi
        ]);

        session()->setFlashdata('success', 'Data provinsi berhasil diperbarui.');
        return redirect()->to('/provinsi');
    }

    public function delete($id)
    {
        $this->provinsiModel->delete($id);

        session()->setFlashdata('success', 'Data provinsi berhasil dihapus.');
        return redirect()->to('/provinsi');
    }
}
