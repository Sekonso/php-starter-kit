<?php

namespace App\Models;

use App\Core\Database;

class Perusahaan
{
    private Database $db;

    public function __construct(Database $db)
    {
        $this->db = $db;
    }

    public function list(): array
    {
        return $this->db->list('perusahaan');
    }

    public function find(array $conditions, $fetchAll = false): array
    {
        return $this->db->find('perusahaan', $conditions, fetchAll: $fetchAll);
    }

    public function insert($data): int
    {
        return $this->db->insert('perusahaan', $data);
    }

    public function update($id, $data): int
    {
        return $this->db->update('perusahaan', $id, $data);
    }

    public function delete($id): bool
    {
        return $this->db->delete('perusahaan', $id);
    }
}
