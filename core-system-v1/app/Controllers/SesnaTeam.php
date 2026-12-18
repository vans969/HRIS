<?php

namespace App\Controllers;

use App\Models\SesnaTeamModel;

class SesnaTeam extends BaseController
{
    protected SesnaTeamModel $sesnaTeamModel;

    public function __construct()
    {
        $this->sesnaTeamModel = new SesnaTeamModel();
    }

    public function index(): string
    {
        $data['title'] = 'Sesna Team';
        $data['side_title'] = 'Sesna Team';
        $data['role_app'] = session()->get('role_app');
        $data['teams'] = [];

        foreach ($this->sesnaTeamModel->getTeams() as $row) {
            $data['teams'][] = [
                $row['nama_user'],
                $row['personnal_id'] ?: '-',
                $row['department_name'] ?: '-',
                $row['division'] ?: ($row['nama_unit'] ?: '-'),
                $row['job_title'] ?: ($row['nama_jabatan'] ?: ($row['nama_unit'] ?: '-')),
                $row['join_date'] && $row['join_date'] !== '0000-00-00'
                    ? date('d M Y', strtotime($row['join_date'])) : '-',
                (int) $row['id_user'],
            ];
        }

        return view('sesna_team/index', $data);
    }

    public function detailTeam($idUser = null)
    {
        $row = $this->sesnaTeamModel->getTeam((int) $idUser);
        if (!$row) {
            return redirect()->to(base_url('SesnaTeam'));
        }

        $data['title'] = 'Detail Sesna Team';
        $data['side_title'] = 'Sesna Team';
        $data['role_app'] = session()->get('role_app');
        $data['employee'] = [
            'name' => $row['nama_user'],
            'employee_id' => $row['personnal_id'] ?: '-',
            'job_title' => $row['job_title'] ?: ($row['nama_jabatan'] ?: ($row['nama_unit'] ?: '-')),
            'division' => $row['division'] ?: ($row['nama_unit'] ?: '-'),
            'department' => strtoupper((string) $row['job_title']) === 'DIRECTOR'
                ? ($row['division'] ?: '-') : ($row['nama_departement'] ?: '-'),
            'email' => $row['email'] ?: '-',
            'phone' => $row['no_hp'] ?: '-',
            'npwp' => $row['npwp'] ?: '-',
            'join_date' => $row['join_date'] && $row['join_date'] !== '0000-00-00'
                ? $row['join_date'] : '',
            'birth_date' => '',
            'gender' => '',
            'marital_status' => '',
            'photo' => !empty($row['has_photo'])
                ? base_url('SesnaTeam/photo/' . (int) $row['id_user']) : '',
        ];

        return view('sesna_team/detail', $data);
    }

    public function photo($idUser = null)
    {
        if (!session()->get('id_user')) {
            return $this->response->setStatusCode(401);
        }
        $photo = $this->sesnaTeamModel->getPhoto((int) $idUser);
        if (!$photo || empty($photo['profile_image'])) {
            return $this->response->setStatusCode(404);
        }
        $mime = $photo['profile_image_mime'] ?: 'image/jpeg';
        if (!in_array($mime, ['image/jpeg', 'image/png', 'image/webp'], true)) {
            $mime = 'image/jpeg';
        }
        return $this->response->setContentType($mime)
            ->setHeader('Cache-Control', 'private, max-age=3600')
            ->setHeader('X-Content-Type-Options', 'nosniff')
            ->setBody($photo['profile_image']);
    }
}
