<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateTbWarrantyBible extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id_warranty_bible' => [
                'type'           => 'INT',
                'constraint'     => 11,
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'id_bible' => [
                'type'       => 'INT',
                'constraint' => 11,
                'null'       => true,
            ],
            'id_pr' => [
                'type'       => 'INT',
                'constraint' => 11,
                'null'       => true,
            ],
            'id_kat_bom' => [
                'type'       => 'INT',
                'constraint' => 11,
                'null'       => false,
            ],
            'specification' => [
                'type'       => 'TEXT',
                'null'       => false,
            ],
            'id_database' => [
                'type'       => 'INT',
                'constraint' => 11,
                'null'       => true,
            ],
            'serial_number' => [
                'type'       => 'VARCHAR',
                'constraint' => '100',
                'null'       => false,
            ],
            'po_number' => [
                'type'       => 'VARCHAR',
                'constraint' => '100',
                'null'       => false,
            ],
            'warranty_doc_number' => [
                'type'       => 'VARCHAR',
                'constraint' => '100',
                'null'       => true,
            ],
            'warranty_start' => [
                'type' => 'DATE',
                'null' => true,
            ],
            'warranty_end' => [
                'type' => 'DATE',
                'null' => true,
            ],
            'created_at' => [
                'type' => 'TIMESTAMP',
                'null' => true,
            ],
            'created_by' => [
                'type'       => 'VARCHAR',
                'constraint' => 100,
                'null'       => true,
            ],
            'updated_at' => [
                'type' => 'TIMESTAMP',
                'null' => true,
            ],
            'updated_by' => [
                'type'       => 'VARCHAR',
                'constraint' => 100,
                'null'       => true,
            ],
            'warranty_file' => [
                'type'       => 'VARCHAR',
                'constraint' => '200',
                'null'       => true,
            ],
        ]);

        $this->forge->addKey('id_warranty_bible', true);
        $this->forge->createTable('tb_warranty_bible');
    }

    public function down()
    {
        $this->forge->dropTable('tb_warranty_bible');
    }
}
