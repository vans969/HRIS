<?php

namespace App\Models;

use CodeIgniter\Model;

class AssignmentLetterModel extends Model
{
    protected $DBGroup = 'default';
    protected $table = 'tb_assignment_letter';
    protected $primaryKey = 'id_assignment';
    protected $returnType = 'array';

    public function getActiveEmployees(): array
    {
        return $this->db->table('tb_user u')
            ->select('u.id_user, u.nama_user, u.id_unit, un.nama_unit AS division')
            ->join('tb_unit un', 'un.id_unit = u.id_unit', 'left')
            ->where('u.status', 1)
            ->orderBy('u.nama_user', 'ASC')
            ->get()
            ->getResultArray();
    }

    public function getProjects(): array
    {
        return $this->db->table('tb_project')
            ->select('id_project, nama_project')
            ->orderBy('nama_project', 'ASC')
            ->get()
            ->getResultArray();
    }

    public function getAssignmentRows(?bool $history = null): array
    {
        $builder = $this->db->table('tb_assignment_letter al')
            ->select('al.id_assignment, al.assignment_letter_id, al.purpose, al.status, al.created_at, u.nama_user AS requester')
            ->join('tb_user u', 'u.id_user = al.created_by', 'left');

        if ($history === true) {

            // Hanya assignment yang sudah selesai.
            $builder->where('al.status', 2);
        } elseif ($history === false) {

            // Assignment yang masih berjalan atau rejected.
            $builder->whereIn('al.status', [0, 1, 3]);
        }

        return $builder
            ->orderBy('al.id_assignment', 'DESC')
            ->get()
            ->getResultArray();
    }

    public function getListAssignment(?bool $history = null): array
    {
        $list = [];

        $statusMapping = [
            0 => 'Awaiting HoD Approval',
            1 => 'Awaiting HR Acknowledgement',
            2 => 'Acknowledged by HR',
            3 => 'Rejected',
        ];

        foreach ($this->getAssignmentRows($history) as $row) {

            $status = (int) $row['status'];

            $statusLabel = $statusMapping[$status]
                ?? 'Status ' . $status;

            // Khusus rejected, cek tahapan terakhir
            // dalam siklus approval yang aktif.
            if ($status === 3) {

                $milestones = $this->getCurrentCycleMilestones(
                    (int) $row['id_assignment']
                );

                $hasHodApproval = false;
                $hasRejection = false;

                foreach ($milestones as $milestone) {

                    if ((int) $milestone['status'] === 3) {
                        $hasRejection = true;
                    }

                    if ((int) $milestone['status'] === 1) {
                        $hasHodApproval = true;
                    }
                }

                if ($hasRejection) {
                    $statusLabel = $hasHodApproval
                        ? 'Rejected by HR'
                        : 'Rejected by HoD';
                }
            }

            $list[] = [
                $row['assignment_letter_id']
                    ?: (string) $row['id_assignment'],

                (string) $row['purpose'],

                $row['created_at']
                    ? date('d/m/Y', strtotime($row['created_at']))
                    : '-',

                $row['requester'] ?: '-',

                $statusLabel,

                (int) $row['id_assignment'],
            ];
        }

        return $list;
    }

    public function getAssignmentDetail(int $id): ?array
    {
        return $this->db->table('tb_assignment_letter al')
            ->select('al.*, u.nama_user AS employee_name, p.nama_project AS project_name, requester.nama_user AS requester_name')
            ->join('tb_user u', 'u.id_user = al.employee', 'left')
            ->join('tb_project p', 'p.id_project = al.id_project', 'left')
            ->join('tb_user requester', 'requester.id_user = al.created_by', 'left')
            ->where('al.id_assignment', $id)
            ->get()
            ->getRowArray();
    }

