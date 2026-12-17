<?php

use Config\Database;

function approval($id_request, $type, $total)
{
    $db = Database::connect();

    // Nilai dasar approval (default)
    $data = [
        'id_request'              => $id_request,
        'approve_finance'         => 26,
        'approve_finance_checked' => null,
        'tgl_approve_finance'     => null,
        'tgl_approve_finance_checked' => null,
        'tgl_approve_ga'          => null,
        'tgl_approve_head'        => null,
        'tgl_approve_dirut'       => null,
        'tgl_approve_control'     => null,
        'approve_control'         => 127,
    ];

    if ($type == 'EA') {

        $data['approve_ga'] = 19;
        $data['approve_head'] = 3;

        if ($total > 5000000) {
            $data['approve_dirut'] = 28;
        } else {
            $data['approve_dirut'] = null;
        }
    } elseif ($type == 'O&M') {

        $data['approve_ga'] = null;
        $data['approve_head'] = 3;

        if ($total > 5000000) {
            $data['approve_dirut'] = 28;
        } else {
            $data['approve_dirut'] = null;
        }
    } else {
        // PROJECT
        $data['approve_ga'] = null;
        $data['approve_head'] = 3;

        if ($total > 100000000) {
            $data['approve_dirut'] = 28;
        } else {
            $data['approve_dirut'] = null;
        }
    }

    return $db->table('tb_approval')->insert($data);
}

function statusInvoice($status)
{
    switch ($status) {
        case 0:
            return 'Created';
        case 1:
            return 'Submitted';
        case 2:
            return 'On Review by AMM';
        case 3:
            return 'Approve by AMM';
        case 4:
            return 'On Review by Head Of IEPS';
        case 5:
            return 'Approve by Head Of IEPS';
        case 6:
            return 'Rejected';
        default:
            return 'Unknown Status';
    }
}

function statusColorInvoice($status)
{
    switch ($status) {
        case 0:
            return '#D61354';
        case 1:
            return '#2C65EB';
        case 2:
            return '#F69022';
        case 3:
            return '#00B050';
        case 4:
            return '#F69022';
        case 5:
            return '#00B050';
        case 6:
            return '#D61354';
        case 7:
            return '#F69022';
        default:
            return 'Unknown Status';
    }
}

function status($status)
{
    switch ($status) {
        case 0:
            return 'Created';
        case 1:
            return 'Submitted';
        case 2:
            return 'Verification by AMM';
        case 3:
            return 'Internal Approval by HOD or Director';
        case 4:
            return 'Approved by Client';
        case 5:
            return 'Paid';
        case 6:
            return 'Rejected';
        case 7:
            return 'Payment Processed';
        default:
            return 'Unknown Status';
    }
}
