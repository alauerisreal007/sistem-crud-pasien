<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class WilayahSeeder extends Seeder
{
    public function run()
    {
        $this->call('ProvinsiSeeder');
        $this->call('KotaSeeder');
        $this->call('KecamatanSeeder');
        $this->call('KelurahanSeeder');
    }
}
