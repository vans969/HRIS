<?php

namespace App\Models;

use CodeIgniter\Model;
use Config\Database;

class DashboardModel extends Model
{
    protected $dbsmart;
    public function __construct()
    {
        parent::__construct();
        $this->dbsmart = Database::connect('database_smart');
    }

    public function projectList()
    {
        return $this->db->table('tb_project')
            ->select('*')
            ->get()
            ->getResultArray();
    }
    public function getnotifByuser($id_user)
    {
        return $this->db->table('tb_notification_arm na')
            ->select('na.*, uc.nama_user, uc.foto')
            ->join('tb_user uc', 'uc.id_user = na.id_user', 'left')
            ->where('na.id_user', $id_user)
            ->orderBy('created_at', 'DESC')
            ->get()
            ->getResultArray();
    }

    public function getTotalDataWO(array $filters = [])
    {
        $builder = $this->db->table('tb_work_order wo');

        $this->applyWOFilters($builder, $filters);

        return $builder->countAllResults();
    }


    public function getTotalDataWOSolved(array $filters = [])
    {
        $builder = $this->db->table('tb_work_order wo')
            ->where('wo.status_wo', 3);

        $this->applyWOFilters($builder, $filters);

        return $builder->countAllResults();
    }


    public function getTotalOverdueWO(array $filters = [])
    {
        $builder = $this->db->table('tb_work_order wo')
            ->join(
                'tb_milestone_wo_process mwp',
                'mwp.id_wo = wo.id_wo AND mwp.status_wo = 3',
                'inner'
            )
            ->where('wo.status_wo', 3)
            ->where('mwp.created_at > wo.due_date');

        $this->applyWOFilters($builder, $filters);

        return $builder->countAllResults();
    }

    public function getTotalProgresWO(array $filters = [])
    {
        $builder = $this->db->table('tb_work_order wo')
            ->where('wo.status_wo !=', 3);

        $this->applyWOFilters($builder, $filters);

        return $builder->countAllResults();
    }

    public function getOverdueInProgressWO(array $filters = [])
    {
        $builder = $this->db->table('tb_work_order wo')
            ->where('wo.status_wo !=', 3)
            ->where('wo.due_date <', date('Y-m-d'));

        $this->applyWOFilters($builder, $filters);

        return $builder->countAllResults();
    }

    public function getTotalDataWorkRequest(array $filters = [])
    {
        $builder = $this->db->table('tb_work_order wo')
            ->where('wo.pic IS NULL', null, false);

        $this->applyWOFilters($builder, $filters);

        return $builder->countAllResults();
    }



    public function getTotalInvoiceinternalProgres(array $filters)
    {
        $builder = $this->dbsmart->table('tb_invoice a')
            ->where('a.status', 5);

        $createdAt = 'a.created_at';

        /* PROJECT */
        if (!empty($filters['id_project'])) {
            $builder->where('a.id_project', $filters['id_project']);
        }

        /* FILTER MODE */
        if (!empty($filters['filter_by'])) {

            // YEARLY RANGE
            if (
                $filters['filter_by'] === 'yearly' &&
                !empty($filters['start_year']) &&
                !empty($filters['end_year'])
            ) {
                $builder->where("YEAR($createdAt) >=", $filters['start_year']);
                $builder->where("YEAR($createdAt) <=", $filters['end_year']);
            }

            // MONTHLY RANGE
            if (
                $filters['filter_by'] === 'monthly' &&
                !empty($filters['year']) &&
                !empty($filters['start_month']) &&
                !empty($filters['end_month'])
            ) {
                $builder->where("YEAR($createdAt)", $filters['year']);
                $builder->where("MONTH($createdAt) >=", $filters['start_month']);
                $builder->where("MONTH($createdAt) <=", $filters['end_month']);
            }
        } else {

            // SINGLE FILTER
            if (!empty($filters['year'])) {
                $builder->where("YEAR($createdAt)", $filters['year']);
            }

            if (!empty($filters['month'])) {
                $builder->where("MONTH($createdAt)", $filters['month']);
            }
        }

        return $builder->countAllResults();
    }


