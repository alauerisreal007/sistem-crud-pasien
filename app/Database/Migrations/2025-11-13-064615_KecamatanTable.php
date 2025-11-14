<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class KecamatanTable extends Migration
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
            'nama_kecamatan' => [
                'type'              => 'VARCHAR',
                'constraint'        => 100
            ],
            'id_kota' => [
                'type'              => 'INT',
                'constraint'        => 11,
                'unsigned'          => true
            ]
        ]);

        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('id_kota', 'kota', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('kecamatan');
    }

    public function down()
    {
        $this->forge->dropTable('kecamatan');
    }
}
