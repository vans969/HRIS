<?php

namespace App\Controllers;

class AssignmentLetter extends BaseController
{
    public function index(): string
    {
        $session = session();

        $data['title'] = 'Assignment Letter';
        $data['side_title'] = 'Assignment Letter';
        $data['role_app'] = $session->get('role_app');

        // Sample data On Progress
        $data['requests'] = [
            ['016/PERJADIN/HR-SESNA/XI/26', 'Site visit vlx', 'dd/mm/yyyy', 'Username', 'Awaiting HoD Approval'],
            ['015/PERJADIN/HR-SESNA/XI/26', 'Site visit ipp hbp', 'dd/mm/yyyy', 'Username', 'Acknowledged by HR'],
            ['014/PERJADIN/HR-SESNA/XI/26', 'Site visit ipp wwr', 'dd/mm/yyyy', 'Username', 'Rejected by HoD'],
            ['013/PERJADIN/HR-SESNA/XI/26', 'Site visit ipp wrb', 'dd/mm/yyyy', 'Username', 'Awaiting HoD Approval'],
            ['012/PERJADIN/HR-SESNA/XI/26', 'Site visit ippi', 'dd/mm/yyyy', 'Username', 'Awaiting HR Approval'],
        ];

        // Sample data History
        $data['history'] = $data['requests'];

        return view('assignment_letter/index', $data);
    }
}
