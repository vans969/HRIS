<?php
use Config\Database;


function generatKode()
{
    $characters = "ABCDEFGHIJKLMNOPQRSTUVWXYZ1234567890zyxwvutsrqponmlkjihgfedcba@!";
    return substr(str_shuffle($characters), 0, 6);
}


function statusLogistic($status)
{
    if ($status == 0) {
        return '<span style="color: #F69022;">Submitted</span>';
    } elseif ($status == 1) {
        return '<span style="color: #2C65EB;">Delivered</span>';
    } elseif ($status == 2) {
        return '<span style="color: #2C65EB;">Received</span>';
    } elseif ($status == 3) {
        return '<span style="color: #2C65EB;">Inspection</span>';
    } elseif ($status == 4) {
        return '<span style="color: #0D9900;">Approved</span>';
    } else {
        return '-';
    }
}

function milestoneStyle($stepStatus, $currentStatus, $isRejected = false)
{
    if ($isRejected && $stepStatus <= $currentStatus) {
        return ['color' => '#D61354', 'dot' => '#D61354'];
    }

    if ($stepStatus <= $currentStatus) {
        return ['color' => '#0066CC', 'dot' => '#0066CC'];
    }

    return ['color' => '#8A8A8A', 'dot' => '#8A8A8A'];
}

function energyOffsetMonth($month, $kode_project, $id_cluster)
{
    $db = Database::connect();

    $builder = $db->table('tb_energy_offset_monthly');
    $builder->where([
        'kode_project' => $kode_project,
        'id_cluster'   => $id_cluster,
        'month'        => $month
    ]);

    $getOffset = $builder->get()->getRowArray();

    if (!$getOffset) {
        return false;
    }

    $export_old = ($getOffset['kwh_exp_end_old'] - $getOffset['kwh_exp_start_old']) / 1000;
    $import_old = ($getOffset['kwh_imp_end_old'] - $getOffset['kwh_imp_start_old']) / 1000;
    $real_energy_old = $export_old - $import_old;

    $export_new = ($getOffset['kwh_exp_end_new'] - $getOffset['kwh_exp_start_new']) / 1000;
    $import_new = ($getOffset['kwh_imp_end_new'] - $getOffset['kwh_imp_start_new']) / 1000;
    $real_energy_new = $export_new - $import_new;

    return [
        'real'   => $real_energy_old + $real_energy_new,
        'export' => $export_old + $export_new,
    ];
}

function formatDecimal($value)
{
    if (!is_numeric($value)) {
        return '0,00';
    }

    // format 2 angka di belakang koma
    return number_format((float)$value, 2, ',', '');
}


