<?php

namespace App\Models;

use CodeIgniter\Model;

class AccountModel extends Model
{
    public function getDepartments()
    {
        return $this->db->table('tb_departement')
            ->get()
            ->getResultArray();
    }

    public function getUnits()
    {
        return $this->db->table('tb_unit')
            ->get()
            ->getResultArray();
    }

    public function getAccountById($idUser)
    {
        return $this->db->table('tb_user u')
            ->select('u.*, e.personnal_id, e.job_title, e.division, e.join_date')
            ->join('tb_detail_employe e', 'e.id_user = u.id_user', 'left')
            ->where('u.id_user', $idUser)
            ->where('u.deleted', 0)
            ->get()
            ->getRowArray();
    }

    public function getDepartmentById($idDept)
    {
        return $this->db->table('tb_departement')
            ->where('id_dept', $idDept)
            ->get()
            ->getRowArray();
    }

    public function getUnitById($idUnit)
    {
        return $this->db->table('tb_unit')
            ->where('id_unit', $idUnit)
            ->get()
            ->getRowArray();
    }

    public function isUsernameExists($username, $idUser = 0)
    {
        $builder = $this->db->table('tb_user')
            ->where('username', $username);

        if ($idUser > 0) {
            $builder->where('id_user !=', $idUser);
        }

        return $builder->countAllResults() > 0;
    }

    public function isEmailExists($email, $idUser = 0)
    {
        $builder = $this->db->table('tb_user')
            ->where('email', $email);

        if ($idUser > 0) {
            $builder->where('id_user !=', $idUser);
        }

        return $builder->countAllResults() > 0;
    }

    // ==========================================
    // HANDLE INSERT & UPDATE
    // ==========================================

    // public function saveAccount($action, $idUser, $data, $updatedBy)
    // {
    //     $now = date('Y-m-d H:i:s');

    //     $userData = [
    //         'nama_user' => $data['nama_user'],
    //         'email'     => $data['email'],
    //         'no_hp'     => $data['no_hp'],
    //         'id_dept'   => $data['id_dept'],
    //         'id_unit'   => $data['id_unit'],
    //         'username'  => $data['username']
    //     ];

    //     if ($action === 'add') {
    //         $userData['password'] = password_hash($data['password'], PASSWORD_DEFAULT);
    //         $userData['id_role'] = 0;
    //         $userData['status'] = 0;
    //         $userData['deleted'] = 0;
    //     } else {
    //         $userData['update_at'] = $now;
    //         $userData['update_by'] = (string) $updatedBy;

    //         if ($data['password'] !== '') {
    //             $userData['password'] = password_hash($data['password'], PASSWORD_DEFAULT);
    //         }
    //     }

    //     $this->db->transBegin();

    //     if ($action === 'add') {
    //         $userSaved = $this->db->table('tb_user')->insert($userData);
    //         $idUser = (int) $this->db->insertID();

    //         if (!$userSaved || $idUser <= 0) {
    //             $this->db->transRollback();

    //             return [
    //                 'success' => false,
    //                 'id_user' => null
    //             ];
    //         }
    //     } else {
    //         $userSaved = $this->db->table('tb_user')
    //             ->where('id_user', $idUser)
    //             ->update($userData);
    //     }

    //     $unit = $this->getUnitById($data['id_unit']);

    //     if (!$unit) {
    //         return [
    //             'success' => false,
    //             'id_user' => null
    //         ];
    //     }

    //     $employeeData = [
    //         'job_title' => $data['job_title'],
    //         'division'  => $unit['nama_unit'],
    //         'join_date' => $data['join_date'],
    //         'update_at' => $now,
    //         'update_by' => (string) $updatedBy
    //     ];

    //     if ($action === 'add') {
    //         $employeeData['id_user'] = $idUser;
    //         $employeeData['personnal_id'] = 'EMP-' . str_pad($idUser, 6, '0', STR_PAD_LEFT);
    //         $employeeData['created_at'] = $now;
    //         $employeeData['created_by'] = 'S';

    //         $employeeSaved = $this->db->table('tb_detail_employe')
    //             ->insert($employeeData);
    //     } else {
    //         $existingEmployee = $this->db->table('tb_detail_employe')
    //             ->where('id_user', $idUser)
    //             ->get()
    //             ->getRowArray();

    //         if ($existingEmployee) {
    //             $employeeSaved = $this->db->table('tb_detail_employe')
    //                 ->where('id_user', $idUser)
    //                 ->update($employeeData);
    //         } else {
    //             $employeeData['id_user'] = $idUser;
    //             $employeeData['personnal_id'] = 'EMP-' . str_pad($idUser, 6, '0', STR_PAD_LEFT);
    //             $employeeData['created_at'] = $now;
    //             $employeeData['created_by'] = 'S';

