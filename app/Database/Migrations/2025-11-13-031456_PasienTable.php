<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class PasienTable extends Migration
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
            'nama' => [
                'type'              => 'VARCHAR',
                'constraint'        => 100
            ],
            'tanggal_lahir' => [
                'type'              => 'DATE',
                'null'              => true
            ],
            'jenis_kelamin' => [
                'type'              => 'ENUM("Laki-laki", "Perempuan")',
                'default'           => 'Laki-laki'
            ],
            'alamat' => [
                'type'              => 'TEXT',
                'null'              => true
            ],
            'id_provinsi' => [
                'type'              => 'INT',
                'constraint'        => 11,
                'unsigned'          => true
            ],
            'id_kota' => [
                'type'              => 'INT',
                'constraint'        => 11,
                'unsigned'          => true
            ],
            'id_kecamatan' => [
                'type'              => 'INT',
                'constraint'        => 11,
                'unsigned'          => true
            ],
            'id_kelurahan' => [
                'type'              => 'INT',
                'constraint'        => 11,
                'unsigned'          => true
            ],
            'created_at' => [
                'type'              => 'DATETIME',
                'null'              => true
            ],
            'updated_at' => [
                'type'              => 'DATETIME',
                'null'              => true
            ],
        ]);

        $this->forge->addKey('id', true);

        $this->forge->addForeignKey('id_provinsi', 'provinsi', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('id_kota', 'kota', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('id_kecamatan', 'kecamatan', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('id_kelurahan', 'kelurahan', 'id', 'CASCADE', 'CASACDE');

        $this->forge->createTable('pasien');
    }

    public function down()
    {
        $this->forge->dropTable('pasien');
    }
}
