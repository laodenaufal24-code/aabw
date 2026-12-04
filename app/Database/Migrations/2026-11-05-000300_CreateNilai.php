<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateNilai extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id_nilai' => [
                'type'           => 'INT',
                'constraint'     => 5,
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'id_transaksi' => [
                'type'       => 'INT',
                'constraint' => 5,
                'unsigned'   => true,
            ],
            'kode_akun3' => [
                'type'       => 'INT',
                'constraint' => 6,
                'unsigned'   => true,
            ],
            'debit' => [
                'type'       => 'DOUBLE',
                'unsigned'   => true,
                'default'    => 0,
            ],
            'kredit' => [
                'type'       => 'DOUBLE',
                'unsigned'   => true,
                'default'    => 0,
            ],
            'id_status' => [
                'type'       => 'INT',
                'constraint' => 5,
                'unsigned'   => true,
            ],
            'created_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
            'updated_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
            'deleted_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
        ]);
        $this->forge->addKey('id_nilai', true);
        $this->forge->addForeignKey('id_transaksi', 'tbl_transaksi', 'id_transaksi', 'CASCADE', 'CASCADE');
        $this->forge->createTable('tbl_nilai');
    }

    public function down()
    {
        $this->forge->dropForeignKey('tbl_nilai', 'tbl_nilai_id_transaksi_foreign');
        $this->forge->dropTable('tbl_nilai');
    }
}