    //             $employeeSaved = $this->db->table('tb_detail_employe')
    //                 ->insert($employeeData);
    //         }
    //     }

    //     if (!$userSaved || !$employeeSaved || $this->db->transStatus() === false) {
    //         $this->db->transRollback();

    //         return [
    //             'success' => false,
    //             'id_user' => null
    //         ];
    //     }

    //     $this->db->transCommit();

    //     return [
    //         'success' => true,
    //         'id_user' => $idUser
    //     ];
    // }

    public function saveAccount($action, $idUser, $data, $updatedBy)
    {
        $now = date('Y-m-d H:i:s');

        $userData = [
            'nama_user' => $data['nama_user'],
            'email'     => $data['email'],
            'no_hp'     => $data['no_hp'],
            'id_dept'   => $data['id_dept'],
            'id_unit'   => $data['id_unit'],
            'username'  => $data['username']
        ];

        // Simpan hash dan enkripsi hanya jika ada password baru.
        if ($action === 'add' || $data['password'] !== '') {
            try {
                $userData['password'] = password_hash($data['password'], PASSWORD_DEFAULT);
                $userData['password_encrypted'] = encrypt_url($data['password']);

                if ($userData['password'] === false || $userData['password_encrypted'] === '') {
                    return ['success' => false, 'id_user' => null];
                }
            } catch (\Throwable $e) {
                // Jangan simpan akun jika proses enkripsi gagal.
                return ['success' => false, 'id_user' => null];
            }
        }

        if ($action === 'add') {
            $userData['id_role'] = 0;
            $userData['status'] = 0;
            $userData['deleted'] = 0;
        } else {
            $userData['update_at'] = $now;
            $userData['update_by'] = (string) $updatedBy;
        }

        $this->db->transBegin();

        if ($action === 'add') {
            $userSaved = $this->db->table('tb_user')->insert($userData);
            $idUser = (int) $this->db->insertID();

            if (!$userSaved || $idUser <= 0) {
                $this->db->transRollback();

                return ['success' => false, 'id_user' => null];
            }
        } else {
            $userSaved = $this->db->table('tb_user')
                ->where('id_user', $idUser)
                ->update($userData);

            if (!$userSaved) {
                $this->db->transRollback();

                return ['success' => false, 'id_user' => null];
            }
        }

        $unit = $this->getUnitById($data['id_unit']);

        if (!$unit) {
            $this->db->transRollback();

            return ['success' => false, 'id_user' => null];
        }

        $employeeData = [
            'job_title' => $data['job_title'],
            'division'  => $unit['nama_unit'],
            'join_date' => $data['join_date'],
            'update_at' => $now,
            'update_by' => (string) $updatedBy
        ];

        if ($action === 'add') {
            $employeeData['id_user'] = $idUser;
            $employeeData['personnal_id'] = 'EMP-' . str_pad($idUser, 6, '0', STR_PAD_LEFT);
            $employeeData['created_at'] = $now;
            $employeeData['created_by'] = 'S';

            $employeeSaved = $this->db->table('tb_detail_employe')->insert($employeeData);
        } else {
            $existingEmployee = $this->db->table('tb_detail_employe')
                ->where('id_user', $idUser)
                ->get()
                ->getRowArray();

            if ($existingEmployee) {
                $employeeSaved = $this->db->table('tb_detail_employe')
                    ->where('id_user', $idUser)
                    ->update($employeeData);
            } else {
                $employeeData['id_user'] = $idUser;
                $employeeData['personnal_id'] = 'EMP-' . str_pad($idUser, 6, '0', STR_PAD_LEFT);
                $employeeData['created_at'] = $now;
                $employeeData['created_by'] = 'S';

                $employeeSaved = $this->db->table('tb_detail_employe')->insert($employeeData);
            }
        }

        if (!$userSaved || !$employeeSaved || $this->db->transStatus() === false) {
            $this->db->transRollback();

            return ['success' => false, 'id_user' => null];
        }

        $this->db->transCommit();

        return ['success' => true, 'id_user' => $idUser];
    }


    public function getApplicationColumns()
    {
        $columns = $this->db->getFieldNames('tb_master_permission_apps');

        $exclude = [
            'id_master',
            'id_user',
            'nama_user',
            'created_at',
            'created_by',
            'update_at',
            'update_by'
        ];

        return array_values(array_diff($columns, $exclude));
    }

    public function getAccountPermissions($idUser)
    {
        return $this->db->table('tb_master_permission_apps')
            ->where('id_user', $idUser)
            ->get()
            ->getRowArray();
    }