    public function getPdfAssignment(int $id): ?array
    {
        $letter = $this->db->table('tb_assignment_letter al')
            ->select('al.*, p.nama_project, p.address AS project_address, requester.nama_user AS requester_name')
            ->join('tb_project p', 'p.id_project = al.id_project', 'left')
            ->join('tb_user requester', 'requester.id_user = al.created_by', 'left')
            ->where('al.id_assignment', $id)
            ->where('al.status', 2)
            ->get()->getRowArray();
        if (!$letter) return null;

        $people = $this->db->table('tb_user u')
            ->select('u.id_user, u.nama_user, de.personnal_id AS nip, de.job_title, de.division AS employee_division, un.nama_unit, j.nama_jabatan')
            ->join('tb_detail_employe de', 'de.id_user = u.id_user', 'left')
            ->join('tb_unit un', 'un.id_unit = u.id_unit', 'left')
            ->join('tb_jabatan j', 'j.id_jabatan = u.id_jabatan', 'left')
            ->where('u.id_user', (int) $letter['created_by'])
            ->get()->getResultArray();
        $additional = $this->db->table('tb_aditional_assignment aa')
            ->select('u.id_user, u.nama_user, de.personnal_id AS nip, de.job_title, de.division AS employee_division, un.nama_unit, j.nama_jabatan')
            ->join('tb_user u', 'u.id_user = aa.aditional_participant', 'inner')
            ->join('tb_detail_employe de', 'de.id_user = u.id_user', 'left')
            ->join('tb_unit un', 'un.id_unit = u.id_unit', 'left')
            ->join('tb_jabatan j', 'j.id_jabatan = u.id_jabatan', 'left')
            ->where('aa.id_assignment', $id)
            ->orderBy('aa.id', 'ASC')->get()->getResultArray();
        $letter['people'] = array_merge($people, $additional);
        $letter['milestones'] = $this->getMilestones($id);
        $director = $this->db->table('tb_user')
            ->select('nama_user')
            ->where('id_jabatan', 6)
            ->where('status', 1)
            ->orderBy('id_user', 'ASC')
            ->get(1)->getRowArray();
        $letter['director_name'] = $director['nama_user'] ?? 'Rico Syah Alam';
        return $letter;
    }

    public function getAdditionalParticipants(int $id): array
    {
        return $this->db->table('tb_aditional_assignment aa')
            ->select('u.nama_user, un.nama_unit AS division')
            ->join('tb_user u', 'u.id_user = aa.aditional_participant', 'left')
            ->join('tb_unit un', 'un.id_unit = u.id_unit', 'left')
            ->where('aa.id_assignment', $id)
            ->orderBy('aa.id', 'ASC')
            ->get()
            ->getResultArray();
    }

    public function getMilestones(int $id): array
    {
        return $this->db->table('tb_milestone_assignment_letter m')
            ->select('m.status, m.note, m.created_at, u.nama_user AS actor_name')
            ->join('tb_user u', 'u.id_user = m.created_by', 'left')
            ->where('m.id_assignment', $id)
            ->orderBy('m.id_milestone', 'DESC')
            ->get()
            ->getResultArray();
    }

