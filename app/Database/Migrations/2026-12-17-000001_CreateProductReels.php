<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateProductReels extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'product_reel_id' => [
                'type'           => 'INT',
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'product_id' => [
                'type'       => 'INT',
                'constraint' => 10,
            ],
            'video_name' => [
                'type'       => 'VARCHAR',
                'constraint' => 255,
            ],
            'created_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
        ]);
        $this->forge->addKey('product_reel_id', true);
        $this->forge->addKey('product_id');
        $this->forge->createTable('tbl_product_reels', true, ['ENGINE' => 'InnoDB']);
    }

    public function down()
    {
        $this->forge->dropTable('tbl_product_reels', true);
    }
}
