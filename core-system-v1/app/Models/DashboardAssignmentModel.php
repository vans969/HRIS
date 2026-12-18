<?php

namespace App\Models;

use CodeIgniter\Model;

class DashboardAssignmentModel extends Model
{
    protected $DBGroup = 'default';
    protected $table = 'tb_assignment_letter';
    protected $primaryKey = 'id_assignment';

    public function getAcknowledgedSummary(int $year): array
    {
        // Urutan kategori mengikuti datasets chart dashboard.
        $unitGroup = [
            4 => 0, 5 => 0, 12 => 0, 13 => 0, 17 => 0, // Deal Maker: BD, marketing
            6 => 1, 7 => 1, 8 => 1, 14 => 1, 16 => 1,
            19 => 1, 21 => 1, 23 => 1,                   // Corporate: HR, Legal, GA, HSE, ESG
            2 => 2, 3 => 2, 20 => 2, 22 => 2, 24 => 2,
            26 => 2, 27 => 2,                            // IEPS: ENG, PM, AM, ITSD
            1 => 3, 15 => 3, 18 => 3, 28 => 3,            // CFO: SCM, Finance, Tax & Accounting
        ];

        $requests = array_fill(0, 12, [0, 0, 0, 0]);
        $duration = array_fill(0, 12, [0, 0, 0, 0]);
        $rows = $this->db->table('tb_assignment_letter al')
            ->select('al.created_at, al.departure_date, al.return_date, u.id_unit')
            ->join('tb_user u', 'u.id_user = al.created_by', 'left')
            ->where('al.status', 2)
            ->where('al.created_at >=', sprintf('%04d-01-01 00:00:00', $year))
            ->where('al.created_at <', sprintf('%04d-01-01 00:00:00', $year + 1))
            ->get()->getResultArray();

        foreach ($rows as $row) {
            $group = $unitGroup[(int) $row['id_unit']] ?? null;
            if ($group === null) continue;

            $month = (int) date('n', strtotime($row['created_at'])) - 1;
            $requests[$month][$group]++;
            if ($row['departure_date'] && $row['return_date']) {
                $start = new \DateTimeImmutable(substr($row['departure_date'], 0, 10));
                $end = new \DateTimeImmutable(substr($row['return_date'], 0, 10));
                if ($end >= $start) {
                    $duration[$month][$group] += (int) $start->diff($end)->days + 1;
                }
            }
        }

        return [
            'total' => count($rows),
            'requests' => $requests,
            'duration' => $duration,
        ];
    }
}
