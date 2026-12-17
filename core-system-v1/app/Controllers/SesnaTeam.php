<?php

namespace App\Controllers;

class SesnaTeam extends BaseController
{
    public function index(): string
    {
        $session = session();
        $data['title'] = 'Sesna Team';
        $data['side_title'] = 'Sesna Team';
        $data['role_app'] = $session->get('role_app');

        $data['teams'] = $this->sampleTeams();

        return view('sesna_team/index', $data);
    }

    private function sampleTeams(): array
    {
        return [
            ['Krisna', '04215082022', 'IEPS', 'ITSD', 'Jr Manager of ITSD', '08 Mar 2023'],
            ['Ibrahim Mumtaz', '03815102026', 'IEPS', 'ITSD', 'AI Engineer', '01 Jan 2026'],
            ['Ahmad Ihksan', '09815092026', 'IEPS', 'ITSD', 'Fullstack Developer', '01 Jan 2026'],
            ['Gugi Raden', '09815082026', 'IEPS', 'ITSD', 'Mobile Developer', '01 Jan 2026'],
            ['M Rivan Padillah', '09815042024', 'IEPS', 'ITSD', 'Fullstack Developer', '01 Jan 2026'],
        ];
    }

    public function detailTeam(string $employeeId): string
    {
        $employee = null;
        foreach ($this->sampleTeams() as $team) {
            if ($team[1] === $employeeId) {
                $employee = array_combine(['name', 'employee_id', 'department', 'division', 'job_title', 'join_date'], $team);
                break;
            }
        }
        if ($employee === null) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $employee['join_date'] = (new \DateTimeImmutable($employee['join_date']))->format('Y-m-d');
        $employee += ['birth_date' => '', 'gender' => '', 'marital_status' => '', 'email' => '', 'phone' => '', 'npwp' => '', 'photo' => ''];
        // Mockup values only; replace with the employee model in production.
        if ($employeeId === '04215082022') {
            $employee['birth_date'] = '1999-09-10';
            $employee['gender'] = 'Laki-laki';
            $employee['marital_status'] = 'Single';
            $employee['email'] = 'loremipsum@s-energi.com';
            $employee['phone'] = '08329382323';
        }
        $data['title'] = 'Detail Sesna Team';
        $data['side_title'] = 'Sesna Team';
        $data['role_app'] = session()->get('role_app');
        $data['employee'] = $employee;

        return view('sesna_team/detail', $data);
    }
}
