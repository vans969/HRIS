<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddWarrantyStatusToTbWarrantyBible extends Migration
{
    public function up()
    {
        $fields = [
            'id_project' => [
                'type'       => 'INT',
                'constraint' => '10',
                'null'       => false,
                'after'      => 'id_pr'
            ],
        ];

        $this->forge->addColumn('tb_warranty_bible', $fields);
    }

    public function down()
    {
        $this->forge->dropColumn('tb_warranty_bible', 'id_project');
    }
}