    public function getDetailAssignment(int $id): ?array
    {
        $row = $this->getAssignmentDetail($id);

        if (!$row) {
            return null;
        }

        // Applicant Details
        $applicants = [[
            'employee' => $row['employee_name'] ?: '-',
            'division' => $row['division'] ?: '-',
        ]];

        foreach ($this->getAdditionalParticipants($id) as $participant) {
            $applicants[] = [
                'employee' => $participant['nama_user'] ?: '-',
                'division' => $participant['division'] ?: '-',
            ];
        }

        // Task Description
        $description = preg_replace(
            '/<\s*\/?\s*(?:br|p|div|li|ol|ul)\b[^>]*>/i',
            "\n",
            (string) $row['Description']
        );

        $description = html_entity_decode(
            strip_tags($description),
            ENT_QUOTES | ENT_HTML5,
            'UTF-8'
        );

        $tasks = array_values(
            array_filter(
                array_map(
                    'trim',
                    preg_split('/\r\n|\r|\n/', $description)
                )
            )
        );

        // Duration
        $departure = strtotime($row['departure_date']);
        $return    = strtotime($row['return_date']);

        $durationDays = $departure && $return
            ? (int) floor(($return - $departure) / 86400) + 1
            : null;

        // =========================================
        // MILESTONE HISTORY
        // =========================================

        $currentStatus = (int) $row['status'];

        $milestones = [];

        // Ambil seluruh history, urutan terbaru ke terlama.
        $milestoneRows = $this->getMilestones($id);

        // Cek apakah HoD sudah approve pada siklus aktif.
        $hodApprovedInCurrentCycle = false;

        foreach ($milestoneRows as $milestone) {

            $status = (int) $milestone['status'];

            if ($status === 0) {
                break;
            }

            if ($status === 1) {
                $hodApprovedInCurrentCycle = true;
            }
        }

        // Pending Acknowledge HR
        if (in_array($currentStatus, [0, 1, 3], true)) {

            $milestones[] = [
                'title'     => 'Acknowledged by HR',
                'date'      => null,
                'actor'     => null,
                'completed' => false,
            ];
        }

        // Pending Approval HoD
        if (
            $currentStatus === 0 ||
            ($currentStatus === 3 && !$hodApprovedInCurrentCycle)
        ) {

            $milestones[] = [
                'title'     => 'Approved by Head of Department',
                'date'      => null,
                'actor'     => null,
                'completed' => false,
            ];
        }

        // Tambahkan seluruh action sebagai milestone terpisah.
        foreach ($milestoneRows as $milestone) {

            $status = (int) $milestone['status'];
            $note   = trim((string) ($milestone['note'] ?? ''));

            $title = $status === 3
                ? 'Rejected'
                : ($note !== ''
                    ? $note
                    : $this->getStatusLabel($status));

            $milestones[] = [
                'title' => $title,

                'date' => $milestone['created_at']
                    ? date('d/m/Y H:i', strtotime($milestone['created_at']))
                    : null,

                'actor' => $milestone['actor_name']
                    ?: ($status === 0
                        ? ($row['requester_name'] ?: '-')
                        : '-'),

                'note' => $status === 3 ? $note : null,

                'completed' => true,
            ];
        }

        // =========================================
        // RESPONSE DATA
        // =========================================

        return [
            'id' => $id,

            'assignment_letter_id' => $row['assignment_letter_id'],

            'purpose' => $row['purpose'],

            'created' => $row['created_at']
                ? date('d/m/Y', strtotime($row['created_at']))
                : '-',

            'requester' => $row['requester_name'] ?: '-',

            'status' => $this->getStatusLabel($currentStatus),

            'status_code' => $currentStatus,

            'can_hod_action' => $this->canActAsHod(
                $row,
                (int) session()->get('id_user')
            ),

            'can_hr_action' => $this->canActAsHr(
                $row,
                (int) session()->get('id_user')
            ),

            'applicants' => $applicants,

            'project_name' => $row['project_name'] ?: '-',

            'departure_date' => $departure
                ? date('d/m/Y', $departure)
                : '-',

            'return_date' => $return
                ? date('d/m/Y', $return)
                : '-',

            'duration' => $durationDays
                ? $durationDays . ' Days'
                : '-',

            'transportation_mode' => $row['transportation_mode'] ?: '-',

            'task_description' => $tasks,

            'itinerary' => $row['itinerary_name']
                ?: basename((string) $row['itinerary']),

            'itinerary_url' => base_url(
                'AssignmentLetter/downloadItinerary/' . $id
            ),

            'itinerary_preview_url' => base_url(
                'AssignmentLetter/previewItinerary/' . $id
            ),

            'milestones' => $milestones,
        ];
    }

    private function getStatusLabel(int $status): string
    {
        return [
            0 => 'Created by Requester',
            1 => 'Approved by Head of Department',
            2 => 'Acknowledged by HR',
            3 => 'Rejected',
        ][$status] ?? 'Status ' . $status;
    }

    private function getActor(int $actorId): ?array
    {
        if (!$actorId) return null;
        return $this->db->table('tb_user')
            ->select('id_user, id_dept, id_jabatan, status')
            ->where('id_user', $actorId)->get()->getRowArray();
    }

    private function canActAsHod(array $assignment, int $actorId): bool
    {
        $actor = $this->getActor($actorId);
        $requester = $this->getActor((int) $assignment['created_by']);
        return $actor && $requester && (int) $actor['status'] === 1
            && (int) $actor['id_jabatan'] === 1
            && (int) $actor['id_dept'] === (int) $requester['id_dept'];
    }

