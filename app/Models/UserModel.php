<?php

declare(strict_types=1);

namespace App\Models;

use CodeIgniter\Model;

class UserModel extends Model
{
    protected $table            = 'users';
    protected $primaryKey       = 'id';
    protected $returnType       = 'array';
    protected $allowedFields    = ['username', 'full_name', 'password', 'role'];
    protected $useTimestamps    = true;
    protected $beforeInsert     = ['hashPassword'];
    protected $beforeUpdate     = ['hashPassword'];

    /** Hash password otomatis sebelum disimpan (single responsibility di model). */
    protected function hashPassword(array $event): array
    {
        if (isset($event['data']['password'])) {
            $event['data']['password'] = password_hash($event['data']['password'], PASSWORD_BCRYPT);
        }

        return $event;
    }

    public function findByUsername(string $username): ?array
    {
        return $this->where('username', $username)->first();
    }
}
