<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class ProvinsiTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id' => [
                'type'              => 'INT',
                'constraint'        => 11,
                'unsigned'          => true,
                'auto_increment'    => true    
            ],
            'nama_provinsi' => [
                'type'              => 'VARCHAR',
                'constraint'        => 100
            ],
        ]);

        $this->forge->addKey('id', true);
        $this->forge->createTable('provinsi');
    }

    public function down()
    {
        $this->forge->dropTable('provinsi');
    }
}
