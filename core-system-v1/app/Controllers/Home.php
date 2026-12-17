<?php

namespace App\Controllers;

class Home extends BaseController
{
    public function index(): string
    {
        // Sample data until the HR operation modules provide dashboard totals.
        return view('index', [
            'side_title' => 'Dashboard',
            'isHrisDashboard' => true,
            'dashboardYear' => 2026,
            'totals' => ['manpower' => 4, 'assignment' => 4],
            'departments' => ['Deal Maker', 'Corman', 'IEPS', 'CFO'],
            'monthlyCharts' => [
                'manpower' => [
                    [41,20,30,9], [18,28,21,19], [20,14,18,12], [19,24,16,17],
                    [12,12,11,8], [16,12,18,13], [32,20,26,16], [17,22,15,17],
                    [18,12,14,10], [24,20,17,20], [13,12,13,11], [29,26,19,22],
                ],
                'assignment' => [
                    [18,12,16,6], [12,23,17,16], [26,20,28,18], [16,22,22,18],
                    [16,13,16,11], [7,8,12,8], [13,11,14,9], [15,24,15,18],
                    [28,19,22,18], [15,15,16,17], [21,21,22,19], [13,15,12,12],
                ],
                'duration' => [
                    [12,9,12,5], [10,20,15,14], [23,18,24,15], [22,29,21,22],
                    [17,16,19,17], [9,13,14,9], [15,13,10,11], [21,14,19,12],
                    [17,28,19,21], [18,22,19,17], [12,17,13,12], [21,21,16,17],
                ],
            ],
            'hiringTimeline' => ['Early' => 25, 'On Time' => 50, 'Overdue' => 5, 'Severe Due' => 10, 'Extreme Due' => 10],
            'employeeCharts' => [
                'job_levels' => ['L1 - Internship' => 40, 'L2 - Staff' => 10, 'L3 - Supervisor' => 10, 'L4 - Manager' => 30, 'L5 - C Level' => 10],
                'tenure' => ['Under 1 year' => 30, '1 - 2 years' => 30, '3 - 5 years' => 30, '5 - 10 years' => 10],
                'age' => ['Under 25' => 40, '25 - 34' => 20, '35 - 54' => 20, '55+' => 20],
                'gender' => ['Female' => 40, 'Male' => 60],
                'status' => ['Permanent' => 40, 'Contract' => 50, 'Internship' => 10],
                'candidate_sources' => ['LinkedIn' => 40, 'Jobstreet' => 40, 'Referral' => 20],
            ],
        ]);
    }
}
