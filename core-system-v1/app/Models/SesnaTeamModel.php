<?php

namespace App\Models;

use CodeIgniter\Model;

class SesnaTeamModel extends Model
{
    protected $DBGroup = 'default';
    protected $table = 'tb_user';
    protected $primaryKey = 'id_user';

    public function getTeams(): array
    {
        return $this->db->table('tb_user u')
            ->select('u.id_user, u.nama_user, de.personnal_id, de.division, de.job_title, de.join_date, d.nama_departement, un.nama_unit, j.nama_jabatan')
            ->select("CASE WHEN UPPER(de.job_title) = 'DIRECTOR' THEN de.division ELSE d.nama_departement END AS department_name", false)
            ->join('tb_detail_employe de', 'de.id_user = u.id_user', 'left')
            ->join('tb_departement d', 'd.id_dept = u.id_dept', 'left')
            ->join('tb_unit un', 'un.id_unit = u.id_unit', 'left')
            ->join('tb_jabatan j', 'j.id_jabatan = u.id_jabatan', 'left')
            ->where('u.status', 1)
            ->orderBy('u.nama_user', 'ASC')
            ->get()->getResultArray();
    }

    public function getTeam(int $idUser): ?array
    {
        $team = $this->db->table('tb_user u')
            ->select('u.id_user, u.nama_user, u.email, u.no_hp, u.id_dept, de.personnal_id, de.job_title, de.division, de.join_date, un.nama_unit, d.nama_departement, j.nama_jabatan')
            ->select('CASE WHEN u.profile_image IS NOT NULL AND OCTET_LENGTH(u.profile_image) > 0 THEN 1 ELSE 0 END AS has_photo', false)
            ->join('tb_detail_employe de', 'de.id_user = u.id_user', 'left')
            ->join('tb_unit un', 'un.id_unit = u.id_unit', 'left')
            ->join('tb_departement d', 'd.id_dept = u.id_dept', 'left')
            ->join('tb_jabatan j', 'j.id_jabatan = u.id_jabatan', 'left')
            ->where('u.status', 1)
            ->where('u.id_user', $idUser)
            ->get()->getRowArray();
        if ($team) {
            $detail = $this->db->table('tb_detail_user')
                ->select('npwp')->where('id_user', $idUser)
                ->orderBy('id_detail', 'DESC')->get(1)->getRowArray();
            $team['npwp'] = $detail['npwp'] ?? null;
        }
        return $team;
    }

    public function getPhoto(int $idUser): ?array
    {
        return $this->db->table('tb_user')
            ->select('profile_image, profile_image_mime')
            ->where('id_user', $idUser)
            ->where('status', 1)
            ->get()->getRowArray();
    }
}
