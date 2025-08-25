<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class Absensi extends Migration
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
            'nip' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'       => true,
            ],
            'keterangan' => [
                'type' => 'VARCHAR',
                'constraint' => '255',
            ],
            'tanggal' => [
                'type' => 'DATE',
            ],
            'deskripsi' => [
                'type' => 'VARCHAR',
                'constraint' => '255',
            ],
            'file' => [
                'type' => 'VARCHAR',
                'constraint' => '255',
            ],
            'status_pengajuan' => [
                'type' => 'VARCHAR',
                'constraint' => '255',
            ],


        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('nip', 'pegawai', 'id');
        $this->forge->createTable('absensi');
    }

    public function down()
    {
        $this->forge->dropTable('absensi');
    }
}
