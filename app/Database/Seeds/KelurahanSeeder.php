<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class KelurahanSeeder extends Seeder
{
    public function run()
    {
        $data = [
            // Coblong (Bandung)
            ['id_kecamatan' => 1, 'nama_kelurahan' => 'Dago'],
            ['id_kecamatan' => 1, 'nama_kelurahan' => 'Lebak Gede'],

            // Candisari (Semarang)
            ['id_kecamatan' => 4, 'nama_kelurahan' => 'Jatingaleh'],
            ['id_kecamatan' => 4, 'nama_kelurahan' => 'Karanganyar'],

            // Tegalsari (Surabaya)
            ['id_kecamatan' => 7, 'nama_kelurahan' => 'Tegalsari'],
            ['id_kecamatan' => 7, 'nama_kelurahan' => 'Dr. Sutomo'],
        ];

        $this->db->table('kelurahan')->insertBatch($data);
    }
}
