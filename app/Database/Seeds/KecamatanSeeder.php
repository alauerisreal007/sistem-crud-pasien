<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class KecamatanSeeder extends Seeder
{
    public function run()
    {
        $data = [
            // Bandung
            ['id_kota' => 1, 'nama_kecamatan' => 'Coblong'],
            ['id_kota' => 1, 'nama_kecamatan' => 'Sukajadi'],
            ['id_kota' => 1, 'nama_kecamatan' => 'Cicendo'],

            // Semarang
            ['id_kota' => 4, 'nama_kecamatan' => 'Candisari'],
            ['id_kota' => 4, 'nama_kecamatan' => 'Gajahmungkur'],
            ['id_kota' => 4, 'nama_kecamatan' => 'Banyumanik'],

            // Surabaya
            ['id_kota' => 7, 'nama_kecamatan' => 'Tegalsari'],
            ['id_kota' => 7, 'nama_kecamatan' => 'Wonokromo'],
            ['id_kota' => 7, 'nama_kecamatan' => 'Sukolilo'],
        ];

        $this->db->table('kecamatan')->insertBatch($data);
    }
}
