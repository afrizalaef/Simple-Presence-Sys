<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class Infopresensi extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id' => [
                'type'           => 'INT',
                'constraint'     => 11,
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'nama_lokasi' => [
                'type'       => 'VARCHAR',
                'constraint' => '255',
            ],
            'alamat_lokasi' => [
                'type' => 'VARCHAR',
                'constraint' => '255',
            ],
            'tipe_lokasi' => [
                'type' => 'VARCHAR',
                'constraint' => '50',
            ],
            'latitude' => [
                'type' => 'VARCHAR',
                'constraint' => '255',
            ],
            'longitude' => [
                'type' => 'VARCHAR',
                'constraint' => '255',
            ],
            'radius' => [
                'type' => 'INT',
                'constraint' => 11,
            ],
            'zona_waktu' => [
                'type' => 'VARCHAR',
                'constraint' => '255',
            ],
            'jam_masuk' => [
                'type' => 'TIME',
            ],
            'jam_pulang' => [
                'type' => 'TIME',
            ],

        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('info_presensi');
    }

    public function down()
    {
        $this->forge->dropTable('info_presensi');
    }
}