    private function canActAsHr(array $assignment, int $actorId): bool
    {
        $actor = $this->getActor($actorId);
        return $actor && (int) $actor['status'] === 1 && (int) $actor['id_dept'] === 6;
    }

    public function processApproval(int $id, int $actorId, string $action, string $reason = ''): bool
    {
        if (!$id || !$actorId || !in_array($action, ['approve', 'acknowledge', 'reject'], true)) return false;
        $this->db->transBegin();
        try {
            $assignment = $this->db->query(
                'SELECT * FROM tb_assignment_letter WHERE id_assignment = ? FOR UPDATE',
                [$id]
            )->getRowArray();
            if (!$assignment) throw new \RuntimeException('Assignment not found');

            $current = (int) $assignment['status'];
            $isHod = $current === 0 && $this->canActAsHod($assignment, $actorId);
            $isHr = $current === 1 && $this->canActAsHr($assignment, $actorId);
            if ($action === 'approve' && !$isHod) throw new \RuntimeException('HOD approval not allowed');
            if ($action === 'acknowledge' && !$isHr) throw new \RuntimeException('HR acknowledgement not allowed');
            if ($action === 'reject' && (!($isHod || $isHr) || trim($reason) === '' || mb_strlen($reason) > 255)) {
                throw new \RuntimeException('Rejection not allowed');
            }

            $newStatus = $action === 'reject' ? 3 : ($action === 'approve' ? 1 : 2);
            $note = $action === 'reject' ? trim($reason) : $this->getStatusLabel($newStatus);
            $now = date('Y-m-d H:i:s');
            $this->db->table('tb_assignment_letter')->where('id_assignment', $id)->update([
                'status' => $newStatus,
                'update_at' => $now,
                'update_by' => $actorId,
            ]);
            $this->db->table('tb_milestone_assignment_letter')->insert([
                'id_assignment' => $id,
                'status' => $newStatus,
                'note' => $note,
                'created_at' => $now,
                'created_by' => $actorId,
            ]);
            if ($this->db->transStatus() === false) throw new \RuntimeException('Approval transaction failed');
            $this->db->transCommit();
            return true;
        } catch (\Throwable $error) {
            $this->db->transRollback();
            log_message('error', 'Assignment approval failed: ' . $error->getMessage());
            return false;
        }
    }

