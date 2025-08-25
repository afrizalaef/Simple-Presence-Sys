<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddRoleIdToPegawai extends Migration
{
    public function up()
    {
        $this->forge->addColumn('pegawai', [
            'role_id' => [
                'type'          => 'INT',
                'constraint'    => 11,
                'unsigned'      => true,
                'null'  => true,
                'after' => 'info_presensi'
            ]
        ]);

        //add foreign key
        $this->db->query('ALTER TABLE pegawai ADD CONSTRAINT fk_role FOREIGN KEY (role_id) REFERENCES role(id) ON DELETE SET NULL ON UDATE CASCADE');

        //
    }

    public function down()
    {
        $this->forge->dropForeignKey('pegawai','fk_role');
        $this->forge->dropColumn('pegawai', 'role_id'); 
        //
    }
}