    public function saveAccountPermissions($idUser, $roles, $updatedBy)
    {
        $account = $this->getAccountById($idUser);

        if (!$account) {
            return false;
        }

        $applications = $this->getApplicationColumns();
        $allowedRoles = ['B', 'E', 'P', 'U', 'O'];

        $data = [
            'nama_user' => $account['nama_user']
        ];

        foreach ($applications as $app) {
            $role = $roles[$app] ?? null;

            if ($role !== null && !in_array($role, $allowedRoles, true)) {
                return false;
            }

            $data[$app] = $role;
        }

        $existing = $this->getAccountPermissions($idUser);

        $this->db->transBegin();

        if ($existing) {
            $data['update_at'] = date('Y-m-d H:i:s');

            $result = $this->db->table('tb_master_permission_apps')
                ->where('id_user', $idUser)
                ->update($data);
        } else {
            $data['id_user'] = $idUser;
            $data['created_at'] = date('Y-m-d H:i:s');

            $result = $this->db->table('tb_master_permission_apps')
                ->insert($data);
        }

        if (!$result || $this->db->transStatus() === false) {
            $this->db->transRollback();
            return false;
        }

        $this->db->transCommit();

        return true;
    }


    public function getAccountSummary($idUser)
    {
        return $this->db->table('tb_user u')
            ->select('u.*, e.job_title, e.join_date, d.nama_departement, un.nama_unit')
            ->join('tb_detail_employe e', 'e.id_user = u.id_user', 'left')
            ->join('tb_departement d', 'd.id_dept = u.id_dept', 'left')
            ->join('tb_unit un', 'un.id_unit = u.id_unit', 'left')
            ->where('u.id_user', $idUser)
            ->where('u.deleted', 0)
            ->get()
            ->getRowArray();
    }

    public function activateAccount($idUser, $updatedBy)
    {
        return $this->db->table('tb_user')
            ->where('id_user', $idUser)
            ->where('deleted', 0)
            ->update([
                'status'    => 1,
                'update_at' => date('Y-m-d H:i:s'),
                'update_by' => (string) $updatedBy
            ]);
    }


    public function getAllAccounts($status = null)
    {
        $query = $this->db->table('tb_user u')
            ->select('u.id_user, u.nama_user, u.username, u.email, u.id_dept, u.status, d.nama_departement')
            ->join('tb_departement d', 'd.id_dept = u.id_dept', 'left')
            ->where('u.deleted', 0);

        if ($status !== null) {
            $query->where('u.status', $status);
        }

        $accounts = $query
            ->orderBy('u.id_user', 'DESC')
            ->get()
            ->getResultArray();

        if (empty($accounts)) {
            return [];
        }

        $applicationColumns = $this->getApplicationColumns();

        $userIds = array_column($accounts, 'id_user');

        $permissions = $this->db->table('tb_master_permission_apps')
            ->whereIn('id_user', $userIds)
            ->get()
            ->getResultArray();

        $applicationCounts = [];

        foreach ($permissions as $permission) {
            $idUser = (int) $permission['id_user'];
            $total = 0;

            foreach ($applicationColumns as $column) {
                $role = strtoupper(trim((string) ($permission[$column] ?? '')));

                if (in_array($role, ['B', 'E', 'P', 'U', 'O'], true)) {
                    $total++;
                }
            }

            $applicationCounts[$idUser] = $total;
        }

        foreach ($accounts as &$account) {
            $idUser = (int) $account['id_user'];

            $account['total_application'] = $applicationCounts[$idUser] ?? 0;
            $account['department'] = $account['nama_departement'] ?: '-';
            $account['status_label'] = (int) $account['status'] === 1
                ? 'Active'
                : 'Nonactive';
        }

        unset($account);

        return $accounts;
    }

    public function updateAccountStatus($idUser, $status, $updatedBy)
    {
        if (!in_array((int) $status, [0, 1], true)) {
            return false;
        }

        return $this->db->table('tb_user')
            ->where('id_user', $idUser)
            ->where('deleted', 0)
            ->update([
                'status'    => (int) $status,
                'update_at' => date('Y-m-d H:i:s'),
                'update_by' => (string) $updatedBy
            ]);
    }

    public function deleteAccountPermanent($idUser)
    {
        $this->db->transBegin();

        // HAPUS DETAIL EMPLOYEE
        $employeeDeleted = $this->db->table('tb_detail_employe')
            ->where('id_user', $idUser)
            ->delete();

        // HAPUS USER
        $userDeleted = $this->db->table('tb_user')
            ->where('id_user', $idUser)
            ->delete();

        if (!$employeeDeleted || !$userDeleted || $this->db->transStatus() === false) {
            $this->db->transRollback();
            return false;
        }

        $this->db->transCommit();

        return true;
    }
}