    public function createAssignmentLetter(array $fields, array $additionalIds, int $creatorId): ?int
    {
        $employeeId = (int) $fields['employee'];
        $projectId = (int) $fields['id_project'];
        $employee = $this->db->table('tb_user u')
            ->select('u.id_user, un.nama_unit AS division')
            ->join('tb_unit un', 'un.id_unit = u.id_unit', 'left')
            ->where('u.id_user', $employeeId)
            ->where('u.status', 1)
            ->get()
            ->getRowArray();

        if (!$employee || !$this->db->table('tb_project')->where('id_project', $projectId)->countAllResults()) {
            return null;
        }

        $participants = array_map('intval', $additionalIds);
        if (in_array(0, $participants, true)) {
            return null;
        }
        $participants = array_values(array_unique(array_diff($participants, [$employeeId])));
        if ($participants) {
            $activeCount = $this->db->table('tb_user')
                ->where('status', 1)
                ->whereIn('id_user', $participants)
                ->countAllResults();
            if ($activeCount !== count($participants)) {
                return null;
            }
        }

        $now = date('Y-m-d H:i:s');
        $record = [
            'employee' => $employeeId,
            'division' => $employee['division'],
            'purpose' => $fields['purpose'],
            'id_project' => $projectId,
            'Description' => $fields['description'],
            'itinerary' => $fields['itinerary'],
            'itinerary_name' => $fields['itinerary_name'],
            'departure_date' => $fields['departure_date'] . ' 00:00:00',
            'return_date' => $fields['return_date'] . ' 00:00:00',
            'transportation_mode' => $fields['transportation_mode'],
            'status' => 0,
            'created_at' => $now,
            'created_by' => $creatorId,
        ];

        $this->db->transBegin();
        try {
            // Ambil nomor urut tahun ini sambil mengunci barisnya sampai transaksi selesai.
            $year = (int) date('Y', strtotime($now));
            $this->db->query(
                'INSERT INTO tb_assignment_letter_sequence (assignment_year, last_number) VALUES (?, 0) ON DUPLICATE KEY UPDATE assignment_year = assignment_year',
                [$year]
            );
            $sequence = $this->db->query(
                'SELECT last_number FROM tb_assignment_letter_sequence WHERE assignment_year = ? FOR UPDATE',
                [$year]
            )->getRowArray();
            $number = (int) $sequence['last_number'] + 1;
            $this->db->table('tb_assignment_letter_sequence')
                ->where('assignment_year', $year)
                ->update(['last_number' => $number]);

            $romanMonths = [
                1 => 'I',
                2 => 'II',
                3 => 'III',
                4 => 'IV',
                5 => 'V',
                6 => 'VI',
                7 => 'VII',
                8 => 'VIII',
                9 => 'IX',
                10 => 'X',
                11 => 'XI',
                12 => 'XII'
            ];
            $month = (int) date('n', strtotime($now));
            $record['assignment_letter_id'] = str_pad((string) $number, 3, '0', STR_PAD_LEFT)
                . '/PERJADIN/HR-SESNA/' . $romanMonths[$month] . '/' . date('y', strtotime($now));

            if (!$this->db->table('tb_assignment_letter')->insert($record)) {
                throw new \RuntimeException('Could not save assignment letter.');
            }
            $id = (int) $this->db->insertID();

            if ($participants) {
                $rows = [];
                foreach ($participants as $participantId) {
                    $rows[] = [
                        'id_assignment' => $id,
                        'aditional_participant' => $participantId,
                        'created_at' => $now,
                        'created_by' => $creatorId,
                    ];
                }
                if ($this->db->table('tb_aditional_assignment')->insertBatch($rows) === false) {
                    throw new \RuntimeException('Could not save additional participants.');
                }
            }

            if (!$this->db->table('tb_milestone_assignment_letter')->insert([
                'id_assignment' => $id,
                'status' => 0,
                'note' => 'Created by Requester',
                'created_at' => $now,
                'created_by' => $creatorId,
            ])) {
                throw new \RuntimeException('Could not save assignment milestone.');
            }

            if ($this->db->transStatus() === false) {
                throw new \RuntimeException('Assignment transaction failed.');
            }
            $this->db->transCommit();

            return $id;
        } catch (\Throwable $exception) {
            $this->db->transRollback();
            log_message('error', 'Assignment letter save failed: ' . $exception->getMessage());
            return null;
        }
    }

    public function canEditAssignment(array $assignment, int $actorId): bool
    {
        return $actorId > 0
            && (int) ($assignment['created_by'] ?? 0) === $actorId
            && isset($assignment['status'])
            && in_array((int) $assignment['status'], [0, 3], true);
    }

    public function getEditableAssignment(int $id, int $actorId): ?array
    {
        if ($id <= 0 || $actorId <= 0) {
            return null;
        }

        $row = $this->getAssignmentDetail($id);

        if (!$row || !$this->canEditAssignment($row, $actorId)) {
            return null;
        }

        $participants = $this->db->table('tb_aditional_assignment')
            ->select('aditional_participant')
            ->where('id_assignment', $id)
            ->get()
            ->getResultArray();

        $row['participant_ids'] = array_map('intval', array_column($participants, 'aditional_participant'));

        return $row;
    }

