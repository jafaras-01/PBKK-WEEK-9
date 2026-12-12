<?php

declare(strict_types=1);

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateLoans extends Migration
{
    public function up(): void
    {
        $this->forge->addField([
            'id'          => ['type' => 'INTEGER', 'unsigned' => true, 'auto_increment' => true],
            'user_id'     => ['type' => 'INTEGER', 'unsigned' => true],
            'book_id'     => ['type' => 'INTEGER', 'unsigned' => true],
            'loan_date'   => ['type' => 'DATE'],
            'due_date'    => ['type' => 'DATE'],
            'return_date' => ['type' => 'DATE', 'null' => true],
            'status'      => ['type' => 'VARCHAR', 'constraint' => 10, 'default' => 'borrowed'],
            'created_at'  => ['type' => 'DATETIME', 'null' => true],
            'updated_at'  => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addPrimaryKey('id');
        $this->forge->addKey(['user_id', 'status']);
        $this->forge->addForeignKey('user_id', 'users', 'id', 'RESTRICT', 'CASCADE');
        $this->forge->addForeignKey('book_id', 'books', 'id', 'RESTRICT', 'CASCADE');
        $this->forge->createTable('loans');
    }

    public function down(): void
    {
        $this->forge->dropTable('loans', true);
    }
}
