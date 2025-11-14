<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class KelurahanTable extends Migration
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
            'nama_kelurahan' => [
                'type'              => 'VARCHAR',
                'constraint'        => 100
            ],
            'id_kecamatan' => [
                'type'              => 'INT',
                'constraint'        => 11,
                'unsigned'          => true
            ]
        ]);

        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('id_kecamatan', 'kecamatan', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('kelurahan');
    }

    public function down()
    {
        $this->forge->dropTable('kelurahan');
    }
}
