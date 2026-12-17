<?php

namespace App\Controllers;

class ManpowerRequest extends BaseController
{
    public function index(): string
    {
        $session = session();

        $data['title'] = 'Manpower Request';
        $data['side_title'] = 'Manpower Request';
        $data['role_app'] = $session->get('role_app');

        // Sample data On Progress
        $data['requests'] = [
            ['MR-2026-001', 'Operator', 'Username', '05/12/2026', '28/12/2026', 'On Track', '12 days remaining', 'Approval MRF', 'Approved by C-Level'],
            ['MR-2026-002', 'Operator', 'Username', '07/12/2026', '05/01/2027', 'On Track', '20 days remaining', 'Approval MRF', 'Awaiting HoD Approval'],
            ['MR-2026-003', 'Site Engineer', 'Username', '09/12/2026', '21/12/2026', 'On Track', '5 days remaining', 'Approval MRF', 'Awaiting HoD Approval'],
            ['MR-2026-004', 'PV Engineer', 'Username', '25/11/2026', '08/12/2026', 'Late', '8 days past target', 'HR Screening', 'Awaiting List Candidate'],
            ['MR-2026-005', 'Software Developer', 'Username', '26/11/2026', '08/12/2026', 'Late', '8 days past target', 'User Interview', 'Awaiting Select Candidate'],
        ];

        // Sample data History
        $data['history'] = [
            ['MR-2026-006', 'Operator', '18/11/2026', 'Username', 'Approved by C-Level'],
            ['MR-2026-007', 'Operator', '23/11/2026', 'Username', 'Awaiting HoD Approval'],
            ['MR-2026-008', 'Site Engineer', '24/11/2026', 'Username', 'Awaiting HoD Approval'],
            ['MR-2026-009', 'PV Engineer', '26/11/2026', 'Username', 'Awaiting C-Level Approval'],
            ['MR-2026-010', 'Software Developer', '30/11/2026', 'Username', 'Awaiting HoD Approval'],
        ];

        return view('hr_operation/index', $data);
    }

    public function createManpowerRequest()
    {
        $session = session();

        $data['title'] = 'Create Manpower Request';
        $data['side_title'] = 'Manpower Request';
        $data['role_app'] = $session->get('role_app');

        $data['submitUrl'] = base_url('Manpower/store');
        $data['cancelUrl'] = base_url('Manpower');

        return view('hr_operation/create_manpower_request', $data);
    }

    public function detailRequest($id = null)
    {
        $data['title'] = 'Manpower Request';
        $data['side_title'] = 'Manpower Request';
        $data['role_app'] = session()->get('role_app');
        $data['request_id'] = $id;
        if (!is_string($id) || !preg_match('/^MR-2026-(?:00[1-9]|010)$/D', $id)) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }
        // Demo progress until tb_milestone_activity_request is connected.
        $currentStep = (int) (session()->get('request_progress')[$id] ?? 1);
        $selectedStep = filter_var($this->request->getGet('step') ?? $currentStep, FILTER_VALIDATE_INT);
        $data['current_step'] = $currentStep;
        $data['selected_step'] = $selectedStep !== false && $selectedStep >= 1 && $selectedStep <= $currentStep
            ? $selectedStep : $currentStep;
        $data['request_detail'] = [
            'job_title' => ['MR-2026-001' => 'Operator', 'MR-2026-002' => 'Operator', 'MR-2026-003' => 'Site Engineer', 'MR-2026-004' => 'PV Engineer', 'MR-2026-005' => 'Software Developer', 'MR-2026-006' => 'Operator', 'MR-2026-007' => 'Operator', 'MR-2026-008' => 'Site Engineer', 'MR-2026-009' => 'PV Engineer', 'MR-2026-010' => 'Software Developer'][$id],
            'created_by' => 'Assets Management Manager',
            'created_date' => '05/12/2026',
            'company' => 'PT Sumber Energi Surya Nusantara',
            'work_location' => 'Site',
            'department' => 'AM',
            'job_level' => 'Staff',
            'expected_join' => '10 December 2027',
            'reason' => 'Replacement - Resignation',
            'replacement' => 'Wanto',
            'employee_status' => 'Internship',
            'duration' => '24 months',
            'gender' => 'Male',
            'marital_status' => 'Single',
            'minimum_age' => '20 years',
            'maximum_age' => '35 years',
            'education' => 'Bachelor degree',
            'major' => 'Engineering',
            'experience_area' => 'Operations',
            'total_experience' => '2 years',
            'additional_requirements' => ['Lorem ipsum', 'Sit dolor', 'Amet!!!'],
            'job_description' => ['Lorem ipsum', 'Sit dolor', 'Amet!!!'],
            'organization_chart' => 'filename.pdf',
        ];
        $data['approval_history'] = [
            ['note' => 'Approved by C-Level', 'created_at' => '05/12/2026 08:55'],
            ['note' => 'Acknowledged by HR', 'created_at' => '05/12/2026 08:45'],
            ['note' => 'Approved by Head of Department', 'created_at' => '05/12/2026 08:35'],
            ['note' => 'Created by Requester', 'created_at' => '05/12/2026 08:25'],
        ];
        return view('hr_operation/detail_request', $data);
    }

    public function advanceRequest($id = null)
    {
        if (!$this->request->is('post')) {
            return $this->response->setStatusCode(405);
        }
        if (!is_string($id) || !preg_match('/^MR-2026-(?:00[1-9]|010)$/D', $id)) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }
        if (!hash_equals((string) csrf_hash(), (string) $this->request->getPost(csrf_token()))) {
            return $this->response->setStatusCode(403);
        }
        $progress = session()->get('request_progress') ?? [];
        $currentStep = (int) ($progress[$id] ?? 1);
        // The demo supports Open -> HR Screening only. Further stages need candidate results.
        if ($currentStep === 1 && (string) $this->request->getPost('current_step') === '1') {
            $progress[$id] = 2;
            session()->set('request_progress', $progress);
        }
        return redirect()->to(base_url('ManpowerRequest/detailRequest/' . rawurlencode($id)));
    }
}