    public function getWOChartDataGroupedByProject(array $filters)
    {
        $id_project = $filters['id_project'] ?? null;

        /* ================= MODE ================= */
        $mode = 'monthly';

        if ($filters['filter_by'] === 'yearly' && $filters['start_year'] && $filters['end_year']) {
            $mode = 'yearly_range';
        } elseif ($filters['filter_by'] === 'monthly' && $filters['year'] && $filters['start_month'] && $filters['end_month']) {
            $mode = 'monthly_range';
        } elseif (!empty($filters['year']) && !empty($filters['month'])) {
            $mode = 'daily';
        }

        /* ================= SLOT ================= */
        $labels = $slots = [];

        if ($mode === 'yearly_range') {
            for ($y = $filters['start_year']; $y <= $filters['end_year']; $y++) {
                $labels[] = (string)$y;
                $slots[]  = $y;
            }
            $groupTime = 'YEAR(wo.created_at)';
        } elseif ($mode === 'monthly_range') {
            $names = ["Jan", "Feb", "Mar", "Apr", "Mei", "Jun", "Jul", "Aug", "Sep", "Oct", "Nov", "Dec"];
            for ($m = $filters['start_month']; $m <= $filters['end_month']; $m++) {
                $labels[] = $names[$m - 1];
                $slots[]  = $m;
            }
            $groupTime = 'MONTH(wo.created_at)';
        } elseif ($mode === 'daily') {
            $days = cal_days_in_month(CAL_GREGORIAN, $filters['month'], $filters['year']);
            for ($d = 1; $d <= $days; $d++) {
                $labels[] = (string)$d;
                $slots[]  = $d;
            }
            $groupTime = 'DAY(wo.created_at)';
        } else {
            $labels = ["Jan", "Feb", "Mar", "Apr", "Mei", "Jun", "Jul", "Aug", "Sep", "Oct", "Nov", "Dec"];
            $slots  = range(1, 12);
            $groupTime = 'MONTH(wo.created_at)';
        }

        /* ================= DATE RANGE ================= */
        /* ================= DATE RANGE ================= */
        $start = null;
        $end   = null;

        if ($mode === 'yearly_range') {

            $start = $filters['start_year'] . '-01-01';
            $end   = $filters['end_year'] . '-12-31';
        } elseif ($mode === 'monthly_range') {

            $start = sprintf('%04d-%02d-01', $filters['year'], $filters['start_month']);
            $end   = date(
                'Y-m-t',
                strtotime(sprintf('%04d-%02d-01', $filters['year'], $filters['end_month']))
            );
        } elseif ($mode === 'daily') {

            $start = sprintf('%04d-%02d-01', $filters['year'], $filters['month']);
            $end   = date('Y-m-t', strtotime($start));
        } elseif (!empty($filters['year'])) {

            $start = $filters['year'] . '-01-01';
            $end   = $filters['year'] . '-12-31';
        }


        /* ================= QUERY UTAMA ================= */
        $builder = $this->db->table('tb_work_order wo')
            ->select("
            $groupTime as grp,
            p.initial,
            COUNT(*) as raised,
            SUM(wo.status_wo = 3) as solved,
            SUM(wo.status_wo != 3) as progress,
            SUM(wo.status_wo != 3 AND wo.due_date < CURDATE()) as overdue
        ")
            ->join('tb_project p', 'p.id_project = wo.id_project', 'left')
            ->where('wo.created_at >=', $start)
            ->where('wo.created_at <=', $end);

        if ($id_project) {
            $builder->where('wo.id_project', $id_project);
        }

        $rows = $builder
            ->groupBy('grp, p.initial')
            ->get()
            ->getResultArray();

        /* ================= INIT ================= */
        $init = array_fill(0, count($slots), 0);

        $total = [
            'raised'       => $init,
            'solved'       => $init,
            'progress'     => $init,
            'overdue'      => $init,
            'totalOverdue' => $init,
        ];

        $data = [];

        /* ================= MAP ================= */
        foreach ($rows as $r) {

            $idx = array_search((int)$r['grp'], $slots);
            if ($idx === false) continue;

            $initial = $r['initial'] ?? 'UNKNOWN';

            if (!isset($data[$initial])) {
                $data[$initial] = [
                    'raised'       => $init,
                    'solved'       => $init,
                    'progress'     => $init,
                    'overdue'      => $init,
                    'totalOverdue' => $init,
                ];
            }

            foreach (['raised', 'solved', 'progress', 'overdue'] as $k) {
                $data[$initial][$k][$idx] += (int)$r[$k];
                $total[$k][$idx]          += (int)$r[$k];
            }
        }

        /* ================= TOTAL OVERDUE (SOLVED LATE) ================= */
        $builder = $this->db->table('tb_work_order wo')
            ->select("
            $groupTime as grp,
            p.initial,
            COUNT(DISTINCT wo.id_wo) as total
        ")
            ->join(
                'tb_milestone_wo_process mwp',
                'mwp.id_wo = wo.id_wo AND mwp.status_wo = 3',
                'inner'
            )
            ->join('tb_project p', 'p.id_project = wo.id_project', 'left')
            ->where('wo.status_wo', 3)
            ->where('mwp.created_at > wo.due_date')
            ->where('wo.created_at >=', $start)
            ->where('wo.created_at <=', $end);

        if ($id_project) {
            $builder->where('wo.id_project', $id_project);
        }

        foreach ($builder->groupBy('grp, p.initial')->get()->getResultArray() as $r) {

            $idx = array_search((int)$r['grp'], $slots);
            if ($idx === false) continue;

            $initial = $r['initial'] ?? 'UNKNOWN';

            $data[$initial]['totalOverdue'][$idx] += (int)$r['total'];
            $total['totalOverdue'][$idx]          += (int)$r['total'];
        }

        /* ================= RETURN ================= */
        return [
            'labels' => $labels,
            'total'  => $total,
            'data'   => $data,
        ];
    }

    public function getTaskPriorityChartByFilter(array $filters)
    {
        $id_project = $filters['id_project'] ?? null;
        /* ================= MODE ================= */
        $mode = 'monthly';

        if ($filters['filter_by'] === 'yearly' && $filters['start_year'] && $filters['end_year']) {
            $mode = 'yearly_range';
        } elseif ($filters['filter_by'] === 'monthly' && $filters['year'] && $filters['start_month'] && $filters['end_month']) {
            $mode = 'monthly_range';
        } elseif (!empty($filters['year']) && !empty($filters['month'])) {
            $mode = 'daily';
        }

        /* ================= LABEL & SLOT ================= */
        $labels = $slots = [];

        if ($mode === 'yearly_range') {
            for ($y = $filters['start_year']; $y <= $filters['end_year']; $y++) {
                $labels[] = (string)$y;
                $slots[]  = $y;
            }
            $groupTime = 'YEAR(wo.created_at)';
        } elseif ($mode === 'monthly_range') {
            $names = ["Jan", "Feb", "Mar", "Apr", "May", "Jun", "Jul", "Aug", "Sep", "Oct", "Nov", "Dec"];
            for ($m = $filters['start_month']; $m <= $filters['end_month']; $m++) {
                $labels[] = $names[$m - 1];
                $slots[]  = $m;
            }
            $groupTime = 'MONTH(wo.created_at)';
        } elseif ($mode === 'daily') {
            $days = cal_days_in_month(CAL_GREGORIAN, $filters['month'], $filters['year']);
            for ($d = 1; $d <= $days; $d++) {
                $labels[] = (string)$d;
                $slots[]  = $d;
            }
            $groupTime = 'DAY(wo.created_at)';
        } else {
            $labels = ["Jan", "Feb", "Mar", "Apr", "May", "Jun", "Jul", "Aug", "Sep", "Oct", "Nov", "Dec"];
            $slots  = range(1, 12);
            $groupTime = 'MONTH(wo.created_at)';
        }

        /* ================= DATE RANGE ================= */
        $start = $end = null;

        if ($mode === 'yearly_range') {
            $start = $filters['start_year'] . '-01-01';
            $end   = $filters['end_year'] . '-12-31';
        } elseif ($mode === 'monthly_range') {
            $start = sprintf('%04d-%02d-01', $filters['year'], $filters['start_month']);
            $end   = date('Y-m-t', strtotime(sprintf('%04d-%02d-01', $filters['year'], $filters['end_month'])));
        } elseif ($mode === 'daily') {
            $start = sprintf('%04d-%02d-01', $filters['year'], $filters['month']);
            $end   = date('Y-m-t', strtotime($start));
        } elseif (!empty($filters['year'])) {
            $start = $filters['year'] . '-01-01';
            $end   = $filters['year'] . '-12-31';
        }

        /* ================= STATIC META ================= */
        $priorities = ['Low', 'Medium', 'High', 'Critical'];
        $projects   = $this->getProjectInitials();
        $initials   = array_column($projects, 'initial');

        /* ================= INIT ================= */
        $initMatrix = array_fill(0, count($slots), array_fill(0, 4, 0));
        $breakdown  = [];

        foreach ($labels as $l) {
            foreach ($priorities as $p) {
                foreach ($initials as $i) {
                    $breakdown[$l][$p][$i] = 0;
                }
            }
        }

        /* ================= QUERY ================= */
        $builder = $this->db->table('tb_work_order wo')
            ->select("
            $groupTime AS grp,
            wo.priority,
            p.initial,
            COUNT(*) AS total
        ")
            ->join('tb_project p', 'p.id_project = wo.id_project', 'left')
            ->whereIn('p.category', ['Leasing', 'IPP']);

        if ($start && $end) {
            $builder->where('wo.created_at >=', $start)
                ->where('wo.created_at <=', $end);
        }

        if ($id_project) {
            $builder->where('wo.id_project', $id_project);
        }

        $rows = $builder
            ->groupBy('grp, wo.priority, p.initial')
            ->get()
            ->getResultArray();

        /* ================= MAP ================= */
        foreach ($rows as $r) {
            $idx = array_search((int)$r['grp'], $slots);
            if ($idx === false) continue;

            $pIdx = array_search($r['priority'], $priorities);
            $label = $labels[$idx];

            $initMatrix[$idx][$pIdx] += (int)$r['total'];
            $breakdown[$label][$r['priority']][$r['initial']] += (int)$r['total'];
        }

        /* ================= RETURN ================= */
        return [
            'labels'     => $labels,
            'priorities' => $priorities,
            'initials'   => $initials,
            'dataMatrix' => $initMatrix,
            'breakdown'  => $breakdown
        ];
    }

    public function getWOTypeChartData(array $filters)
    {
        $id_project = $filters['id_project'] ?? null;

        /* ================= MODE ================= */
        $mode = 'monthly';

        if ($filters['filter_by'] === 'yearly' && $filters['start_year'] && $filters['end_year']) {
            $mode = 'yearly_range';
        } elseif ($filters['filter_by'] === 'monthly' && $filters['year'] && $filters['start_month'] && $filters['end_month']) {
            $mode = 'monthly_range';
        } elseif (!empty($filters['year']) && !empty($filters['month'])) {
            $mode = 'daily';
        }

        /* ================= LABEL & SLOT ================= */
        $labels = $slots = [];

        if ($mode === 'yearly_range') {
            for ($y = $filters['start_year']; $y <= $filters['end_year']; $y++) {
                $labels[] = (string)$y;
                $slots[]  = $y;
            }
            $groupTime = 'YEAR(wo.created_at)';
        } elseif ($mode === 'monthly_range') {
            $names = ["Jan", "Feb", "Mar", "Apr", "May", "Jun", "Jul", "Aug", "Sep", "Oct", "Nov", "Dec"];
            for ($m = $filters['start_month']; $m <= $filters['end_month']; $m++) {
                $labels[] = $names[$m - 1];
                $slots[]  = $m;
            }
            $groupTime = 'MONTH(wo.created_at)';
        } elseif ($mode === 'daily') {
            $days = cal_days_in_month(CAL_GREGORIAN, $filters['month'], $filters['year']);
            for ($d = 1; $d <= $days; $d++) {
                $labels[] = (string)$d;
                $slots[]  = $d;
            }
            $groupTime = 'DAY(wo.created_at)';
        } else {
            $labels = ["Jan", "Feb", "Mar", "Apr", "May", "Jun", "Jul", "Aug", "Sep", "Oct", "Nov", "Dec"];
            $slots  = range(1, 12);
            $groupTime = 'MONTH(wo.created_at)';
        }

        /* ================= DATE RANGE ================= */
        if ($mode === 'yearly_range') {
            $start = $filters['start_year'] . '-01-01';
            $end   = $filters['end_year'] . '-12-31';
        } elseif (!empty($filters['year'])) {
            if ($mode === 'monthly_range') {
                $start = sprintf('%04d-%02d-01', $filters['year'], $filters['start_month']);
                $end   = date('Y-m-t', strtotime(sprintf('%04d-%02d-01', $filters['year'], $filters['end_month'])));
            } elseif ($mode === 'daily') {
                $start = sprintf('%04d-%02d-01', $filters['year'], $filters['month']);
                $end   = date('Y-m-t', strtotime($start));
            } else {
                $start = $filters['year'] . '-01-01';
                $end   = $filters['year'] . '-12-31';
            }
        }

        /* ================= TYPE MAP ================= */
        $types = ['Preventive', 'Predictive', 'Corrective'];
        $typeMap = [
            'Preventive Maintenance' => 'Preventive',
            'Predictive Maintenance' => 'Predictive',
            'Corrective Maintenance' => 'Corrective',
        ];

        /* ================= PROJECT INITIAL ================= */
        $projects = array_column(
            $this->db->table('tb_project')
                ->select('initial')
                ->whereIn('category', ['Leasing', 'IPP'])
                ->get()->getResultArray(),
            'initial'
        );

        /* ================= INIT MATRIX ================= */
        $init = array_fill(0, count($slots), [0, 0, 0]);
        $breakdown = [];

        foreach ($labels as $l) {
            foreach ($types as $t) {
                foreach ($projects as $p) {
                    $breakdown[$l][$t][$p] = 0;
                }
            }
        }

        /* ================= QUERY ================= */
        $builder = $this->db->table('tb_work_order wo')
            ->select("
        $groupTime AS grp,
        tw.name_type,
        p.initial,
        COUNT(*) AS total
    ")
            ->join('tb_master_type_wo tw', 'tw.id_type = wo.id_type', 'left')
            ->join('tb_project p', 'p.id_project = wo.id_project', 'left')
            ->whereIn('p.category', ['Leasing', 'IPP']);

        if ($start && $end) {
            $builder->where('wo.created_at >=', $start)
                ->where('wo.created_at <=', $end);
        }

        if (!empty($id_project)) {
            $builder->where('wo.id_project', $id_project);
        }

        $rows = $builder
            ->groupBy('grp, tw.name_type, p.initial')
            ->get()
            ->getResultArray();


        /* ================= MAP DATA ================= */
        foreach ($rows as $r) {

            if (!isset($typeMap[$r['name_type']])) continue;

            $idx = array_search((int)$r['grp'], $slots);
            if ($idx === false) continue;

            $label   = $labels[$idx];
            $type    = $typeMap[$r['name_type']];
            $project = $r['initial'];
            $total   = (int)$r['total'];

            $typeIndex = array_search($type, $types);

            $init[$idx][$typeIndex] += $total;
            $breakdown[$label][$type][$project] += $total;
        }

        /* ================= RETURN ================= */
        return [
            'labels'     => $labels,
            'types'      => $types,
            'projects'   => $projects,
            'dataMatrix' => $init,
            'breakdown'  => $breakdown
        ];
    }



    public function getprojectbycategory()
    {
        return $this->db->table('tb_project')
            ->select('*')
            ->whereIn('category', ['Leasing', 'IPP'])
            ->get()
            ->getResultArray();
    }

    public function getProjectInitials()
    {
        return $this->db->table('tb_project')
            ->select('initial')
            ->whereIn('category', ['Leasing', 'IPP'])
            ->groupBy('initial')
            ->get()
            ->getResultArray();
    }


    public function getdataWO()
    {
        return $this->db->table('tb_work_order wo')
            ->select('
            wo.id_wo, 
            wo.priority, 
            wo.created_at, 
            p.initial
        ')
            ->join('tb_project p', 'p.id_project = wo.id_project', 'left')
            ->get()
            ->getResultArray();
    }



    public function getTotalDownHours(array $filters)
    {
        $builder = $this->db->table('tb_asset_status')
            ->select('SUM(TIMESTAMPDIFF(SECOND, down_time_start, COALESCE(down_time_end, NOW()))) AS total_down');

        // filter project
        if (!empty($filters['id_project'])) {
            $builder->where('id_project', $filters['id_project']);
        }

        // FILTER MODE
        if (!empty($filters['filter_by'])) {

            if (
                $filters['filter_by'] === 'yearly' &&
                !empty($filters['start_year']) &&
                !empty($filters['end_year'])
            ) {
                $builder->where('YEAR(down_time_start) >=', $filters['start_year'])
                    ->where('YEAR(down_time_start) <=', $filters['end_year']);
            }

            if (
                $filters['filter_by'] === 'monthly' &&
                !empty($filters['year']) &&
                !empty($filters['start_month']) &&
                !empty($filters['end_month'])
            ) {
                $builder->where('YEAR(down_time_start)', $filters['year'])
                    ->where('MONTH(down_time_start) >=', $filters['start_month'])
                    ->where('MONTH(down_time_start) <=', $filters['end_month']);
            }
        } else {

            // filter_by kosong → SINGLE FILTER
            if (!empty($filters['year'])) {
                $builder->where('YEAR(down_time_start)', $filters['year']);
            }

            if (!empty($filters['month'])) {
                $builder->where('MONTH(down_time_start)', $filters['month']);
            }
        }


        $row = $builder->get()->getRow();

        return ($row->total_down ?? 0) / 3600; // JAM
    }


    protected function applyWOFilters($builder, array $filters)
    {
        // gunakan alias default
        $createdAt = 'wo.created_at';

        /* PROJECT */
        if (!empty($filters['id_project'])) {
            $builder->where('wo.id_project', $filters['id_project']);
        }

        /* FILTER MODE */
        if (!empty($filters['filter_by'])) {

            // YEARLY RANGE
            if (
                $filters['filter_by'] === 'yearly' &&
                !empty($filters['start_year']) &&
                !empty($filters['end_year'])
            ) {
                $builder->where("YEAR($createdAt) >=", $filters['start_year']);
                $builder->where("YEAR($createdAt) <=", $filters['end_year']);
            }

            // MONTHLY RANGE
            if (
                $filters['filter_by'] === 'monthly' &&
                !empty($filters['year']) &&
                !empty($filters['start_month']) &&
                !empty($filters['end_month'])
            ) {
                $builder->where("YEAR($createdAt)", $filters['year']);
                $builder->where("MONTH($createdAt) >=", $filters['start_month']);
                $builder->where("MONTH($createdAt) <=", $filters['end_month']);
            }
        } else {

            // SINGLE FILTER
            if (!empty($filters['year'])) {
                $builder->where("YEAR($createdAt)", $filters['year']);
            }

            if (!empty($filters['month'])) {
                $builder->where("MONTH($createdAt)", $filters['month']);
            }
        }

        return $builder;
    }


    public function getPowerPlantHealth(array $filters): array
    {

        $id_project = $filters['id_project'] ?? null;

        if (!empty($filters['month']) && empty($filters['year'])) {
            $filters['year'] = date('Y');
        }

        if (empty($filters['filter_by'])) {
            $filters['filter_by'] = 'yearly';
        }

        /* ================= MODE ================= */

        $mode = 'monthly';

        if (
            $filters['filter_by'] === 'yearly' &&
            !empty($filters['start_year']) &&
            !empty($filters['end_year'])
        ) {
            $mode = 'yearly_range';
        } elseif (
            $filters['filter_by'] === 'monthly' &&
            !empty($filters['year']) &&
            !empty($filters['start_month']) &&
            !empty($filters['end_month'])
        ) {
            $mode = 'monthly_range';
        } elseif (!empty($filters['year']) && !empty($filters['month'])) {
            $mode = 'daily';
        }

        /* ================= DATE RANGE ================= */

        $start = null;
        $end   = null;

        if ($mode === 'yearly_range') {

            $start = $filters['start_year'] . '-01-01';
            $end   = $filters['end_year'] . '-12-31';
        } elseif ($mode === 'monthly_range') {

            $start = sprintf('%04d-%02d-01', $filters['year'], $filters['start_month']);
            $end   = date(
                'Y-m-t',
                strtotime(sprintf('%04d-%02d-01', $filters['year'], $filters['end_month']))
            );
        } elseif ($mode === 'daily') {

            $start = sprintf('%04d-%02d-01', $filters['year'], $filters['month']);
            $end   = date('Y-m-t', strtotime($start));
        } else {
            // default yearly
            $start = $filters['year'] . '-01-01';
            $end   = $filters['year'] . '-12-31';
        }

        /* ================= PERIODE HOURS ================= */

        $days = (strtotime($end) - strtotime($start)) / 86400 + 1;
        $periodeHours = $days * 12;

        /* ================= QUERY ================= */

        $builder = $this->db->table('tb_project p')
            ->select("
            p.id_project,
            p.nama_project,
            p.initial,
            p.url_akses,
            COALESCE(SUM(TIME_TO_SEC(t.hours)) / 3600, 0) AS outage_hours,
            COUNT(t.id_trip) AS failure_freq
        ")
            ->join(
                'tb_trip t',
                "t.url_akses = p.url_akses
             AND t.date >= '{$start}'
             AND t.date <= '{$end}'",
                'left'
            )
            ->whereIn('p.category', ['Leasing', 'IPP']);

        if (!empty($id_project)) {
            $builder->where('p.id_project', $id_project);
        }

        $rows = $builder
            ->groupBy('p.id_project, p.nama_project, p.initial, p.url_akses')
            ->get()
            ->getResultArray();

        /* ================= CALC ================= */

        $result = [];

        foreach ($rows as $r) {

            // $outage = (float) $r['outage_hours'];
            // $freq   = (int) $r['failure_freq'];

            $outage = (float) $r['outage_hours'];
            $outage = ($outage == 0) ? 1.0 : $outage;

            $freq = (int) $r['failure_freq'];
            $freq = ($freq == 0) ? 1 : $freq;

            $uptime = max($periodeHours - $outage, 0);
            $mtbf   = $freq > 0 ? $uptime / $freq : $uptime;
            $mttr   = $freq > 0 ? $outage / $freq : 0;

            $eaf = ($mtbf + $mttr) > 0
                ? ($mtbf / ($mtbf + $mttr)) * 100
                : 100;

            if ($freq === 0) {
                // tidak ada failure → 100% reliable
                $reliability = 100;
            } else {
                $reliability = exp((-1 / $mtbf) * 12) * 100;
            }


            $result[] = [
                'project_name' => $r['nama_project'],
                'initial'      => $r['initial'],
                'url_akses'      => $r['url_akses'],
                'periode'      => $periodeHours,
                'outage'       => round($outage, 2),
                'failure'      => $freq,
                'uptime'       => round($uptime, 2),
                'mtbf'         => round($mtbf, 2),
                'mttr'         => round($mttr, 2),
                'eaf'          => round($eaf, 2),
                'reliability'  => round($reliability, 2),
            ];
        }

        return $result;
    }


    //     public function getPowerPlantHealthChart(array $filters): array
    //     {
    //         $id_project = $filters['id_project'] ?? null;

    //         if (!empty($filters['month']) && empty($filters['year'])) {
    //             $filters['year'] = date('Y');
    //         }

    //         if (empty($filters['filter_by'])) {
    //             $filters['filter_by'] = 'yearly';
    //         }

    //         /* ================= MODE ================= */
    //         $mode = 'monthly';

    //         if (
    //             $filters['filter_by'] === 'yearly'
    //             && !empty($filters['start_year'])
    //             && !empty($filters['end_year'])
    //         ) {
    //             $mode = 'yearly_range';
    //         } elseif (
    //             $filters['filter_by'] === 'monthly'
    //             && !empty($filters['year'])
    //             && !empty($filters['start_month'])
    //             && !empty($filters['end_month'])
    //         ) {
    //             $mode = 'monthly_range';
    //         } elseif (!empty($filters['year']) && !empty($filters['month'])) {
    //             $mode = 'daily';
    //         }

    //         /* ================= SLOT & GROUP ================= */
    //         $labels = [];
    //         $slots  = [];

    //         if ($mode === 'daily') {
    //             $days = cal_days_in_month(CAL_GREGORIAN, $filters['month'], $filters['year']);
    //             for ($d = 1; $d <= $days; $d++) {
    //                 $labels[] = (string)$d;
    //                 $slots[]  = $d;
    //             }
    //             $groupTime = 'DAY(t.date)';
    //         } else {
    //             $labels = ["Jan", "Feb", "Mar", "Apr", "May", "Jun", "Jul", "Aug", "Sep", "Oct", "Nov", "Dec"];
    //             $slots  = range(1, 12);
    //             $groupTime = 'MONTH(t.date)';
    //         }

    //         /* ================= DATE RANGE ================= */
    //         if ($mode === 'daily') {
    //             $start = sprintf('%04d-%02d-01', $filters['year'], $filters['month']);
    //             $end   = date('Y-m-t', strtotime($start));
    //         } else {
    //             $start = $filters['year'] . '-01-01';
    //             $end   = $filters['year'] . '-12-31';
    //         }

    //         /* ================= QUERY ================= */
    //         $builder = $this->db->table('tb_project p');

    //         // Select statement
    //         $builder->select("
    //     p.initial,
    //     {$groupTime} AS slot,
    //     COALESCE(SUM(TIME_TO_SEC(t.hours))/3600, 0) AS outage,
    //     COUNT(t.id_trip) AS freq
    // ");

    //         // Join tb_trip dengan kondisi date
    //         $builder->join(
    //             'tb_trip t',
    //             "t.url_akses = p.url_akses AND t.date BETWEEN '{$start}' AND '{$end}'",
    //             'left'
    //         );

    //         // Filter category
    //         $builder->whereIn('p.category', ['Leasing', 'IPP']);

    //         // Filter id_project jika ada
    //         if (!empty($id_project)) {
    //             $builder->where('p.id_project', $id_project);
    //         }

    //         // Group dan order
    //         $builder->groupBy('p.initial, slot');
    //         $builder->orderBy('slot');

    //         // Execute
    //         $rows = $builder->get()->getResultArray();


    //         /* ================= PREPARE EMPTY SLOT ================= */
    //         $projects = [];
    //         foreach ($rows as $r) {
    //             $projects[$r['initial']] = array_fill_keys($slots, null);
    //         }

    //         /* ================= PERIODE HOURS ================= */
    //         foreach ($rows as $r) {

    //             $slot = (int)$r['slot'];
    //             $outage = (float)$r['outage'];
    //             $freq   = (int)$r['freq'];

    //             $periodeHours = 12; // per bulan / per hari

    //             $uptime = max($periodeHours - $outage, 0);
    //             $mtbf   = $freq > 0 ? $uptime / $freq : $uptime;
    //             $mttr   = $freq > 0 ? $outage / $freq : 0;

    //             $eaf = ($mtbf + $mttr) > 0
    //                 ? ($mtbf / ($mtbf + $mttr)) * 100
    //                 : 100;

    //             $reliability = $mtbf > 0
    //                 ? exp((-1 / $mtbf) * 12) * 100
    //                 : 100;

    //             // 🔥 MATRIX (helper)
    //             $status = powerPlantMatrix($eaf, $reliability);

    //             $projects[$r['initial']][$slot] = $status['label'];
    //         }

    //         /* ================= FORMAT FOR CHART ================= */
    //         $chart = [];

    //         foreach ($projects as $initial => $slotsData) {
    //             foreach ($slots as $i => $slot) {
    //                 $chart[$initial][] = $slotsData[$slot] ?? 'Excellent';
    //                 // atau jika mau pakai ['x'=>label, 'y'=>value] bisa juga
    //                 // $chart[$initial][] = ['x' => $labels[$i], 'y' => $slotsData[$slot] ?? 'Excellent'];
    //             }
    //         }

    //         return [
    //             'labels' => $labels,
    //             'data'   => $chart
    //         ];
    //     }


    public function getPowerPlantHealthChart(array $filters): array
    {
        $id_project = $filters['id_project'] ?? null;

        if (!empty($filters['month']) && empty($filters['year'])) {
            $filters['year'] = date('Y');
        }

        if (empty($filters['filter_by'])) {
            $filters['filter_by'] = 'yearly';
        }

        /* ================= MODE ================= */
        $mode = 'yearly';

        // KHUSUS: year + month → 1 titik (monthly single)
        if (!empty($filters['year']) && !empty($filters['month'])) {
            $mode = 'monthly_single';
        } elseif (
            $filters['filter_by'] === 'yearly' &&
            !empty($filters['start_year']) &&
            !empty($filters['end_year'])
        ) {
            $mode = 'yearly_range';
        } elseif (
            $filters['filter_by'] === 'monthly' &&
            !empty($filters['year']) &&
            !empty($filters['start_month']) &&
            !empty($filters['end_month'])
        ) {
            $mode = 'monthly_range';
        }

        /* ================= DATE RANGE & LABEL ================= */
        $labels = [];
        $groupTime = '';
        $periodeHoursPerSlot = 0;

        if ($mode === 'monthly_single') {

            $year  = (int) $filters['year'];
            $month = (int) $filters['month'];

            $start = sprintf('%04d-%02d-01', $year, $month);
            $end   = date('Y-m-t', strtotime($start));

            $days = (strtotime($end) - strtotime($start)) / 86400 + 1;
            $periodeHoursPerSlot = $days * 12;

            $labels = [date('F', strtotime($start))];
            $groupTime = '1'; // satu slot saja

        } elseif ($mode === 'monthly_range') {

            $start = sprintf('%04d-%02d-01', $filters['year'], $filters['start_month']);
            $end   = date(
                'Y-m-t',
                strtotime(sprintf('%04d-%02d-01', $filters['year'], $filters['end_month']))
            );

            $labels = ["Jan", "Feb", "Mar", "Apr", "May", "Jun", "Jul", "Aug", "Sep", "Oct", "Nov", "Dec"];
            $periodeHoursPerSlot = 12 * 30;
            $groupTime = 'MONTH(t.date)';
        } elseif ($mode === 'yearly_range') {

            $start = $filters['start_year'] . '-01-01';
            $end   = $filters['end_year'] . '-12-31';

            $labels = range($filters['start_year'], $filters['end_year']);
            $periodeHoursPerSlot = 12 * 365;
            $groupTime = 'YEAR(t.date)';
        } else {
            // default yearly
            $year = $filters['year'] ?? date('Y');
            $start = $year . '-01-01';
            $end   = $year . '-12-31';

            $labels = ["Jan", "Feb", "Mar", "Apr", "May", "Jun", "Jul", "Aug", "Sep", "Oct", "Nov", "Dec"];
            $periodeHoursPerSlot = 12 * 30;
            $groupTime = 'MONTH(t.date)';
        }

        /* ================= QUERY ================= */
        $builder = $this->db->table('tb_project p')
            ->select("
            p.id_project,
            p.nama_project,
            p.initial,
            {$groupTime} AS slot,
            COALESCE(SUM(TIME_TO_SEC(t.hours))/3600,0) AS outage,
            COUNT(t.id_trip) AS freq
        ")
            ->join(
                'tb_trip t',
                "t.url_akses = p.url_akses
             AND t.date >= '{$start}'
             AND t.date <= '{$end}'",
                'left'
            )
            ->whereIn('p.category', ['Leasing', 'IPP']);

        if (!empty($id_project)) {
            $builder->where('p.id_project', $id_project);
        }

        $rows = ($mode === 'monthly_single')
            ? $builder->groupBy('p.id_project, p.initial')->get()->getResultArray()
            : $builder->groupBy('p.id_project, p.initial, slot')->get()->getResultArray();

        /* ================= INIT SLOT ================= */
        $chartData = [];
        $projectKeys = array_unique(array_column($rows, 'initial'));

        if (empty($projectKeys) && $id_project) {
            $proj = $this->db->table('tb_project')
                ->select('initial')
                ->where('id_project', $id_project)
                ->get()->getRowArray();

            if ($proj) {
                $projectKeys[] = $proj['initial'];
            }
        }

        foreach ($projectKeys as $proj) {
            foreach ($labels as $i => $label) {

                if ($mode === 'monthly_single') {
                    $slotKey = 1;
                    $periodeHoursSlot = $periodeHoursPerSlot; // sudah benar
                } else {
                    $slotKey = $i + 1;

                    // ⬅️ HITUNG JAM BULAN SEBENARNYA
                    $daysInMonth = cal_days_in_month(
                        CAL_GREGORIAN,
                        $slotKey,
                        (int) ($filters['year'] ?? date('Y'))
                    );

                    $periodeHoursSlot = $daysInMonth * 12;
                }

                $chartData[$proj][$slotKey] = [
                    'outage' => 0,
                    'freq' => 0,
                    'uptime' => $periodeHoursSlot,
                    'mtbf' => $periodeHoursSlot,
                    'mttr' => 0,
                    'eaf' => 100,
                    'reliability' => 100,
                    'status' => 'Excellent'
                ];
            }
        }

        /* ================= CALC (SAMA DENGAN getPowerPlantHealth) ================= */
        foreach ($rows as $r) {

            $slot = $mode === 'monthly_single' ? 1 : (int) $r['slot'];
            $proj = $r['initial'];

            $outage = (float) $r['outage'];
            $freq   = (int) $r['freq'];

            if ($outage == 0 && $freq == 0) {
                $outage = 1;
                $freq   = 1;
            }


            if ($mode === 'monthly_single') {
                $periodeHours = $periodeHoursPerSlot;
            } else {
                if ($slot < 1 || $slot > 12) {
                    continue;
                }

                $daysInMonth = cal_days_in_month(
                    CAL_GREGORIAN,
                    $slot,
                    (int) ($filters['year'] ?? date('Y'))
                );

                $periodeHours = $daysInMonth * 12;
            }

            $uptime = max($periodeHours - $outage, 0);

            $mtbf   = $freq > 0 ? $uptime / $freq : $uptime;
            $mttr   = $freq > 0 ? $outage / $freq : 0;

            $eaf = ($mtbf + $mttr) > 0
                ? ($mtbf / ($mtbf + $mttr)) * 100
                : 100;

            $reliability = $mtbf > 0
                ? exp((-1 / $mtbf) * 12) * 100
                : 100;

            $chartData[$proj][$slot] = [
                'outage' => round($outage, 2),
                'freq' => $freq,
                'uptime' => round($uptime, 2),
                'mtbf' => round($mtbf, 2),
                'mttr' => round($mttr, 2),
                'eaf' => round($eaf, 2),
                'reliability' => round($reliability, 2),
                'status' => powerPlantMatrix($eaf, $reliability)['label']
            ];
        }

        return [
            'labels' => $labels,
            'data'   => $chartData
        ];
    }







    // public function getInvoiceDurationByProject(array $filters = [])
    // {
    //     $builder = $this->db->table('tb_invoice i')
    //         ->select("
    //         p.initial,
    //         SUBSTRING(i.bulan, 6, 2) AS month,
    //         AVG(
    //             DATEDIFF(
    //                 ho.created_at,
    //                 sub.created_at
    //             )
    //         ) AS days
    //     ")
    //         ->join('tb_project p', 'p.id_project = i.id_project', 'inner')
    //         ->join(
    //             'tb_milestone_invoice sub',
    //             "sub.id_invoice = i.id_invoice 
    //          AND sub.status = 'submitted'",
    //             'inner',
    //             false
    //         )
    //         ->join(
    //             'tb_milestone_invoice ho',
    //             "ho.id_invoice = i.id_invoice 
    //          AND ho.status = 'Approve by Head Of IEPS'",
    //             'inner',
    //             false
    //         )
    //         ->where('i.status', 5);

    //     // ===============================
    //     // FILTER DINAMIS
    //     // ===============================
    //     if (!empty($filters['year'])) {
    //         $builder->where("SUBSTRING(i.bulan,1,4)", $filters['year']);
    //     }

    //     if (!empty($filters['month'])) {
    //         $builder->where("SUBSTRING(i.bulan,6,2)", sprintf('%02d', $filters['month']));
    //     }

    //     if (!empty($filters['id_project'])) {
    //         $builder->where('i.id_project', $filters['id_project']);
    //     }

    //     $builder->groupBy('p.initial, SUBSTRING(i.bulan,6,2)')
    //         ->orderBy('p.initial')
    //         ->orderBy('month');

    //     return $builder->get()->getResultArray();
    // }


    // public function getInvoiceDurationByProject(array $filters = [])
    // {
    //     $id_project = $filters['id_project'] ?? null;

    //     if (!empty($filters['month']) && empty($filters['year'])) {
    //         $filters['year'] = date('Y');
    //     }

    //     if (empty($filters['filter_by'])) {
    //         $filters['filter_by'] = 'yearly';
    //     }

    //     /* ================= MODE ================= */
    //     $mode = 'monthly';

    //     if (
    //         $filters['filter_by'] === 'yearly'
    //         && !empty($filters['start_year'])
    //         && !empty($filters['end_year'])
    //     ) {
    //         $mode = 'yearly_range';
    //     } elseif (
    //         $filters['filter_by'] === 'monthly'
    //         && !empty($filters['year'])
    //         && !empty($filters['start_month'])
    //         && !empty($filters['end_month'])
    //     ) {
    //         $mode = 'monthly_range';
    //     } elseif (!empty($filters['year']) && !empty($filters['month'])) {
    //         $mode = 'daily';
    //     }

    //     /* ================= SLOT & GROUP ================= */
    //     if ($mode === 'daily') {
    //         $groupSlot = 'DAY(sub.created_at)';
    //         $slotCTE = "
    //         SELECT d AS slot
    //         FROM (
    //             SELECT 1 d UNION ALL SELECT 2 UNION ALL SELECT 3 UNION ALL
    //             SELECT 4 UNION ALL SELECT 5 UNION ALL SELECT 6 UNION ALL
    //             SELECT 7 UNION ALL SELECT 8 UNION ALL SELECT 9 UNION ALL
    //             SELECT 10 UNION ALL SELECT 11 UNION ALL SELECT 12 UNION ALL
    //             SELECT 13 UNION ALL SELECT 14 UNION ALL SELECT 15 UNION ALL
    //             SELECT 16 UNION ALL SELECT 17 UNION ALL SELECT 18 UNION ALL
    //             SELECT 19 UNION ALL SELECT 20 UNION ALL SELECT 21 UNION ALL
    //             SELECT 22 UNION ALL SELECT 23 UNION ALL SELECT 24 UNION ALL
    //             SELECT 25 UNION ALL SELECT 26 UNION ALL SELECT 27 UNION ALL
    //             SELECT 28 UNION ALL SELECT 29 UNION ALL SELECT 30 UNION ALL
    //             SELECT 31
    //         ) x
    //     ";
    //     } elseif ($mode === 'yearly_range') {
    //         $groupSlot = 'YEAR(sub.created_at)';
    //         $slotCTE = "
    //         SELECT y AS slot
    //         FROM (
    //             SELECT {$filters['start_year']} y
    //             UNION ALL SELECT y+1 FROM (
    //                 SELECT {$filters['start_year']} y
    //             ) a
    //         ) b
    //     ";
    //     } else {
    //         // monthly & monthly_range
    //         $groupSlot = 'MONTH(sub.created_at)';
    //         $slotCTE = "
    //         SELECT 1 slot UNION ALL SELECT 2 UNION ALL SELECT 3 UNION ALL
    //         SELECT 4 UNION ALL SELECT 5 UNION ALL SELECT 6 UNION ALL
    //         SELECT 7 UNION ALL SELECT 8 UNION ALL SELECT 9 UNION ALL
    //         SELECT 10 UNION ALL SELECT 11 UNION ALL SELECT 12
    //     ";
    //     }

    //     /* ================= DATE RANGE ================= */
    //     if ($mode === 'daily') {
    //         $start = sprintf('%04d-%02d-01', $filters['year'], $filters['month']);
    //         $end   = date('Y-m-t', strtotime($start));
    //     } elseif ($mode === 'monthly_range') {
    //         $start = sprintf('%04d-%02d-01', $filters['year'], $filters['start_month']);
    //         $end   = date('Y-m-t', strtotime(
    //             sprintf('%04d-%02d-01', $filters['year'], $filters['end_month'])
    //         ));
    //     } elseif ($mode === 'yearly_range') {
    //         $start = $filters['start_year'] . '-01-01';
    //         $end   = $filters['end_year'] . '-12-31';
    //     } else {
    //         $start = $filters['year'] . '-01-01';
    //         $end   = $filters['year'] . '-12-31';
    //     }

    //     /* ================= SQL ================= */
    //     $sql = "
    //     WITH slots AS (
    //         {$slotCTE}
    //     ),
    //     invoice_data AS (
    //         SELECT
    //             p.initial,
    //             {$groupSlot} AS slot,
    //             AVG(DATEDIFF(ho.created_at, sub.created_at)) AS days
    //         FROM tb_invoice i
    //         JOIN tb_project p ON p.id_project = i.id_project
    //         JOIN tb_milestone_invoice sub 
    //             ON sub.id_invoice = i.id_invoice
    //            AND sub.status = 'submitted'
    //         JOIN tb_milestone_invoice ho 
    //             ON ho.id_invoice = i.id_invoice
    //            AND ho.status = 'Approve by Head Of IEPS'
    //         WHERE i.status = 5
    //           AND sub.created_at BETWEEN ? AND ?
    //     " . ($id_project ? " AND p.id_project = ? " : "") . "
    //         GROUP BY p.initial, slot
    //     )
    //     SELECT
    //         p.initial,
    //         s.slot,
    //         COALESCE(d.days, 0) AS days
    //     FROM tb_project p
    //     CROSS JOIN slots s
    //     LEFT JOIN invoice_data d
    //         ON d.initial = p.initial
    //        AND d.slot = s.slot
    //     WHERE p.initial IS NOT NULL
    //     AND p.category IN ('Leasing','IPP')
    //     ORDER BY p.initial, s.slot
    // ";

    //     $params = [$start, $end];
    //     if ($id_project) {
    //         $params[] = $id_project;
    //     }

    //     return $this->db->query($sql, $params)->getResultArray();
    // }

    public function getInvoiceDurationByProject(array $filters = [])
    {
        $id_project = $filters['id_project'] ?? null;

        if (!empty($filters['month']) && empty($filters['year'])) {
            $filters['year'] = date('Y');
        }

        if (empty($filters['filter_by'])) {
            $filters['filter_by'] = 'yearly';
        }

        /* ================= MODE ================= */
        $mode = 'monthly';

        if (
            $filters['filter_by'] === 'yearly'
            && !empty($filters['start_year'])
            && !empty($filters['end_year'])
        ) {
            $mode = 'yearly_range';
        } elseif (
            $filters['filter_by'] === 'monthly'
            && !empty($filters['year'])
            && !empty($filters['start_month'])
            && !empty($filters['end_month'])
        ) {
            $mode = 'monthly_range';
        } elseif (!empty($filters['year']) && !empty($filters['month'])) {
            $mode = 'daily';
        }

        /* ================= SLOT & GROUP ================= */
        if ($mode === 'daily') {
            $groupSlot = 'DAY(sub.created_at)';
            $slots = range(1, 31);
        } elseif ($mode === 'yearly_range') {
            $groupSlot = 'YEAR(sub.created_at)';
            $slots = range($filters['start_year'], $filters['end_year']);
        } else {
            $groupSlot = 'MONTH(sub.created_at)';
            $slots = range(1, 12);
        }

        /* ================= DATE RANGE ================= */
        if ($mode === 'daily') {
            $start = sprintf('%04d-%02d-01', $filters['year'], $filters['month']);
            $end   = date('Y-m-t', strtotime($start));
        } elseif ($mode === 'monthly_range') {
            $start = sprintf('%04d-%02d-01', $filters['year'], $filters['start_month']);
            $end   = date('Y-m-t', strtotime(
                sprintf('%04d-%02d-01', $filters['year'], $filters['end_month'])
            ));
        } elseif ($mode === 'yearly_range') {
            $start = $filters['start_year'] . '-01-01';
            $end   = $filters['end_year'] . '-12-31';
        } else {
            $start = $filters['year'] . '-01-01';
            $end   = $filters['year'] . '-12-31';
        }

        /* ================= SLOT UNION ================= */
        $slotUnion = [];
        foreach ($slots as $index => $slot) {
            if ($index === 0) {
                $slotUnion[] = "SELECT {$slot} AS slot";
            } else {
                $slotUnion[] = "SELECT {$slot}";
            }
        }
        $slotUnionStr = implode(" UNION ALL ", $slotUnion);

        /* ================= SQL ================= */
        $sql = "
        SELECT
            p.initial,
            s.slot,
            COALESCE(d.days, 0) AS days
        FROM tb_project p
        CROSS JOIN (
            {$slotUnionStr}
        ) s
        LEFT JOIN (
            SELECT
                p.initial,
                {$groupSlot} AS slot,
                AVG(DATEDIFF(ho.created_at, sub.created_at)) AS days
            FROM tb_invoice i
            JOIN tb_project p ON p.id_project = i.id_project
            JOIN tb_milestone_invoice sub 
                ON sub.id_invoice = i.id_invoice
               AND sub.status = 'submitted'
            JOIN tb_milestone_invoice ho 
                ON ho.id_invoice = i.id_invoice
               AND ho.status = 'Approve by Head Of IEPS'
            WHERE i.status = 5
              AND sub.created_at BETWEEN ? AND ?
              " . ($id_project ? " AND p.id_project = ? " : "") . "
            GROUP BY p.initial, slot
        ) d
            ON d.initial = p.initial
           AND d.slot = s.slot
        WHERE p.initial IS NOT NULL
        AND p.category IN ('Leasing','IPP')
        ORDER BY p.initial, s.slot
    ";

        $params = [$start, $end];
        if ($id_project) {
            $params[] = $id_project;
        }

        return $this->db->query($sql, $params)->getResultArray();
    }

    public function getProjectByUrl($url_akses)
    {
        $builder = $this->dbsmart->table('tb_project a')
            ->select('a.*')
            ->where('a.url_akses', $url_akses);

        return $builder->get()->getRowArray();
    }

    public function getClusterByProject($url_akses = null)
    {
        $builder = $this->db->table('tb_cluster_monitoring');

        // Jika url_akses bukan null dan bukan 'all', baru lakukan filter
        if ($url_akses !== null && $url_akses !== 'all') {
            $builder->where('kode_project', $url_akses);
        }

        return $builder->get();
    }


    // spare part
    public function getSparePartsUnderstock()
    {
        $sql = "
        SELECT
            sp.id_spare_part,
            sp.id_project,
            sp.id_item_spare_part,
            sp.type_item,
            sp.requirement,

            p.initial,

            mi.item_name,

            CASE
                WHEN sp.type_item = 1 THEN
                    COALESCE(ns.available, 0)

                WHEN sp.type_item = 2 THEN
                    COALESCE(sr.available, 0)

                ELSE 0
            END AS available

        FROM tb_spare_part sp

        LEFT JOIN tb_project p
            ON p.id_project = sp.id_project

        LEFT JOIN tb_master_item_spare_part mi
            ON mi.id_item_spare_part = sp.id_item_spare_part

        LEFT JOIN (
            SELECT
                id_spare_part,
                SUM(available) AS available
            FROM tb_detail_spare_part_non_serialized
            GROUP BY id_spare_part
        ) ns
            ON ns.id_spare_part = sp.id_spare_part

        LEFT JOIN (
            SELECT
                id_spare_part,
                COUNT(*) AS available
            FROM tb_detail_spare_part_serialized
            WHERE status = 0
            GROUP BY id_spare_part
        ) sr
            ON sr.id_spare_part = sp.id_spare_part

        WHERE
            CASE
                WHEN sp.type_item = 1 THEN
                    COALESCE(ns.available, 0)

                WHEN sp.type_item = 2 THEN
                    COALESCE(sr.available, 0)

                ELSE 0
            END <= sp.requirement

        ORDER BY
            (sp.requirement -
                CASE
                    WHEN sp.type_item = 1 THEN COALESCE(ns.available, 0)
                    WHEN sp.type_item = 2 THEN COALESCE(sr.available, 0)
                    ELSE 0
                END
            ) DESC,
            p.initial ASC,
            mi.item_name ASC
    ";

        return $this->dbsmart
            ->query($sql)
            ->getResultArray();
    }


    public function getSparePartsStatusBySite()
    {
        $sql = "
        SELECT
            p.id_project,
            p.initial,

            SUM(
                CASE
                    WHEN stock.available < sp.requirement
                    THEN 1
                    ELSE 0
                END
            ) AS understock,

            SUM(
                CASE
                    WHEN stock.available = sp.requirement
                    THEN 1
                    ELSE 0
                END
            ) AS adequate,

            SUM(
                CASE
                    WHEN stock.available > sp.requirement
                    THEN 1
                    ELSE 0
                END
            ) AS overstock

        FROM tb_project p

        LEFT JOIN tb_spare_part sp
            ON sp.id_project = p.id_project

        LEFT JOIN (
            SELECT
                sp2.id_spare_part,

                CASE
                    WHEN sp2.type_item = 1 THEN
                        COALESCE(ns.available, 0)

                    WHEN sp2.type_item = 2 THEN
                        COALESCE(sr.available, 0)

                    ELSE 0
                END AS available

            FROM tb_spare_part sp2

            LEFT JOIN (
                SELECT
                    id_spare_part,
                    SUM(available) AS available

                FROM tb_detail_spare_part_non_serialized

                GROUP BY
                    id_spare_part

            ) ns
                ON ns.id_spare_part = sp2.id_spare_part

            LEFT JOIN (
                SELECT
                    id_spare_part,
                    COUNT(*) AS available

                FROM tb_detail_spare_part_serialized

                WHERE status = 0

                GROUP BY
                    id_spare_part

            ) sr
                ON sr.id_spare_part = sp2.id_spare_part

        ) stock
            ON stock.id_spare_part = sp.id_spare_part

        WHERE
            p.category IN ('Leasing', 'IPP')

        GROUP BY
            p.id_project,
            p.initial

        ORDER BY
            p.cod ASC
    ";

        $rows = $this->dbsmart
            ->query($sql)
            ->getResultArray();

        $labels = [];
        $projects = [];
        $dataMatrix = [];
        $breakdown = [];

        foreach ($rows as $row) {

            $initial = $row['initial'];

            $understock = (int) ($row['understock'] ?? 0);
            $adequate   = (int) ($row['adequate'] ?? 0);
            $overstock  = (int) ($row['overstock'] ?? 0);

            $labels[] = $initial;
            $projects[] = $initial;

            $dataMatrix[] = [
                $understock,
                $adequate,
                $overstock
            ];

            $breakdown[$initial] = [
                'Understock' => $understock,
                'Adequate'   => $adequate,
                'Overstock'  => $overstock,
            ];
        }

        return [
            'labels' => $labels,

            'types' => [
                'Understock',
                'Adequate',
                'Overstock'
            ],

            'projects' => $projects,

            'dataMatrix' => $dataMatrix,

            'breakdown' => $breakdown
        ];
    }
}
