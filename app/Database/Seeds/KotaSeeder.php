<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class KotaSeeder extends Seeder
{
    public function run()
    {
        $data = [
            // Jawa Barat
            ['id_provinsi' => 1, 'nama_kota' => 'Bandung'],
            ['id_provinsi' => 1, 'nama_kota' => 'Bekasi'],
            ['id_provinsi' => 1, 'nama_kota' => 'Depok'],

            // Jawa Tengah
            ['id_provinsi' => 2, 'nama_kota' => 'Semarang'],
            ['id_provinsi' => 2, 'nama_kota' => 'Solo'],
            ['id_provinsi' => 2, 'nama_kota' => 'Magelang'],

            // Jawa Timur
            ['id_provinsi' => 3, 'nama_kota' => 'Surabaya'],
            ['id_provinsi' => 3, 'nama_kota' => 'Malang'],
            ['id_provinsi' => 3, 'nama_kota' => 'Kediri'],
        ];

        $this->db->table('kota')->insertBatch($data);
    }
}
