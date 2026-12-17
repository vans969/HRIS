<?php

namespace App\Models;

use CodeIgniter\Model;

class CalendarModel extends Model
{
    protected $table = 'tb_calendar';
    protected $primaryKey = 'id';
    protected $returnType = 'array';
    protected $appColumn;

    private function getAppColumn(): string
    {
        if ($this->appColumn === null) {
            $this->appColumn = $this->db->fieldExists('app_code', $this->table) ? 'app_code' : 'app';
        }

        return $this->appColumn;
    }

    public function getHrEvents(): array
    {
        $rows = $this->db->table($this->table)
            ->select('id, date, title, content')
            ->where($this->getAppColumn(), 'HRIS')
            ->orderBy('date', 'ASC')
            ->orderBy('id', 'ASC')
            ->get()
            ->getResultArray();

        return array_map(static function (array $row): array {
            return [
                'id'    => (int) $row['id'],
                'date'  => $row['date'],
                'type'  => 'hr',
                'title' => $row['title'],
                'notes' => $row['content'],
            ];
        }, $rows);
    }

    public function createHrEvent(array $data): bool
    {
        $data[$this->getAppColumn()] = 'HRIS';

        return $this->db->table($this->table)->insert($data);
    }

    public function updateHrEvent(int $id, array $data): bool
    {
        $builder = $this->db->table($this->table)
            ->where('id', $id)
            ->where($this->getAppColumn(), 'HRIS');

        if (!$builder->countAllResults()) {
            return false;
        }

        return $this->db->table($this->table)
            ->where('id', $id)
            ->where($this->getAppColumn(), 'HRIS')
            ->update($data);
    }

    public function deleteHrEvent(int $id): bool
    {
        $builder = $this->db->table($this->table)
            ->where('id', $id)
            ->where($this->getAppColumn(), 'HRIS');

        if (!$builder->countAllResults()) {
            return false;
        }

        return $this->db->table($this->table)
            ->where('id', $id)
            ->where($this->getAppColumn(), 'HRIS')
            ->delete();
    }
}
