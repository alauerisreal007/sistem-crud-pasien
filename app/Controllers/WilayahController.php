<?php

namespace App\Controllers;

use App\Models\KotaModel;
use App\Models\KecamatanModel;
use App\Models\KelurahanModel;
use App\Controllers\BaseController;

class WilayahController extends BaseController
{
    public function kota($id_provinsi)
    {
        $kotaModel = new KotaModel();
        return $this->response->setJSON($kotaModel->where('id_provinsi', $id_provinsi)->findAll());
    }

    public function kecamatan($id_kota)
    {
        $kecamatanModel = new KecamatanModel();
        return $this->response->setJSON($kecamatanModel->where('id_kota', $id_kota)->findAll());
    }

    public function kelurahan($id_kecamatan)
    {
        $kelurahanModel = new KelurahanModel();
        return $this->response->setJSON($kelurahanModel->where('id_kecamatan', $id_kecamatan)->findAll());
    }
}