    public function updateAssignmentLetter(
        int $id,
        array $fields,
        array $additionalIds,
        int $actorId
    ): ?array {
        if ($id <= 0 || $actorId <= 0) {
            return null;
        }

        $employeeId = (int) $fields['employee'];
        $projectId = (int) $fields['id_project'];
        $participants = [];

        foreach ($additionalIds as $participantId) {
            $participantId = filter_var($participantId, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
            if ($participantId === false) {
                return null;
            }
            if ($participantId !== $employeeId) {
                $participants[] = $participantId;
            }
        }

        $participants = array_values(array_unique($participants));

        $this->db->transBegin();

        try {
            // Ambil status terbaru dan lock row untuk mencegah edit setelah approval.
            $row = $this->db->query(
                'SELECT * FROM tb_assignment_letter WHERE id_assignment = ? FOR UPDATE',
                [$id]
            )->getRowArray();

            if (!$row || !$this->canEditAssignment($row, $actorId)) {
                throw new \RuntimeException('Assignment is not editable by this user.');
            }

            $employee = $this->db->table('tb_user u')
                ->select('u.id_user, un.nama_unit AS division')
                ->join('tb_unit un', 'un.id_unit = u.id_unit', 'left')
                ->where('u.id_user', $employeeId)
                ->where('u.status', 1)
                ->get()
                ->getRowArray();

            if (!$employee || !$this->db->table('tb_project')->where('id_project', $projectId)->countAllResults()) {
                throw new \RuntimeException('Invalid employee or project.');
            }

            if ($participants) {
                $activeCount = $this->db->table('tb_user')
                    ->where('status', 1)
                    ->whereIn('id_user', $participants)
                    ->countAllResults();

                if ((int) $activeCount !== count($participants)) {
                    throw new \RuntimeException('Invalid additional participants.');
                }
            }

            $wasRejected = (int) $row['status'] === 3;
            $oldItinerary = null;
            $now = date('Y-m-d H:i:s');

            // Jangan update nomor surat, created_by atau created_at.
            $record = [
                'employee' => $employeeId,
                'division' => $employee['division'],
                'purpose' => $fields['purpose'],
                'id_project' => $projectId,
                'Description' => $fields['description'],
                'departure_date' => $fields['departure_date'] . ' 00:00:00',
                'return_date' => $fields['return_date'] . ' 00:00:00',
                'transportation_mode' => $fields['transportation_mode'],
                'status' => 0,
            ];

            // Field PDF hanya berubah apabila requester memilih file baru.
            if (isset($fields['itinerary'], $fields['itinerary_name'])) {
                $oldItinerary = $row['itinerary'] ?? null;
                $record['itinerary'] = $fields['itinerary'];
                $record['itinerary_name'] = $fields['itinerary_name'];
            }

            if (!$this->db->table('tb_assignment_letter')
                ->where('id_assignment', $id)
                ->where('created_by', $actorId)
                ->update($record)) {
                throw new \RuntimeException('Could not update assignment letter.');
            }

            // Sinkronkan peserta tambahan dalam transaksi yang sama.
            if (!$this->db->table('tb_aditional_assignment')
                ->where('id_assignment', $id)
                ->delete()) {
                throw new \RuntimeException('Could not update additional participants.');
            }

            if ($participants) {
                $rows = [];
                foreach ($participants as $participantId) {
                    $rows[] = [
                        'id_assignment' => $id,
                        'aditional_participant' => $participantId,
                        'created_at' => $now,
                        'created_by' => $actorId,
                    ];
                }

                if ($this->db->table('tb_aditional_assignment')->insertBatch($rows) === false) {
                    throw new \RuntimeException('Could not save additional participants.');
                }
            }

            // Bila ditolak, mulai siklus approval baru tanpa menghapus history.
            if (!$this->db->table('tb_milestone_assignment_letter')->insert([
                'id_assignment' => $id,
                'status'        => 0,
                'note'          => 'Updated by Requester',
                'created_at'    => $now,
                'created_by'    => $actorId,
            ])) {
                throw new \RuntimeException('Could not save update milestone.');
            }

            if ($this->db->transStatus() === false) {
                throw new \RuntimeException('Assignment update transaction failed.');
            }

            if (!$this->db->transCommit()) {
                throw new \RuntimeException('Could not commit assignment update.');
            }

            return ['old_itinerary' => $oldItinerary];
        } catch (\Throwable $exception) {
            $this->db->transRollback();
            log_message('error', 'Assignment letter update failed: ' . $exception->getMessage());
            return null;
        }
    }

    // Khusus tampilan status/milestone siklus approval aktif.
    // Riwayat sebelumnya tetap tersimpan di database.
    // getMilestones() lama tetap dipertahankan untuk kebutuhan history.
    public function getCurrentCycleMilestones(int $id): array
    {
        $rows = $this->getMilestones($id);
        // getMilestones() lama mengurutkan id_milestone DESC (terbaru dahulu).
        $current = [];

        foreach ($rows as $milestone) {
            $current[] = $milestone;
            if ((int) $milestone['status'] === 0) {
                break;
            }
        }

        return $current;
    }
}
