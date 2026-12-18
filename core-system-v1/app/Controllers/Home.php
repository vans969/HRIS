<?php

namespace App\Controllers;

use App\Models\DashboardAssignmentModel;

class Home extends BaseController
{
    public function index(): string
    {
        $dashboardYear = (int) date('Y');
        $assignmentStats = (new DashboardAssignmentModel())->getAcknowledgedSummary($dashboardYear);

        return view('index', [
            'side_title' => 'Dashboard',
            'isHrisDashboard' => true,
            'dashboardYear' => $dashboardYear,
            'totals' => ['manpower' => 4, 'assignment' => $assignmentStats['total']],
            'departments' => ['Deal Maker', 'Corporate Management', 'IEPS', 'CFO'],
            'monthlyCharts' => [
                'manpower' => [
                    [41,20,30,9], [18,28,21,19], [20,14,18,12], [19,24,16,17],
                    [12,12,11,8], [16,12,18,13], [32,20,26,16], [17,22,15,17],
                    [18,12,14,10], [24,20,17,20], [13,12,13,11], [29,26,19,22],
                ],
                'assignment' => $assignmentStats['requests'],
                'duration' => $assignmentStats['duration'],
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
