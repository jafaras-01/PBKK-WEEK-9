<?php

declare(strict_types=1);

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateBooks extends Migration
{
    public function up(): void
    {
        $this->forge->addField([
            'id'          => ['type' => 'INTEGER', 'unsigned' => true, 'auto_increment' => true],
            'category_id' => ['type' => 'INTEGER', 'unsigned' => true, 'null' => true],
            'isbn'        => ['type' => 'VARCHAR', 'constraint' => 20],
            'title'       => ['type' => 'VARCHAR', 'constraint' => 200],
            'author'      => ['type' => 'VARCHAR', 'constraint' => 120],
            'publisher'   => ['type' => 'VARCHAR', 'constraint' => 120, 'null' => true],
            'year'        => ['type' => 'INTEGER', 'null' => true],
            'stock'       => ['type' => 'INTEGER', 'default' => 0],
            'cover'       => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'description' => ['type' => 'TEXT', 'null' => true],
            'created_at'  => ['type' => 'DATETIME', 'null' => true],
            'updated_at'  => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addPrimaryKey('id');
        $this->forge->addUniqueKey('isbn');
        $this->forge->addForeignKey('category_id', 'categories', 'id', 'SET NULL', 'SET NULL');
        $this->forge->createTable('books');
    }

    public function down(): void
    {
        $this->forge->dropTable('books', true);
    }
}
